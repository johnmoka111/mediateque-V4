<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50  transition-colors">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports - MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {}
    </script>
</head>
<body class="h-full font-sans">
<div class="min-h-full">
    <!-- Navbar (Simplified) -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="assets/logo.png" class="h-10 w-auto object-contain">
                <div>
                    <h1 class="text-sm font-black uppercase tracking-widest leading-none">Historique d'Usage</h1>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1 italic">Archives d'activité</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="dashboard" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest italic shadow-xl">Retour</a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl py-10 sm:px-6 lg:px-8">
        <div class="px-4 sm:px-0 mb-10 flex justify-between items-end">
            <div>
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Historique</h1>
                <p class="mt-2 text-sm text-gray-500 font-bold uppercase tracking-widest text-indigo-500">Flux d'utilisation des machines</p>
            </div>
            
            <div class="bg-white p-4 shadow-xl rounded-2xl border border-gray-100">
                <form class="flex items-end gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Date</label>
                        <input type="date" name="date" value="<?php echo $date_filter; ?>" class="block w-full border-0 bg-gray-50 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Machine</label>
                        <input type="text" name="machine" value="<?php echo $machine_filter; ?>" placeholder="M01" class="block w-full border-0 bg-gray-50 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 text-center font-bold">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white p-2 rounded-xl hover:bg-indigo-700 transition shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    <a href="reports" class="p-2 text-gray-400 hover:text-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </a>
                </form>
            </div>
        </div>

        <div class="bg-white shadow-2xl rounded-[2.5rem] overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Utilisateur</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Poste</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Entrée → Sortie</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Départ Estimé</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Alerte</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Durée</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if(empty($sessions)): ?>
                        <tr><td colspan="4" class="px-8 py-10 text-center text-gray-400 italic">Aucune donnée pour cette sélection.</td></tr>
                        <?php endif; ?>
                        <?php foreach($sessions as $s): ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-black">
                                        <?php echo substr($s['nom'], 0, 1) . substr($s['postnom'], 0, 1); ?>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-black text-gray-900"><?php echo $s['nom'] . ' ' . $s['postnom']; ?></div>
                                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter"><?php echo $s['categorie']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-center">
                                <span class="bg-black text-white px-3 py-1 rounded-lg text-sm font-black uppercase tracking-widest"><?php echo $s['machine_number']; ?></span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center space-x-2 text-xs font-bold font-mono">
                                    <span class="text-gray-900"><?php echo date('H:i', strtotime($s['heure_debut'])); ?></span>
                                    <span class="text-gray-300">→</span>
                                    <span class="<?php echo $s['heure_fin'] ? 'text-gray-900' : 'text-emerald-500 animate-pulse'; ?>">
                                        <?php echo $s['heure_fin'] ? date('H:i', strtotime($s['heure_fin'])) : 'ACTIVE'; ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-center">
                                <?php if(!empty($s['heure_fin_estimee'])): ?>
                                    <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-lg text-xs font-black inline-flex items-center space-x-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span><?php echo substr($s['heure_fin_estimee'],0,5); ?></span>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-300 text-xs">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-center">
                                <?php
                                    $sent = $s['alerte_envoyee'] ?? 0;
                                    if ($sent): ?>
                                    <span class="px-2 py-1 bg-rose-50 text-rose-600 rounded-lg text-[9px] font-black uppercase inline-flex items-center space-x-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        <span>Alerté</span>
                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-1 bg-gray-50 text-gray-400 rounded-lg text-[9px] font-black uppercase">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <?php
                                    if($s['heure_fin']) {
                                        $duration = round((strtotime($s['heure_fin']) - strtotime($s['heure_debut'])) / 60);
                                        echo "<span class='text-xs font-bold text-gray-500'>$duration min</span>";
                                    } else {
                                        echo "<span class='inline-block w-2 h-2 rounded-full bg-emerald-500 animate-ping'></span>";
                                    }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<script>
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
</script>
</body>
</html>
