<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaire Livres | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #0f172a; -webkit-font-smoothing: antialiased; }
        .card { background: white; border: 1px solid #e2e8f0; border-radius: 1.5rem; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .mx-auto { max-width: 100% !important; padding: 0 !important; }
            .card { border: none !important; shadow: none !important; }
            table { font-size: 10pt !important; }
            th { background-color: #000 !important; color: #fff !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body class="h-full">

    <!-- Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="library" class="no-print w-10 h-10 bg-slate-900 text-white rounded-xl flex items-center justify-center hover:bg-indigo-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div>
                    <h1 class="text-sm font-black uppercase tracking-widest leading-none">Inventaire Détaillé</h1>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1 italic">Catalogue de la médiathèque</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 no-print">
                 <button onclick="window.print()" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg italic">Imprimer la Liste</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-12">
        
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-4xl font-black text-gray-900 italic uppercase tracking-tighter">Répertoire Hub</h2>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mt-2">Vue Tabulaire</p>
            </div>
            <span class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl text-[10px] font-black uppercase tracking-widest italic"><?php echo count($books); ?> Ouvrages en stock</span>
        </div>

        <div class="card overflow-hidden shadow-xl shadow-slate-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950 text-white uppercase text-[9px] font-black tracking-widest italic">
                            <th class="px-8 py-5">ID</th>
                            <th class="px-8 py-5">Couverture</th>
                            <th class="px-8 py-5">Titre de l'ouvrage</th>
                            <th class="px-8 py-5">Catégorie / Genre</th>
                            <th class="px-8 py-5">Référence Édition</th>
                            <th class="px-8 py-5">Statut</th>
                            <th class="px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach($books as $b): ?>
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-8 py-5 text-[10px] font-black text-indigo-600">#<?php echo str_pad($b['id'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td class="px-8 py-5">
                                <div class="w-12 h-16 rounded-lg bg-gray-100 overflow-hidden border border-gray-100 shadow-sm">
                                    <img src="uploads/<?php echo $b['couverture']; ?>" alt="" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all">
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-[11px] font-black text-slate-900 uppercase italic leading-tight"><?php echo htmlspecialchars($b['titre']); ?></p>
                                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest mt-1">Acquis le 2026</p>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-500 rounded-md text-[8px] font-black uppercase italic"><?php echo htmlspecialchars($b['type']); ?></span>
                            </td>
                            <td class="px-8 py-5 text-[10px] font-bold text-gray-500 uppercase"><?php echo htmlspecialchars($b['numero_edition'] ?: '---'); ?></td>
                            <td class="px-8 py-5">
                                <span class="px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg text-[9px] font-black uppercase italic"><?php echo $b['status']; ?></span>
                            </td>
                            <td class="px-8 py-5 text-right space-x-2">
                                <a href="book-delete?id=<?php echo $b['id']; ?>" onclick="return confirm('Supprimer ce livre ?')" class="p-2 text-gray-300 hover:text-red-600 transition-colors">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if(empty($books)): ?>
            <div class="p-24 text-center italic">
                <p class="text-[10px] font-black text-gray-300 uppercase tracking-[0.3em]">Le catalogue est actuellement vide</p>
            </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>
