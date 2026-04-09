<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Impression QR Codes Livres | A4 | MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; margin: 0; background: white; }
            .a4-page { width: 210mm; min-height: 297mm; padding: 10mm; margin: 0; shadow: none; border: none; }
        }
        .a4-page { width: 210mm; min-height: 297mm; padding: 15mm; margin: 2rem auto; background: white; box-shadow: 0 0 50px rgba(0,0,0,0.1); border: 1px solid #eee; }
        .qr-card { width: 45mm; height: 60mm; border: 1px dashed #e2e8f0; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 3mm; position: relative; }
    </style>
</head>
<body class="bg-gray-100">

    <div class="no-print fixed top-6 right-6 flex space-x-4">
        <button onclick="window.print()" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-2xl transition-all active:scale-95">Lancer l'impression A4</button>
        <button onclick="window.history.back()" class="bg-white text-gray-400 px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest border border-gray-200">Retour</button>
    </div>

    <div class="a4-page grid grid-cols-4 gap-4">
        <?php foreach($books as $b): ?>
            <?php 
                $token = !empty($b['qr_token']) ? $b['qr_token'] : 'BK_'.$b['id'];
                $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=" . urlencode($token);
            ?>
            <div class="qr-card text-center italic">
                <p class="text-[7px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 leading-none">BIBLIOTHÈQUE ECKA</p>
                
                <div class="p-2 bg-white border border-gray-100 rounded-xl mb-3">
                    <img src="<?php echo $qrUrl; ?>" class="w-20 h-20">
                </div>
                
                <h3 class="text-[10px] font-black text-slate-950 uppercase tracking-tighter leading-tight mb-1 truncate px-2 w-full"><?php echo htmlspecialchars($b['titre']); ?></h3>
                <p class="text-[8px] font-bold text-indigo-500 uppercase tracking-widest leading-none">#<?php echo str_pad($b['id'], 4, '0', STR_PAD_LEFT); ?></p>
                
                <div class="absolute bottom-2">
                    <p class="text-[6px] font-black text-gray-300 uppercase tracking-widest leading-none italic">MEDIATECH ROOM 2026</p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
