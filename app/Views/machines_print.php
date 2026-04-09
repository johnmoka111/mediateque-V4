<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Impression QR Codes Machines | MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; margin: 0; }
            .a4-page { width: 210mm; min-height: 297mm; padding: 10mm; margin: 0; shadow: none; }
        }
        .a4-page { width: 210mm; min-height: 297mm; padding: 20mm; margin: 2rem auto; background: white; box-shadow: 0 0 50px rgba(0,0,0,0.1); }
        .qr-card { width: 60mm; height: 80mm; border: 1px solid #eee; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 5mm; }
    </style>
</head>
<body class="bg-gray-100">

    <div class="no-print fixed top-6 right-6 flex space-x-4">
        <button onclick="window.print()" class="bg-black text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-2xl transition-all active:scale-95">Imprimer (A4)</button>
        <button onclick="window.history.back()" class="bg-white text-gray-400 px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest border border-gray-200">Retour</button>
    </div>

    <div class="a4-page grid grid-cols-3 gap-6">
        <?php foreach($machines as $m): ?>
            <div class="qr-card rounded-3xl text-center">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-400 mb-4">Poste Médiathèque</p>
                <div class="p-4 bg-white border-2 border-slate-900 rounded-[2rem] mb-4">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo $m['code']; ?>" class="w-24 h-24">
                </div>
                <h3 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic leading-none mb-1"><?php echo $m['code']; ?></h3>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest"><?php echo $m['label']; ?></p>
                <div class="mt-4 pt-4 border-t border-slate-50 w-full text-center">
                    <p class="text-[8px] font-black text-indigo-600 uppercase tracking-widest italic">ECKA. MEDIATECH</p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
