<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
        html { scroll-behavior: smooth; }
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #0f172a; -webkit-font-smoothing: antialiased; }
        .card { background: white; border: 1px solid #e2e8f0; border-radius: 1.5rem; }
        /* Safe Area support is now handled via Tailwind env() classes */
    </style>
</head>
<body class="h-full">

    <!-- Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="assets/logo.png" class="h-10 w-auto object-contain">
                <div>
                    <h1 class="text-sm font-black uppercase tracking-widest leading-none">Bibliothèque</h1>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1 italic">Gestion du catalogue</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                 <a href="books-list" class="px-5 py-2.5 bg-slate-100 text-slate-500 border border-slate-200 rounded-xl text-[10px] font-black uppercase tracking-widest italic">Liste des livres</a>
                 <a href="print-books-qr" target="_blank" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg italic">Imprimer QR Codes</a>
                 <div class="hidden sm:block text-[10px] font-black uppercase text-gray-300 tracking-[0.3em]">Documentation</div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-10">
        <div class="flex flex-col lg:flex-row gap-12">
                       <!-- Add/Edit Book Sidebar -->
            <div class="w-full lg:w-1/3">
                <div class="card p-8 lg:p-10 sticky top-32">
                    <h2 id="form-title" class="text-2xl font-black text-gray-900 uppercase italic mb-2">Nouvel Ouvrage</h2>
                    <p id="form-subtitle" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-10">Entrée en stock</p>
 
                    <form id="book-form" action="book-save" method="POST" enctype="multipart/form-data" class="space-y-6">
                        <input type="hidden" name="id" id="book-id">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-3 ml-2">Titre du livre</label>
                            <input type="text" name="titre" id="book-titre" required placeholder="Titre..." class="w-full bg-gray-50 border-0 rounded-xl px-6 py-4 font-bold uppercase text-sm focus:ring-1 focus:ring-indigo-600 outline-none">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-3 ml-2">Edition</label>
                                <input type="text" name="numero_edition" id="book-edition" placeholder="Code" class="w-full bg-gray-50 border-0 rounded-xl px-5 py-3 font-bold text-xs uppercase focus:ring-1 focus:ring-indigo-600 outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-3 ml-2">Genre</label>
                                <select name="type" id="book-type" class="w-full bg-gray-50 border-0 rounded-xl px-5 py-3 font-bold text-xs uppercase focus:ring-1 focus:ring-indigo-600 outline-none">
                                    <option value="Roman">Roman</option>
                                    <option value="Scientifique">Scientifique</option>
                                    <option value="Informatique">Informatique</option>
                                    <option value="Art & Culture">Art & Culture</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-3 ml-2">Description (Résumé)</label>
                            <textarea name="description" id="book-description" rows="5" placeholder="Résumé de l'ouvrage (max 1000 mots)..." class="w-full bg-gray-50 border-0 rounded-xl px-6 py-4 font-bold text-xs focus:ring-1 focus:ring-indigo-600 outline-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-3 ml-2">Image Couverture</label>
                            <input type="file" name="couverture" accept="image/*" class="block w-full text-[9px] text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 italic transition-all">
                        </div>
                        <div class="p-5 border-2 border-dashed border-indigo-100 rounded-2xl bg-indigo-50/30">
                            <label class="block text-[10px] font-black text-indigo-600 uppercase mb-3 ml-2">Digital (PDF) - Optionnel</label>
                            <input type="file" name="book_file" accept=".pdf" class="block w-full text-[9px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[10px] file:font-black file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 italic transition-all">
                        </div>
                        <button type="submit" id="submit-btn" class="w-full bg-slate-950 text-white py-6 rounded-xl font-bold text-[10px] uppercase tracking-widest shadow-lg hover:bg-slate-900 transition-all italic">Enregistrer le livre</button>
                        <button type="button" id="reset-btn" onclick="resetForm()" class="hidden w-full text-[9px] font-black text-gray-400 uppercase tracking-widest pt-4">Annuler la modification</button>
                    </form>
                </div>
            </div>

            <!-- Books Grid -->
            <div class="flex-1" id="catalogue">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-3xl font-black text-gray-900 uppercase italic tracking-tighter">Catalogue Hub</h2>
                    <span class="px-4 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg text-[9px] font-black uppercase tracking-widest italic"><?php echo count($books); ?> Livres</span>
                </div>

                <!-- Advanced Filters -->
                <div class="bg-white border border-gray-100 rounded-3xl p-6 mb-10 shadow-sm flex flex-col md:flex-row gap-4">
                    <div class="flex-1 relative">
                        <input type="text" id="admin-search" placeholder="RECHERCHER UN TITRE..." class="w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 font-bold text-[10px] uppercase tracking-widest focus:ring-1 focus:ring-indigo-600 outline-none pl-12">
                        <svg class="w-4 h-4 absolute left-5 top-1/2 -translate-y-1/2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <div class="flex gap-4">
                        <select id="filter-genre" class="bg-slate-50 border-0 rounded-2xl px-6 py-4 font-bold text-[10px] uppercase tracking-widest text-indigo-600 focus:ring-1 focus:ring-indigo-600 outline-none">
                            <option value="all">Tous les genres</option>
                            <option value="Roman">Roman</option>
                            <option value="Scientifique">Scientifique</option>
                            <option value="Informatique">Informatique</option>
                            <option value="Art & Culture">Art & Culture</option>
                        </select>
                        <select id="filter-status" class="bg-slate-50 border-0 rounded-2xl px-6 py-4 font-bold text-[10px] uppercase tracking-widest text-emerald-600 focus:ring-1 focus:ring-indigo-600 outline-none">
                            <option value="all">Tous les statuts</option>
                            <option value="Disponible">Disponible</option>
                            <option value="Emprunté">Emprunté</option>
                        </select>
                    </div>
                </div>
                
                <div id="admin-book-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 gap-6">
                    <?php foreach($books as $b): ?>
                    <div class="card p-5 group transition-all hover:border-indigo-600 relative admin-book-item" 
                         data-genre="<?php echo $b['type']; ?>" 
                         data-status="<?php echo $b['status']; ?>" 
                         data-title="<?php echo strtolower($b['titre']); ?>">
                        <!-- Actions PopHover -->
                        <div class="absolute inset-0 bg-white/95 backdrop-blur-sm opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center p-6 z-20 rounded-2xl">
                             <p class="text-[9px] font-black text-indigo-600 uppercase mb-4 italic tracking-widest">Gestion Ouvrage</p>
                             
                             <div class="space-y-3 w-full">
                                <button onclick="editBook(<?php echo htmlspecialchars(json_encode($b)); ?>)" class="w-full py-3 bg-slate-900 text-white rounded-xl text-[9px] font-black uppercase tracking-widest italic">Modifier</button>
                                <a href="book-delete?id=<?php echo $b['id']; ?>" onclick="return confirm('Supprimer définitivement cet ouvrage ?')" class="block w-full py-3 text-center bg-rose-50 text-rose-500 rounded-xl text-[9px] font-black uppercase tracking-widest italic border border-rose-100">Supprimer</a>
                             </div>

                             <div class="mt-6 pt-6 border-t border-gray-100 w-full text-center">
                                <p class="text-[10px] font-black text-gray-400">#<?php echo str_pad($b['id'], 4, '0', STR_PAD_LEFT); ?></p>
                                <p class="text-[8px] font-bold text-gray-300 uppercase tracking-widest mt-1"><?php echo $b['status']; ?></p>
                             </div>
                        </div>

                        <div class="relative aspect-[3/4] mb-5 overflow-hidden rounded-xl bg-gray-50 border border-gray-100">
                             <img src="uploads/<?php echo $b['couverture']; ?>" alt="" class="w-full h-full object-cover">
                             <?php if($b['file_path']): ?>
                             <div class="absolute top-2 right-2">
                                 <span class="px-2 py-1 bg-indigo-600 text-white rounded shadow-sm text-[8px] font-black uppercase italic">DIGITAL</span>
                             </div>
                             <?php endif; ?>
                             <div class="absolute bottom-2 left-2">
                                <span class="px-2 py-1 bg-white/90 backdrop-blur-sm text-[7px] font-black uppercase italic rounded-md <?php echo ($b['status'] == 'Disponible') ? 'text-emerald-600' : 'text-rose-500'; ?>"><?php echo $b['status']; ?></span>
                             </div>
                        </div>
                        <h3 class="text-[11px] font-black text-gray-950 uppercase italic tracking-tighter leading-tight mb-2 truncate"><?php echo htmlspecialchars($b['titre']); ?></h3>
                        <div class="flex items-center justify-between">
                            <span class="text-[8px] font-bold text-gray-400 uppercase tracking-widest"><?php echo htmlspecialchars($b['type']); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Advanced Filtering Logic
        const adminSearch = document.getElementById('admin-search');
        const filterGenre = document.getElementById('filter-genre');
        const filterStatus = document.getElementById('filter-status');
        const bookItems = document.querySelectorAll('.admin-book-item');

        function applyFilters() {
            const query = adminSearch.value.toLowerCase();
            const genre = filterGenre.value;
            const status = filterStatus.value;

            bookItems.forEach(item => {
                const itemTitle = item.dataset.title;
                const itemGenre = item.dataset.genre;
                const itemStatus = item.dataset.status;

                const matchesSearch = itemTitle.includes(query);
                const matchesGenre = (genre === 'all' || itemGenre === genre);
                const matchesStatus = (status === 'all' || itemStatus === status);

                if (matchesSearch && matchesGenre && matchesStatus) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        adminSearch.addEventListener('input', applyFilters);
        filterGenre.addEventListener('change', applyFilters);
        filterStatus.addEventListener('change', applyFilters);

        function editBook(book) {
            document.getElementById('form-title').textContent = "Modifier l'ouvrage";
            document.getElementById('form-subtitle').textContent = "Mise à jour des données";
            document.getElementById('submit-btn').textContent = "Mettre à jour le livre";
            document.getElementById('reset-btn').classList.remove('hidden');
            
            document.getElementById('book-id').value = book.id;
            document.getElementById('book-titre').value = book.titre;
            document.getElementById('book-edition').value = book.numero_edition;
            document.getElementById('book-type').value = book.type;
            document.getElementById('book-description').value = book.description;

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetForm() {
            document.getElementById('form-title').textContent = "Nouvel Ouvrage";
            document.getElementById('form-subtitle').textContent = "Entrée en stock";
            document.getElementById('submit-btn').textContent = "Enregistrer le livre";
            document.getElementById('reset-btn').classList.add('hidden');
            
            document.getElementById('book-id').value = "";
            document.getElementById('book-form').reset();
        }
    </script>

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
        <a href="library" class="text-indigo-500 flex flex-col items-center group">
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
