<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; -webkit-font-smoothing: antialiased; background: #f8fafc; }
        .card { border: 1px solid #e2e8f0; border-radius: 1.5rem; background: white; }
        .status-pill { font-size: 8px; font-weight: 900; padding: 4px 10px; border-radius: 99px; text-transform: uppercase; }
        .status-available { background: #ecfdf5; color: #059669; }
        .status-loaned { background: #fff7ed; color: #d97706; }
        /* Fix cliquability of edit buttons */
        .book-actions { position: absolute; inset: 0; display: flex; items-center; justify-center; background: rgba(0,0,0,0.4); opacity: 0; transition: opacity 0.3s; z-index: 10; cursor: default; }
        .group:hover .book-actions { opacity: 1; }
        .action-btn { pointer-events: auto; position: relative; z-index: 20; }
    </style>
</head>
<?php
    $projectRoot = '/MEDIATEQUE-eckart/';
    $uploadDir = $projectRoot . 'uploads/';
?>
<body class="h-full italic">

    <!-- Premium Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="assets/logo.png" class="h-10 w-auto object-contain">
                <div>
                    <h1 class="text-sm font-black uppercase tracking-widest leading-none">Médiathèque Centre</h1>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1 italic">Gestion Administrative</p>
                </div>
            </div>
            
            <nav class="hidden md:flex items-center space-x-8 text-[9px] font-black uppercase tracking-widest text-gray-400">
                <a href="dashboard" class="hover:text-indigo-600 transition-colors">Vue d'ensemble</a>
                <a href="members-list" class="hover:text-indigo-600 transition-colors">Membres</a>
                <a href="manage-machines" class="hover:text-indigo-600 transition-colors">Postes PC</a>
                <a href="library" class="text-indigo-600">Bibliothèque</a>
                <a href="agents" class="hover:text-indigo-600 transition-colors">Personnel</a>
            </nav>

            <div class="flex items-center space-x-4">
                <a href="scan" target="_blank" class="hidden sm:flex px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest italic shadow-xl shadow-slate-200">Lancer le Scan</a>
                <a href="logout" class="p-2.5 text-gray-400 hover:text-red-600 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 md:px-10 py-8 lg:py-12">
        <div class="flex flex-col lg:flex-row gap-12 items-start">
            
            <!-- Form Card -->
            <div id="library-form-section" class="w-full lg:w-80 card p-8 lg:sticky lg:top-28">
                <h3 id="form-header" class="text-xs font-black uppercase text-gray-400 tracking-widest mb-8 leading-none italic">Nouvel Ouvrage</h3>
                <form id="book-form" action="book-save" method="POST" class="space-y-6">
                    <input type="hidden" name="id" id="book-id">
                    <div>
                        <label class="block text-[8px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-2 italic">Titre</label>
                        <input type="text" name="titre" id="book-titre" required class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-black uppercase italic outline-none focus:ring-1 focus:ring-indigo-600">
                    </div>
                    <div>
                        <label class="block text-[8px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-2 italic">Catégorie</label>
                        <select name="type" id="book-type" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-black uppercase italic outline-none appearance-none">
                            <option value="Scientifique">Scientifique</option>
                            <option value="Littérature">Littérature</option>
                            <option value="Droit">Droit</option>
                            <option value="Technique">Technologique</option>
                        </select>
                    </div>
                    <button type="submit" id="submit-btn" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-black text-[9px] uppercase tracking-widest italic shadow-lg">Enregistrer</button>
                    <button type="button" id="reset-btn" onclick="resetForm()" class="hidden w-full py-2 text-[8px] font-black text-gray-300 uppercase italic">Annuler</button>
                </form>
            </div>

            <!-- List Section -->
            <div class="flex-1 w-full space-y-8">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-black uppercase text-gray-400 tracking-[0.2em] italic">Catalogue Physique</h2>
                    <input type="text" id="admin-search" placeholder="RECHERCHE..." class="bg-white border border-gray-100 rounded-xl px-4 py-2 text-[9px] font-black uppercase tracking-widest outline-none shadow-sm w-48 italic">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach($books as $b): ?>
                    <div class="card group overflow-hidden admin-book-item" data-title="<?php echo strtolower($b['titre']); ?>">
                        <div class="aspect-[4/3] bg-slate-50 relative flex items-center justify-center">
                            <?php if($b['couverture']): ?>
                                 <img src="<?php echo $uploadDir . $b['couverture']; ?>" class="absolute inset-0 w-full h-full object-cover grayscale opacity-80 group-hover:opacity-100 group-hover:grayscale-0 transition-all">
                            <?php else: ?>
                                 <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            <?php endif; ?>
                            
                            <div class="absolute top-3 left-3"><span class="status-pill <?php echo $b['status'] === 'Disponible' ? 'status-available' : 'status-loaned'; ?>"><?php echo $b['status']; ?></span></div>

                            <div class="book-actions group-hover:opacity-100">
                                <button type="button" onclick='editBook(<?php echo json_encode($b); ?>)' class="action-btn px-4 py-2 bg-white text-gray-950 rounded-lg font-black text-[9px] uppercase tracking-widest italic shadow-xl hover:bg-indigo-600 hover:text-white transition-all">Editer</button>
                                <a href="book-delete?id=<?php echo $b['id']; ?>" class="action-btn ml-2 w-10 h-10 bg-red-600 text-white rounded-lg flex items-center justify-center hover:bg-red-700 transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></a>
                            </div>
                        </div>
                        <div class="p-5">
                            <h4 class="text-[12px] font-black text-gray-950 uppercase italic leading-tight truncate mb-1"><?php echo $b['titre']; ?></h4>
                            <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest"><?php echo $b['type']; ?> &bull; BK-<?php echo $b['id']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Smartphone Footer Nav -->
    <nav class="sm:hidden fixed bottom-6 left-6 right-6 bg-slate-900/90 backdrop-blur-2xl border border-white/10 px-6 py-5 flex justify-between items-center z-[100] rounded-[2rem] shadow-2xl shadow-slate-950/50 mb-[env(safe-area-inset-bottom)]">
        <a href="dashboard" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg><span class="text-[7px] font-black uppercase mt-1">Live</span></a>
        <a href="members-list" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg><span class="text-[7px] font-black uppercase mt-1">Membres</span></a>
        <a href="scan" class="flex flex-col items-center -mt-10 group"><div class="w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center shadow-2xl border-4 border-slate-900"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div><span class="text-[7px] font-black uppercase mt-1 text-indigo-500">Scan QR</span></a>
        <a href="library" class="text-indigo-500 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg><span class="text-[7px] font-black uppercase mt-1">Lib</span></a>
        <a href="logout" class="text-rose-500 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg><span class="text-[7px] font-black uppercase mt-1">Exit</span></a>
    </nav>
    <div class="h-32 sm:hidden"></div>

    <script>
        function editBook(b) {
            document.getElementById('form-header').textContent = "Modifier";
            document.getElementById('submit-btn').textContent = "Mettre à jour";
            document.getElementById('reset-btn').classList.remove('hidden');
            document.getElementById('book-id').value = b.id;
            document.getElementById('book-titre').value = b.titre;
            document.getElementById('book-type').value = b.type;
            document.getElementById('library-form-section').scrollIntoView({behavior:'smooth'});
        }
        function resetForm() {
            document.getElementById('form-header').textContent = "Nouvel Ouvrage";
            document.getElementById('submit-btn').textContent = "Enregistrer";
            document.getElementById('reset-btn').classList.add('hidden');
            document.getElementById('book-form').reset();
            document.getElementById('book-id').value = "";
        }
        const s = document.getElementById('admin-search');
        const items = document.querySelectorAll('.admin-book-item');
        s?.addEventListener('input', () => {
             const q = s.value.toLowerCase();
             items.forEach(i => i.style.display = i.dataset.title.includes(q) ? '' : 'none');
        });
    </script>
</body>
</html>
