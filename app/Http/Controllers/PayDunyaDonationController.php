<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PayDunyaDonationController extends Controller
{
    private function baseUrl(): string
    {
        return config('services.paydunya.mode') === 'live'
            ? 'https://app.paydunya.com/api/v1'
            : 'https://app.paydunya.com/sandbox-api/v1';
    }

    private function headers(): array
    {
        return [
            'PAYDUNYA-MASTER-KEY'  => (string) config('services.paydunya.master_key'),
            'PAYDUNYA-PRIVATE-KEY' => (string) config('services.paydunya.private_key'),
            'PAYDUNYA-TOKEN'       => (string) config('services.paydunya.token'),
            'Content-Type'         => 'application/json',
            'Accept'               => 'application/json',
        ];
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

        $rates = config('services.paydunya.rates');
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

        $callbackUrl = route('don.paydunya.callback', ['reference' => $donation->reference]);

        try {
            $response = Http::withHeaders($this->headers())
                ->timeout(20)
                ->post($this->baseUrl() . '/checkout-invoice/create', [
                    'invoice' => [
                        'items' => [
                            [
                                'name'        => "Don ONG ACTION Plus ({$donation->reference})",
                                'quantity'    => 1,
                                'unit_price'  => $amountXof,
                                'total_price' => $amountXof,
                                'description' => "Soutien aux programmes ONG ACTION Plus ({$donation->amount} {$donation->currency})",
                            ],
                        ],
                        'total_amount' => $amountXof,
                        'description'  => "Don ONG ACTION Plus - {$donation->reference}",
                    ],
                    'store' => [
                        'name'            => 'ONG ACTION Plus',
                        'tagline'         => 'Agir pour une société plus juste',
                        'postal_address'  => 'BP 287 Ouidah, Bénin',
                        'phone'           => '+229 96 59 93 28',
                        'website_url'     => config('services.actionplus.main_url', 'https://ongactionplus.org'),
                    ],
                    'custom_data' => [
                        'donation_reference' => $donation->reference,
                        'donor_name'         => $donation->donor_name,
                        'donor_email'        => $donation->donor_email,
                        'donor_country'      => $donation->donor_country,
                        'original_amount'    => $donation->amount,
                        'original_currency'  => $donation->currency,
                    ],
                    'actions' => [
                        'callback_url' => $callbackUrl,
                        'return_url'   => $callbackUrl,
                        'cancel_url'   => route('don.index'),
                    ],
                ]);

            $body = $response->json();

            if (! $response->successful() || ($body['response_code'] ?? null) !== '00' || empty($body['response_text'])) {
                Log::error('PayDunya create invoice failed', ['status' => $response->status(), 'body' => $body]);
                $donation->update(['status' => 'failed']);

                return back()
                    ->withInput()
                    ->withErrors(['paydunya' => $body['response_text'] ?? "Impossible d'initialiser le paiement PayDunya pour le moment."]);
            }

            $invoiceToken = (string) ($body['token'] ?? '');
            if ($invoiceToken !== '') {
                $donation->update(['bank_reference' => $invoiceToken]);
            }

            return redirect()->away($body['response_text']);
        } catch (\Throwable $e) {
            Log::error('PayDunya initiation exception: ' . $e->getMessage());
            $donation->update(['status' => 'failed']);

            $message = config('app.debug')
                ? 'Erreur PayDunya : ' . $e->getMessage()
                : "Impossible d'initialiser le paiement par carte pour le moment. Veuillez réessayer ou utiliser le virement BOA.";

            return back()
                ->withInput()
                ->withErrors(['paydunya' => $message]);
        }
    }

    public function callback(Request $request)
    {
        $reference = $request->query('reference');
        $token = $request->query('token');

        $donation = Donation::when($reference, fn ($q) => $q->where('reference', $reference))
            ->when(! $reference && $token, fn ($q) => $q->where('bank_reference', $token))
            ->firstOrFail();

        $invoiceToken = $token ?: $donation->bank_reference;
        if ($invoiceToken) {
            $this->verifyAndSyncInvoice($donation, (string) $invoiceToken);
        }

        return redirect()->route('don.thanks', $donation->reference);
    }

    public function ipn(Request $request)
    {
        $payload = $request->all();
        $data = $payload['data'] ?? $payload;

        $invoiceToken = $data['invoice']['token'] ?? ($payload['token'] ?? null);
        $reference = $data['custom_data']['donation_reference'] ?? null;

        $donation = Donation::when($reference, fn ($q) => $q->where('reference', $reference))
            ->when(! $reference && $invoiceToken, fn ($q) => $q->where('bank_reference', $invoiceToken))
            ->first();

        if ($donation && $invoiceToken) {
            $this->verifyAndSyncInvoice($donation, (string) $invoiceToken);
        }

        return response()->json(['status' => 'received'], 200);
    }

    private function verifyAndSyncInvoice(Donation $donation, string $invoiceToken): void
    {
        try {
            $response = Http::withHeaders($this->headers())
                ->timeout(20)
                ->get($this->baseUrl() . '/checkout-invoice/confirm/' . urlencode($invoiceToken));

            $body = $response->json();
            $status = $body['status'] ?? null;

            if ($response->successful() && $status === 'completed' && $donation->status !== 'paid') {
                $donation->update([
                    'status'         => 'paid',
                    'bank_reference' => $invoiceToken,
                ]);

                $adminEmail = config('services.actionplus.admin_email');
                if ($adminEmail) {
                    Mail::raw(
                        "Don par carte confirmé via PayDunya :\n\n" .
                        "Référence : {$donation->reference}\n" .
                        "Donateur : {$donation->donor_name} ({$donation->donor_email})\n" .
                        "Pays : {$donation->donor_country}\n" .
                        "Montant choisi : {$donation->amount} {$donation->currency}\n" .
                        "Facture PayDunya : {$invoiceToken}",
                        function ($message) use ($adminEmail, $donation) {
                            $message->to($adminEmail)
                                    ->subject("[ACTION Plus] Don carte confirmé - {$donation->reference}");
                        }
                    );
                }
            } elseif (in_array($status, ['cancelled', 'failed'], true) && $donation->status === 'pending') {
                $donation->update(['status' => 'failed']);
            }
        } catch (\Throwable $e) {
            Log::warning('PayDunya confirm warning: ' . $e->getMessage());
        }
    }
}
