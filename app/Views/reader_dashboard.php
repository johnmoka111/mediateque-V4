<?php
    $bookModel = new \App\Models\Book();
    $memberModel = new \App\Models\Member();
    
    // Lazy Migration
    try {
        $bookModel->db->exec("CREATE TABLE IF NOT EXISTS member_reading_progress (id INT AUTO_INCREMENT PRIMARY KEY, member_id INT, book_id INT, last_page INT, total_pages INT, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, UNIQUE KEY member_book (member_id, book_id))");
    } catch(\Exception $e) {}

    $books = $bookModel->getAll();
    $myFavorites = $bookModel->getPersonalFavorites($_SESSION['member_id']);
    $currentMember = $memberModel->getById($_SESSION['member_id']);
    
    $types = array_unique(array_column($books, 'type'));
?>
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque ECKA | Apple Books Style</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Outfit:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <style> 
        /* 💻 DESKTOP: APPLE BOOKS MINIMALIST STYLE */
        @media (min-width: 768px) {
            body { font-family: 'Inter', sans-serif; background-color: #F9FAFB; color: #111827; }
            .desktop-card { cursor: pointer; transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
            .desktop-card:hover { transform: translateY(-8px); }
            .desktop-aspect { aspect-ratio: 2/3; border-radius: 12px; overflow: hidden; position: relative; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
            .desktop-card:hover .desktop-aspect { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15); }
            .tab-btn { padding: 8px 24px; border-radius: 9999px; transition: all 0.3s; font-size: 14px; font-weight: 600; color: #6b7280; }
            .tab-btn:hover { background: #f3f4f6; color: #111827; }
            .tab-btn.active { background: #000000; color: #ffffff; }
        }

        /* Modal Premium Overrides */
        .premium-description { font-family: 'Playfair Display', serif; line-height: 1.8; color: #4b5563; }

        /* 📱 MOBILE: HIGH-END NATIVE APP STYLE (Dribbble/iOS) */
        @media (max-width: 767px) {
            body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #0f172a; }
            .mobile-hero-card { border-radius: 2.5rem; background: linear-gradient(165deg, #020617 0%, #1e293b 100%); position: relative; overflow: hidden; }
            .mobile-book-card { border-radius: 1.8rem; overflow: hidden; aspect-ratio: 2/3; box-shadow: 0 20px 40px -10px rgba(0,0,0,0.12); border: 4px solid #ffffff; }
            .pill-mobile { padding: 12px 28px; border-radius: 1.5rem; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); background: #ffffff; color: #94a3b8; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
            .pill-mobile.active { background: #000000; color: #ffffff; box-shadow: 0 15px 30px -5px rgba(0,0,0,0.2); transform: scale(1.05); }
            .bottom-nav { background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(30px); border-radius: 3rem; border: 1px solid rgba(255,255,255,0.05); }
            
            /* Bottom Sheet Animation */
            #details-modal.mobile-sheet { align-items: flex-end; padding: 0; }
            #details-modal.mobile-sheet .modal-body { border-radius: 3.5rem 3.5rem 0 0; animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1); height: 85vh; width: 100%; max-width: 100%; }
            @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .progress-micro { height: 2px; background: #3b82f6; position: absolute; bottom: 0; left: 0; }
    </style>
</head>
<body class="h-full italic">

    <!-- DESKTOP HEADER (Apple Books Glassmorphism) -->
    <header class="hidden md:block fixed top-0 left-0 right-0 h-24 z-[9999] px-10 bg-white shadow-sm border-b border-slate-100">
        <div class="max-w-[1440px] mx-auto h-full flex items-center justify-between">
            <div class="flex items-center space-x-6">
                 <div class="h-16 overflow-hidden">
                      <img src="assets/logo.png" class="h-full w-auto object-contain brightness-0 grayscale transition-all hover:grayscale-0 hover:brightness-100 duration-500" alt="ECKA Logo">
                 </div>
                 <div class="w-[1px] h-8 bg-slate-200"></div>
            </div>

            <div class="flex-1 max-w-xl mx-20 relative">
                <input type="text" id="desktop-search" placeholder="Rechercher un ouvrage..." class="w-full bg-[#f3f4f6] rounded-full py-4 pl-14 pr-6 text-sm outline-none focus:bg-white focus:ring-4 focus:ring-slate-100 transition-all font-medium">
                <svg class="absolute left-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <!-- Profile with Dropdown -->
            <div class="relative flex items-center space-x-6 border-l border-slate-100 pl-8 ml-6">
                 <a href="my-favorites" class="text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-black transition-all">Ma Liste</a>
                 
                 <div class="relative group">
                     <button id="profile-trigger" class="flex items-center space-x-4 focus:outline-none">
                          <img src="uploads/<?php echo $currentMember['photo']; ?>" class="w-11 h-11 rounded-full border-2 border-white shadow-md hover:shadow-xl transition-all object-cover">
                          <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                     </button>
                                    <!-- Premium Dropdown Menu -->
                     <div id="profile-dropdown" class="absolute right-0 top-16 w-64 bg-white rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.2)] border border-slate-100 p-4 opacity-0 scale-95 pointer-events-none transition-all duration-300 z-[10000]">
                          <div class="px-6 py-4 border-b border-slate-50 mb-2">
                               <p class="text-[9px] font-black text-blue-600 uppercase tracking-widest mb-1">Session Active</p>
                               <p class="text-[14px] font-bold text-slate-900 truncate"><?php echo $_SESSION['member_name']; ?></p>
                          </div>
                          <a href="member-profile" class="flex items-center space-x-4 px-6 py-4 rounded-3xl hover:bg-slate-50 transition-all font-bold text-slate-900 text-xs uppercase italic">
                               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                               <span>Modifier Profil</span>
                          </a>
                          <div class="h-[1px] bg-slate-50 my-2"></div>
                          <a href="logout" class="flex items-center space-x-4 px-6 py-4 rounded-3xl hover:bg-rose-50 text-rose-500 transition-all font-bold text-xs uppercase italic">
                               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                               <span>Déconnexion</span>
                          </a>
                     </div>
 </div>
                 </div>
            </div>
        </div>
    </header>

    <!-- MOBILE DASHBOARD (Pure Native App Experience) -->
    <div class="md:hidden min-h-screen pb-32">
        <header class="p-8 pb-4 flex justify-between items-center">
            <div>
                 <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em] mb-1 italic">Bonjour 👋</p>
                 <h2 class="text-3xl font-black text-slate-950 tracking-tighter italic leading-none"><?php echo explode(' ', $_SESSION['member_name'])[0]; ?> !</h2>
            </div>
            <img src="uploads/<?php echo $currentMember['photo']; ?>" class="w-12 h-12 rounded-[1.3rem] shadow-2xl object-cover border-2 border-white">
        </header>

        <!-- Dynamic Hero (Last Fav / Slide Style) -->
        <?php if(!empty($myFavorites)): $latest = $myFavorites[0]; ?>
        <section class="px-6 mb-12">
            <div class="mobile-hero-card p-8 shadow-2xl shadow-slate-900/10 min-h-[300px] flex flex-col justify-between" onclick="showBookDetails(<?php echo htmlspecialchars(json_encode($latest)); ?>)">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex-1 pr-4">
                        <span class="inline-block px-3 py-1 bg-white/10 rounded-full text-[8px] font-black text-white/60 uppercase tracking-widest mb-4 italic">Reprendre la lecture</span>
                        <h3 class="text-white text-3xl font-black italic leading-[1.1] mb-4"><?php echo htmlspecialchars($latest['titre']); ?></h3>
                        <p class="text-white/50 text-[11px] font-medium leading-relaxed italic line-clamp-3 mb-4">
                            <?php echo htmlspecialchars($latest['description'] ?? 'Poursuivez votre exploration de cette œuvre exceptionnelle dans votre espace personnel.'); ?>
                        </p>
                    </div>
                    <div class="w-24 h-32 rounded-2xl overflow-hidden shadow-2xl rotate-6 flex-shrink-0 border-2 border-white/10">
                        <img src="uploads/<?php echo $latest['couverture']; ?>" class="w-full h-full object-cover">
                    </div>
                </div>
                
                <div class="bg-white/5 p-5 rounded-3xl flex items-center justify-between border border-white/5">
                     <div class="flex-1 mr-8">
                         <?php $progress = $bookModel->getReadingProgress($_SESSION['member_id'], $latest['id']); ?>
                         <div class="flex justify-between text-[8px] text-white/40 font-black uppercase mb-3 italic tracking-widest">
                             <span>Progression</span>
                             <span><?php echo $progress; ?>%</span>
                         </div>
                         <div class="h-1 bg-white/10 rounded-full overflow-hidden">
                             <div class="h-full bg-blue-500 rounded-full" style="width: <?php echo $progress; ?>%"></div>
                         </div>
                     </div>
                     <button class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-slate-950 shadow-2xl active:scale-90 transition-transform flex-shrink-0">
                          <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
                     </button>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Search Mobile -->
        <div class="px-6 mb-10">
            <div class="relative">
                <input type="text" id="mobile-search" placeholder="Rechercher..." class="w-full bg-slate-50 border-none rounded-[1.5rem] py-5 px-12 text-sm font-bold text-slate-900 italic focus:bg-slate-100 outline-none">
                <svg class="absolute left-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>

        <!-- Dynamic Mobile Tabs -->
        <div class="flex space-x-3 overflow-x-auto no-scrollbar px-6 mb-8">
            <button onclick="filterBooks('all')" class="pill-mobile active">Tout</button>
            <?php foreach($types as $type): ?>
            <button onclick="filterBooks('<?php echo $type; ?>')" class="pill-mobile"><?php echo $type; ?></button>
            <?php endforeach; ?>
        </div>

        <!-- Mobile Shelf -->
        <div class="grid grid-cols-2 gap-8 px-6" id="book-shelf-mobile">
            <?php foreach($books as $book): ?>
            <div class="mobile-card-item group" data-type="<?php echo $book['type']; ?>" data-title="<?php echo strtolower($book['titre']); ?>" onclick="showBookDetails(<?php echo htmlspecialchars(json_encode($book)); ?>)">
                <div class="mobile-book-card mb-4 relative">
                    <img src="uploads/<?php echo $book['couverture']; ?>" class="w-full h-full object-cover">
                    <?php $prog = $bookModel->getReadingProgress($_SESSION['member_id'], $book['id']); ?>
                    <div class="progress-micro w-full" style="width: <?php echo $prog; ?>%"></div>
                </div>
                <h4 class="text-[12px] font-black text-slate-950 truncate px-1 italic uppercase"><?php echo htmlspecialchars($book['titre']); ?></h4>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- DESKTOP CONTENT (Apple Style) -->
    <main class="hidden md:block pt-40 pb-40">
        <div class="max-w-[1440px] mx-auto px-14">
            
            <!-- Sticky Filter Header (Perfectly Aligned) -->
            <div class="sticky top-24 z-[500] bg-[#f9fafb]/80 backdrop-blur-xl py-8 mb-12 border-b border-transparent transition-all" id="desktop-filter-bar">
                <div class="flex items-center justify-between">
                    <div class="flex items-baseline space-x-8">
                         <h2 class="text-5xl font-bold text-slate-900 tracking-tight leading-none italic">Bibliothèque</h2>
                         <p class="text-slate-400 font-normal text-sm italic border-l border-slate-200 pl-6">Collection complète des ouvrages numériques</p>
                    </div>
                    
                    <!-- Dynamic Desktop Tabs (Same Line) -->
                    <nav class="flex bg-slate-200/50 p-1 rounded-full shadow-inner">
                        <button onclick="filterBooks('all')" class="tab-btn active">Tout l'Espace</button>
                        <?php foreach($types as $type): ?>
                        <button onclick="filterBooks('<?php echo $type; ?>')" class="tab-btn"><?php echo $type; ?></button>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>

            <!-- Optimized Desktop Grid (6 columns) -->
            <div class="grid grid-cols-6 gap-14" id="book-shelf-desktop">
                <?php foreach($books as $book): ?>
                <div class="desktop-card group" data-type="<?php echo $book['type']; ?>" data-title="<?php echo strtolower($book['titre']); ?>" onclick="showBookDetails(<?php echo htmlspecialchars(json_encode($book)); ?>)">
                    <div class="desktop-aspect mb-6">
                        <img src="uploads/<?php echo $book['couverture']; ?>" alt="<?php echo $book['titre']; ?>">
                        <?php $prog = $bookModel->getReadingProgress($_SESSION['member_id'], $book['id']); ?>
                        <div class="progress-micro w-full" style="width: <?php echo $prog; ?>%"></div>
                    </div>
                    <div class="px-1">
                        <h3 class="text-[15px] font-bold text-slate-950 leading-tight mb-1 truncate"><?php echo htmlspecialchars($book['titre']); ?></h3>
                        <p class="text-[11px] font-medium text-slate-400 uppercase tracking-widest italic"><?php echo $book['type']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <!-- Smartphone Nav (Native Fix) -->
    <nav class="md:hidden fixed bottom-8 left-8 right-8 bottom-nav px-8 py-6 flex justify-between items-center z-[150] shadow-2xl">
        <a href="e-library" class="text-white"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg></a>
        <a href="my-favorites" class="text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg></a>
        <a href="member-profile" class="text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></a>
        <a href="logout" class="text-rose-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></a>
    </nav>

    <!-- Details Modal (Dual-Mode: Compact Desktop / Bottom Sheet Mobile) -->
    <div id="details-modal" class="fixed inset-0 z-[200] hidden flex items-center justify-center p-0 md:p-12 bg-slate-950/70 backdrop-blur-2xl transition-all">
        <!-- Desktop Modal Box -->
        <div class="modal-body bg-white w-full md:max-w-2xl md:rounded-[2rem] overflow-hidden shadow-2xl flex flex-col md:flex-row relative">
            
            <!-- Mobile Pull Bar -->
            <div class="md:hidden w-16 h-1.5 bg-slate-200 rounded-full mx-auto my-6 flex-shrink-0"></div>

            <button onclick="hideBookDetails()" class="hidden md:flex absolute top-6 right-6 w-10 h-10 bg-slate-100 rounded-full items-center justify-center z-50 hover:bg-black hover:text-white transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Adaptive Cover Area -->
            <div class="h-[40vh] md:h-auto md:w-[35%] bg-slate-100 flex-shrink-0">
                <img id="modal-cover" src="" class="w-full h-full object-cover">
            </div>

            <!-- Content Area (Split Logic) -->
            <div class="flex-1 p-8 md:p-10 overflow-y-auto bg-white flex flex-col justify-center">
                <div class="max-w-full">
                    <p id="modal-type" class="text-[8px] md:text-[9px] font-black text-blue-600 uppercase tracking-widest mb-3 italic">Typologie</p>
                    <h2 id="modal-title" class="text-2xl md:text-3xl font-black text-slate-900 leading-tight mb-5 italic">...</h2>
                    
                    <div id="modal-description" class="premium-description text-[13px] md:text-[14px] italic mb-8 opacity-70 leading-relaxed text-slate-500">
                        <!-- Description inserted here -->
                    </div>

                    <div id="read-btn-container">
                        <!-- Button inserted here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterBooks(type) {
            // UI Feedback: Desktop Tabs
            document.querySelectorAll(".tab-btn").forEach(btn => btn.classList.remove("active"));
            // UI Feedback: Mobile Pills
            document.querySelectorAll(".pill-mobile").forEach(btn => btn.classList.remove("active"));

            if(event && event.currentTarget) {
                event.currentTarget.classList.add("active");
            }
            
            const desktopCards = document.querySelectorAll(".desktop-card");
            desktopCards.forEach(card => card.style.display = (type === 'all' || card.dataset.type === type) ? 'block' : 'none');
            
            const mobileCards = document.querySelectorAll(".mobile-card-item");
            mobileCards.forEach(card => card.style.display = (type === 'all' || card.dataset.type === type) ? 'block' : 'none');
        }

        function showBookDetails(book) {
            document.getElementById("modal-title").textContent = book.titre;
            document.getElementById("modal-type").textContent = book.type;
            document.getElementById("modal-cover").src = "uploads/" + book.couverture;
            document.getElementById("modal-description").textContent = book.description || "UNE ŒUVRE MAGISTRALE À DÉCOUVRIR DANS VOTRE MÉDIATHÈQUE PRIVÉE.";
            const btnContainer = document.getElementById("read-btn-container");
            if(book.file_path) {
                btnContainer.innerHTML = `<a href="read-book?id=${book.id}" class="inline-block bg-black text-white px-12 py-6 rounded-full font-black text-[12px] uppercase tracking-[0.4em] shadow-2xl hover:bg-blue-600 hover:-translate-y-1 transition-all italic">Lancer la lecture</a>`;
            } else {
                btnContainer.innerHTML = `<button class="inline-block bg-slate-100 text-slate-400 px-12 py-6 rounded-full font-black text-[12px] uppercase tracking-[0.4em] cursor-not-allowed italic">Version Physique Uniquement</button>`;
            }
            const modal = document.getElementById("details-modal");
            if(window.innerWidth < 768) modal.classList.add('mobile-sheet');
            else modal.classList.remove('mobile-sheet');
            
            modal.classList.remove("hidden");
            document.body.style.overflow = "hidden";
        }
        function hideBookDetails() { document.getElementById("details-modal").classList.add("hidden"); document.body.style.overflow = "auto"; }

        // Search logic
        ["desktop-search", "mobile-search"].forEach(id => {
            const input = document.getElementById(id);
            if(input) {
                input.addEventListener("input", (e) => {
                    const query = e.target.value.toLowerCase();
                    const cards = document.querySelectorAll(".desktop-card, .mobile-card-item");
                    cards.forEach(card => card.style.display = card.dataset.title.includes(query) ? "block" : "none");
                });
            }
        });

        // Dropdown Toggle
        const profileTrigger = document.getElementById('profile-trigger');
        const profileDropdown = document.getElementById('profile-dropdown');

        if(profileTrigger) {
            profileTrigger.addEventListener('click', (e) => {
                e.stopPropagation();
                profileDropdown.classList.toggle('opacity-0');
                profileDropdown.classList.toggle('scale-95');
                profileDropdown.classList.toggle('pointer-events-none');
            });

            document.addEventListener('click', () => {
                profileDropdown.classList.add('opacity-0');
                profileDropdown.classList.add('scale-95');
                profileDropdown.classList.add('pointer-events-none');
            });
        }

        // Filter Bar Scroll Effect
        window.addEventListener('scroll', () => {
            const bar = document.getElementById('desktop-filter-bar');
            if(window.scrollY > 150) {
                bar.classList.add('border-slate-100', 'bg-white/90');
                bar.classList.remove('bg-white/50');
            } else {
                bar.classList.remove('border-slate-100', 'bg-white/90');
                bar.classList.add('bg-white/50');
            }
        });
    </script>
</body>
</html>
