<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytique | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #0f172a; -webkit-font-smoothing: antialiased; }
        .card { background: white; border: 1px solid #e2e8f0; border-radius: 1.5rem; }
        .chart-container { position: relative; height: 260px; width: 100%; }
        /* Safe Area support is now handled via Tailwind env() classes */
    </style>
</head>
<body class="h-full">

    <!-- Premium Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="dashboard" class="w-10 h-10 bg-slate-900 text-white rounded-xl flex items-center justify-center hover:bg-red-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div>
                    <h1 class="text-sm font-black uppercase tracking-widest leading-none">Centre d'Analyse</h1>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1 italic">Statistiques opérationnelles</p>
                </div>
            </div>
            <div class="flex space-x-2">
                 <button onclick="toggleExportMenu()" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-tighter flex items-center italic">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Télécharger le rapport
                 </button>
            </div>
        </div>
        <!-- Export Menu (Hidden) -->
        <div id="export-menu" class="hidden absolute right-6 top-24 bg-white border border-gray-200 shadow-2xl rounded-2xl p-4 w-48 z-[60]">
            <p class="text-[9px] font-black text-gray-400 uppercase mb-4 px-2">Imprimer le Rapport</p>
            <a href="usage-print?type=daily" target="_blank" class="block w-full text-left p-3 hover:bg-gray-50 text-[10px] font-bold uppercase rounded-xl">Rapport Journalier</a>
            <a href="usage-print?type=weekly" target="_blank" class="block w-full text-left p-3 hover:bg-gray-50 text-[10px] font-bold uppercase rounded-xl">Hebdomadaire</a>
            <a href="usage-print?type=monthly" target="_blank" class="block w-full text-left p-3 hover:bg-gray-50 text-[10px] font-bold uppercase rounded-xl">Mensuel</a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-10">
        
        <!-- KPI Row -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="card p-8">
                <p class="text-[9px] font-black text-gray-400 uppercase mb-4 tracking-widest italic">Visites (30j)</p>
                <div class="flex items-end space-x-3">
                    <h2 class="text-4xl font-black text-slate-900 italic"><?php echo array_sum(array_column($daily_trend, 'value')); ?></h2>
                    <span class="text-[9px] font-bold text-emerald-600 mb-2">+5%</span>
                </div>
            </div>
            <div class="card p-8 border-l-4 border-indigo-600 relative overflow-hidden">
                <p class="text-[9px] font-black text-indigo-600 uppercase mb-4 tracking-widest italic">Taux d'Usage</p>
                <h2 class="text-5xl font-black text-slate-900 italic"><?php echo $occupancy_rate; ?><span class="text-2xl">%</span></h2>
                <div class="absolute bottom-0 left-0 h-1.5 bg-indigo-50 w-full">
                    <div class="h-full bg-indigo-600" style="width: <?php echo $occupancy_rate; ?>%"></div>
                </div>
            </div>
            <!-- Popularity Item -->
            <div class="card p-8 col-span-2 flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <img src="uploads/<?php echo $top_member['photo'] ?? 'default.png'; ?>" class="w-16 h-16 rounded-xl object-cover grayscale">
                    <div>
                        <p class="text-[9px] font-black text-gray-400 uppercase italic mb-1 tracking-widest">Membre le plus actif</p>
                        <h3 class="text-xl font-black text-slate-950 uppercase italic leading-none"><?php echo ($top_member['nom'] ?? 'N/A'); ?></h3>
                        <p class="text-[10px] font-bold text-indigo-500 mt-2"><?php echo $top_member['session_count'] ?? 0; ?> Visites total</p>
                    </div>
                </div>
                <div class="hidden sm:block text-slate-200">
                    <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <div class="card p-10">
                <div class="flex items-center justify-between mb-10">
                    <h3 class="text-sm font-black text-slate-900 uppercase italic">Distribution par Catégorie</h3>
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                        <p class="text-[8px] font-bold uppercase text-gray-400">Répartition réelle</p>
                    </div>
                </div>
                <div class="chart-container"><canvas id="categoryChart"></canvas></div>
            </div>
            <div class="card p-10">
                <h3 class="text-sm font-black text-slate-900 uppercase italic mb-10">Heures de pic d'activités</h3>
                <div class="chart-container"><canvas id="hourChart"></canvas></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="card p-10 lg:col-span-2">
                <h3 class="text-sm font-black text-slate-900 uppercase italic mb-10">Tendances (30 derniers jours)</h3>
                <div class="chart-container"><canvas id="trendChart"></canvas></div>
            </div>
            <div class="card p-10">
                <h3 class="text-sm font-black text-slate-900 uppercase italic mb-10">Lectures Favorites</h3>
                <div class="space-y-6">
                    <?php foreach($popular_books as $book): ?>
                    <div class="flex items-center space-x-6">
                        <img src="uploads/<?php echo $book['couverture']; ?>" class="w-10 h-14 rounded-lg object-cover shadow-sm bg-gray-50 border border-gray-100">
                        <div class="flex-1">
                            <p class="text-[11px] font-black text-slate-950 uppercase italic leading-tight truncate"><?php echo $book['titre']; ?></p>
                            <p class="text-[9px] font-bold text-slate-400 uppercase mt-1"><?php echo $book['total']; ?> Sollicitations</p>
                        </div>
                        <div class="text-indigo-600 text-lg font-black italic opacity-20">#<?php echo array_search($book, $popular_books) + 1; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </main>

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
        <a href="reports" class="text-indigo-500 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Stats</span>
        </a>
        <a href="logout" class="text-rose-500 flex flex-col items-center group">
            <svg class="w-6 h-6 transition-transform group-active:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            <span class="text-[7px] font-black uppercase mt-1 tracking-tighter">Exit</span>
        </a>
    </nav>

    <!-- Adjustment div to prevent content clipping on mobile -->
    <div class="h-32 sm:hidden"></div>

    <script>
        function toggleExportMenu() { document.getElementById('export-menu').classList.toggle('hidden'); }

        const chartConfig = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: '#f1f5f9' }, border:{display:false}, ticks: { color: '#94a3b8', font: { family: 'Outfit', weight: 'bold', size: 9 } } },
                x: { grid: { display: false }, border:{display:false}, ticks: { color: '#94a3b8', font: { family: 'Outfit', weight: 'bold', size: 9 } } }
            }
        };

        const trendData = <?php echo json_encode($daily_trend); ?>;
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: trendData.map(d => d.label.substring(8, 10)),
                datasets: [{ data: trendData.map(d => d.value), borderColor: '#4f46e5', backgroundColor: 'transparent', borderWidth: 4, pointRadius: 2, pointBackgroundColor:'#fff', tension: 0.3 }]
            },
            options: chartConfig
        });

        const catData = <?php echo json_encode($categories); ?>;
        new Chart(document.getElementById('categoryChart'), {
            type: 'doughnut',
            data: { labels: catData.map(d => d.categorie), datasets: [{ data: catData.map(d => d.total), backgroundColor: ['#4f46e5', '#334155', '#94a3b8', '#cbd5e1'], borderWidth: 0, cutout: '85%' }] },
            options: { plugins: { legend: { display: true, position: 'bottom', labels: { usePointStyle: true, padding: 25, font: { family: 'Outfit', weight: 'bold', size: 9 } } } }, maintainAspectRatio: false }
        });

        const hourData = <?php echo json_encode($peak_hours); ?>;
        new Chart(document.getElementById('hourChart'), {
            type: 'bar',
            data: { labels: hourData.map(d => d.label + 'h'), datasets: [{ data: hourData.map(d => d.value), backgroundColor: '#4f46e5', borderRadius: 6 }] },
            options: chartConfig
        });
    </script>
</body>
</html>
