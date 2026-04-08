<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Poste | MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Outfit', sans-serif; } </style>
</head>
<body class="h-full font-sans text-gray-900 bg-gray-50/50">
<div class="min-h-full">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-5xl px-8 flex h-16 items-center justify-between">
            <a href="machines" class="flex items-center text-indigo-600 font-black text-[10px] uppercase tracking-widest hover:translate-x-1 transition-transform group">
                <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Retour Parc
            </a>
            <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest leading-none">Modifier Machine</div>
        </div>
    </nav>

    <main class="mx-auto max-w-2xl py-16 px-8">
        <div class="bg-white shadow-2xl rounded-[3.5rem] border border-gray-100 overflow-hidden relative">
            <div class="px-12 py-10">
                <div class="flex items-center space-x-6 mb-12">
                    <div class="w-16 h-16 bg-amber-50 text-amber-600 rounded-[1.8rem] flex items-center justify-center shadow-inner">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter leading-none mb-1">Modifier Poste</h1>
                        <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest">Code Actuel: <?php echo $machine['code']; ?></p>
                    </div>
                </div>

                <form action="machine-update" method="POST" enctype="multipart/form-data" class="space-y-8">
                    <input type="hidden" name="old_code" value="<?php echo $machine['code']; ?>">
                    
                    <div class="space-y-8">
                        <!-- Photo -->
                        <div class="flex flex-col items-center">
                            <div class="relative group cursor-pointer" onclick="document.getElementById('photo-input').click()">
                                <img id="preview" src="uploads/<?php echo $machine['photo'] ?: 'machine_default.png'; ?>" class="w-64 h-48 rounded-[2.5rem] object-cover border-8 border-white shadow-2xl group-hover:brightness-90 transition-all ring-1 ring-black/5">
                                <div class="absolute inset-x-0 bottom-4 flex justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="px-6 py-2 bg-black/60 backdrop-blur-md rounded-full text-white text-[10px] font-black uppercase tracking-widest flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg> Modifier Photo
                                    </div>
                                </div>
                            </div>
                            <input id="photo-input" name="photo" type="file" class="hidden" onchange="handlePreview(event)">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest px-4">Code Machine</label>
                            <input type="text" name="code" value="<?php echo $machine['code']; ?>" required class="w-full bg-gray-50 border-2 border-transparent rounded-[2rem] px-8 py-5 focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-black text-gray-900 uppercase">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest px-4">Désignation / Libellé</label>
                            <input type="text" name="label" value="<?php echo $machine['label']; ?>" required class="w-full bg-gray-50 border-2 border-transparent rounded-[2rem] px-8 py-5 focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-bold text-gray-900">
                        </div>
                    </div>

                    <div class="pt-8 flex flex-col md:flex-row gap-4">
                        <button type="submit" class="flex-1 bg-indigo-600 text-white py-6 rounded-[2.5rem] font-black text-[11px] uppercase tracking-[0.4em] shadow-2xl shadow-indigo-100 hover:scale-[1.02] active:scale-95 transition-all">Enregistrer modifications</button>
                        <a href="machines" class="px-8 py-6 rounded-[2.5rem] font-black text-[10px] uppercase tracking-[0.2em] border-2 border-gray-100 text-gray-400 hover:bg-gray-100 hover:text-gray-900 transition-all text-center">Annuler</a>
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
