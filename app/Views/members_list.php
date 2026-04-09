<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membres | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; -webkit-font-smoothing: antialiased; background: #f8fafc; }
        .card { border: 1px solid #e2e8f0; border-radius: 1.5rem; background: white; }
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
                <a href="members-list" class="text-indigo-600">Membres</a>
                <a href="manage-machines" class="hover:text-indigo-600 transition-colors">Postes PC</a>
                <a href="library" class="hover:text-indigo-600 transition-colors">Bibliothèque</a>
                <a href="agents" class="hover:text-indigo-600 transition-colors">Personnel</a>
            </nav>

            <div class="flex items-center space-x-4">
                <a href="scan" target="_blank" class="hidden sm:flex px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest italic shadow-xl shadow-slate-200">Lancer le Scan</a>
                <a href="logout" class="p-2.5 text-gray-400 hover:text-red-600 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 md:px-10 py-8 lg:py-12">
        <div class="flex items-center justify-between mb-8">
             <h2 class="text-xs font-black uppercase text-gray-400 tracking-[0.2em] italic">Annuaire Membres</h2>
             <div class="flex items-center space-x-4">
                  <input type="text" id="member-search" placeholder="RECHERCHE..." class="bg-white border border-gray-100 rounded-xl px-4 py-2 text-[9px] font-black uppercase tracking-widest outline-none shadow-sm w-48 italic text-slate-900">
                  <a href="enroll" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-[9px] font-black uppercase tracking-widest italic shadow-xl">Ajouter</a>
             </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
             <form id="bulk-form" action="bulk-delete-members" method="POST">
                 <div class="overflow-x-auto">
                      <table class="w-full text-left italic border-collapse">
                           <thead>
                               <tr class="bg-slate-50/50">
                                   <th class="px-6 py-4 w-10 text-center"><input type="checkbox" id="check-all-desktop" class="w-4 h-4 rounded border-gray-300"></th>
                                   <th class="px-6 py-4 text-[9px] font-black text-gray-400 uppercase tracking-widest leading-none">Identité</th>
                                   <th class="px-6 py-4 text-[9px] font-black text-gray-400 uppercase tracking-widest leading-none text-center">Catégorie</th>
                                   <th class="px-6 py-4 text-[9px] font-black text-gray-400 uppercase tracking-widest leading-none text-right">Action</th>
                               </tr>
                           </thead>
                           <tbody class="divide-y divide-gray-50 uppercase">
                               <?php foreach($members as $m): ?>
                               <tr class="hover:bg-gray-50/50 transition-colors member-row" data-name="<?php echo strtolower($m['nom'] . ' ' . $m['postnom']); ?>">
                                   <td class="px-6 py-6 text-center"><input type="checkbox" name="ids[]" value="<?php echo $m['id']; ?>" class="member-check w-4 h-4 rounded"></td>
                                   <td class="px-6 py-6 flex items-center space-x-4">
                                        <img src="uploads/<?php echo $m['photo']; ?>" class="w-10 h-10 rounded-xl object-cover grayscale">
                                        <div><p class="text-[12px] font-black text-gray-950 leading-none mb-1"><?php echo $m['nom'] . ' ' . $m['postnom']; ?></p><p class="text-[8px] text-gray-400 font-bold tracking-widest">ID: <?php echo $m['universal_id']; ?></p></div>
                                   </td>
                                   <td class="px-6 py-6 text-center"><span class="px-3 py-1 bg-slate-900 text-white rounded-lg text-[8px] font-black"><?php echo $m['categorie']; ?></span></td>
                                   <td class="px-6 py-6 text-right">
                                        <a href="member-view?id=<?php echo $m['id']; ?>" class="p-2 text-gray-300 hover:text-indigo-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></a>
                                   </td>
                               </tr>
                               <?php endforeach; ?>
                           </tbody>
                      </table>
                 </div>
             </form>
        </div>
    </main>

    <!-- Smartphone Footer Nav -->
    <nav class="sm:hidden fixed bottom-6 left-6 right-6 bg-slate-900/90 backdrop-blur-2xl border border-white/10 px-6 py-5 flex justify-between items-center z-[100] rounded-[2rem] shadow-2xl shadow-slate-950/50 mb-[env(safe-area-inset-bottom)]">
        <a href="dashboard" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg><span class="text-[7px] font-black uppercase mt-1">Live</span></a>
        <a href="members-list" class="text-indigo-500 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg><span class="text-[7px] font-black uppercase mt-1">Membres</span></a>
        <a href="scan" class="flex flex-col items-center -mt-10 group"><div class="w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center shadow-2xl border-4 border-slate-900"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div><span class="text-[7px] font-black uppercase mt-1 text-indigo-500">Scan QR</span></a>
        <a href="library" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg><span class="text-[7px] font-black uppercase mt-1">Lib</span></a>
        <a href="logout" class="text-rose-500 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg><span class="text-[7px] font-black uppercase mt-1">Exit</span></a>
    </nav>
    <div class="h-32 sm:hidden"></div>

    <script>
        const s = document.getElementById('member-search'); const rows = document.querySelectorAll('.member-row');
        s?.addEventListener('input', () => { const q = s.value.toLowerCase(); rows.forEach(r => r.style.display = r.dataset.name.includes(q) ? '' : 'none'); });
    </script>
</body>
</html>
