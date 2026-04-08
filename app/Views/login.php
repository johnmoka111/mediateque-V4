<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | MEDIATECH ROOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Outfit', sans-serif; } </style>
</head>
<body class="h-full flex items-center justify-center p-6 bg-gray-50 overflow-hidden font-sans">
    <!-- Animated Backdrop (Soft) -->
    <div class="fixed inset-0 opacity-5 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-500 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-amber-500 rounded-full blur-[120px] animate-pulse delay-1000"></div>
    </div>

    <div class="w-full max-w-sm bg-white/80 border border-white shadow-2xl rounded-[3.5rem] p-12 backdrop-blur-3xl relative z-10 transition-all duration-500">
        <div class="text-center mb-10">
            <div class="w-20 h-20 bg-indigo-600 rounded-[2rem] flex items-center justify-center mx-auto mb-6 shadow-xl shadow-indigo-100 rotate-3">
                <img src="assets/logo.png" class="h-10 w-auto brightness-0 invert" alt="ECKA Logo">
            </div>
            <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tighter mb-1">Kwetu Art</h1>
            <p class="text-[9px] font-black text-indigo-400 uppercase tracking-[0.3em]">Mediatech Room Logic</p>
        </div>

        <form action="post-login" method="POST" class="space-y-8">
            <div class="space-y-2">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-4">Identifiant</label>
                <div class="relative group">
                    <div class="absolute left-6 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-600 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <input type="text" name="username" required placeholder="admin" class="w-full bg-gray-50 border-2 border-transparent rounded-[1.8rem] pl-16 pr-8 py-5 focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all text-sm font-black text-gray-900 placeholder-gray-300">
                </div>
            </div>
            <div class="space-y-2">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-4">Code d'accès</label>
                <div class="relative group">
                    <div class="absolute left-6 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-600 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full bg-gray-50 border-2 border-transparent rounded-[1.8rem] pl-16 pr-8 py-5 focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all text-sm font-black text-gray-900 placeholder-gray-300">
                </div>
            </div>
            
            <button type="submit" class="w-full bg-indigo-600 text-white py-6 rounded-[2rem] font-black text-[11px] uppercase tracking-[0.4em] shadow-2xl shadow-indigo-100 hover:scale-[1.03] active:scale-95 transition-all">Authetifier</button>
        </form>
    </div>

    <style>
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .animate-shake { animation: shake 0.2s ease-in-out 0s 2; }
    </style>
</body>
</html>
