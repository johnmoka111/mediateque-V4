<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecture : <?php echo htmlspecialchars($book['titre']); ?> | ECKA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Outfit', sans-serif; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; overflow: hidden; }
        #viewer-container { height: calc(100vh - 80px); overflow-y: auto; background: #334155; }
        .pdf-page { margin: 20px auto; box-shadow: 0 10px 30px rgba(0,0,0,0.5); background: white; max-width: 100%; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1e293b; }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 10px; }
    </style>
</head>
<body class="h-full bg-slate-900 border-0" oncontextmenu="return false;">

    <!-- Secure Header -->
    <header class="h-20 sm:h-24 bg-slate-950 border-b border-slate-800 flex items-center justify-between px-6 z-[70] relative pt-[env(safe-area-inset-top)]">
        <div class="flex items-center space-x-4">
            <a href="e-library" class="w-10 h-10 bg-slate-800 text-white rounded-xl flex items-center justify-center hover:bg-indigo-600 transition-colors shadow-2xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div class="hidden sm:block">
                <h1 class="text-[9px] font-black uppercase text-indigo-400 tracking-widest leading-none mb-1">Lecture HD</h1>
                <p class="text-[11px] font-bold text-white uppercase italic truncate max-w-[200px]"><?php echo htmlspecialchars($book['titre']); ?></p>
            </div>
        </div>

        <!-- Zoom Controls -->
        <div class="flex items-center bg-slate-900 border border-slate-800 rounded-2xl px-2 py-1 space-x-1 shadow-2xl">
            <button onclick="changeZoom(-0.25)" class="p-2.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-xl transition-all" title="Zoom Arrière">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
            </button>
            <div class="px-3 border-x border-slate-800 min-w-[70px] text-center">
                 <span id="zoom-percent" class="text-[10px] font-black text-indigo-400">100%</span>
            </div>
            <button onclick="changeZoom(0.25)" class="p-2.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-xl transition-all" title="Zoom Avant">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
            </button>
            <button onclick="resetZoom()" class="p-2.5 text-indigo-500 hover:text-indigo-400 hover:bg-indigo-500/5 rounded-xl transition-all" title="Ajuster à la largeur">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 4l-5 5M4 16v4m0 0h4m-4-4l5-5m11 5v4m0 0h-4m4-4l-5 5"></path></svg>
            </button>
        </div>

        <div class="flex items-center space-x-6">
            <div class="hidden md:flex items-center space-x-3 italic text-[10px] font-black text-white/50 bg-white/5 px-4 py-2 rounded-xl">
                 <span id="current-page">1</span> / <span id="total-pages">...</span> Pgs
            </div>
            <span class="hidden lg:inline-block px-3 py-1.5 bg-rose-500/20 text-rose-500 rounded-lg text-[8px] font-black uppercase tracking-tighter border border-rose-500/30">Flux Protégé</span>
        </div>
        <!-- Progress Bar -->
        <div class="absolute bottom-0 left-0 h-1 bg-indigo-600 transition-all duration-300" id="reading-progress" style="width: 0%"></div>
    </header>

    <!-- PDF.js Scrollable Container -->
    <div id="viewer-container" class="h-full overflow-y-auto scroll-smooth pt-10 pb-20">
        <div id="loading" class="fixed inset-0 flex items-center justify-center bg-slate-900/90 z-[80]">
             <div class="flex flex-col items-center">
                 <div class="w-16 h-16 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin mb-6"></div>
                 <p class="text-[10px] font-black text-white uppercase tracking-[0.4em] italic leading-tight">Optimisation de la netteté HD...</p>
                 <p class="text-[8px] text-gray-500 mt-2 uppercase font-bold tracking-widest">Décryptage des couches de texte...</p>
             </div>
        </div>
        <div id="pages-container" class="flex flex-col items-center"></div>
    </div>

    <!-- Security Overlay -->
    <div class="fixed inset-0 pointer-events-none border-[15px] border-indigo-500/5 mix-blend-overlay z-[90]"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
    <script>
        const url = 'uploads/books/<?php echo $book['file_path']; ?>';
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';

        const container = document.getElementById('viewer-container');
        const pagesContainer = document.getElementById('pages-container');
        let pdfDoc = null;
        let zoomLevel = (window.innerWidth < 768) ? 1.0 : 1.5;
        const devicePixelRatio = window.devicePixelRatio || 1;

        async function renderPage(num) {
            const page = await pdfDoc.getPage(num);
            
            // Higher scale for sharper text (Retina/HD Support)
            const baseScale = zoomLevel * devicePixelRatio;
            const viewport = page.getViewport({ scale: baseScale });
            
            const pageDiv = document.createElement('div');
            pageDiv.dataset.pageNumber = num;
            pageDiv.className = 'pdf-page-container relative mb-10 shadow-2xl';

            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d', { alpha: false });
            
            // Real canvas size for rendering sharpness
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            
            // CSS display size (the "zoom" the user sees)
            canvas.style.height = (viewport.height / devicePixelRatio) + 'px';
            canvas.style.width = (viewport.width / devicePixelRatio) + 'px';
            canvas.style.backgroundColor = 'white';

            pageDiv.appendChild(canvas);
            pagesContainer.appendChild(pageDiv);

            const renderContext = { 
                canvasContext: context, 
                viewport: viewport,
                intent: 'display'
            };
            await page.render(renderContext).promise;
        }

        async function loadPDF() {
            try {
                const loadingTask = pdfjsLib.getDocument({
                    url: url,
                    cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/cmaps/',
                    cMapPacked: true,
                });
                pdfDoc = await loadingTask.promise;
                document.getElementById('total-pages').textContent = pdfDoc.numPages;
                document.getElementById('loading').style.display = 'none';
                renderAllPages();
            } catch (err) {
                console.error(err);
                alert("Erreur de chargement HD.");
            }
        }

        async function renderAllPages() {
            pagesContainer.innerHTML = ''; // Clear for zoom
            document.getElementById('zoom-percent').textContent = Math.round(zoomLevel * 100) + '%';
            for (let i = 1; i <= pdfDoc.numPages; i++) {
                await renderPage(i);
            }
        }

        function changeZoom(delta) {
            zoomLevel = Math.min(3, Math.max(0.5, zoomLevel + delta));
            renderAllPages();
        }

        function resetZoom() {
            zoomLevel = (window.innerWidth < 768) ? 0.9 : 1.5;
            renderAllPages();
        }

        loadPDF();

        // Anti-Right Click & Shortcuts
        window.addEventListener('contextmenu', e => e.preventDefault());
        window.addEventListener('keydown', e => {
            if (e.ctrlKey && ['s','p','u','c','a','i','j'].includes(e.key.toLowerCase())) {
                e.preventDefault(); return false;
            }
        });

        // Sync page number & progress on scroll
        container.addEventListener('scroll', () => {
            const children = pagesContainer.children;
            const scrollPos = container.scrollTop + 100;
            let currentPage = 1;
            
            for(let i=0; i<children.length; i++) {
                if(children[i].offsetTop <= scrollPos && (children[i].offsetTop + children[i].offsetHeight) > scrollPos) {
                    currentPage = children[i].dataset.pageNumber;
                    document.getElementById('current-page').textContent = currentPage;
                    break;
                }
            }

            // Update Progress Bar
            const percent = (currentPage / pdfDoc.numPages) * 100;
            document.getElementById('reading-progress').style.width = percent + '%';
        });
    </script>
</body>
</html>
