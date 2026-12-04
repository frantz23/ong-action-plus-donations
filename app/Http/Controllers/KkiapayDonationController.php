<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class KkiapayDonationController extends Controller
{
    public function prepare(Request $request)
    {
        $validated = $request->validate([
            'donor_name'    => 'required|string|max:150',
            'donor_email'   => 'required|email|max:150',
            'donor_country' => 'nullable|string|max:100',
            'amount'        => 'required|numeric|min:1',
            'currency'      => 'required|in:EUR,USD,XOF',
        ]);

        $rates = config('services.kkiapay.rates');
        $rate = $rates[$validated['currency']] ?? 1;
        $amountXof = (int) max(100, round((float) $validated['amount'] * $rate));

        $donation = Donation::create([
            'reference'      => 'DON-' . strtoupper(Str::random(8)),
            'donor_name'     => $validated['donor_name'],
            'donor_email'    => $validated['donor_email'],
            'donor_country'  => $validated['donor_country'] ?? 'International',
            'amount'         => $validated['amount'],
            'currency'       => $validated['currency'],
            'payment_method' => 'card_gateway',
            'status'         => 'pending',
        ]);

        return response()->json([
            'reference'  => $donation->reference,
            'amount_xof' => $amountXof,
            'public_key' => config('services.kkiapay.public_key'),
            'sandbox'    => (bool) config('services.kkiapay.sandbox'),
            'callback'   => route('don.kkiapay.callback', ['reference' => $donation->reference]),
        ]);
    }

    public function callback(Request $request)
    {
        $reference = $request->query('reference');
        $transactionId = $request->query('transaction_id');

        $donation = Donation::where('reference', $reference)->firstOrFail();

        if ($transactionId && $donation->status !== 'paid') {
            $baseUrl = config('services.kkiapay.sandbox')
                ? 'https://api-sandbox.kkiapay.me'
                : 'https://api.kkiapay.me';

            $response = Http::withHeaders([
                'x-api-key'     => config('services.kkiapay.public_key'),
                'x-private-key' => config('services.kkiapay.private_key'),
                'x-secret-key'  => config('services.kkiapay.secret'),
            ])->post("{$baseUrl}/api/v1/transactions/status", [
                'transactionId' => $transactionId,
            ]);

            if ($response->successful() && ($response->json('status') === 'SUCCESS')) {
                $donation->update([
                    'status'         => 'paid',
                    'bank_reference' => $transactionId,
                ]);

                $adminEmail = config('services.actionplus.admin_email');
                Mail::raw(
                    "Don par carte confirmé via Kkiapay :\n\n" .
                    "Référence : {$donation->reference}\n" .
                    "Donateur : {$donation->donor_name} ({$donation->donor_email})\n" .
                    "Montant : {$donation->amount} {$donation->currency}\n" .
                    "Transaction Kkiapay : {$transactionId}",
                    function ($message) use ($adminEmail, $donation) {
                        $message->to($adminEmail)
                                ->subject("[ACTION Plus] Don carte confirmé - {$donation->reference}");
                    }
                );
            }
        }

        return redirect()->route('don.thanks', $donation->reference);
    }
}
