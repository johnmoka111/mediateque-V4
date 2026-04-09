<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #0f172a; -webkit-font-smoothing: antialiased; }
        .book-card { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .book-card:hover { transform: translateY(-10px) scale(1.02); }
        .shelf-bg { background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%); }
    </style>
</head>
<body class="h-full italic">

    <!-- Mobile-First Header -->
    <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h1 class="text-sm font-black uppercase tracking-tight hidden sm:block">Médiathèque Numérique</h1>
            </div>

            <div class="flex items-center space-x-4">
                <a href="member-profile" class="flex items-center space-x-3 hover:opacity-80 transition-opacity">
                    <div class="text-right hidden md:block">
                        <p class="text-[10px] font-black text-gray-950 uppercase leading-none"><?php echo $_SESSION['member_name']; ?></p>
                        <p class="text-[8px] font-bold text-indigo-500 uppercase tracking-widest mt-1">Édition Profil</p>
                    </div>
                    <?php 
                        $memberModel = new \App\Models\Member();
                        $currentMember = $memberModel->getById($_SESSION['member_id']);
                    ?>
                    <div class="w-10 h-10 rounded-full border-2 border-indigo-100 p-0.5 shadow-lg shadow-indigo-100/50">
                        <img src="uploads/<?php echo $currentMember['photo']; ?>" class="w-full h-full object-cover rounded-full">
                    </div>
                </a>
                <a href="logout" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 sm:px-6 py-10">
        
        <!-- Welcome Hero -->
        <section class="mb-12 relative overflow-hidden rounded-[2.5rem] bg-slate-900 p-8 sm:p-12 text-white">
            <div class="relative z-10 max-w-2xl">
                <h2 class="text-3xl sm:text-5xl font-black italic uppercase tracking-tighter leading-none mb-6">Salut, <?php echo explode(' ', $_SESSION['member_name'])[0]; ?> !</h2>
                <p class="text-xs sm:text-sm font-bold text-slate-400 uppercase tracking-[0.2em] mb-8 leading-relaxed">Bienvenue dans votre espace de savoir. Des milliers de pages vous attendent, sans quitter votre écran.</p>
                <div class="flex flex-wrap gap-4">
                    <div class="px-6 py-3 bg-white/10 backdrop-blur-md rounded-2xl border border-white/5 text-[10px] font-black uppercase tracking-widest">Digital Reader Pro</div>
                    <div class="px-6 py-3 bg-indigo-600 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-indigo-900/40 italic">Catalogue Ouvert</div>
                </div>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 translate-x-20 translate-y-20">
                 <svg class="w-96 h-96" fill="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
        </section>

        <!-- Search & Filter Area -->
        <div class="mb-12 space-y-6">
            <div class="relative">
                <input type="text" id="search-input" placeholder="RECHERCHER UN LIVRE, UN AUTEUR..." class="w-full bg-white border border-gray-200 rounded-3xl px-8 py-6 font-black text-[10px] uppercase tracking-widest focus:ring-2 focus:ring-indigo-600 outline-none shadow-sm shadow-slate-100 transition-all pl-16">
                <svg class="w-6 h-6 absolute left-6 top-1/2 -translate-y-1/2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            
            <div class="flex items-center space-x-3 overflow-x-auto pb-4 scrollbar-hide no-scrollbar">
                <button onclick="filterBooks('all')" class="filter-btn active px-6 py-3 bg-indigo-600 text-white rounded-2xl text-[9px] font-black uppercase tracking-widest transition-all whitespace-nowrap shadow-lg shadow-indigo-100 italic">Tous</button>
                <?php 
                    $types = array_unique(array_column($books, 'type'));
                    foreach($types as $type): 
                ?>
                <button onclick="filterBooks('<?php echo $type; ?>')" class="filter-btn px-6 py-3 bg-white text-gray-400 border border-gray-100 rounded-2xl text-[9px] font-black uppercase tracking-widest transition-all hover:border-indigo-600 hover:text-indigo-600 whitespace-nowrap shadow-sm italic"><?php echo $type; ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Book Shelf -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6 sm:gap-10" id="book-shelf">
            <?php foreach($books as $book): ?>
            <div class="book-card group cursor-pointer" data-type="<?php echo $book['type']; ?>" data-title="<?php echo strtolower($book['titre']); ?>" onclick="showBookDetails(<?php echo htmlspecialchars(json_encode($book)); ?>)">
                <div class="aspect-[3/4] rounded-[2rem] overflow-hidden shadow-xl shadow-slate-200 mb-5 relative bg-white p-1">
                    <img src="uploads/<?php echo $book['couverture']; ?>" alt="<?php echo $book['titre']; ?>" class="w-full h-full object-cover rounded-[1.8rem]">
                    <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-6">
                         <span class="px-5 py-3 bg-white text-slate-900 rounded-xl text-[8px] font-black uppercase tracking-widest transform translate-y-4 group-hover:translate-y-0 transition-transform">Voir Détails</span>
                    </div>
                </div>
                <h3 class="text-[10px] font-black uppercase truncate leading-none mb-2 px-1"><?php echo htmlspecialchars($book['titre']); ?></h3>
                <div class="flex items-center justify-between px-1">
                    <p class="text-[7px] font-black text-indigo-500 uppercase tracking-widest italic"><?php echo $book['type']; ?></p>
                    <?php if($book['file_path']): ?>
                        <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if(empty($books)): ?>
            <div class="py-24 text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.4em] italic leading-tight">Aucun livre disponible<br><span class="text-[8px] mt-2 block opacity-50">La bibliothèque numérique est en cours de déploiement</span></p>
            </div>
        <?php endif; ?>

    </main>

    <!-- Book Details Modal -->
    <div id="details-modal" class="fixed inset-0 z-[110] hidden flex items-center justify-center p-4 sm:p-6 bg-slate-950/40 backdrop-blur-xl">
        <div class="bg-white w-full max-w-2xl rounded-[3rem] overflow-hidden shadow-2xl flex flex-col md:flex-row max-h-[90vh]">
            <div class="md:w-2/5 relative h-64 md:h-auto bg-slate-100">
                <img id="modal-cover" src="" class="w-full h-full object-cover">
                <button onclick="hideBookDetails()" class="absolute top-6 left-6 w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl text-white flex items-center justify-center hover:bg-white/40 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                </button>
            </div>
            <div class="md:w-3/5 p-8 sm:p-12 overflow-y-auto">
                <div class="mb-8">
                    <span id="modal-type" class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[9px] font-black uppercase italic">CATEGORIE</span>
                    <h2 id="modal-title" class="text-2xl sm:text-3xl font-black text-gray-900 uppercase italic mt-4 leading-tight tracking-tighter">Titre du livre</h2>
                </div>
                
                <div class="space-y-4 mb-10">
                    <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest italic">Résumé de l'ouvrage</h4>
                    <p id="modal-description" class="text-xs font-bold text-gray-500 leading-relaxed uppercase italic opacity-80">Pas de description disponible pour cet ouvrage.</p>
                </div>

                <div id="read-btn-container">
                    <!-- Dynamic link here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Smartphone Footer Nav (Enhanced with Safe Area support) -->
    <nav class="sm:hidden fixed bottom-6 left-6 right-6 bg-white/80 backdrop-blur-2xl border border-white/20 px-8 py-5 flex justify-between items-center z-[100] rounded-[2rem] shadow-2xl shadow-indigo-900/20 mb-[env(safe-area-inset-bottom)]">
        <a href="e-library" class="text-indigo-600 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Bio</span>
        </a>
        <button onclick="document.querySelector('input').focus()" class="text-gray-400 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Search</span>
        </button>
        <a href="member-profile" class="flex flex-col items-center group">
            <div class="w-9 h-9 rounded-full overflow-hidden border-2 border-indigo-600 shadow-lg shadow-indigo-100 p-0.5 transition-transform group-active:scale-95">
                <img src="uploads/<?php echo $currentMember['photo']; ?>" class="w-full h-full object-cover rounded-full">
            </div>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Profil</span>
        </a>
    </nav>

    <!-- Adjustment div to prevent content clipping on mobile -->
    <div class="h-32 sm:hidden"></div>

    <script>
        function showBookDetails(book) {
            document.getElementById('modal-title').textContent = book.titre;
            document.getElementById('modal-cover').src = 'uploads/' + book.couverture;
            document.getElementById('modal-type').textContent = book.type;
            document.getElementById('modal-description').textContent = book.description || "Aucun résumé n'a été fourni pour cet ouvrage. Vous pouvez toutefois lancer la lecture s'il dispose d'une version numérique.";
            
            const btnContainer = document.getElementById('read-btn-container');
            if(book.file_path) {
                btnContainer.innerHTML = `<a href="read-book?id=${book.id}" class="block w-full text-center bg-indigo-600 text-white py-6 rounded-3xl font-black text-[10px] uppercase tracking-[0.4em] shadow-2xl shadow-indigo-100 hover:bg-slate-950 transition-all italic">Commencer la Lecture</a>`;
            } else {
                btnContainer.innerHTML = `<button class="w-full bg-slate-100 text-slate-400 py-6 rounded-3xl font-black text-[10px] uppercase tracking-widest cursor-not-allowed italic">Version Papier Uniquement</button>`;
            }

            document.getElementById('details-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function hideBookDetails() {
            document.getElementById('details-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Search & Filter Logic
        const searchInput = document.getElementById('search-input');
        const shelf = document.getElementById('book-shelf');
        const cards = shelf.getElementsByClassName('book-card');

        function filterBooks(type) {
            // Update UI buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-indigo-600', 'text-white');
                btn.classList.add('bg-white', 'text-gray-400', 'border-gray-100');
            });
            
            const activeBtn = event.target;
            activeBtn.classList.add('active', 'bg-indigo-600', 'text-white');
            activeBtn.classList.remove('bg-white', 'text-gray-400', 'border-gray-100');

            for (let card of cards) {
                const cardType = card.dataset.type;
                if (type === 'all' || cardType === type) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            }
        }

        searchInput.addEventListener('input', () => {
            const query = searchInput.value.toLowerCase();
            for (let card of cards) {
                const title = card.dataset.title;
                if (title.includes(query)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>
