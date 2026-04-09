<!DOCTYPE html>
<html lang="fr" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membres | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; -webkit-font-smoothing: antialiased; background: #f8fafc; }
        .card { border: 1px solid #e2e8f0; border-radius: 1rem; background: white; }
        /* Safe Area support is now handled via Tailwind env() classes */
    </style>
</head>
<body class="h-full italic">

    <!-- Premium Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="assets/logo.png" class="h-10 w-auto object-contain">
                <div>
                    <h1 class="text-sm font-black uppercase tracking-widest leading-none">Répertoire Membres</h1>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1">Base de données adhérents</p>
                </div>
            </div>
            <a href="enroll" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg italic">+ Nouveau membre</a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 md:px-10 py-8">
        
        <!-- Search & Filter Bar -->
        <div class="mb-10 bg-white p-4 rounded-3xl border border-gray-200 shadow-sm flex flex-col md:flex-row items-center gap-4">
            <div class="flex-1 w-full relative">
                <svg class="w-4 h-4 absolute left-5 top-1/2 -translate-y-1/2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" id="searchInput" placeholder="Rechercher par nom ou catégorie..." class="w-full bg-gray-50 border-0 rounded-2xl pl-14 pr-6 py-4 text-xs font-bold placeholder-gray-300 focus:ring-1 focus:ring-indigo-600 outline-none">
            </div>
            <div class="flex space-x-2">
                <button onclick="filterMembers('All')" class="filter-btn px-6 py-4 bg-slate-900 text-white rounded-2xl text-[9px] font-black uppercase tracking-widest">Tous</button>
                <button onclick="filterMembers('Étudiant')" class="filter-btn px-6 py-4 text-gray-500 text-[9px] font-black uppercase tracking-widest hover:text-indigo-600">Étudiants</button>
                <button onclick="filterMembers('Chercheur')" class="filter-btn px-6 py-4 text-gray-500 text-[9px] font-black uppercase tracking-widest hover:text-indigo-600">Chercheurs</button>
                <button id="btn-bulk" class="hidden px-6 py-4 bg-red-600 text-white rounded-2xl text-[9px] font-black uppercase tracking-widest" onclick="handleBulk()">Supprimer Sélection</button>
            </div>
        </div>

        <!-- Selection Bar -->
        <div id="selection-bar" class="hidden sticky top-24 z-40 mb-8 p-6 bg-indigo-600 rounded-3xl shadow-xl text-white flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="w-12 h-12 bg-white text-indigo-600 rounded-xl flex items-center justify-center font-black text-xl italic" id="bar-count">0</div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest">Membres Sélectionnés</p>
                    <p class="text-[8px] font-bold text-indigo-200 uppercase mt-1">Actions groupées disponibles</p>
                </div>
            </div>
            <button onclick="handleBulk()" class="bg-white text-indigo-600 px-8 py-4 rounded-xl font-black text-[10px] uppercase tracking-widest hover:scale-105 transition-transform">Supprimer Tout</button>
        </div>

        <!-- Members Table -->
        <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-2xl">
            <form id="bulk-form" action="bulk-delete-members" method="POST">
                <div class="overflow-x-auto">
                    <table class="w-full text-left" id="membersTable">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="p-6 w-10 text-center">
                                    <input type="checkbox" id="check-all" class="w-5 h-5 rounded border-gray-300 text-indigo-600">
                                </th>
                                <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Identité</th>
                                <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Abonnement</th>
                                <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-[11px] font-bold text-gray-600">
                            <?php foreach($members as $m): ?>
                                <tr class="member-row hover:bg-gray-50 transition-colors" data-cat="<?php echo $m['categorie']; ?>">
                                    <td class="p-6 text-center">
                                        <input type="checkbox" name="ids[]" value="<?php echo $Security::hashId($m['id']); ?>" class="member-check w-5 h-5 rounded border-gray-300 text-indigo-600">
                                    </td>
                                    <td class="p-6">
                                        <div class="flex items-center space-x-5">
                                            <img src="uploads/<?php echo $m['photo']; ?>" class="w-12 h-12 rounded-xl object-cover grayscale">
                                            <div>
                                                <p class="text-gray-950 font-black uppercase search-target"><?php echo $m['nom'] . ' ' . $m['postnom']; ?></p>
                                                <p class="text-[9px] text-gray-400 font-bold uppercase search-target"><?php echo $m['categorie']; ?> <span class="text-slate-200 mx-2">|</span> ID: <?php echo $m['universal_id']; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <p class="uppercase text-gray-900"><?php echo $m['formule_abonnement']; ?></p>
                                    </td>
                                    <td class="p-6">
                                        <?php 
                                            $rem = ceil((strtotime($m['date_expiration']) - time()) / 86400); 
                                            $isE = $rem <= 0;
                                        ?>
                                        <span class="px-3 py-1.5 rounded-lg <?php echo $isE ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-600'; ?> uppercase tracking-tighter">
                                            <?php echo $isE ? 'Expiré' : "$rem Jours"; ?>
                                        </span>
                                    </td>
                                    <td class="p-6 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a href="member-view?h=<?php echo $Security::hashId($m['id']); ?>" class="p-3 bg-gray-100 text-gray-400 rounded-xl hover:bg-slate-950 hover:text-white transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                            <a href="member-delete?h=<?php echo $Security::hashId($m['id']); ?>" class="p-3 bg-red-50 text-red-300 rounded-xl hover:bg-red-600 hover:text-white transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </main>

    <!-- Smartphone Footer Nav (Enhanced with Safe Area support) -->
    <nav class="sm:hidden fixed bottom-6 left-6 right-6 bg-slate-900/90 backdrop-blur-2xl border border-white/10 px-6 py-5 flex justify-between items-center z-[100] rounded-[2rem] shadow-2xl shadow-slate-950/50 mb-[env(safe-area-inset-bottom)]">
        <a href="dashboard" class="text-slate-400 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Live</span>
        </a>
        <a href="members-list" class="text-indigo-500 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Membres</span>
        </a>
        <a href="scan" class="flex flex-col items-center -mt-10 group">
            <div class="w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center shadow-2xl border-4 border-slate-900 transition-transform group-active:scale-95 shadow-indigo-500/50">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter text-indigo-500">Scan QR</span>
        </a>
        <a href="library" class="text-slate-400 flex flex-col items-center group">
             <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
             <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Lib</span>
        </a>
        <a href="logout" class="text-rose-500 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Exit</span>
        </a>
    </nav>

    <!-- Adjustment div to prevent content clipping on mobile -->
    <div class="h-32 sm:hidden"></div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const rows = document.querySelectorAll('.member-row');

        // Search Logic
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.toLowerCase();
            rows.forEach(row => {
                const text = row.querySelector('.search-target').innerText.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });

        // Filter Logic
        function filterMembers(cat) {
            rows.forEach(row => {
                if(cat === 'All') row.style.display = '';
                else row.style.display = row.getAttribute('data-cat') === cat ? '' : 'none';
            });
            // Update active btn style
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('bg-slate-900', 'text-white'));
            event.currentTarget.classList.add('bg-slate-900', 'text-white');
        }

        const checkAll = document.getElementById('check-all');
        const checks = document.querySelectorAll('.member-check');
        const selectionBar = document.getElementById('selection-bar');
        const btnBulk = document.getElementById('btn-bulk');

        checkAll.addEventListener('change', () => {
            checks.forEach(c => c.checked = checkAll.checked);
            toggleUI();
        });
        checks.forEach(c => c.addEventListener('change', toggleUI));

        function toggleUI() {
            const count = Array.from(checks).filter(c => c.checked).length;
            document.getElementById('bar-count').innerText = count;
            if(count > 0) {
                selectionBar.classList.remove('hidden');
                btnBulk.classList.remove('hidden');
            } else {
                selectionBar.classList.add('hidden');
                btnBulk.classList.add('hidden');
            }
        }

        function handleBulk() {
            if(confirm('Confirmer la suppression des membres sélectionnés ?')) {
                document.getElementById('bulk-form').submit();
            }
        }
    </script>
</body>
</html>
