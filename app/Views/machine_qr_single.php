<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Téléchargement QR Code | Poste <?php echo $code; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; background: #f8fafc; }
        .qr-card { width: 100mm; height: 140mm; background: white; border-radius: 4rem; padding: 10mm; text-align: center; box-shadow: 0 50px 100px -20px rgba(0,0,0,0.1); border: 1px solid #f1f5f9; }
        @media print {
            body { background: white; padding: 0; margin: 0; }
            .no-print { display: none; }
            .qr-card { box-shadow: none; border: 1px solid #eee; margin: 0 auto; }
        }
    </style>
</head>
<body>

    <div class="no-print fixed top-8 left-0 right-0 text-center">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] mb-4">Génération du PDF terminée</p>
        <div class="flex items-center justify-center space-x-4">
            <button onclick="window.print()" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-2xl">Imprimer / Sauver PDF</button>
            <button onclick="window.close()" class="bg-white text-slate-900 border border-slate-200 px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest">Fermer</button>
        </div>
    </div>

    <div class="qr-card">
        <div class="mt-8 mb-12">
             <div class="w-16 h-1 bg-slate-100 rounded-full mx-auto mb-10"></div>
             <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] mb-4">Médiathèque Management</p>
             <h1 class="text-4xl font-black text-slate-900 tracking-tighter uppercase italic leading-none">ECKA<span class="text-indigo-600">.</span></h1>
        </div>

        <div class="p-8 bg-slate-50 rounded-[3rem] inline-block mb-10 border-4 border-white shadow-inner">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?php echo $code; ?>" class="w-48 h-48">
        </div>

        <div class="space-y-2">
            <p class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.3em]">Identification du Poste</p>
            <h2 class="text-6xl font-black text-slate-900 tracking-tighter uppercase italic leading-none"><?php echo $code; ?></h2>
        </div>

        <div class="mt-16 pt-10 border-t border-slate-50">
            <p class="text-[8px] font-bold text-slate-300 uppercase tracking-widest italic">KWETU ART — TOUS DROITS RÉSERVÉS</p>
        </div>
    </div>

    <script>
        // Auto print and back
        window.onload = () => {
            // setTimeout(() => window.print(), 1000);
        };
    </script>
</body>
</html>
