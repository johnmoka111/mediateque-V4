<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner | Salle F12 — MEDIATECH ROOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: {
                animation: { 'scan-line': 'scanLine 2s linear infinite' },
                keyframes: { scanLine: { '0%,100%': {top:'5%'}, '50%': {top:'90%'} } }
            }}
        }
    </script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        input[type="time"]::-webkit-calendar-picker-indicator { filter: invert(0.5); cursor: pointer; }
        .slide-up { animation: slideUp 0.7s cubic-bezier(0.22,1,0.36,1) forwards; }
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
    </style>
</head>
<body class="min-h-screen overflow-hidden flex flex-col items-center justify-center bg-gray-950 text-white">

    <!-- Fond animé -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 w-72 h-72 bg-amber-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay:1s"></div>
    </div>

    <!-- Overlay feedback -->
    <div id="status-overlay" class="fixed inset-0 transition-all duration-700 opacity-0 pointer-events-none z-10"></div>

    <!-- Header -->
    <div class="fixed top-0 left-0 right-0 flex items-center justify-between px-8 py-6 z-50">
        <a href="dashboard" class="w-12 h-12 bg-white/10 backdrop-blur rounded-xl flex items-center justify-center hover:-translate-x-1 transition-all border border-white/10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div class="text-center">
            <div class="flex items-center justify-center space-x-2">
                <div class="w-2 h-2 bg-emerald-400 rounded-full animate-ping"></div>
                <span class="text-[10px] font-black text-emerald-400 uppercase tracking-[0.3em]">Salle Active</span>
            </div>
            <p class="text-[9px] text-gray-500 uppercase tracking-widest mt-1">MEDIATECH — POSTE <strong class="text-amber-400">F12</strong></p>
        </div>
        <div class="w-12 h-12 bg-amber-500/20 border border-amber-500/30 backdrop-blur rounded-xl flex items-center justify-center">
            <span class="text-sm font-black text-amber-400">F12</span>
        </div>
    </div>

    <!-- Zone Scanner -->
    <div id="scanner-view" class="relative z-20 mt-16">
        <div class="relative w-72 h-72 rounded-[2.5rem] overflow-hidden border-4 border-white/10 bg-black shadow-2xl shadow-black/50">
            <div id="reader" class="w-full h-full"></div>

            <!-- Coins animés -->
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-4 left-4 w-8 h-8 border-t-4 border-l-4 border-amber-400 rounded-tl-xl"></div>
                <div class="absolute top-4 right-4 w-8 h-8 border-t-4 border-r-4 border-amber-400 rounded-tr-xl"></div>
                <div class="absolute bottom-4 left-4 w-8 h-8 border-b-4 border-l-4 border-amber-400 rounded-bl-xl"></div>
                <div class="absolute bottom-4 right-4 w-8 h-8 border-b-4 border-r-4 border-amber-400 rounded-br-xl"></div>
                <!-- Ligne de scan -->
                <div class="absolute left-8 right-8 h-0.5 bg-amber-400 shadow-[0_0_15px_rgba(245,158,11,0.8)] animate-scan-line"></div>
            </div>

            <div class="absolute bottom-4 left-0 right-0 text-center">
                <span class="px-4 py-1.5 bg-black/60 backdrop-blur rounded-full text-[9px] font-black uppercase tracking-widest text-gray-400">Présentez votre carte QR</span>
            </div>
        </div>
    </div>

    <!-- Fiche membre (Bottom Sheet) -->
    <div id="result-card" class="fixed bottom-0 left-0 right-0 translate-y-full transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] z-50">
        <div class="max-w-sm mx-auto bg-[#0f0f1a] border border-white/10 rounded-t-[3rem] px-8 pt-8 pb-10 shadow-[0_-30px_80px_rgba(0,0,0,0.8)]">
            <!-- Handle -->
            <div class="w-16 h-1.5 bg-white/10 rounded-full mx-auto mb-6"></div>

            <!-- Profil -->
            <div class="flex items-center space-x-5 mb-6">
                <div class="relative shrink-0">
                    <img id="m-photo" src="" class="w-20 h-20 rounded-2xl object-cover border-2 border-white/10">
                    <div id="m-badge" class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full border-2 border-[#0f0f1a] flex items-center justify-center"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 id="m-name" class="text-lg font-black uppercase tracking-tight text-white truncate"></h2>
                    <div class="flex items-center space-x-2 mt-1">
                        <span id="m-cat" class="px-2 py-0.5 bg-amber-500/20 text-amber-400 rounded-lg text-[9px] font-black uppercase tracking-widest"></span>
                        <span id="m-days" class="px-2 py-0.5 bg-indigo-500/20 text-indigo-400 rounded-lg text-[9px] font-black uppercase tracking-widest"></span>
                    </div>
                    <p id="m-expiry" class="text-[9px] text-gray-600 font-bold uppercase tracking-widest mt-1"></p>
                </div>
            </div>

            <!-- Info entrée automatique -->
            <div id="m-entry-info" class="hidden mb-5 px-4 py-3 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-emerald-500/20 rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-[8px] font-black text-emerald-500 uppercase tracking-widest">Entrée enregistrée</p>
                            <p id="m-entry-time" class="text-base font-black text-emerald-300"></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[8px] font-black text-gray-500 uppercase tracking-widest">Poste</p>
                        <p class="text-base font-black text-amber-400">F12</p>
                    </div>
                </div>
            </div>

            <!-- Formulaire présence -->
            <div id="m-action" class="space-y-4">
                <input type="hidden" id="m-machine" value="F12">

                <div>
                    <label class="block text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2 inline-flex items-center space-x-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Heure de départ estimée</span>
                        <span class="ml-1 text-amber-400 normal-case font-bold">(vide = 15:30 par défaut)</span>
                    </label>
                    <input type="time" id="m-heure-fin"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-3xl font-black text-white text-center outline-none focus:border-amber-500/50 focus:bg-white/10 transition-all">
                    <p class="text-[8px] text-gray-600 text-center mt-2 italic">Le secrétariat et la sécurité seront avertis à cette heure</p>
                </div>

                <button onclick="confirmEntry()" id="btn-confirm"
                    class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 text-white py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.3em] shadow-xl shadow-indigo-900/50 hover:scale-[1.02] active:scale-95 transition-all inline-flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span>Signer la Présence</span>
                </button>
                <button onclick="resetUI()" class="w-full py-2 text-[9px] font-black text-red-500/50 uppercase tracking-widest hover:text-red-400 transition-colors">Annuler</button>
            </div>
        </div>
    </div>

    <!-- Audio -->
    <audio id="snd-success" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3"></audio>
    <audio id="snd-fail" src="https://assets.mixkit.co/active_storage/sfx/2865/2865-preview.mp3"></audio>

    <script>
        const html5QrCode = new Html5Qrcode("reader");
        let lastMemberId = null;
        let isProcessing = false;

        const startScanner = () => {
            const config = { fps: 15, qrbox: { width: 220, height: 220 }, aspectRatio: 1.0 };
            html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
                .catch(err => console.error("Camera:", err));
        };

        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            isProcessing = true;
            html5QrCode.pause();
            verifyMember(decodedText);
        }

        function verifyMember(token) {
            fetch('validate-scan?token=' + encodeURIComponent(token))
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        showMemberCard(data);
                        document.getElementById('snd-success').play();
                    } else {
                        document.getElementById('snd-fail').play();
                        showError(data.message, data.photo);
                    }
                });
        }

        function showMemberCard(data) {
            const overlay = document.getElementById('status-overlay');
            overlay.className = 'fixed inset-0 transition-all duration-700 pointer-events-none z-10 bg-emerald-500/10';

            const badge = document.getElementById('m-badge');
            badge.className = 'absolute -bottom-2 -right-2 w-8 h-8 rounded-full border-2 border-[#0f0f1a] bg-emerald-500 text-white flex items-center justify-center';
            badge.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>';

            document.getElementById('m-photo').src = 'uploads/' + (data.photo || 'default.png');
            document.getElementById('m-name').textContent = data.nom + ' ' + data.postnom;
            document.getElementById('m-cat').textContent = data.categorie;
            document.getElementById('m-days').textContent = data.days + ' JOURS';
            document.getElementById('m-expiry').textContent = 'VALIDE JUSQU\'AU ' + data.date_expiration;
            lastMemberId = data.id;

            // Heure d'entrée automatique
            const now = new Date();
            const heureStr = now.getHours().toString().padStart(2,'0') + ':' + now.getMinutes().toString().padStart(2,'0');
            document.getElementById('m-entry-time').textContent = heureStr;
            document.getElementById('m-entry-info').classList.remove('hidden');

            // Pré-remplir +1h, max 15:30
            const def = new Date(now.getTime() + 60 * 60 * 1000);
            let defH = def.getHours();
            let defM = def.getMinutes();
            if (defH > 15 || (defH === 15 && defM > 30)) { defH = 15; defM = 30; } // capper à 15h30
            document.getElementById('m-heure-fin').value =
                defH.toString().padStart(2,'0') + ':' + defM.toString().padStart(2,'0');

            document.getElementById('result-card').classList.remove('translate-y-full');
        }

        function showError(message, photo) {
            const overlay = document.getElementById('status-overlay');
            overlay.className = 'fixed inset-0 transition-all duration-700 pointer-events-none z-10 bg-rose-500/10';

            const badge = document.getElementById('m-badge');
            badge.className = 'absolute -bottom-2 -right-2 w-8 h-8 rounded-full border-2 border-[#0f0f1a] bg-rose-500 text-white flex items-center justify-center';
            badge.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>';

            document.getElementById('m-photo').src = 'uploads/' + (photo || 'default.png');
            document.getElementById('m-name').textContent = 'ACCÈS REFUSÉ';
            document.getElementById('m-cat').textContent = message;
            document.getElementById('m-days').textContent = '';
            document.getElementById('m-expiry').textContent = '';
            document.getElementById('m-entry-info').classList.add('hidden');
            document.getElementById('m-action').classList.add('hidden');

            document.getElementById('result-card').classList.remove('translate-y-full');
            setTimeout(resetUI, 5000);
        }

        function confirmEntry() {
            const mCode = document.getElementById('m-machine').value;
            const hFin  = document.getElementById('m-heure-fin').value; // peut être vide → 17h par défaut

            // Si une heure est saisie, vérifier qu'elle est dans le futur
            if (hFin) {
                const now = new Date();
                const [h, m] = hFin.split(':').map(Number);
                const fin = new Date(); fin.setHours(h, m, 0, 0);
                if (fin <= now) {
                    kwetuToast('L\'heure de départ doit être dans le futur.', 'error');
                    return;
                }
            }

            const btn = document.getElementById('btn-confirm');
            btn.textContent = 'Enregistrement...';
            btn.disabled = true;

            const params = new URLSearchParams();
            params.append('member_id', lastMemberId);
            params.append('machine_code', mCode);
            params.append('heure_fin_estimee', hFin); // vide → serveur utilise 15:30

            fetch('sign-presence', { method: 'POST', body: params })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        const heureAffichee = hFin || '15:30 (défaut)';
                        kwetuToast('Présence signée ! Alerte à ' + heureAffichee, 'success');
                        setTimeout(resetUI, 2500);
                    } else {
                        kwetuToast('Erreur : ' + (data.message || 'Erreur inconnue'), 'error');
                        btn.innerHTML = '<svg class="w-4 h-4 inline-block -mt-1 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg> <span>Signer la Présence</span>';
                        btn.disabled = false;
                    }
                });

        }



        function resetUI() {
            isProcessing = false;
            document.getElementById('result-card').classList.add('translate-y-full');
            document.getElementById('status-overlay').className = 'fixed inset-0 transition-all duration-700 opacity-0 pointer-events-none z-10';
            document.getElementById('m-heure-fin').value = '';
            document.getElementById('m-entry-info').classList.add('hidden');
            document.getElementById('m-action').classList.remove('hidden');
            const btn = document.getElementById('btn-confirm');
            btn.innerHTML = '<svg class="w-4 h-4 inline-block -mt-1 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg> <span>Signer la Présence</span>';
            btn.disabled = false;
            html5QrCode.resume();
        }

        window.addEventListener('load', startScanner);
    </script>
</body>
</html>
