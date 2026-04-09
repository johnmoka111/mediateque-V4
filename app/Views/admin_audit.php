<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal d'Audit | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #0f172a; -webkit-font-smoothing: antialiased; }
        .card { background: white; border: 1px solid #e2e8f0; border-radius: 1.5rem; }
    </style>
</head>
<body class="h-full">

    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="dashboard" class="w-10 h-10 bg-slate-900 text-white rounded-xl flex items-center justify-center hover:bg-indigo-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div>
                    <h1 class="text-sm font-black uppercase tracking-widest leading-none">Journal d'Audit Système</h1>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1 italic">Traçabilité des actions critiques</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                 <span class="px-4 py-2 bg-slate-900 text-white rounded-xl text-[9px] font-black uppercase tracking-widest italic">SuperAdmin</span>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-12">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-4xl font-black text-gray-900 italic uppercase tracking-tighter leading-none">Historique Global</h2>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mt-3 italic">Consultation des logs de sécurité</p>
            </div>
            <div class="text-right">
                <p class="text-3xl font-black text-indigo-600 italic"><?php echo count($logs); ?></p>
                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em]">Actions enregistrées</p>
            </div>
        </div>

        <div class="card overflow-hidden shadow-2xl shadow-slate-200">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950 text-white uppercase text-[9px] font-black tracking-widest italic">
                            <th class="px-8 py-5">Date & Heure</th>
                            <th class="px-8 py-5">Utilisateur</th>
                            <th class="px-8 py-5">Rôle</th>
                            <th class="px-8 py-5">Action</th>
                            <th class="px-8 py-5">Détails</th>
                            <th class="px-8 py-5 text-right">Adresse IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach($logs as $l): ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-8 py-5">
                                <p class="text-[10px] font-black text-slate-900 uppercase italic"><?php echo date('d/m/Y', strtotime($l['created_at'])); ?></p>
                                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest mt-1"><?php echo date('H:i', strtotime($l['created_at'])); ?></p>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-[11px] font-black text-slate-900 uppercase italic"><?php echo htmlspecialchars($l['user_name']); ?></span>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-500 rounded-md text-[8px] font-black uppercase italic"><?php echo $l['user_role']; ?></span>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg text-[9px] font-black uppercase italic font-bold"><?php echo $l['action']; ?></span>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-[10px] font-bold text-gray-500 max-w-xs truncate uppercase italic"><?php echo htmlspecialchars($l['details']); ?></p>
                            </td>
                            <td class="px-8 py-5 text-right font-mono text-[9px] font-bold text-gray-300">
                                <?php echo $l['ip_address']; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if(empty($logs)): ?>
            <div class="p-24 text-center italic border-dashed">
                <p class="text-[10px] font-black text-gray-300 uppercase tracking-[0.3em]">Aucune activité enregistrée</p>
            </div>
            <?php endif; ?>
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
        <a href="admin-audit" class="text-indigo-500 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Audit</span>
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
