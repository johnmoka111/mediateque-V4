<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #0f172a; -webkit-font-smoothing: antialiased; }
    </style>
</head>
<body class="h-full italic">

    <header class="bg-white border-b border-gray-100 h-20 flex items-center px-6">
        <a href="e-library" class="w-10 h-10 bg-slate-900 text-white rounded-xl flex items-center justify-center hover:bg-indigo-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="ml-4 text-sm font-black uppercase tracking-widest">Édition du Profil</h1>
    </header>

    <main class="mx-auto max-w-2xl px-6 py-12">
        <div class="bg-white rounded-[2.5rem] border border-gray-100 p-8 sm:p-12 shadow-2xl shadow-slate-200">
            
            <div class="flex flex-col items-center mb-12">
                <div class="relative group">
                    <img id="preview" src="uploads/<?php echo $member['photo']; ?>" class="w-32 h-32 rounded-[2.5rem] object-cover ring-8 ring-indigo-50 shadow-xl">
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20 rounded-[2.5rem]">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                    </div>
                </div>
                <h2 class="mt-6 text-2xl font-black text-gray-900 uppercase italic"><?php echo $member['nom'] . ' ' . $member['postnom']; ?></h2>
                <span class="text-[9px] font-black text-indigo-600 uppercase tracking-widest bg-indigo-50 px-4 py-1.5 rounded-full mt-2 italic"><?php echo $member['categorie']; ?></span>
            </div>

            <form action="member-profile-update" method="POST" enctype="multipart/form-data" class="space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-4 ml-2 italic tracking-widest">Mon Nom</label>
                        <input type="text" name="nom" value="<?php echo htmlspecialchars($member['nom']); ?>" required class="w-full bg-slate-50 border-0 rounded-2xl px-8 py-5 font-bold text-sm focus:ring-1 focus:ring-indigo-600 outline-none uppercase">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-4 ml-2 italic tracking-widest">Mon Postnom</label>
                        <input type="text" name="postnom" value="<?php echo htmlspecialchars($member['postnom']); ?>" required class="w-full bg-slate-50 border-0 rounded-2xl px-8 py-5 font-bold text-sm focus:ring-1 focus:ring-indigo-600 outline-none uppercase">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-4 ml-2 italic tracking-widest">Changer ma photo</label>
                    <input type="file" name="photo" accept="image/*" onchange="previewImage(this)" class="block w-full text-[9px] text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-slate-900 file:text-white hover:file:bg-indigo-600 transition-all">
                </div>

                <div class="pt-6 border-t border-gray-50">
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-4 ml-2 italic tracking-widest">Modifier le mot de passe</label>
                    <input type="password" name="new_password" placeholder="Laissez vide pour ne pas changer" class="w-full bg-slate-50 border-0 rounded-2xl px-8 py-5 font-bold text-sm focus:ring-1 focus:ring-indigo-600 outline-none">
                    <p class="text-[8px] text-gray-400 mt-3 px-2 italic uppercase font-bold">Conseil : Utilisez un code que vous seul connaissez (plus sûr que votre téléphone).</p>
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white py-6 rounded-3xl font-black text-[10px] uppercase tracking-[0.4em] shadow-2xl shadow-indigo-100 hover:bg-slate-950 transition-all italic mt-8">Sauvegarder les modifications</button>
            </form>
        </div>
    </main>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
