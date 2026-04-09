<!DOCTYPE html>
<html lang="fr" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecka Mediatech - Parc Machine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; -webkit-font-smoothing: antialiased; background: #f8fafc; }
        .card { border: 1px solid #e2e8f0; border-radius: 1rem; background: white; }
        /* Safe Area support is now handled via Tailwind env() classes */
    </style>
</head>
<body class="h-full">

    <!-- Premium Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="assets/logo.png" class="h-10 w-auto object-contain">
                <div>
                    <h1 class="text-sm font-black uppercase tracking-widest leading-none">Gestion du Parc</h1>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1">Inventaire matériel</p>
                </div>
            </div>
            <a href="print-machines-qr" target="_blank" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest italic flex items-center shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4"></path></svg>
                Imprimer Tout
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 md:px-10 py-8 lg:py-12">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <!-- Form Block -->
            <div class="w-full lg:w-1/3">
                <div class="card p-8 lg:p-10 sticky top-32 italic">
                    <h2 class="text-2xl font-black text-gray-900 uppercase italic mb-2">Ajouter Unité</h2>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-10">Enregistrement Matériel</p>

                    <form action="machine-save" method="POST" enctype="multipart/form-data" class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest ml-1">ID Poste (ex: F12)</label>
                            <input type="text" name="code" required placeholder="F12" class="w-full bg-gray-50 border-0 rounded-xl px-6 py-4 font-black uppercase text-xl focus:ring-1 focus:ring-indigo-600 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest ml-1">Désignation</label>
                            <input type="text" name="label" required placeholder="HP ProDesk..." class="w-full bg-gray-50 border-0 rounded-xl px-6 py-4 font-bold uppercase focus:ring-1 focus:ring-indigo-600 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest ml-1">Visuel Machine</label>
                            <input type="file" name="photo" class="block w-full text-[9px] text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-gray-100 file:text-gray-600">
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-xl font-bold text-[10px] uppercase tracking-[0.2em] shadow-lg hover:bg-indigo-700 transition-all italic">Activer l'Unité</button>
                    </form>
                </div>
            </div>

            <!-- List Block -->
            <div class="flex-1">
                <div class="flex items-center justify-between mb-10">
                    <h1 class="text-3xl font-black text-gray-900 uppercase italic tracking-tighter">Parc Actif</h1>
                    <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-black uppercase italic tracking-widest"><?php echo count($machines); ?> Unités</span>
                </div>
                
                <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
                    <table class="w-full text-left italic">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Aperçu</th>
                                <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Poste</th>
                                <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 font-bold uppercase">
                            <?php foreach($machines as $m): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="p-6 w-24">
                                        <img src="uploads/<?php echo $m['photo'] ?: 'machine_default.png'; ?>" class="w-14 h-14 rounded-xl object-cover grayscale">
                                    </td>
                                    <td class="p-6">
                                        <p class="text-xl text-gray-900 font-black tracking-tighter"><?php echo $m['code']; ?></p>
                                        <p class="text-[9px] text-gray-400"><?php echo $m['label']; ?></p>
                                    </td>
                                    <td class="p-6">
                                        <?php $isLibre = $m['status'] === 'Libre'; ?>
                                        <span class="px-3 py-1.5 rounded-lg text-[9px] font-black <?php echo $isLibre ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600'; ?>">
                                            <?php echo $m['status']; ?>
                                        </span>
                                    </td>
                                    <td class="p-6 text-right">
                                        <div class="flex space-x-2 justify-end">
                                            <a href="machine-qr-pdf?code=<?php echo urlencode($m['code']); ?>" target="_blank" class="p-2.5 bg-gray-100 text-gray-400 rounded-xl hover:bg-slate-950 hover:text-white transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                            </a>
                                            <a href="machine-delete?code=<?php echo urlencode($m['code']); ?>" class="p-2.5 bg-red-50 text-red-300 rounded-xl hover:bg-red-600 hover:text-white transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Smartphone Footer Nav (Enhanced with Safe Area support) -->
    <nav class="sm:hidden fixed bottom-6 left-6 right-6 bg-slate-900/90 backdrop-blur-2xl border border-white/10 px-6 py-5 flex justify-between items-center z-[100] rounded-[2rem] shadow-2xl shadow-slate-950/50 mb-[env(safe-area-inset-bottom)]">
        <a href="dashboard" class="text-slate-400 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Live</span>
        </a>
        <a href="members-list" class="text-slate-400 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Membres</span>
        </a>
        <a href="scan" class="flex flex-col items-center -mt-10 group">
            <div class="w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center shadow-2xl border-4 border-slate-900 transition-transform group-active:scale-95 shadow-indigo-500/50">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter text-indigo-500">Scan QR</span>
        </a>
        <a href="manage-machines" class="text-indigo-500 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Parc</span>
        </a>
        <a href="logout" class="text-rose-500 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Exit</span>
        </a>
    </nav>

    <!-- Adjustment div to prevent content clipping on mobile -->
    <div class="h-32 sm:hidden"></div>

</body>
</html>
