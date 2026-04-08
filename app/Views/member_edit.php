<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise à jour | MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Outfit', sans-serif; } </style>
</head>
<body class="h-full font-sans text-gray-900 bg-gray-50/50">
<div class="min-h-full">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-5xl px-8 flex h-16 items-center justify-between">
            <a href="member-view?h=<?php echo \App\Core\Security::hashId($member['id']); ?>" class="flex items-center text-indigo-600 font-black text-[10px] uppercase tracking-widest hover:translate-x-1 transition-transform group">
                <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Retour Profil
            </a>
            <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Édition Identité</div>
        </div>
    </nav>

    <main class="mx-auto max-w-3xl py-16 px-8">
        <div class="bg-white shadow-2xl rounded-[3.5rem] border border-gray-100 overflow-hidden relative">
            <div class="px-12 py-10">
                <div class="flex items-center space-x-6 mb-12">
                    <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-[1.8rem] flex items-center justify-center shadow-inner">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter leading-none mb-1">Modifier Membre</h1>
                        <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest">Identifiant: <?php echo str_pad($member['id'], 5, '0', STR_PAD_LEFT); ?></p>
                    </div>
                </div>

                <form action="member-update" method="POST" enctype="multipart/form-data" class="space-y-10">
                    <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                    
                    <div class="flex flex-col md:flex-row gap-12 items-start px-4">
                        <!-- Photo Section -->
                        <div class="w-full md:w-1/3 flex flex-col items-center">
                            <div class="relative group cursor-pointer" onclick="document.getElementById('photo-input').click()">
                                <img id="preview" src="uploads/<?php echo $member['photo']; ?>" class="w-48 h-48 rounded-[3rem] object-cover border-8 border-white shadow-2xl group-hover:brightness-90 transition-all">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="p-3 bg-black/60 backdrop-blur-md rounded-full text-white shadow-xl">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                                    </div>
                                </div>
                            </div>
                            <input id="photo-input" name="photo" type="file" class="hidden" onchange="handlePreview(event)">
                            <p class="mt-4 text-[9px] font-black text-gray-400 uppercase tracking-widest text-center">Cliquer pour<br>changer la photo</p>
                        </div>

                        <!-- Data Section -->
                        <div class="flex-1 space-y-8 w-full">
                            <div class="relative group">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest px-4">Nom de famille</label>
                                <input type="text" name="nom" required value="<?php echo $member['nom']; ?>" class="w-full bg-gray-50 border-2 border-transparent rounded-[2rem] px-8 py-5 focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-black text-gray-900">
                            </div>

                            <div class="relative group">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest px-4">Catégorie</label>
                                <div class="relative">
                                    <select name="categorie" class="w-full bg-gray-50 border-2 border-transparent rounded-[2rem] px-8 py-5 focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none appearance-none transition-all font-black text-gray-900">
                                        <option <?php echo $member['categorie'] == 'Artiste' ? 'selected' : ''; ?>>Artiste</option>
                                        <option <?php echo $member['categorie'] == 'Étudiant' ? 'selected' : ''; ?>>Étudiant</option>
                                        <option <?php echo $member['categorie'] == 'Chercheur' ? 'selected' : ''; ?>>Chercheur</option>
                                        <option <?php echo $member['categorie'] == 'Autre' ? 'selected' : ''; ?>>Autre</option>
                                    </select>
                                    <div class="absolute right-8 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>

                            <div class="relative group">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest px-4">Statut de l'Accès</label>
                                <div class="relative">
                                    <select name="status" class="w-full bg-gray-50 border-2 border-transparent rounded-[2rem] px-8 py-5 focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none appearance-none transition-all font-black text-gray-900">
                                        <option <?php echo $member['status'] == 'Actif' ? 'selected' : ''; ?>>Actif</option>
                                        <option <?php echo $member['status'] == 'Inactif' ? 'selected' : ''; ?>>Inactif</option>
                                        <option <?php echo $member['status'] == 'Suspendu' ? 'selected' : ''; ?>>Suspendu</option>
                                    </select>
                                    <div class="absolute right-8 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-10">
                        <button type="submit" class="w-full bg-black text-white py-7 rounded-[2.5rem] font-black text-[11px] uppercase tracking-[0.4em] shadow-2xl shadow-gray-200 hover:scale-105 active:scale-95 transition-all">Enregistrer modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<script>
    function handlePreview(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('preview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
</body>
</html>
