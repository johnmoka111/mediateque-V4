<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['titre']); ?> | Reader Immersif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,900;1,900&family=Inter:wght@400;500;700;900&family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Inter', sans-serif; -webkit-user-select: none; user-select: none; overflow: hidden; }
        .serif-title { font-family: 'Playfair Display', serif; }
        
        #viewer-container { height: 100vh; overflow-y: auto; scroll-behavior: smooth; transition: background-color 0.5s ease; }
        .pdf-page-container { margin: 40px auto; box-shadow: 0 20px 50px rgba(0,0,0,0.3); background: white; transition: transform 0.3s; }
        
        /* Glassmorphism Header */
        header { transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s; }
        header.hidden-nav { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        
        /* Sidebar Thumbnails */
        #thumbnail-sidebar { width: 200px; transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1); background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(20px); }
        #thumbnail-sidebar.closed { transform: translateX(-100%); }
        .thumb-page { cursor: pointer; border: 2px solid transparent; transition: all 0.3s; padding: 10px; }
        .thumb-page:hover { background: rgba(255,255,255,0.05); }
        .thumb-page.active { border-color: #6366f1; background: rgba(99, 102, 241, 0.1); }
        
        /* Themes */
        .theme-sepia #viewer-container { background-color: #f4ecd8; }
        .theme-night #viewer-container { background-color: #0c0c0c; }
        .theme-light #viewer-container { background-color: #f1f5f9; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        
        /* Floating Menu */
        .floating-menu { transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
        .floating-menu.hidden-nav { transform: translateY(150%) scale(0.9); opacity: 0; }
    </style>
</head>
<body class="h-full bg-slate-950 theme-night" oncontextmenu="return false;">

    <!-- Expert Immersive Header (Glassmorphic) -->
    <header id="main-header" class="fixed top-0 left-0 right-0 h-20 sm:h-24 px-6 sm:px-10 flex items-center justify-between z-[100] bg-slate-950/60 backdrop-blur-3xl border-b border-white/5">
        <div class="flex items-center space-x-6">
            <button onclick="toggleSidebar()" class="w-10 h-10 flex items-center justify-center text-white/60 hover:text-white transition-colors">
                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <div class="flex flex-col">
                <h1 class="serif-title text-lg sm:text-xl text-white italic leading-none mb-1"><?php echo htmlspecialchars($book['titre']); ?></h1>
                <p class="text-[9px] font-black text-indigo-400 uppercase tracking-[0.3em] opacity-80">Lecture Haute Fidélité • Page <span id="current-page-label">1</span></p>
            </div>
        </div>

        <div class="flex items-center space-x-4 sm:space-x-10">
            <div class="hidden md:flex items-center space-x-8 text-[11px] font-bold text-white/40 uppercase tracking-widest">
                <div class="flex flex-col items-end">
                    <span class="text-[8px] text-indigo-400">Progression</span>
                    <span id="progress-percent">0%</span>
                </div>
                <div class="flex flex-col items-end border-l border-white/10 pl-8">
                    <span class="text-[8px] text-indigo-400">Temps de Lecture</span>
                    <span id="session-timer">00:00</span>
                </div>
            </div>
            
            <a href="e-library" class="px-6 py-2.5 bg-white/5 hover:bg-white/10 text-white rounded-xl text-[10px] font-black uppercase tracking-widest border border-white/10 transition-all">Quitter</a>
        </div>
        
        <!-- Subtle Progress Line -->
        <div class="absolute bottom-0 left-0 h-[2px] bg-indigo-500 transition-all duration-500" id="reading-progress-bar" style="width: 0%"></div>
    </header>

    <!-- Sidebar Thumbnails (Expert Feature) -->
    <aside id="thumbnail-sidebar" class="fixed left-0 top-0 bottom-0 z-[110] closed flex flex-col pt-24 border-r border-white/5">
        <div class="px-6 mb-8 flex items-center justify-between">
            <span class="text-[10px] font-black text-white/40 uppercase tracking-widest italic">Navigation</span>
            <button onclick="toggleSidebar()" class="text-white/20 hover:text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg></button>
        </div>
        <div id="thumb-container" class="flex-1 overflow-y-auto no-scrollbar px-4 space-y-6 pb-10">
            <!-- Thumbs injected here -->
        </div>
    </aside>

    <!-- Reader Body -->
    <div id="viewer-container" class="pt-24 pb-32" onclick="toggleInterface()">
        <div id="loading-screen" class="fixed inset-0 flex items-center justify-center bg-slate-950 z-[150]">
            <div class="flex flex-col items-center">
                <div class="w-12 h-12 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin mb-8"></div>
                <h2 class="serif-title text-2xl text-white italic mb-2">Préparation de votre lecture...</h2>
                <p class="text-[9px] font-bold text-slate-500 uppercase tracking-[0.5em]">Optimisation des vecteurs & polices</p>
            </div>
        </div>
        <div id="pages-container" class="flex flex-col items-center"></div>
    </div>

    <!-- Floating Control Bar (Expert UI/UX) -->
    <div id="floating-bar" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[100] flex items-center space-x-2 bg-slate-900/80 backdrop-blur-2xl px-3 py-2 rounded-2xl border border-white/10 shadow-3xl floating-menu">
        <button onclick="changeZoom(-0.2)" class="p-3 text-white/60 hover:text-white rounded-xl bg-white/5 shadow-inner transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg></button>
        <span id="zoom-label" class="px-3 text-[10px] font-black text-indigo-400 min-w-[50px] text-center">100%</span>
        <button onclick="changeZoom(0.2)" class="p-3 text-white/60 hover:text-white rounded-xl bg-white/5 shadow-inner transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg></button>
        
        <div class="w-[1px] h-6 bg-white/10 mx-2"></div>
        
        <button onclick="setTheme('light')" class="w-8 h-8 rounded-full bg-white border border-black/10 transition-transform hover:scale-110"></button>
        <button onclick="setTheme('sepia')" class="w-8 h-8 rounded-full bg-[#f4ecd8] border border-black/10 transition-transform hover:scale-110"></button>
        <button onclick="setTheme('night')" class="w-8 h-8 rounded-full bg-[#0c0c0c] border border-white/20 transition-transform hover:scale-110"></button>
        
        <div class="w-[1px] h-6 bg-white/10 mx-2"></div>
        
        <button id="fav-trigger" onclick="toggleBookFavorite()" class="p-3 text-slate-500 hover:text-rose-500 transition-all">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </button>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
    <script>
        const url = 'uploads/books/<?php echo $book['file_path']; ?>';
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';

        const container = document.getElementById('viewer-container');
        const pagesContainer = document.getElementById('pages-container');
        const thumbContainer = document.getElementById('thumb-container');
        
        let pdfDoc = null;
        let zoomLevel = (window.innerWidth < 768) ? 1.0 : 1.4;
        let isInterfaceVisible = true;
        let lastScrollTop = 0;

        async function renderPage(num) {
            const page = await pdfDoc.getPage(num);
            const viewport = page.getViewport({ scale: zoomLevel * (window.devicePixelRatio || 1) });
            
            const pageDiv = document.createElement('div');
            pageDiv.dataset.num = num;
            pageDiv.className = 'pdf-page-container';
            
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d', { alpha: false });
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            canvas.style.height = (viewport.height / (window.devicePixelRatio || 1)) + 'px';
            canvas.style.width = (viewport.width / (window.devicePixelRatio || 1)) + 'px';
            
            pageDiv.appendChild(canvas);
            pagesContainer.appendChild(pageDiv);

            await page.render({ canvasContext: context, viewport: viewport }).promise;
            
            // Create Thumbnail
            createThumbnail(num, page);
        }

        async function createThumbnail(num, page) {
            const thumbViewport = page.getViewport({ scale: 0.2 });
            const item = document.createElement('div');
            item.className = `thumb-page thumb-${num} rounded-xl mb-4`;
            item.onclick = () => { scrollToPage(num); toggleSidebar(); };
            
            const canvas = document.createElement('canvas');
            canvas.height = thumbViewport.height;
            canvas.width = thumbViewport.width;
            canvas.className = 'w-full rounded shadow-lg';
            
            item.innerHTML = `<span class="text-[8px] font-black text-white/30 block mb-2 tracking-widest uppercase">Page ${num}</span>`;
            item.appendChild(canvas);
            thumbContainer.appendChild(item);
            
            await page.render({ canvasContext: canvas.getContext('2d'), viewport: thumbViewport }).promise;
        }

        async function init() {
            try {
                pdfDoc = await pdfjsLib.getDocument({ url: url }).promise;
                document.getElementById('loading-screen').style.display = 'none';
                for(let i=1; i<=pdfDoc.numPages; i++) await renderPage(i);
            } catch(e) { console.error(e); }
        }

        function scrollToPage(num) {
            const target = document.querySelector(`.pdf-page-container[data-num="${num}"]`);
            if(target) container.scrollTo({ top: target.offsetTop - 100, behavior: 'smooth' });
        }

        function changeZoom(delta) {
            zoomLevel = Math.min(3, Math.max(0.6, zoomLevel + delta));
            pagesContainer.innerHTML = '';
            thumbContainer.innerHTML = '';
            document.getElementById('zoom-label').textContent = Math.round(zoomLevel * 100) + '%';
            for(let i=1; i<=pdfDoc.numPages; i++) renderPage(i);
        }

        function toggleInterface() {
            isInterfaceVisible = !isInterfaceVisible;
            document.getElementById('main-header').classList.toggle('hidden-nav', !isInterfaceVisible);
            document.getElementById('floating-bar').classList.toggle('hidden-nav', !isInterfaceVisible);
        }

        container.addEventListener('scroll', () => {
            const st = container.scrollTop;
            if (st > lastScrollTop && st > 150) {
                 // Scrolling down - hide interface
                 document.getElementById('main-header').classList.add('hidden-nav');
                 document.getElementById('floating-bar').classList.add('hidden-nav');
                 isInterfaceVisible = false;
            } else {
                 // Scrolling up - show interface
                document.getElementById('main-header').classList.remove('hidden-nav');
                document.getElementById('floating-bar').classList.remove('hidden-nav');
                isInterfaceVisible = true;
            }
            lastScrollTop = st;
            
            // Sync current page label and progress bar
            const children = pagesContainer.children;
            for(let i=0; i<children.length; i++) {
                if(children[i].offsetTop <= (st + 300)) {
                    const pageNum = children[i].dataset.num;
                    document.getElementById('current-page-label').textContent = pageNum;
                    const pct = Math.round((pageNum / pdfDoc.numPages) * 100);
                    document.getElementById('reading-progress-bar').style.width = pct + '%';
                    document.getElementById('progress-percent').textContent = pct + '%';
                    
                    document.querySelectorAll('.thumb-page').forEach(t => t.classList.remove('active'));
                    document.querySelector(`.thumb-${pageNum}`)?.classList.add('active');
                }
            }
        });

        function toggleSidebar() { document.getElementById('thumbnail-sidebar').classList.toggle('closed'); }
        function setTheme(t) { 
            document.body.className = `h-full italic bg-slate-950 theme-${t}`; 
            document.body.classList.toggle('theme-night', t === 'night');
            document.body.classList.toggle('theme-sepia', t === 'sepia');
            document.body.classList.toggle('theme-light', t === 'light');
        }

        // Live Timer
        const globalStart = Date.now();
        setInterval(() => {
            const diff = Math.floor((Date.now() - globalStart) / 1000);
            const m = Math.floor(diff / 60).toString().padStart(2, '0');
            const s = (diff % 60).toString().padStart(2, '0');
            document.getElementById('session-timer').textContent = `${m}:${s}`;
        }, 1000);

        init();

        // Favorite Toggle
        let isFavorite = <?php echo $isFavorite ? 'true' : 'false'; ?>;
        const bookId = <?php echo (int)$book['id']; ?>;
        refreshFavUI();

        function refreshFavUI() {
            const btn = document.getElementById('fav-trigger');
            const svg = btn.querySelector('svg');
            if(isFavorite) { btn.classList.add('text-rose-500'); svg.setAttribute('fill', 'currentColor'); }
            else { btn.classList.remove('text-rose-500'); svg.setAttribute('fill', 'none'); }
        }

        function toggleBookFavorite() {
            const formData = new FormData();
            formData.append('book_id', bookId);
            formData.append('action', isFavorite ? 'remove' : 'add');
            fetch('toggle-favorite', { method: 'POST', body: formData }).then(r => r.json()).then(data => {
                if(data.status === 'success') { isFavorite = !isFavorite; refreshFavUI(); }
            });
        }

        // --- REAL PROGRESS TRACKING ---
        let lastLoggedPage = 1;
        let readingStartTime = Date.now();

        function syncReadingProgress() {
            const currentPage = document.getElementById('current-page-label').textContent;
            const now = Date.now();
            const elapsed = Math.round((now - readingStartTime) / 1000);
            
            if (elapsed < 3 && currentPage == lastLoggedPage) return; 

            const formData = new FormData();
            formData.append('book_id', bookId);
            formData.append('seconds', elapsed);
            formData.append('current_page', currentPage);
            formData.append('total_pages', pdfDoc ? pdfDoc.numPages : 0);

            fetch('log-read', { method: 'POST', body: formData })
                .then(() => {
                    readingStartTime = Date.now();
                    lastLoggedPage = currentPage;
                })
                .catch(err => console.error("Sync error", err));
        }

        // Sync every 10 seconds or when hiding
        setInterval(syncReadingProgress, 10000);
        window.addEventListener('visibilitychange', () => { if (document.visibilityState === 'hidden') syncReadingProgress(); });
        window.addEventListener('beforeunload', syncReadingProgress);
    </script>
</body>
</html>
