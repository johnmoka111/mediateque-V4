<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; -webkit-font-smoothing: antialiased; background: #f8fafc; }
        .card { border: 1px solid #e2e8f0; border-radius: 1.5rem; background: white; }
        /* Safe Area support is now handled via Tailwind env() classes */
    </style>
</head>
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
                <a href="dashboard" class="text-indigo-600">Vue d'ensemble</a>
                <a href="members-list" class="hover:text-indigo-600 transition-colors">Membres</a>
                <a href="manage-machines" class="hover:text-indigo-600 transition-colors">Postes</a>
                <a href="library" class="hover:text-indigo-600 transition-colors">Bibliothèque</a>
                <a href="reports" class="hover:text-indigo-600 transition-colors">Analytique</a>
                <?php if($_SESSION['role'] === 'SuperAdmin'): ?>
                <a href="audit-logs" class="hover:text-red-500 transition-colors text-red-400">Audit</a>
                <?php endif; ?>
            </nav>

            <div class="flex items-center space-x-4">
                <a href="scan" target="_blank" class="hidden sm:flex px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest italic shadow-xl shadow-slate-200">Lancer le Scan</a>
                <a href="logout" class="p-2.5 text-gray-400 hover:text-red-600 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 md:px-10 py-8 lg:py-12">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            
            <!-- Principal Workflow -->
            <div class="md:col-span-2 space-y-12">
                
                <!-- Queue -->
                <section>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xs font-black uppercase text-gray-400 tracking-[0.2em] italic">File d'entrée (Porte)</h2>
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-black rounded-lg italic"><?php echo count($pending_sessions); ?> En attente</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php if(empty($pending_sessions)): ?>
                            <div class="card p-12 col-span-2 text-center border-dashed">
                                <p class="text-[10px] font-black text-gray-300 uppercase italic tracking-widest">Aucun membre en attente de placement</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($pending_sessions as $ps): ?>
                                <div onclick="openAssignmentModal(<?php echo htmlspecialchars(json_encode($ps)); ?>)" class="card p-5 flex items-center space-x-4 cursor-pointer hover:border-indigo-400 border-2 border-transparent transition-all group">
                                    <img src="uploads/<?php echo $ps['photo']; ?>" class="w-14 h-14 rounded-2xl object-cover grayscale group-hover:grayscale-0 transition-all">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-black text-gray-900 uppercase truncate text-sm italic"><?php echo $ps['nom'] . ' ' . $ps['postnom']; ?></p>
                                        <p class="text-[9px] text-indigo-500 font-bold uppercase tracking-widest mt-1"><?php echo $ps['formule_abonnement']; ?></p>
                                    </div>
                                    <div class="w-8 h-8 bg-gray-50 rounded-lg flex items-center justify-center text-gray-300 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Occupation -->
                <section>
                    <h2 class="text-xs font-black uppercase text-gray-400 tracking-[0.2em] italic mb-6">Flux Occupationnel Actuel</h2>
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                        <?php if(empty($active_sessions)): ?>
                            <div class="p-16 text-center italic">
                                <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Le parc est actuellement inoccupé</p>
                            </div>
                        <?php else: ?>
                            <div class="divide-y divide-gray-50 uppercase">
                                <?php foreach($active_sessions as $s): ?>
                                    <div class="p-6 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                                        <div class="flex items-center space-x-6">
                                            <div class="w-12 h-12 bg-slate-900 text-white rounded-xl flex flex-col items-center justify-center shadow-lg">
                                                <span class="text-[7px] font-bold opacity-50 uppercase leading-none mb-1">UNIT</span>
                                                <span class="text-sm font-black italic"><?php echo $s['machine_number'] ?: 'BB'; ?></span>
                                            </div>
                                            <div>
                                                <p class="font-black text-gray-950 text-sm tracking-tighter italic leading-none mb-2"><?php echo $s['nom'] . ' ' . $s['postnom']; ?></p>
                                                <?php 
                                                    $fin_est = !empty($s['heure_fin_estimee']) ? $s['heure_fin_estimee'] : '15:30:00';
                                                    $isLate = (date('H:i:s') >= $fin_est);
                                                ?>
                                                <p class="text-[9px] font-bold uppercase <?php echo $isLate ? 'text-red-600 flex items-center' : 'text-gray-400'; ?>">
                                                    <?php if($isLate): ?><span class="w-1.5 h-1.5 bg-red-600 rounded-full mr-2 animate-pulse"></span> EXCEPTION : <?php endif; ?>
                                                    Libération : <?php echo date('H:i', strtotime($fin_est)); ?>
                                                </p>
                                            </div>
                                        </div>
                                        <a href="liberate?id=<?php echo $s['id']; ?>" class="px-5 py-3 bg-gray-100 text-gray-500 rounded-xl text-[9px] font-black hover:bg-red-600 hover:text-white transition-all italic">Clôturer</a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <!-- Side Intelligence -->
            <div class="space-y-10">
                <!-- Loans -->
                <section class="card p-8 border-l-4 border-indigo-600">
                    <h2 class="text-[10px] font-black uppercase text-gray-400 tracking-widest italic mb-8">Suivi des Retours</h2>
                    <div class="space-y-6">
                        <?php if(empty($active_loans)): ?>
                             <p class="text-[9px] font-bold text-gray-300 uppercase italic">Aucun livre en circulation</p>
                        <?php else: ?>
                            <?php foreach($active_loans as $loan): ?>
                                <div class="flex items-center space-x-4 group">
                                    <img src="uploads/<?php echo $loan['couverture']; ?>" class="w-10 h-14 rounded-lg object-cover grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[10px] font-black uppercase truncate leading-tight mb-1 text-gray-950 italic"><?php echo htmlspecialchars($loan['titre']); ?></p>
                                        <p class="text-[8px] text-indigo-500 font-black uppercase"><?php echo $loan['nom']; ?></p>
                                        <?php $isLate = $loan['days_left'] < 0; ?>
                                        <div class="mt-3 inline-flex items-center px-2 py-1 rounded <?php echo $isLate ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-600'; ?> text-[8px] font-black uppercase">
                                            <?php echo $isLate ? 'ALERT : ' . abs($loan['days_left']) . 'J de Retard' : $loan['days_left'] . ' Jours Restants'; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Advanced Stats (Dynamic) -->
                <section class="card p-8 bg-slate-950 text-white shadow-2xl shadow-slate-200">
                    <h2 class="text-[10px] font-black uppercase text-slate-600 tracking-[0.2em] mb-8">Performance Live</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-slate-900 border border-slate-800 rounded-2xl text-center">
                            <p class="text-[8px] font-black text-slate-500 uppercase mb-2">Adhérents</p>
                            <h4 class="text-2xl font-black italic"><?php echo ($total_members ?? 0); ?></h4>
                        </div>
                        <div class="p-4 bg-slate-900 border border-slate-800 rounded-2xl text-center">
                            <p class="text-[8px] font-black text-slate-500 uppercase mb-2">Taux Usage</p>
                            <h4 class="text-2xl font-black italic"><?php echo $occupancy_rate; ?>%</h4>
                        </div>
                    </div>
                    <div class="mt-6 pt-6 border-t border-slate-900 grid grid-cols-1 gap-4">
                         <a href="reports" class="w-full py-4 text-center bg-indigo-600 rounded-xl text-[10px] font-black uppercase italic tracking-widest shadow-xl shadow-indigo-900/40">Visualiser Rapports</a>
                    </div>
                </section>

                <!-- E-Library Live -->
                <section class="card bg-white p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] italic">E-Library Live</h2>
                        <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    </div>

                    <div class="space-y-4">
                        <?php if(empty($online_members)): ?>
                            <p class="text-[9px] font-black text-gray-300 uppercase text-center py-6 italic">Aucun membre en ligne</p>
                        <?php else: ?>
                            <?php foreach($online_members as $om): ?>
                                <div class="flex items-center justify-between group">
                                    <div class="flex items-center space-x-3">
                                        <img src="uploads/<?php echo $om['photo']; ?>" class="w-8 h-8 rounded-lg object-cover grayscale group-hover:grayscale-0 transition-all">
                                        <div>
                                            <p class="text-[10px] font-bold text-gray-900 leading-none mb-1"><?php echo htmlspecialchars($om['nom'] . ' ' . $om['postnom']); ?></p>
                                            <p class="text-[7px] text-emerald-500 font-black uppercase tracking-widest">Connecté</p>
                                        </div>
                                    </div>
                                    <div class="text-[10px] font-black text-gray-300 italic">#<?php echo $om['universal_id']; ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <!-- Smartphone Footer Nav (Enhanced with Safe Area support) -->
    <nav class="sm:hidden fixed bottom-6 left-6 right-6 bg-slate-900/90 backdrop-blur-2xl border border-white/10 px-6 py-5 flex justify-between items-center z-[100] rounded-[2rem] shadow-2xl shadow-slate-950/50 mb-[env(safe-area-inset-bottom)]">
        <a href="dashboard" class="text-indigo-500 flex flex-col items-center group">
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
        <a href="library" class="text-slate-400 flex flex-col items-center group">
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

    <!-- Assignment Modal -->
    <div id="assign-modal" class="hidden fixed inset-0 z-[1001] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl overflow-hidden">
            <div class="flex items-center space-x-6 mb-10">
                <img id="ass-photo" src="" class="w-20 h-20 rounded-2xl object-cover ring-4 ring-indigo-50">
                <div>
                    <h3 id="ass-name" class="font-black text-xl text-gray-950 uppercase italic tracking-tighter"></h3>
                    <p id="ass-plan" class="text-[10px] font-black text-indigo-600 uppercase tracking-widest mt-1"></p>
                </div>
            </div>

            <form id="assign-form" class="space-y-8">
                <input type="hidden" id="ass-session-id">
                
                <div id="pc-assignment-block" class="hidden space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-2">Ciblage Unité (ex: F12)</label>
                        <input type="text" id="ass-machine" class="w-full bg-slate-50 border-0 rounded-2xl px-8 py-5 font-black text-center text-2xl uppercase focus:ring-1 focus:ring-indigo-600 outline-none transition-all">
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-2">Heure de Sortie Prévue</label>
                        <input type="time" id="ass-heure-fin" class="w-full bg-slate-50 border-0 rounded-2xl px-8 py-5 font-black text-center text-4xl focus:ring-1 focus:ring-indigo-600 outline-none transition-all">
                    </div>
                </div>

                <div id="book-assignment-block" class="hidden space-y-4">
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-2">Ouvrage à Assigner</label>
                    <div class="relative">
                        <input type="text" id="ass-book-query" onclick="this.value=''" oninput="searchBooksAssignment(this.value)" placeholder="Titre du livre..." class="w-full bg-slate-50 border-0 rounded-2xl px-6 py-5 font-black text-sm uppercase focus:ring-1 focus:ring-indigo-600 outline-none">
                        <div id="ass-book-results" class="absolute left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 max-h-60 overflow-y-auto hidden"></div>
                        <input type="hidden" id="ass-book-id">
                    </div>
                </div>

                <div class="pt-6 space-y-4">
                    <button type="submit" class="w-full bg-slate-950 text-white py-6 rounded-2xl font-black text-[10px] uppercase tracking-[0.4em] shadow-xl italic hover:bg-slate-900 active:scale-95 transition-all">Valider l'Assignation</button>
                    <button type="button" onclick="closeAssignModal()" class="w-full text-[9px] font-black text-gray-400 uppercase text-center p-2 hover:text-gray-900 transition-colors">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    let assignmentMemberId = null; 

    function openAssignmentModal(data) {
        assignmentMemberId = data.member_id;
        document.getElementById('ass-session-id').value = data.id;
        document.getElementById('ass-photo').src = 'uploads/' + data.photo;
        document.getElementById('ass-name').innerText = data.nom + ' ' + data.postnom;
        document.getElementById('ass-plan').innerText = data.formule_abonnement;
        
        const isPC = !data.formule_abonnement.toLowerCase().includes('livre'); 
        document.getElementById('pc-assignment-block').classList.toggle('hidden', !isPC);
        document.getElementById('book-assignment-block').classList.toggle('hidden', isPC);
        
        const now = new Date(); const d = new Date(now.getTime() + 60*60*1000);
        document.getElementById('ass-heure-fin').value = d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
        
        document.getElementById('assign-modal').classList.remove('hidden');
    }

    function closeAssignModal() { document.getElementById('assign-modal').classList.add('hidden'); }

    function searchBooksAssignment(q) {
        if(q.length < 2) { document.getElementById('ass-book-results').classList.add('hidden'); return; }
        fetch('search-books?q=' + encodeURIComponent(q)).then(r => r.json()).then(books => {
            const res = document.getElementById('ass-book-results'); res.innerHTML = '';
            if(books.length > 0) {
                books.forEach(b => {
                    const i = document.createElement('div');
                    i.className = 'p-5 hover:bg-gray-50 flex items-center space-x-5 cursor-pointer border-b border-gray-50 last:border-0';
                    i.innerHTML = `<img src="uploads/${b.couverture}" class="w-10 h-14 rounded-lg object-cover grayscale"><div><p class="text-[11px] font-black uppercase text-gray-900 italic">${b.titre}</p><p class="text-[8px] font-bold text-gray-400 uppercase mt-1">#${b.id}</p></div>`;
                    i.onclick = () => { 
                        document.getElementById('ass-book-id').value = b.id; 
                        document.getElementById('ass-book-query').value = b.titre; 
                        res.classList.add('hidden'); 
                    };
                    res.appendChild(i);
                });
                res.classList.remove('hidden');
            } else { res.innerHTML = '<p class="p-5 text-[9px] uppercase font-black text-gray-300 italic text-center">Aucun ouvrage trouvé</p>'; res.classList.remove('hidden'); }
        });
    }

    document.getElementById('assign-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const p = new URLSearchParams();
        p.append('session_id', document.getElementById('ass-session-id').value);
        p.append('machine_code', document.getElementById('ass-machine').value);
        p.append('book_id', document.getElementById('ass-book-id').value);
        p.append('heure_fin_estimee', document.getElementById('ass-heure-fin').value);
        fetch('finalize-session', { method: 'POST', body: p }).then(r => r.json()).then(data => {
            if (data.status === 'success') location.reload(); else alert(data.message);
        });
    });
    </script>
</body>
</html>
