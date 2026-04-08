<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parc Informatique | MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .table-container { border-radius: 4rem; overflow: hidden; box-shadow: 0 50px 100px -20px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="h-full font-sans text-gray-900 bg-gray-50/50">

<div class="min-h-full">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-xl border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-8 flex h-20 items-center justify-between">
            <a href="dashboard" class="flex items-center text-indigo-600 font-black text-[10px] uppercase tracking-widest hover:translate-x-1 transition-transform group">
                <div class="p-2 bg-indigo-50 rounded-xl mr-3 group-hover:-translate-x-1 transition-transform">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </div>
                Tableau de Bord
            </a>
            <div class="text-[9px] font-black text-gray-400 uppercase tracking-[0.3em] leading-none">Gestion du Parc Informatique</div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-8 py-16">
        <div class="flex flex-col lg:flex-row gap-16">
            <!-- Sidebar: Add Machine Form -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-[3.5rem] shadow-2xl shadow-gray-200/50 border border-gray-50 p-12 sticky top-32 overflow-hidden relative">
                    <!-- Decorative Element -->
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-indigo-50 rounded-full opacity-50"></div>
                    
                    <h2 class="text-3xl font-black text-gray-900 uppercase tracking-tighter mb-2 leading-none">Nouveau Poste</h2>
                    <p class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest mb-10">Enregistrer une machine dans l'inventaire</p>

                    <form action="machine-save" method="POST" enctype="multipart/form-data" class="space-y-8">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-4">Code d'Identification</label>
                            <input type="text" name="code" required placeholder="EX: M021" class="w-full bg-gray-50 border-2 border-transparent rounded-[2rem] px-8 py-5 focus:bg-white focus:border-indigo-600 outline-none transition-all font-black uppercase text-gray-900 placeholder-gray-200">
                        </div>
                        
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-4">Nom de la Machine</label>
                            <input type="text" name="label" required placeholder="EX: POSTE HP I7" class="w-full bg-gray-50 border-2 border-transparent rounded-[2rem] px-8 py-5 focus:bg-white focus:border-indigo-600 outline-none transition-all font-bold text-gray-900 placeholder-gray-200 uppercase">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-4">Photo du Matériel</label>
                            <div class="relative group">
                                <input type="file" name="photo" class="block w-full text-[10px] text-gray-400 file:mr-4 file:py-3 file:px-6 file:rounded-2xl file:border-0 file:text-[10px] file:font-black file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition-all cursor-pointer">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-black text-white py-6 rounded-[2.5rem] font-black text-[11px] uppercase tracking-[0.4em] shadow-2xl shadow-gray-200 hover:scale-105 active:scale-95 transition-all">Enregistrer l'Unité</button>
                    </form>
                </div>
            </div>

            <!-- Content: Machine Table -->
            <div class="flex-1 min-w-0">
                <!-- Stats Row -->
                <div class="flex flex-wrap items-center justify-between mb-12 gap-8">
                    <div>
                        <h1 class="text-5xl font-black text-gray-900 uppercase tracking-tighter leading-none mb-4">Parc Actif</h1>
                        <div class="flex items-center space-x-6">
                            <?php 
                                $total = count($machines);
                                $libres = count(array_filter($machines, fn($m) => $m['status'] == 'Libre'));
                            ?>
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-indigo-600 rounded-full"></div>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest"><?php echo $total; ?> TOTAL</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest italic"><?php echo $libres; ?> LIBRES</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white table-container border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50">
                                    <th class="px-8 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Visuel</th>
                                    <th class="px-8 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Identifiant</th>
                                    <th class="px-8 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Désignation</th>
                                    <th class="px-8 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">État Actuel</th>
                                    <th class="px-8 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php if(empty($machines)): ?>
                                    <tr>
                                        <td colspan="5" class="px-8 py-20 text-center">
                                            <p class="text-[11px] font-black text-gray-300 uppercase tracking-[0.4em]">Aucun matériel répertorié</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($machines as $m): ?>
                                        <?php $isLibre = ($m['status'] == 'Libre'); ?>
                                        <tr class="group hover:bg-gray-50/80 transition-all duration-300">
                                            <td class="px-8 py-8">
                                                <img src="uploads/<?php echo $m['photo'] ?: 'machine_default.png'; ?>" 
                                                     onerror="this.src='https://images.unsplash.com/photo-1547082299-de196ea013d6?q=80&w=200&auto=format&fit=crop';"
                                                     class="w-16 h-16 rounded-2xl object-cover shadow-xl grayscale group-hover:grayscale-0 transition-all">
                                            </td>
                                            <td class="px-8 py-8">
                                                <span class="text-xl font-black text-gray-900 tracking-tighter uppercase"><?php echo $m['code']; ?></span>
                                            </td>
                                            <td class="px-8 py-8">
                                                <p class="text-[11px] font-black text-gray-900 uppercase tracking-tight leading-tight"><?php echo $m['label']; ?></p>
                                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1 italic">Hardware Actif</p>
                                            </td>
                                            <td class="px-8 py-8">
                                                <div class="inline-flex items-center px-4 py-2 rounded-xl <?php echo $isLibre ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600'; ?> text-[9px] font-black uppercase tracking-widest">
                                                    <div class="w-1.5 h-1.5 rounded-full mr-2 <?php echo $isLibre ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'; ?>"></div>
                                                    <?php echo $m['status']; ?>
                                                </div>
                                            </td>
                                            <td class="px-8 py-8 text-right">
                                                <div class="flex items-center justify-end space-x-3">
                                                    <a href="machine-edit?code=<?php echo urlencode($m['code']); ?>" class="p-3 bg-gray-50 text-gray-400 rounded-2xl hover:bg-black hover:text-white transition-all shadow-sm">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                    </a>
                                                    <a href="machine-delete?code=<?php echo urlencode($m['code']); ?>" onclick="event.preventDefault(); const u=this.href; kwetuConfirm('Retirer definitivement cette machine ?', () => { window.location.href=u; }, 'Suppression');" class="p-3 bg-gray-50 text-rose-400 rounded-2xl hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>
