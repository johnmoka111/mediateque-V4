<?php 
    $memberModel = new \App\Models\Member();
    $currentMember = $memberModel->getById($_SESSION['member_id']);
    $bookModel = new \App\Models\Book();
    $favorites = $bookModel->getPersonalFavorites($_SESSION['member_id']);
?>
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Favoris | Médiathèque ECKA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <style> 
        @media (min-width: 768px) {
            body { font-family: 'Inter', sans-serif; background-color: #F9FAFB; color: #111827; }
            .desktop-card { cursor: pointer; transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
            .desktop-aspect { aspect-ratio: 2/3; border-radius: 12px; overflow: hidden; position: relative; }
        }
        @media (max-width: 767px) {
            body { font-family: 'Outfit', sans-serif; background-color: #ffffff; }
            .mobile-book-card { border-radius: 2rem; overflow: hidden; aspect-ratio: 2/3; }
            .bottom-nav { background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(20px); border-radius: 2.5rem; }
        }
    </style>
</head>
<body class="h-full italic">

    <!-- DESKTOP HEADER -->
    <header class="hidden md:flex fixed top-0 left-0 right-0 h-24 z-[100] px-10 bg-white/70 backdrop-blur-2xl border-b border-slate-50">
        <div class="max-w-[1440px] mx-auto h-full flex items-center justify-between w-full">
            <div class="flex items-center space-x-6">
                <a href="e-library" class="w-10 h-10 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center hover:bg-black hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <h1 class="text-xs font-bold uppercase tracking-[0.3em] text-slate-900 border-l border-slate-200 pl-6 italic">Ma Liste Digitale</h1>
            </div>
            <img src="uploads/<?php echo $currentMember['photo']; ?>" class="w-10 h-10 rounded-full border border-slate-100 shadow-sm">
        </div>
    </header>

    <!-- MOBILE HEADER -->
    <header class="md:hidden p-8 flex justify-between items-center">
        <div>
             <a href="e-library" class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em] mb-1 italic">Retour</a>
             <h2 class="text-3xl font-black text-slate-950 tracking-tighter italic">Mes Favoris</h2>
        </div>
        <img src="uploads/<?php echo $currentMember['photo']; ?>" class="w-12 h-12 rounded-[1.3rem] object-cover">
    </header>

    <main class="pt-0 md:pt-40 pb-40 gallery-container">
        <div class="max-w-[1440px] mx-auto px-6 md:px-14">
            <?php if(empty($favorites)): ?>
                 <div class="py-20 text-center">
                     <p class="text-slate-300 font-black uppercase text-[10px] tracking-widest italic">Aucun ouvrage dans votre liste.</p>
                 </div>
            <?php else: ?>
                <!-- DUAL GRID -->
                <div class="grid grid-cols-2 md:grid-cols-6 gap-8 md:gap-14">
                    <?php foreach($favorites as $book): ?>
                    <div class="desktop-card group" onclick="showBookDetails(<?php echo htmlspecialchars(json_encode($book)); ?>)">
                        <div class="desktop-aspect md:desktop-aspect mobile-book-card mb-6 shadow-xl relative overflow-hidden">
                            <img src="uploads/<?php echo $book['couverture']; ?>" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-sm">
                                <button onclick="event.stopPropagation(); untoggleFav(<?php echo $book['id']; ?>)" class="w-12 h-12 bg-white/20 rounded-full text-white flex items-center justify-center hover:bg-rose-500 transition-colors">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </div>
                        <h3 class="text-[13px] md:text-[15px] font-bold text-slate-950 leading-tight mb-1 truncate px-1 italic"><?php echo htmlspecialchars($book['titre']); ?></h3>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Smartphone Nav -->
    <nav class="md:hidden fixed bottom-8 left-8 right-8 bottom-nav px-12 py-7 flex justify-between items-center z-[150] shadow-2xl">
        <a href="e-library" class="text-white"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg></a>
        <a href="my-favorites" class="text-slate-600"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg></a>
        <a href="member-profile" class="text-slate-600"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></a>
    </nav>
    <script>
        function showBookDetails(book) { /* Logique identique */ }
        function untoggleFav(id) {
            const formData = new FormData();
            formData.append("book_id", id);
            formData.append("action", "remove");
            fetch("toggle-favorite", { method: "POST", body: formData }).then(() => location.reload());
        }
    </script>
</body>
</html>
