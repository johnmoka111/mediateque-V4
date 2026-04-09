<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Adhérent | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #0f172a; }
        .premium-card { background: white; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); border-radius: 2.5rem; }
        .mobile-bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; background: white; border-top: 1px solid #f1f5f9; z-index: 1000; padding: 1rem; display: none; }
        @media (max-width: 768px) { .mobile-bottom-nav { display: flex; justify-content: space-around; } .desktop-nav { display: none; } main { padding-bottom: 5rem; } }
    </style>
</head>
<body class="h-full">

    <!-- Desktop Nav -->
    <nav class="hidden lg:block bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="mx-auto max-w-5xl px-8 h-20 flex items-center justify-between">
            <a href="members-list" class="flex items-center space-x-4 group">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <img src="assets/logo.png" class="h-6 w-auto brightness-0 invert" alt="Logo">
                </div>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 group-hover:text-indigo-600 transition-colors">Retour Annuaire</span>
            </a>
            <div class="flex items-center space-x-4">
                 <a href="member-edit?h=<?php echo \App\Core\Security::hashId($member['id']); ?>" class="p-3 bg-slate-50 text-slate-400 rounded-xl hover:text-indigo-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                 </a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl py-8 lg:py-16 px-4 lg:px-8">
        <div class="flex flex-col md:flex-row gap-12 lg:gap-16 items-start">
            
            <!-- Profile Column -->
            <div class="w-full md:w-1/3 flex flex-col items-center">
                <div class="relative group">
                    <img src="uploads/<?php echo $member['photo']; ?>" class="w-full aspect-square rounded-[3.5rem] object-cover border-8 border-white shadow-2xl transition-transform duration-700 group-hover:rotate-1">
                    <div class="absolute -bottom-4 -right-4 w-20 h-20 bg-indigo-600 text-white rounded-3xl flex items-center justify-center shadow-2xl border-4 border-white">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                </div>

                <div class="mt-12 w-full space-y-4">
                    <a href="generate-card?h=<?php echo \App\Core\Security::hashId($member['id']); ?>" target="_blank" class="w-full bg-slate-950 text-white py-6 rounded-3xl font-black text-[11px] uppercase tracking-widest flex items-center justify-center italic hover:bg-indigo-600 transition-all">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4"></path></svg>
                        Émettre Carte Digitale
                    </a>
                    <a href="member-suspend?h=<?php echo \App\Core\Security::hashId($member['id']); ?>" class="w-full <?php echo $member['status'] === 'Suspendu' ? 'bg-emerald-500' : 'bg-rose-500'; ?> text-white py-6 rounded-3xl font-black text-[11px] uppercase tracking-widest flex items-center justify-center italic shadow-xl">
                        <?php echo $member['status'] === 'Suspendu' ? 'Réhabiliter l\'Accès' : 'Suspendre l\'Accès'; ?>
                    </a>
                </div>
            </div>

            <!-- Identity Column -->
            <div class="flex-1 w-full">
                <header class="mb-12">
                     <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.4em] mb-4 italic">Profil Certifié Digitalement</p>
                     <h2 class="text-4xl lg:text-6xl font-black text-slate-950 uppercase italic tracking-tighter leading-tight mb-8">
                        <?php echo $member['nom'] . ' ' . $member['postnom']; ?>
                     </h2>
                     <div class="flex flex-wrap gap-4 uppercase italic">
                         <span class="px-5 py-2 bg-slate-100 text-slate-500 rounded-xl text-[10px] font-black tracking-widest"><?php echo $member['categorie']; ?></span>
                         <span class="px-5 py-2 bg-indigo-50 text-indigo-600 rounded-xl text-[10px] font-black tracking-widest border border-indigo-100">ID: <?php echo $member['universal_id']; ?></span>
                         <span class="px-5 py-2 bg-emerald-50 text-emerald-600 rounded-xl text-[10px] font-black tracking-widest flex items-center">
                            <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-3 animate-pulse"></div>
                            Log: <?php echo $member['status']; ?>
                         </span>
                     </div>
                </header>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                    <div class="premium-card p-8 group">
                         <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-4 italic">Communications</p>
                         <p class="text-lg font-black text-slate-950 leading-none mb-3 italic group-hover:text-indigo-600 transition-colors"><?php echo $member['email']; ?></p>
                         <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] italic"><?php echo $member['telephone']; ?></p>
                    </div>
                    <div class="premium-card p-8 border-l-4 border-indigo-600">
                         <?php 
                            $remaining = ceil((strtotime($member['date_expiration']) - time()) / 86400);
                            $isLim = $remaining <= 5;
                         ?>
                         <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-4 italic">Expiration Numérique</p>
                         <p class="text-3xl font-black text-slate-950 leading-none italic mb-4">
                            <?php echo date('d M Y', strtotime($member['date_expiration'])); ?>
                         </p>
                         <div class="flex items-center space-x-3">
                             <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full <?php echo $isLim ? 'bg-rose-500' : 'bg-indigo-600'; ?>" style="width: <?php echo min(100, ($remaining/30)*100); ?>%"></div>
                             </div>
                             <span class="text-[9px] font-black <?php echo $isLim ? 'text-rose-500' : 'text-slate-400'; ?> uppercase italic"><?php echo $remaining; ?> Jours</span>
                         </div>
                    </div>
                </div>

                <!-- Renewal Control -->
                <section class="bg-indigo-50/30 border border-indigo-100 rounded-[3rem] p-10 lg:p-14">
                    <h4 class="text-xs font-black text-indigo-900 uppercase tracking-widest mb-8 flex items-center">
                         <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                         Renouvellement Accès
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="member-renew?h=<?php echo \App\Core\Security::hashId($member['id']); ?>&m=1" class="bg-white p-6 rounded-3xl flex items-center justify-between group hover:border-indigo-600 border border-transparent transition-all shadow-sm">
                            <div>
                                <p class="text-xs font-black text-slate-950 uppercase italic">+1 Mois</p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase mt-1">Standard</p>
                            </div>
                            <svg class="w-5 h-5 text-indigo-600 translate-x-4 opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                        <a href="member-renew?h=<?php echo \App\Core\Security::hashId($member['id']); ?>&m=3" class="bg-white p-6 rounded-3xl flex items-center justify-between group hover:border-indigo-600 border border-transparent transition-all shadow-sm">
                            <div>
                                <p class="text-xs font-black text-slate-950 uppercase italic">+3 Mois</p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase mt-1">Trimestriel</p>
                            </div>
                            <svg class="w-5 h-5 text-indigo-600 translate-x-4 opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                    </div>
                </section>
            </div>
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

</body>
</html>
