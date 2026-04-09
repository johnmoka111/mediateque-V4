<!DOCTYPE html>
<html lang="fr" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecka Mediatech - Scanner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Outfit', sans-serif; background-color: #ffffff; color: #0f172a; overflow-x: hidden; }
        .scan-container { border: 2px solid #e2e8f0; border-radius: 1.5rem; overflow: hidden; position: relative; background: #f8fafc; }
        .bottom-card { 
            position: fixed; 
            bottom: 0; 
            left: 0; 
            right: 0; 
            background: white; 
            border-top: 3px solid #f1f5f9; 
            border-radius: 2rem 2rem 0 0;
            box-shadow: 0 -20px 60px rgba(0,0,0,0.12); 
            transform: translateY(100%); 
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1); 
            z-index: 2000;
            padding: 1.5rem 1.5rem calc(1.5rem + env(safe-area-inset-bottom));
            max-height: 90vh;
            overflow-y: auto;
        }
        .bottom-card.active { transform: translateY(0); }
        .scan-bar { position: absolute; height: 2px; background: #ef4444; width: 100%; top: 0; animation: scanLine 3s linear infinite; }
        @keyframes scanLine { 0% { top: 0% } 50% { top: 100% } 100% { top: 0% } }
    </style>
</head>
<body class="h-full flex flex-col bg-slate-50">

    <header class="w-full h-20 px-6 flex items-center justify-between sticky top-0 bg-white border-b border-gray-100 z-50">
        <div class="flex items-center space-x-4">
             <img src="assets/logo.png" class="h-10 w-auto object-contain">
             <div class="hidden sm:block">
                <h1 class="text-sm font-black uppercase tracking-widest leading-none">Scanner Optique</h1>
                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1 italic">Identification en temps réel</p>
             </div>
        </div>
        <div class="flex items-center space-x-3">
             <a href="dashboard" class="px-5 py-2.5 bg-slate-100 text-slate-500 rounded-xl text-[10px] font-black uppercase tracking-widest italic">Quitter le Scan</a>
             <div class="px-3 py-1 bg-slate-900 text-white rounded text-[10px] font-bold italic"><?php echo ($_SESSION['role'] ?? 'Admin') === 'Securite' ? 'AGENT' : 'POSTE F12'; ?></div>
        </div>
    </header>

    <main class="flex-1 w-full flex flex-col items-center justify-center p-6 pb-8">
        <div class="w-full max-w-sm aspect-square scan-container">
            <div id="reader" class="w-full h-full"></div>
            <div class="scan-bar"></div>
        </div>

        <div class="mt-8 text-center max-w-xs">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-loose">Placez le code QR du membre au centre du cadre pour l'identification instantanée</p>
            <div class="mt-6 flex items-center justify-center space-x-3">
                <div class="w-2 h-2 rounded-full bg-indigo-200 animate-pulse"></div>
                <p class="text-[9px] font-black text-indigo-400 uppercase tracking-widest italic">Scanner actif</p>
                <div class="w-2 h-2 rounded-full bg-indigo-200 animate-pulse"></div>
            </div>
        </div>
    </main>

    <!-- Bottom Result Card -->
    <div id="result-card" class="bottom-card">
        <div class="w-10 h-1 bg-gray-100 rounded-full mx-auto mb-8"></div>
        
        <div class="flex items-center space-x-5 mb-8">
            <div class="relative">
                <img id="m-photo" src="" class="w-20 h-20 rounded-xl object-cover ring-4 ring-gray-50 border border-gray-100">
                <div id="stat-badge" class="absolute -bottom-2 -right-2 w-7 h-7 rounded-lg border-2 border-white flex items-center justify-center shadow font-black text-xs text-white"></div>
            </div>
            <div class="flex-1 min-w-0">
                <p id="m-cat" class="text-[9px] font-black text-indigo-600 uppercase tracking-widest mb-1"></p>
                <h3 id="m-name" class="text-xl font-bold text-gray-900 uppercase italic tracking-tighter truncate leading-none mb-2"></h3>
                <p id="m-expiry" class="text-[9px] font-bold text-gray-400 uppercase tracking-widest"></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                <p class="text-[8px] font-black text-gray-400 uppercase mb-1">Passage</p>
                <p id="m-time" class="text-base font-bold text-gray-900"></p>
            </div>
            <?php if(($_SESSION['role'] ?? 'Admin') !== 'Securite'): ?>
            <div class="bg-indigo-50 p-4 rounded-xl border border-indigo-100">
                <p class="text-[8px] font-black text-indigo-600 uppercase mb-1">Durée Estimée</p>
                <input type="time" id="m-heure-fin" class="bg-transparent text-base font-bold text-indigo-600 border-none p-0 w-full focus:ring-0">
            </div>
            <?php endif; ?>
        </div>

        <div id="actions-block" class="space-y-3">
            <button onclick="triggerConfirm()" class="w-full bg-indigo-600 text-white py-5 rounded-xl font-bold text-[11px] uppercase tracking-widest italic shadow-lg">Confirmer l'Action</button>
            <button onclick="resetUI()" class="w-full py-4 text-[9px] font-black text-gray-400 uppercase text-center border border-gray-100 rounded-xl">Ignorer / Annuler</button>
        </div>
    </div>

    <!-- Confirm Modal -->
    <div id="modal-confirm" class="hidden fixed inset-0 z-[3000] flex items-center justify-center p-6">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-2xl p-8 w-full max-w-xs text-center border border-gray-200 shadow-2xl">
            <div class="w-16 h-16 bg-indigo-600 text-white rounded-full flex items-center justify-center mx-auto mb-6">
                 <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h4 class="text-xl font-black text-gray-900 uppercase italic mb-2 leading-none">Confirmer ?</h4>
            <p class="text-[10px] font-bold text-gray-400 uppercase mb-8">L'action sera irréversible</p>
            
            <div class="space-y-2">
                <button onclick="confirmScan()" id="btn-final" class="w-full bg-slate-950 text-white py-4 rounded-xl font-bold text-[10px] uppercase tracking-widest">OUI, VALIDER</button>
                <button onclick="closeModal()" class="w-full py-2 text-[9px] font-black text-gray-400 uppercase">Retour</button>
            </div>
        </div>
    </div>

    <script>
        const qr = new Html5Qrcode("reader");
        let activeId = null;
        let busy = false;

        function start() {
            qr.start({ facingMode: "environment" }, { fps: 15, qrbox: 250 }, onScan).catch(() => {});
        }

        function onScan(txt) {
            if (busy) return; busy = true;
            qr.pause();
            fetch('validate-scan?token=' + encodeURIComponent(txt)).then(r => r.json()).then(data => {
                if (data.status === 'success') {
                    activeId = data.id;
                    document.getElementById('m-photo').src = 'uploads/' + (data.photo || 'default.png');
                    document.getElementById('m-name').textContent = data.nom + ' ' + data.postnom;
                    document.getElementById('m-cat').textContent = data.categorie;
                    document.getElementById('m-expiry').textContent = 'Validité : ' + data.date_expiration;
                    document.getElementById('m-time').textContent = new Date().toLocaleTimeString('fr-FR', {hour:'2-digit', minute:'2-digit'});
                    
                    const badge = document.getElementById('stat-badge');
                    badge.className = 'absolute -bottom-2 -right-2 w-7 h-7 rounded-lg border-2 border-white flex items-center justify-center shadow bg-emerald-500';
                    badge.innerHTML = '✓';

                    const hf = document.getElementById('m-heure-fin');
                    if(hf) {
                        const now = new Date(); const d = new Date(now.getTime() + 60*60*1000);
                        hf.value = d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
                    }
                    document.getElementById('actions-block').classList.remove('hidden');
                    document.getElementById('result-card').classList.add('active');
                } else {
                    document.getElementById('m-photo').src = 'uploads/' + (data.photo || 'default.png');
                    document.getElementById('m-name').textContent = 'NON VALIDE';
                    document.getElementById('m-cat').textContent = 'SIGNAL D\'ERREUR';
                    document.getElementById('m-expiry').textContent = data.message;
                    const badge = document.getElementById('stat-badge');
                    badge.className = 'absolute -bottom-2 -right-2 w-7 h-7 rounded-lg border-2 border-white flex items-center justify-center shadow bg-red-600';
                    badge.innerHTML = '×';
                    document.getElementById('actions-block').classList.add('hidden');
                    document.getElementById('result-card').classList.add('active');
                    setTimeout(resetUI, 5000);
                }
            });
        }

        function triggerConfirm() { document.getElementById('modal-confirm').classList.remove('hidden'); }
        function closeModal() { document.getElementById('modal-confirm').classList.add('hidden'); }

        function confirmScan() {
            const p = new URLSearchParams();
            p.append('member_id', activeId);
            p.append('machine_code', '<?php echo ($_SESSION['role'] ?? 'Admin') === 'Securite' ? 'GATE' : 'F12'; ?>');
            p.append('heure_fin_estimee', document.getElementById('m-heure-fin')?.value || '');
            fetch('sign-presence', { method: 'POST', body: p }).then(r => r.json()).then(data => {
                if (data.status === 'success') resetUI(); else alert(data.message);
            });
        }

        function resetUI() {
            busy = false;
            document.getElementById('result-card').classList.remove('active');
            document.getElementById('modal-confirm').classList.add('hidden');
            qr.resume();
        }

        window.onload = start;
    </script>
</body>
</html>
