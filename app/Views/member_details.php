<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Adhérent | MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Outfit', sans-serif; } </style>
</head>
<body class="h-full font-sans text-gray-900 bg-gray-50/50">
<div class="min-h-full">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-5xl px-8 flex h-16 items-center justify-between">
            <a href="members-list" class="flex items-center text-indigo-600 font-black text-[10px] uppercase tracking-widest hover:translate-x-1 transition-transform group">
                <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Retour Liste
            </a>
            <div class="flex items-center space-x-6">
                <a href="member-edit?h=<?php echo \App\Core\Security::hashId($member['id']); ?>" class="p-2 text-gray-400 hover:text-indigo-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl py-16 px-8 flex flex-col md:flex-row gap-16 items-start">
        <!-- Photo & Badge -->
        <div class="w-full md:w-1/3 flex flex-col items-center">
            <div class="relative group">
                <img src="uploads/<?php echo $member['photo']; ?>" class="w-64 h-64 rounded-[4rem] object-cover border-8 border-white shadow-2xl shadow-indigo-100 ring-1 ring-black/5 rotate-2 group-hover:rotate-0 transition-transform duration-700">
                <div class="absolute -bottom-6 -right-6 w-20 h-20 bg-indigo-600 text-white rounded-3xl flex items-center justify-center shadow-2xl shadow-indigo-200 border-4 border-white">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>
            
            <div class="mt-12 w-full space-y-4">
                <a href="generate-card?h=<?php echo \App\Core\Security::hashId($member['id']); ?>" target="_blank" class="w-full bg-black text-white py-6 rounded-3xl font-black text-[10px] uppercase tracking-[0.3em] shadow-2xl shadow-gray-200 hover:scale-105 active:scale-95 transition-all flex items-center justify-center">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg> Imprimer Carte
                </a>
                
                <a href="member-suspend?h=<?php echo \App\Core\Security::hashId($member['id']); ?>" onclick="const u=this.href; event.preventDefault(); kwetuConfirm('Alterner l\'accès numérique de ce membre ?', () => { window.location.href = u; });" class="w-full <?php echo $member['status'] === 'Suspendu' ? 'bg-emerald-500 shadow-emerald-200' : 'bg-rose-500 shadow-rose-200'; ?> text-white py-6 rounded-3xl font-black text-[10px] uppercase tracking-[0.3em] shadow-2xl hover:scale-105 active:scale-95 transition-all flex items-center justify-center">
                    <?php if($member['status'] === 'Suspendu'): ?>
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Réactiver Accès
                    <?php else: ?>
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg> Suspendre (Fraude)
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="flex-1 w-full">
            <div class="mb-12">
                <p class="text-[10px] font-black text-indigo-400 uppercase tracking-[0.4em] mb-4 italic">Profil Certifié Digitalement</p>
                <h1 class="text-6xl font-black text-gray-900 uppercase tracking-tighter leading-none mb-6"><?php echo $member['nom'] . ' ' . $member['postnom']; ?></h1>
                
                <div class="flex flex-wrap gap-4">
                    <span class="px-6 py-3 bg-amber-50 text-amber-600 rounded-2xl text-xs font-black uppercase tracking-widest border border-amber-100"><?php echo $member['categorie']; ?></span>
                    <span class="px-6 py-3 bg-indigo-50 text-indigo-600 rounded-2xl text-xs font-black uppercase tracking-widest border border-indigo-100">N° <?php echo $member['universal_id'] ?? str_pad($member['id'], 5, '0', STR_PAD_LEFT); ?></span>
                    <span class="px-6 py-3 bg-emerald-50 text-emerald-600 rounded-2xl text-xs font-black uppercase tracking-widest border border-emerald-100 flex items-center">
                        <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse mr-3"></div>
                        Compte <?php echo $member['status']; ?>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="p-8 bg-white/60 backdrop-blur-xl rounded-[2.5rem] border border-gray-100 shadow-sm relative overflow-hidden group">
                    <svg class="absolute -right-4 -bottom-4 w-32 h-32 text-indigo-50 opacity-10 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-2 italic">Contact Pro</p>
                    <p class="text-lg font-black text-gray-900 leading-tight"><?php echo $member['email']; ?></p>
                    <p class="mt-4 text-[9px] font-black text-gray-400 uppercase tracking-widest mb-2 italic">Mobile</p>
                    <p class="text-lg font-black text-gray-900 leading-tight"><?php echo $member['telephone']; ?></p>
                </div>

                <div class="p-8 bg-white/60 backdrop-blur-xl rounded-[2.5rem] border border-gray-100 shadow-sm relative overflow-hidden group">
                    <svg class="absolute -right-4 -bottom-4 w-32 h-32 text-amber-50 opacity-10 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-2 italic">Date Expiration</p>
                    <p class="text-4xl font-black text-gray-900 leading-tight"><?php echo date('d/m/Y', strtotime($member['date_expiration'])); ?></p>
                    <div class="mt-6 flex items-center space-x-2">
                        <div class="flex-1 h-3 bg-gray-100 rounded-full overflow-hidden">
                            <?php 
                                $remaining = ceil((strtotime($member['date_expiration']) - time()) / 86400);
                                $percent = max(0, min(100, ($remaining / 30) * 100)); // Progress based on 30 days
                                $color = $remaining <= 5 ? 'bg-rose-500' : 'bg-emerald-500';
                            ?>
                            <div class="h-full <?php echo $color; ?> transition-all duration-1000" style="width: <?php echo $percent; ?>%"></div>
                        </div>
                        <span class="text-[10px] font-black <?php echo $remaining <= 5 ? 'text-rose-500' : 'text-emerald-500'; ?> uppercase tracking-widest"><?php echo $remaining; ?> JOURS RESTANTS</span>
                    </div>
                </div>
            </div>

            <!-- Renewal Section -->
            <div class="mt-12 bg-indigo-50/50 p-10 rounded-[3rem] border border-indigo-100">
                <div class="flex items-center mb-8">
                    <div class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-indigo-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-black text-indigo-900 uppercase tracking-widest">Renouvellement Accès</h3>
                        <p class="text-[9px] font-bold text-indigo-400 uppercase tracking-widest mt-1">Ajouter des mois de validité à cet adhérent</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="member-renew?h=<?php echo \App\Core\Security::hashId($member['id']); ?>&m=1" class="bg-white p-6 rounded-3xl flex items-center justify-between group hover:scale-[1.02] active:scale-95 transition-all shadow-sm border border-transparent hover:border-indigo-200">
                        <div>
                            <p class="text-xs font-black text-gray-900 uppercase tracking-widest">Abonnement +1 Mois</p>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1">Rechargement Classique</p>
                        </div>
                        <svg class="w-6 h-6 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                    <a href="member-renew?h=<?php echo \App\Core\Security::hashId($member['id']); ?>&m=3" class="bg-white p-6 rounded-3xl flex items-center justify-between group hover:scale-[1.02] active:scale-95 transition-all shadow-sm border border-transparent hover:border-indigo-200">
                        <div>
                            <p class="text-xs font-black text-gray-900 uppercase tracking-widest">Abonnement +3 Mois</p>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1">Rechargement Trimestriel</p>
                        </div>
                        <svg class="w-6 h-6 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>
<script>
    // Helper pour redirection après confirmation
    const originalSuspendUrl = "member-suspend?h=<?php echo \App\Core\Security::hashId($member['id']); ?>";
    function handleSuspend(e, el) {
        e.preventDefault();
        kwetuConfirm("Alterner l'accès numérique de ce membre ?", () => {
            window.location.href = el.href;
        }, "Sécurité");
    }
</script>
</body>
</html>
