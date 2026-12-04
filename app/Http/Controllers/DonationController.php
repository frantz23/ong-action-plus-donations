<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function index()
    {
        $boa = config('services.actionplus.boa');
        $mainUrl = config('services.actionplus.main_url');

        return view('don.index', compact('boa', 'mainUrl'));
    }

    public function storeBoaWire(Request $request)
    {
        $validated = $request->validate([
            'donor_name'     => 'required|string|max:150',
            'donor_email'    => 'required|email|max:150',
            'donor_country'  => 'required|string|max:100',
            'amount'         => 'required|numeric|min:1',
            'currency'       => 'required|in:EUR,USD,XOF',
            'bank_reference' => 'nullable|string|max:120',
        ]);

        $donation = Donation::create([
            'reference'      => 'DON-' . strtoupper(Str::random(8)),
            'donor_name'     => $validated['donor_name'],
            'donor_email'    => $validated['donor_email'],
            'donor_country'  => $validated['donor_country'],
            'amount'         => $validated['amount'],
            'currency'       => $validated['currency'],
            'payment_method' => 'boa_wire',
            'bank_reference' => $validated['bank_reference'] ?? null,
            'status'         => 'declared',
        ]);

        // Notification simple vers l'administrateur
        $adminEmail = config('services.actionplus.admin_email');
        Mail::raw(
            "Nouvelle déclaration de virement BOA reçue :\n\n" .
            "Référence interne : {$donation->reference}\n" .
            "Donateur : {$donation->donor_name} ({$donation->donor_email})\n" .
            "Pays : {$donation->donor_country}\n" .
            "Montant : {$donation->amount} {$donation->currency}\n" .
            "Réf. virement client : " . ($donation->bank_reference ?: 'Non précisée'),
            function ($message) use ($adminEmail, $donation) {
                $message->to($adminEmail)
                        ->subject("[ACTION Plus] Déclaration de don BOA - {$donation->reference}");
            }
        );

        return redirect()->route('don.thanks', $donation->reference);
    }

    public function thankYou(string $reference)
    {
        $donation = Donation::where('reference', $reference)->firstOrFail();
        $mainUrl = config('services.actionplus.main_url');

        return view('don.thanks', compact('donation', 'mainUrl'));
    }
}
