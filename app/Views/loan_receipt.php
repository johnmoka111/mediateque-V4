<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>REÇU D'EMPRUNT - MEDIATECH ROOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .receipt-container { border: none; shadow: none; }
        }
    </style>
</head>
<body class="bg-gray-100 py-10 print:py-0">

    <div class="max-w-2xl mx-auto bg-white border border-gray-200 shadow-2xl rounded-3xl overflow-hidden receipt-container">
        <!-- Header -->
        <div class="bg-black text-white px-10 py-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black uppercase tracking-tighter">MEDIATECH ROOM</h1>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Autorisation de Sortie d'Ouvrage</p>
            </div>
            <div class="text-right">
                <p class="text-[9px] font-black text-amber-400 uppercase tracking-widest">N° Reçu</p>
                <p class="text-xl font-black">#LOAN-<?php echo str_pad($loan['id'], 5, '0', STR_PAD_LEFT); ?></p>
            </div>
        </div>

        <div class="p-10 space-y-10">
            <!-- Member Info -->
            <div class="flex items-start justify-between">
                <div class="space-y-4">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Emprunteur</p>
                        <p class="text-lg font-black text-gray-900 uppercase tracking-tight"><?php echo $loan['nom'] . ' ' . $loan['postnom']; ?></p>
                        <p class="text-xs font-bold text-indigo-600"><?php echo $loan['universal_id']; ?></p>
                    </div>
                </div>
                <img src="uploads/<?php echo $loan['couverture']; ?>" class="w-24 h-32 rounded-xl object-cover shadow-2xl ring-4 ring-gray-50">
            </div>

            <!-- Book Details -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100">
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Ouvrage</p>
                        <p class="text-sm font-black text-gray-800 uppercase"><?php echo $loan['titre']; ?></p>
                        <p class="text-[10px] text-gray-500 mt-1 italic">Edition: <?php echo $loan['numero_edition']; ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Date d'emprunt</p>
                        <p class="text-sm font-black text-gray-800"><?php echo date('d/m/Y H:i', strtotime($loan['date_emprunt'])); ?></p>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-dashed border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black text-rose-500 uppercase tracking-widest mb-1">Date de retour prévue</p>
                            <p class="text-2xl font-black text-rose-600"><?php echo date('d/m/Y', strtotime($loan['date_retour_prevue'])); ?></p>
                        </div>
                        <div class="text-right">
                             <div class="w-16 h-16 border-2 border-gray-300 rounded-lg flex items-center justify-center">
                                 <span class="text-[8px] font-black text-gray-300 uppercase rotate-45">Sceau</span>
                             </div>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-[9px] text-gray-400 text-center italic leading-relaxed uppercase font-bold tracking-widest pt-4">
                Ce reçu certifie que l'ouvrage ci-dessus a été autorisé à quitter la salle médiathèque.<br>
                Tout retard ou dégradation entraînera des sanctions.
            </p>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 border-t border-gray-100 p-8 flex justify-center space-x-4 no-print">
            <button onclick="window.print()" class="bg-black text-white px-10 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl hover:scale-105 active:scale-95 transition-all">Imprimer le Reçu</button>
            <a href="dashboard" class="px-10 py-4 rounded-2xl font-black text-[10px] text-gray-400 uppercase tracking-widest hover:text-gray-900 transition-all">Retour</a>
        </div>
    </div>

</body>
</html>
