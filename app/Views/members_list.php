<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annuaire Membres | MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Outfit', sans-serif; } </style>
</head>
<body class="h-full font-sans text-gray-900 overflow-x-hidden">
    <!-- Navbar (Minimal) -->
    <nav class="bg-white border-b border-gray-100">
        <div class="mx-auto max-w-7xl px-8 flex h-16 items-center justify-between">
            <a href="dashboard" class="flex items-center text-indigo-600 font-black text-[10px] uppercase tracking-widest hover:translate-x-1 transition-transform">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Dashboard
            </a>
            <div class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.2em]">Annuaire Global</div>
        </div>
    </nav>

    <div class="px-8 py-12 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-8">
            <div>
                <h1 class="text-5xl font-black text-gray-900 uppercase tracking-tighter leading-none mb-4">Gestion des Adhérents</h1>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Base de données des identités numériques</p>
            </div>
            <div class="flex items-center space-x-4">
                <button id="btn-bulk-delete" class="hidden bg-rose-50 text-rose-600 px-6 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-rose-600 hover:text-white transition-all shadow-xl shadow-rose-100" onclick="handleBulkDelete()">
                    Supprimer (<span id="selected-count">0</span>)
                </button>
                <a href="enroll" class="bg-black text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-2xl shadow-gray-200 active:scale-95 transition-all">
                    + Nouveau Membre
                </a>
            </div>
        </div>

        <!-- Sticky Selection Indicator -->
        <div id="selection-bar" class="hidden sticky top-20 z-40 mb-10 p-6 bg-indigo-600 rounded-[2rem] shadow-2xl shadow-indigo-200 text-white flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center font-black" id="bar-count">0</div>
                <p class="text-[10px] font-black uppercase tracking-widest leading-none">Membres Sélectionnés<br><span class="opacity-60 text-[8px]">Action groupée disponible</span></p>
            </div>
            <button onclick="handleBulkDelete()" class="bg-white text-indigo-600 px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:scale-105 transition-transform">Supprimer Tout</button>
        </div>

        <!-- Table Container -->
        <form id="bulk-form" action="bulk-delete-members" method="POST">
            <div class="bg-white rounded-[3.5rem] shadow-2xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-10 py-8 w-10 text-center">
                                    <input type="checkbox" id="select-all" class="w-6 h-6 rounded-lg border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer transition-all">
                                </th>
                                <th class="px-6 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Adhérent</th>
                                <th class="px-6 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Catégorie</th>
                                <th class="px-6 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Contact</th>
                                <th class="px-6 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Expiration</th>
                                <th class="px-10 py-8 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach($members as $m): ?>
                                <tr class="hover:bg-indigo-50/20 transition-all group">
                                    <td class="px-10 py-8 text-center">
                                        <input type="checkbox" name="ids[]" value="<?php echo $Security::hashId($m['id']); ?>" class="member-checkbox w-6 h-6 rounded-lg border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer transition-all">
                                    </td>
                                    <td class="px-6 py-8">
                                        <div class="flex items-center space-x-6">
                                            <div class="relative flex-shrink-0">
                                                <img src="uploads/<?php echo $m['photo']; ?>" class="w-16 h-16 rounded-[1.8rem] object-cover shadow-xl border-4 border-white group-hover:border-indigo-100 group-hover:scale-105 transition-all">
                                                <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-white border-2 border-green-500 rounded-full"></div>
                                            </div>
                                            <div>
                                                <p class="text-base font-black text-gray-900 uppercase tracking-tight group-hover:text-indigo-600 transition-colors"><?php echo $m['nom'] . ' ' . $m['postnom']; ?></p>
                                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1">N° <?php echo $m['universal_id'] ?? str_pad($m['id'], 5, '0', STR_PAD_LEFT); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-8">
                                        <span class="px-4 py-2 bg-gray-100 text-gray-600 text-[10px] font-black rounded-xl uppercase tracking-widest"><?php echo $m['categorie']; ?></span>
                                    </td>
                                    <td class="px-6 py-8">
                                        <p class="text-[11px] font-black text-gray-900 group-hover:text-indigo-600 transition-colors"><?php echo $m['email']; ?></p>
                                        <p class="text-[10px] text-gray-400 font-bold mt-1 tracking-widest"><?php echo $m['telephone']; ?></p>
                                    </td>
                                    <td class="px-6 py-8">
                                        <?php 
                                            $remaining = ceil((strtotime($m['date_expiration']) - time()) / 86400); 
                                            $color = $remaining <= 5 ? 'text-rose-500 bg-rose-50' : 'text-emerald-600 bg-emerald-50';
                                        ?>
                                        <span class="px-4 py-2 rounded-xl text-[10px] font-black <?php echo $color; ?> uppercase tracking-widest italic">
                                            <?php echo $remaining > 0 ? "$remaining Jours" : "EXPIRÉ"; ?>
                                        </span>
                                    </td>
                                    <td class="px-10 py-8 text-right">
                                        <div class="flex items-center justify-end space-x-3">
                                            <a href="member-suspend?h=<?php echo $Security::hashId($m['id']); ?>" class="p-3 <?php echo $m['status'] === 'Suspendu' ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-600' : 'bg-rose-50 text-rose-600 hover:bg-rose-600'; ?> rounded-2xl hover:text-white transition-all shadow-sm" title="Activer / Suspendre" onclick="event.preventDefault(); kwetsuConfirmAction(this.href, 'Alterner l\'accès numérique de ce membre ?')">
                                                <?php if($m['status'] === 'Suspendu'): ?>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                                <?php else: ?>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                                <?php endif; ?>
                                            </a>
                                            <a href="member-view?h=<?php echo $Security::hashId($m['id']); ?>" class="p-3 bg-gray-50 text-gray-400 rounded-2xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <a href="member-delete?h=<?php echo $Security::hashId($m['id']); ?>" class="p-3 bg-gray-50 text-gray-300 rounded-2xl hover:bg-rose-600 hover:text-white transition-all shadow-sm" onclick="event.preventDefault(); kwetsuConfirmAction(this.href, 'Confirmer la suppression irréversible ?')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>

    <script>
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.member-checkbox');
        const bulkDeleteBtn = document.getElementById('btn-bulk-delete');
        const selectionBar = document.getElementById('selection-bar');
        const selectedCount = document.getElementById('selected-count');
        const barCount = document.getElementById('bar-count');
        const bulkForm = document.getElementById('bulk-form');

        const updateBulkUI = () => {
            const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
            selectedCount.textContent = checkedCount;
            barCount.textContent = checkedCount;
            
            if (checkedCount > 0) {
                bulkDeleteBtn.classList.remove('hidden');
                selectionBar.classList.remove('hidden');
            } else {
                bulkDeleteBtn.classList.add('hidden');
                selectionBar.classList.add('hidden');
            }
        };

        function kwetsuConfirmAction(url, msg) {
            kwetuConfirm(msg, () => {
                window.location.href = url;
            });
        }

        selectAll.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateBulkUI();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateBulkUI);
        });

        const handleBulkDelete = () => {
            kwetuConfirm(`Action irréversible : Supprimer les \${selectedCount.textContent} enregistrements ?`, () => {
                bulkForm.submit();
            }, 'Attention !');
        };
    </script>
</body>
</html>
