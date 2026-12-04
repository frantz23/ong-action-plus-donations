<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merci pour votre soutien — ONG ACTION Plus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center px-4">

    <div class="max-w-lg w-full bg-white rounded-2xl shadow-sm border border-slate-200 p-8 text-center">
        <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl font-bold">
            ✓
        </div>

        <h1 class="text-2xl font-extrabold text-slate-900 mb-2">
            Merci, {{ $donation->donor_name }} !
        </h1>
        <p class="text-sm text-slate-600 mb-6">
            @if ($donation->payment_method === 'boa_wire')
                Votre déclaration de virement bancaire BOA a bien été enregistrée et transmise à l'administration de <strong>ONG ACTION Plus</strong>.
            @else
                Votre contribution en faveur de <strong>ONG ACTION Plus</strong> a bien été enregistrée.
            @endif
        </p>

        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-left text-sm space-y-2 mb-6">
            <div class="flex justify-between">
                <span class="text-slate-500">Référence de suivi :</span>
                <span class="font-mono font-bold text-slate-900">{{ $donation->reference }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Montant annoncé :</span>
                <span class="font-bold text-emerald-700">{{ number_format($donation->amount, 2, ',', ' ') }} {{ $donation->currency }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Moyen :</span>
                <span class="font-medium text-slate-800">
                    {{ $donation->payment_method === 'boa_wire' ? 'Virement Bancaire BOA' : 'Paiement en ligne' }}
                </span>
            </div>
            @if ($donation->bank_reference)
                <div class="flex justify-between">
                    <span class="text-slate-500">Réf. bancaire :</span>
                    <span class="font-medium text-slate-800">{{ $donation->bank_reference }}</span>
                </div>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ $mainUrl }}"
               class="px-5 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition">
                Retourner sur ongactionplus.org
            </a>
            <a href="{{ route('don.index') }}"
               class="px-5 py-3 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-sm transition">
                Effectuer un autre don
            </a>
        </div>
    </div>

</body>
</html>
