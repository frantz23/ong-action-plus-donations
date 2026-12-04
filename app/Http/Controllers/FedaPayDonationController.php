<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use FedaPay\FedaPay;
use FedaPay\Transaction;
use FedaPay\Webhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class FedaPayDonationController extends Controller
{
    public function __construct()
    {
        FedaPay::setApiKey(config('services.fedapay.secret_key'));
        FedaPay::setEnvironment(config('services.fedapay.environment', 'sandbox'));
    }

    public function initiate(Request $request)
    {
        $validated = $request->validate([
            'donor_name'    => 'required|string|max:150',
            'donor_email'   => 'required|email|max:150',
            'donor_country' => 'nullable|string|max:100',
            'amount'        => 'required|numeric|min:1',
            'currency'      => 'required|in:EUR,USD,XOF',
        ]);

        $rates = config('services.fedapay.rates');
        $rate = $rates[$validated['currency']] ?? 1;
        $amountXof = (int) max(100, round((float) $validated['amount'] * $rate));

        $reference = 'DON-' . strtoupper(Str::random(8));

        $donation = Donation::create([
            'reference'      => $reference,
            'donor_name'     => $validated['donor_name'],
            'donor_email'    => $validated['donor_email'],
            'donor_country'  => $validated['donor_country'] ?? 'International',
            'amount'         => $validated['amount'],
            'currency'       => $validated['currency'],
            'payment_method' => 'card_gateway',
            'bank_reference' => null,
            'status'         => 'pending',
        ]);

        // Séparer prénom et nom pour FedaPay
        $parts = preg_split('/\s+/', trim($validated['donor_name']), 2);
        $firstname = $parts[0] ?? 'Donateur';
        $lastname = $parts[1] ?? 'ACTION Plus';

        try {
            $transaction = Transaction::create([
                'description' => "Don ONG ACTION Plus ({$donation->reference}) - {$donation->amount} {$donation->currency}",
                'amount'      => $amountXof,
                'currency'    => ['iso' => 'XOF'],
                'callback_url'=> route('don.fedapay.callback', ['reference' => $donation->reference]),
                'customer'    => [
                    'firstname' => $firstname,
                    'lastname'  => $lastname,
                    'email'     => $validated['donor_email'],
                ],
                'custom_metadata' => [
                    'donation_reference' => $donation->reference,
                    'original_amount'    => $validated['amount'],
                    'original_currency'  => $validated['currency'],
                ],
            ]);

            $token = $transaction->generateToken();

            $donation->update([
                'bank_reference' => (string) $transaction->id,
            ]);

            return redirect()->away($token->url);
        } catch (\Throwable $e) {
            Log::error('FedaPay initiation error: ' . $e->getMessage());
            $donation->update(['status' => 'failed']);

            return back()
                ->withInput()
                ->withErrors(['fedapay' => "Impossible d'initialiser le paiement par carte pour le moment. Veuillez réessayer ou utiliser le virement BOA."]);
        }
    }

    public function callback(Request $request)
    {
        $reference = $request->query('reference');
        $transactionId = $request->query('id');

        if (! $reference) {
            return redirect()->route('don.index')->withErrors(['fedapay' => 'Référence de don manquante.']);
        }

        $donation = Donation::where('reference', $reference)->firstOrFail();

        if ($transactionId) {
            try {
                $transaction = Transaction::retrieve($transactionId);
                $this->syncDonationStatus($donation, $transaction->status);
            } catch (\Throwable $e) {
                Log::warning('FedaPay callback retrieve warning: ' . $e->getMessage());
            }
        }

        return redirect()->route('don.thanks', $donation->reference);
    }

    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('X-FEDAPAY-SIGNATURE', '');
        $endpointSecret = config('services.fedapay.webhook_secret');

        try {
            if ($endpointSecret) {
                $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
            } else {
                $event = json_decode($payload);
            }

            $entity = $event->entity ?? null;
            $reference = $entity->custom_metadata->donation_reference ?? null;
            $status = $entity->status ?? null;

            if ($reference && $status) {
                $donation = Donation::where('reference', $reference)->first();
                if ($donation) {
                    $this->syncDonationStatus($donation, $status);
                }
            }

            return response()->json(['status' => 'ok'], 200);
        } catch (\Throwable $e) {
            Log::error('FedaPay webhook error: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid payload'], 400);
        }
    }

    private function syncDonationStatus(Donation $donation, string $fedapayStatus): void
    {
        if ($fedapayStatus === 'approved' && $donation->status !== 'paid') {
            $donation->update(['status' => 'paid']);

            $adminEmail = config('services.actionplus.admin_email');
            Mail::raw(
                "Paiement par carte validé via FedaPay :\n\n" .
                "Référence : {$donation->reference}\n" .
                "Donateur : {$donation->donor_name} ({$donation->donor_email})\n" .
                "Pays : {$donation->donor_country}\n" .
                "Montant choisi : {$donation->amount} {$donation->currency}\n" .
                "ID Transaction FedaPay : {$donation->bank_reference}",
                function ($message) use ($adminEmail, $donation) {
                    $message->to($adminEmail)
                            ->subject("[ACTION Plus] Don carte confirmé - {$donation->reference}");
                }
            );
        } elseif (in_array($fedapayStatus, ['declined', 'canceled', 'expired'], true) && $donation->status === 'pending') {
            $donation->update(['status' => 'failed']);
        }
    }
}
