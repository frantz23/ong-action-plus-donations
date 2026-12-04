<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faire un don — ONG ACTION Plus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- En-tête simple avec lien de retour vers le site principal -->
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-lg bg-emerald-700 text-white font-bold flex items-center justify-center text-lg">
                    A+
                </div>
                <div>
                    <span class="font-bold text-slate-900 block leading-tight">ONG ACTION Plus</span>
                    <span class="text-xs text-slate-500">Agir pour une société plus juste</span>
                </div>
            </div>
            <a href="{{ $mainUrl }}"
                class="text-sm font-medium text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                <span>&larr;</span> Retour au site officiel
            </a>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 py-8 md:py-12">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span
                class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold uppercase tracking-wide mb-3">
                Soutien International &amp; Local
            </span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 mb-3">
                Soutenez nos actions durables au Bénin
            </h1>
            <p class="text-slate-600 text-sm md:text-base">
                Vos dons financent directement nos programmes de protection des mangroves, d'assainissement, de
                formation et de protection sociale à Ouidah et dans nos communes d'intervention.
            </p>
        </div>

        <!-- Messages d'erreurs de validation ou de passerelle -->
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <p class="font-semibold mb-1">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <!-- Bloc 1 : Choix du montant et de la devise -->
            <div class="p-6 md:p-8 border-b border-slate-100 bg-slate-50/60">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <label class="text-sm font-bold text-slate-800 uppercase tracking-wide">
                        1. Choisissez le montant de votre don
                    </label>
                    <div class="flex items-center gap-2">
                        <label for="currency-selector" class="text-xs font-medium text-slate-500">Devise :</label>
                        <select id="currency-selector"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                            <option value="EUR" selected>EUR (€)</option>
                            <option value="USD">USD ($)</option>
                            <option value="XOF">XOF (FCFA)</option>
                        </select>
                    </div>
                </div>

                <!-- Boutons montants prédéfinis -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4" id="preset-buttons">
                    <button type="button" data-eur="25" data-usd="25" data-xof="15000"
                        class="amt-btn py-3 px-4 rounded-xl border-2 border-emerald-600 bg-emerald-600 text-white font-bold text-center transition">
                        25 €
                    </button>
                    <button type="button" data-eur="50" data-usd="50" data-xof="30000"
                        class="amt-btn py-3 px-4 rounded-xl border border-slate-300 bg-white text-slate-800 font-bold hover:border-emerald-600 transition">
                        50 €
                    </button>
                    <button type="button" data-eur="100" data-usd="100" data-xof="65000"
                        class="amt-btn py-3 px-4 rounded-xl border border-slate-300 bg-white text-slate-800 font-bold hover:border-emerald-600 transition">
                        100 €
                    </button>
                    <button type="button" data-eur="250" data-usd="250" data-xof="150000"
                        class="amt-btn py-3 px-4 rounded-xl border border-slate-300 bg-white text-slate-800 font-bold hover:border-emerald-600 transition">
                        250 €
                    </button>
                </div>

                <!-- Montant libre -->
                <div class="relative">
                    <input type="number" id="custom-amount-input" min="1" step="any"
                        placeholder="Ou saisissez un autre montant..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 pr-16 text-slate-900 font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    <span id="currency-badge"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">
                        EUR
                    </span>
                </div>
            </div>

            <!-- Bloc 2 : Choix du mode de paiement -->
            <div class="p-6 md:p-8">
                <p class="text-sm font-bold text-slate-800 uppercase tracking-wide mb-4">
                    2. Sélectionnez votre moyen de paiement
                </p>

                <!-- Onglets -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                    <button type="button" id="tab-boa"
                        class="tab-btn flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl border-2 border-emerald-600 bg-emerald-50 text-emerald-900 font-bold text-sm transition">
                        <span>🏦</span> Virement Bancaire International (BOA)
                    </button>
                    <button type="button" id="tab-card"
                        class="tab-btn flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl border border-slate-300 bg-white text-slate-700 font-bold text-sm hover:border-emerald-600 transition">
                        <span>💳</span> Carte Bancaire (Visa / Mastercard)
                    </button>
                </div>

                <!-- PANNEAU 1 : VIREMENT BANCAIRE BOA -->
                <div id="panel-boa" class="space-y-6">
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="font-bold text-slate-900 text-base">
                                Coordonnées bancaires — {{ $boa['bank_name'] ?? 'BOA Bénin' }}
                            </h2>
                            <span class="text-xs font-medium px-2.5 py-1 rounded bg-amber-100 text-amber-800">
                                Virement SWIFT / SEPA / International
                            </span>
                        </div>

                        <dl class="divide-y divide-slate-200 text-sm">
                            <div class="py-2.5 flex flex-col sm:flex-row sm:justify-between gap-1">
                                <dt class="text-slate-500">Titulaire du compte :</dt>
                                <dd class="font-semibold text-slate-900">{{ $boa['account_name'] ?? 'ONG ACTION Plus' }}
                                </dd>
                            </div>
                            <div class="py-2.5 flex flex-col sm:flex-row sm:justify-between gap-1">
                                <dt class="text-slate-500">Banque :</dt>
                                <dd class="font-semibold text-slate-900">
                                    {{ $boa['bank_name'] ?? 'Bank Of Africa (BOA) Bénin' }}</dd>
                            </div>
                            <div class="py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <dt class="text-slate-500">Code SWIFT / BIC :</dt>
                                <dd class="flex items-center gap-2">
                                    <code id="boa-swift"
                                        class="px-2.5 py-1 rounded bg-white border border-slate-300 font-mono font-bold text-slate-900">
                                        {{ $boa['swift'] ?? 'AFRIBJBJ' }}
                                    </code>
                                    <button type="button" onclick="copyText('boa-swift', this)"
                                        class="text-xs px-2.5 py-1 rounded bg-slate-200 hover:bg-slate-300 text-slate-800 font-medium transition">
                                        Copier
                                    </button>
                                </dd>
                            </div>
                            <div class="py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <dt class="text-slate-500">IBAN / Numéro de compte :</dt>
                                <dd class="flex items-center gap-2">
                                    <code id="boa-account"
                                        class="px-2.5 py-1 rounded bg-white border border-slate-300 font-mono font-bold text-slate-900">
                                        {{ $boa['account_number'] ?? 'BJ000 00000 00000000000 00' }}
                                    </code>
                                    <button type="button" onclick="copyText('boa-account', this)"
                                        class="text-xs px-2.5 py-1 rounded bg-slate-200 hover:bg-slate-300 text-slate-800 font-medium transition">
                                        Copier
                                    </button>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Formulaire de notification du virement à l'administrateur -->
                    <form action="{{ route('don.boa') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="amount" id="boa-amount-hidden" value="25">
                        <input type="hidden" name="currency" id="boa-currency-hidden" value="EUR">

                        <div class="border-t border-slate-200 pt-5">
                            <h3 class="font-bold text-slate-900 text-base mb-1">
                                Signaler votre virement à l'administration
                            </h3>
                            <p class="text-xs text-slate-500 mb-4">
                                Une fois le virement effectué depuis votre banque, remplissez ce formulaire pour
                                permettre le suivi et l'envoi de votre reçu.
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nom complet ou
                                        Organisation *</label>
                                    <input type="text" name="donor_name" value="{{ old('donor_name') }}" required
                                        placeholder="Ex. Jean Dupont"
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Adresse email
                                        *</label>
                                    <input type="email" name="donor_email" value="{{ old('donor_email') }}"
                                        required placeholder="vous@exemple.com"
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pays de provenance
                                        *</label>
                                    <input type="text" name="donor_country" value="{{ old('donor_country') }}"
                                        required placeholder="Ex. France, Canada, Belgique..."
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Référence du
                                        virement bancaire (optionnel)</label>
                                    <input type="text" name="bank_reference" value="{{ old('bank_reference') }}"
                                        placeholder="N° de transaction / bordereau"
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-3.5 px-6 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm md:text-base shadow-sm transition">
                            Confirmer et notifier l'administrateur (<span id="boa-submit-summary">25 EUR</span>)
                        </button>
                    </form>
                </div>

                <!-- PANNEAU 2 : PAIEMENT EN LIGNE (FedaPay) -->
                <div id="panel-card" class="hidden space-y-5">
                    <form id="fedapay-form" action="{{ route('don.fedapay.initiate') }}" method="POST"
                        class="rounded-xl bg-slate-50 border border-slate-200 p-5 space-y-4">
                        @csrf
                        <input type="hidden" name="amount" id="card-amount-hidden" value="25">
                        <input type="hidden" name="currency" id="card-currency-hidden" value="EUR">

                        <div>
                            <h2 class="font-bold text-slate-900 text-base mb-1">
                                Paiement en ligne sécurisé via FedaPay
                            </h2>
                            <p class="text-sm text-slate-600">
                                Vous serez redirigé vers la page de paiement sécurisée <strong>FedaPay</strong>
                                (montant converti automatiquement en XOF).
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nom complet *</label>
                                <input type="text" name="donor_name" value="{{ old('donor_name') }}" required
                                    placeholder="Votre nom complet"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Adresse email *</label>
                                <input type="email" name="donor_email" value="{{ old('donor_email') }}" required
                                    placeholder="vous@exemple.com"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Pays de
                                    résidence</label>
                                <input type="text" name="donor_country" value="{{ old('donor_country') }}"
                                    placeholder="Ex. France, Canada, Suisse..."
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                            </div>
                        </div>

                        <button type="submit" id="fedapay-submit-btn"
                            class="w-full py-3.5 px-6 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm md:text-base shadow-sm transition">
                            Payer <span id="card-submit-summary">25 EUR</span> avec FedaPay
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Pied de page -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        <p>ONG ACTION Plus — 3ème Arrond. de Ouidah, Quartier Gomey - BP 287 Ouidah, Bénin</p>
        <p class="mt-1">Contact : contact@ongactionplus.org • +229 96 59 93 28</p>
    </footer>

    <script>
        const currencySelector = document.getElementById('currency-selector');
        const currencyBadge = document.getElementById('currency-badge');
        const customAmountInput = document.getElementById('custom-amount-input');
        const amtButtons = document.querySelectorAll('.amt-btn');

        const boaAmountHidden = document.getElementById('boa-amount-hidden');
        const boaCurrencyHidden = document.getElementById('boa-currency-hidden');
        const cardAmountHidden = document.getElementById('card-amount-hidden');
        const cardCurrencyHidden = document.getElementById('card-currency-hidden');
        const boaSubmitSummary = document.getElementById('boa-submit-summary');
        const cardSubmitSummary = document.getElementById('card-submit-summary');

        let currentCurrency = 'EUR';
        let currentAmount = 25;

        const symbols = {
            EUR: '€',
            USD: '$',
            XOF: 'FCFA'
        };

        function syncAmountUI() {
            boaAmountHidden.value = currentAmount;
            boaCurrencyHidden.value = currentCurrency;
            cardAmountHidden.value = currentAmount;
            cardCurrencyHidden.value = currentCurrency;
            const label = `${currentAmount} ${currentCurrency}`;
            boaSubmitSummary.textContent = label;
            cardSubmitSummary.textContent = label;
        }

        function refreshPresetLabels() {
            amtButtons.forEach((btn, idx) => {
                const val = Number(btn.dataset[currentCurrency.toLowerCase()]);
                btn.textContent = `${val.toLocaleString('fr-FR')} ${symbols[currentCurrency]}`;
                if (idx === 0 && !customAmountInput.value) {
                    setActivePreset(btn, val);
                }
            });
        }

        function setActivePreset(activeBtn, amount) {
            amtButtons.forEach(b => {
                b.classList.remove('border-2', 'border-emerald-600', 'bg-emerald-600', 'text-white');
                b.classList.add('border', 'border-slate-300', 'bg-white', 'text-slate-800');
            });
            if (activeBtn) {
                activeBtn.classList.remove('border', 'border-slate-300', 'bg-white', 'text-slate-800');
                activeBtn.classList.add('border-2', 'border-emerald-600', 'bg-emerald-600', 'text-white');
            }
            currentAmount = amount;
            syncAmountUI();
        }

        amtButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                customAmountInput.value = '';
                const val = Number(btn.dataset[currentCurrency.toLowerCase()]);
                setActivePreset(btn, val);
            });
        });

        customAmountInput.addEventListener('input', () => {
            const val = Number(customAmountInput.value);
            if (val > 0) {
                setActivePreset(null, val);
            }
        });

        currencySelector.addEventListener('change', () => {
            currentCurrency = currencySelector.value;
            currencyBadge.textContent = currentCurrency;
            customAmountInput.value = '';
            refreshPresetLabels();
        });

        // Gestion des onglets Virement BOA / FedaPay
        const tabBoa = document.getElementById('tab-boa');
        const tabCard = document.getElementById('tab-card');
        const panelBoa = document.getElementById('panel-boa');
        const panelCard = document.getElementById('panel-card');

        function switchTab(mode) {
            const isBoa = mode === 'boa';
            panelBoa.classList.toggle('hidden', !isBoa);
            panelCard.classList.toggle('hidden', isBoa);

            tabBoa.className = isBoa ?
                'tab-btn flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl border-2 border-emerald-600 bg-emerald-50 text-emerald-900 font-bold text-sm transition' :
                'tab-btn flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl border border-slate-300 bg-white text-slate-700 font-bold text-sm hover:border-emerald-600 transition';

            tabCard.className = !isBoa ?
                'tab-btn flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl border-2 border-emerald-600 bg-emerald-50 text-emerald-900 font-bold text-sm transition' :
                'tab-btn flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl border border-slate-300 bg-white text-slate-700 font-bold text-sm hover:border-emerald-600 transition';
        }

        tabBoa.addEventListener('click', () => switchTab('boa'));
        tabCard.addEventListener('click', () => switchTab('card'));

        // Bouton Copier pour SWIFT / IBAN
        function copyText(elementId, buttonEl) {
            const text = document.getElementById(elementId).textContent.trim();
            navigator.clipboard.writeText(text).then(() => {
                const original = buttonEl.textContent;
                buttonEl.textContent = 'Copié !';
                setTimeout(() => {
                    buttonEl.textContent = original;
                }, 1800);
            });
        }

        // Désactivation anti-double-clic lors de la redirection FedaPay
        const fedapayForm = document.getElementById('fedapay-form');
        const fedapaySubmitBtn = document.getElementById('fedapay-submit-btn');
        if (fedapayForm && fedapaySubmitBtn) {
            fedapayForm.addEventListener('submit', () => {
                fedapaySubmitBtn.disabled = true;
                fedapaySubmitBtn.classList.add('opacity-75', 'cursor-not-allowed');
            });
        }
    </script>
</body>

</html>
