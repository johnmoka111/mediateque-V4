<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personnel | ECKA. MEDIATECH</title>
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
                <a href="members-list" class="hover:text-indigo-600 transition-colors">Membres</a>
                <a href="manage-machines" class="hover:text-indigo-600 transition-colors">Postes PC</a>
                <a href="library" class="hover:text-indigo-600 transition-colors">Bibliothèque</a>
                <a href="agents" class="text-indigo-600">Personnel</a>
            </nav>

            <div class="flex items-center space-x-4">
                <a href="scan" target="_blank" class="hidden sm:flex px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest italic shadow-xl shadow-slate-200">Lancer le Scan</a>
                <a href="logout" class="p-2.5 text-gray-400 hover:text-red-600 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 md:px-10 py-8 lg:py-12">
        <div class="flex items-center justify-between mb-12">
             <h2 class="text-xs font-black uppercase text-gray-400 tracking-[0.2em] italic">Gouvernance Staff</h2>
             <button onclick="toggleForm()" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-[9px] font-black uppercase tracking-widest italic shadow-xl">Nouvel Agent</button>
        </div>

        <div class="flex flex-col lg:flex-row gap-12 items-start">
             <div id="agent-form" class="hidden lg:block w-full lg:w-80 card p-8 lg:sticky lg:top-28">
                 <h3 class="text-xs font-black uppercase text-gray-400 tracking-widest mb-8 italic">Profil Agent</h3>
                 <form action="agent-save" method="POST" class="space-y-6">
                     <div>
                         <label class="block text-[8px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-2 italic">Nom</label>
                         <input type="text" name="nom_agent" required class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-black uppercase italic outline-none focus:ring-1 focus:ring-indigo-600">
                     </div>
                     <div>
                         <label class="block text-[8px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-2 italic">Login</label>
                         <input type="text" name="username" required class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-black uppercase italic outline-none focus:ring-1 focus:ring-indigo-600">
                     </div>
                     <div>
                         <label class="block text-[8px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-2 italic">Rôle</label>
                         <select name="role" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-black uppercase italic outline-none appearance-none">
                             <option value="Securite">Sécurité</option>
                             <option value="Gestionnaire">Gestionnaire</option>
                             <option value="Admin">Admin</option>
                         </select>
                     </div>
                     <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-black text-[9px] uppercase tracking-widest italic shadow-lg">Activer</button>
                 </form>
             </div>

             <div class="flex-1 w-full grid grid-cols-1 md:grid-cols-2 gap-6 pb-32">
                 <?php foreach($agents as $a): ?>
                 <div class="card p-8 flex items-center justify-between group">
                      <div class="flex items-center space-x-6">
                          <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-gray-400 font-black text-xl group-hover:bg-slate-950 group-hover:text-white transition-all uppercase"><?php echo substr($a['nom_agent'], 0, 1); ?></div>
                          <div>
                              <h4 class="text-[14px] font-black text-gray-950 uppercase italic tracking-tighter leading-none mb-1"><?php echo htmlspecialchars($a['nom_agent']); ?></h4>
                              <div class="flex items-center space-x-3"><span class="text-[8px] font-bold text-gray-300 uppercase tracking-widest">@<?php echo htmlspecialchars($a['username']); ?></span><span class="px-2 py-0.5 bg-indigo-50 text-indigo-500 rounded text-[7px] font-black uppercase italic"><?php echo $a['role']; ?></span></div>
                          </div>
                      </div>
                      <?php if($a['id'] != $_SESSION['user_id']): ?>
                      <a href="agent-delete?id=<?php echo $a['id']; ?>" class="w-10 h-10 bg-red-50 text-red-300 rounded-lg flex items-center justify-center hover:bg-red-500 hover:text-white transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></a>
                      <?php endif; ?>
                 </div>
                 <?php endforeach; ?>
             </div>
        </div>
    </main>

    <!-- Smartphone Footer Nav -->
    <nav class="sm:hidden fixed bottom-6 left-6 right-6 bg-slate-900/90 backdrop-blur-2xl border border-white/10 px-6 py-5 flex justify-between items-center z-[100] rounded-[2rem] shadow-2xl shadow-slate-950/50 mb-[env(safe-area-inset-bottom)]">
        <a href="dashboard" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg><span class="text-[7px] font-black uppercase mt-1">Live</span></a>
        <a href="members-list" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg><span class="text-[7px] font-black uppercase mt-1">Membres</span></a>
        <a href="scan" class="flex flex-col items-center -mt-10 group"><div class="w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center shadow-2xl border-4 border-slate-900"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div><span class="text-[7px] font-black uppercase mt-1 text-indigo-500">Scan QR</span></a>
        <a href="library" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg><span class="text-[7px] font-black uppercase mt-1">Lib</span></a>
        <a href="logout" class="text-rose-500 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg><span class="text-[7px] font-black uppercase mt-1">Exit</span></a>
    </nav>
    <div class="h-32 sm:hidden"></div>

    <script>
        function toggleForm() { document.getElementById('agent-form').classList.toggle('hidden'); }
    </script>
</body>
</html>
