<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil | ECKA. MEDIATECH</title>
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
    $adminName = $user['nom_agent'] ?? $_SESSION['nom_agent'] ?? 'Admin';
    $username = $user['username'] ?? $_SESSION['username'] ?? '';
    $roleLabel = $user['role'] ?? $_SESSION['role'] ?? 'SuperAdmin';
    $adminPhoto = $user['photo'] ?? $_SESSION['photo'] ?? 'default_admin.png';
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
            
            <nav class="hidden md:flex items-center space-x-8 text-[9px] font-black uppercase tracking-widest text-gray-400 border-l border-gray-100 pl-8">
                <a href="dashboard" class="hover:text-indigo-600 transition-colors">Vue d'ensemble</a>
                <a href="members-list" class="hover:text-indigo-600 transition-colors">Membres</a>
                <a href="manage-machines" class="hover:text-indigo-600 transition-colors">Postes PC</a>
                <a href="library" class="hover:text-indigo-600 transition-colors">Bibliothèque</a>
            </nav>

            <div class="flex items-center space-x-4">
                <div class="hidden sm:block text-right">
                     <p class="text-[10px] font-black uppercase leading-none mb-1"><?php echo $adminName; ?></p>
                     <p class="text-[7px] font-bold text-indigo-600 uppercase tracking-widest"><?php echo $roleLabel; ?></p>
                </div>
                <div class="w-10 h-10 rounded-xl overflow-hidden shadow-sm border border-gray-100">
                    <?php if($adminPhoto && $adminPhoto !== 'default_admin.png'): ?>
                         <img src="<?php echo $uploadDir . $adminPhoto; ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                         <div class="w-full h-full bg-slate-900 text-white flex items-center justify-center font-black text-xs uppercase italic"><?php echo substr($adminName, 0, 1); ?></div>
                    <?php endif; ?>
                </div>
                <a href="logout" class="p-2.5 text-gray-400 hover:text-red-600 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 md:px-10 py-8 lg:py-16">
        <div class="flex items-center justify-between mb-16">
             <h2 class="text-xs font-black uppercase text-gray-400 tracking-[0.2em] italic">Mon Profil</h2>
             <?php if(isset($_GET['success'])): ?>
                  <div class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[8px] font-black uppercase italic animate-pulse">Mis à jour</div>
             <?php endif; ?>
        </div>

        <form action="admin-profile-update" method="POST" enctype="multipart/form-data">
             <div class="flex flex-col md:flex-row items-center md:items-start gap-12 mb-16">
                  <div class="relative group">
                       <div class="w-32 h-32 lg:w-40 lg:h-40 rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                            <?php if($adminPhoto && $adminPhoto !== 'default_admin.png'): ?>
                                 <img src="<?php echo $uploadDir . $adminPhoto; ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                 <div class="w-full h-full bg-slate-900 flex items-center justify-center text-white text-4xl font-black italic uppercase"><?php echo substr($adminName, 0, 1); ?></div>
                            <?php endif; ?>
                       </div>
                       <label class="absolute -bottom-2 -right-2 w-10 h-10 bg-indigo-600 text-white rounded-xl shadow-xl flex items-center justify-center cursor-pointer border-4 border-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <input type="file" name="photo" class="hidden" onchange="this.form.submit()">
                       </label>
                  </div>
                  <div class="text-center md:text-left pt-6 lg:pt-10">
                       <h2 class="text-4xl font-black text-gray-950 uppercase italic tracking-tighter leading-none mb-4"><?php echo $adminName; ?></h2>
                       <div class="inline-flex items-center px-4 py-1.5 bg-slate-900 text-white text-[8px] font-black uppercase tracking-widest rounded-lg italic"><?php echo $roleLabel; ?> System</div>
                  </div>
             </div>

             <div class="card p-10 space-y-10">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                       <div class="space-y-3">
                            <label class="text-[8px] font-black text-gray-400 uppercase tracking-widest ml-2 italic">Nom complet</label>
                            <input type="text" name="nom_agent" value="<?php echo htmlspecialchars($adminName); ?>" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-black uppercase italic outline-none focus:ring-1 focus:ring-indigo-600" required>
                       </div>
                       <div class="space-y-3">
                            <label class="text-[8px] font-black text-gray-400 uppercase tracking-widest ml-2 italic">Identifiant</label>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" autocomplete="username" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-black uppercase italic outline-none focus:ring-1 focus:ring-indigo-600" required>
                       </div>
                  </div>

                  <div class="pt-8 border-t border-gray-100 flex flex-col md:flex-row items-end gap-10">
                       <div class="w-full md:flex-1 space-y-3">
                            <label class="text-[8px] font-black text-gray-400 uppercase tracking-widest ml-2 italic">Code d'accès</label>
                            <input type="password" name="new_password" placeholder="••••••••" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-black outline-none focus:ring-1 focus:ring-indigo-600">
                       </div>
                       <button type="submit" class="w-full md:w-auto px-10 py-3 bg-indigo-600 text-white rounded-xl font-black text-[9px] uppercase tracking-[0.2em] italic shadow-lg">Sauvegarder</button>
                  </div>
             </div>
        </form>
    </main>

    <!-- Smartphone Footer Nav -->
    <nav class="sm:hidden fixed bottom-6 left-6 right-6 bg-slate-900/90 backdrop-blur-2xl border border-white/10 px-6 py-5 flex justify-between items-center z-[100] rounded-[2rem] shadow-2xl shadow-slate-950/50 mb-[env(safe-area-inset-bottom)]">
        <a href="dashboard" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg><span class="text-[7px] font-black uppercase mt-1">Live</span></a>
        <a href="members-list" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg><span class="text-[7px] font-black uppercase mt-1">Membres</span></a>
        <a href="scan" class="flex flex-col items-center -mt-10 group"><div class="w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center shadow-2xl border-4 border-slate-900"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div><span class="text-[7px] font-black uppercase mt-1 text-indigo-500">Scan QR</span></a>
        <a href="library" class="text-slate-400 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg><span class="text-[7px] font-black uppercase mt-1">Lib</span></a>
        <a href="admin-profile" class="text-indigo-500 flex flex-col items-center group"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg><span class="text-[7px] font-black uppercase mt-1">Moi</span></a>
    </nav>
    <div class="h-32 sm:hidden"></div>
</body>
</html>
