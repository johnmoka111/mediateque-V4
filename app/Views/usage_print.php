<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport d'Activité | ECKA. MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background: white; color: #0f172a; padding: 20mm; }
        table { width: 100%; border-collapse: collapse; margin-top: 10mm; }
        th { background: #0f172a !important; color: white !important; padding: 12px; text-transform: uppercase; font-size: 9px; letter-spacing: 0.1em; -webkit-print-color-adjust: exact; }
        td { border-bottom: 1px solid #e2e8f0; padding: 10px; font-size: 10px; font-weight: 500; }
        .no-print { display: flex; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print fixed top-6 right-6 flex space-x-4 z-50">
        <button onclick="window.print()" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-2xl">Lancer l'impression A4</button>
        <button onclick="window.close()" class="bg-white text-gray-400 px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest border border-gray-200">Fermer</button>
    </div>

    <!-- Header Report -->
    <div class="flex items-center justify-between border-b-2 border-slate-900 pb-8 mb-10">
        <div class="flex items-center space-x-6">
            <img src="assets/logo.png" class="h-16 w-auto">
            <div>
                <h1 class="text-2xl font-black uppercase tracking-tighter">Rapport d'Activité</h1>
                <p class="text-[10px] font-black text-indigo-600 uppercase tracking-widest italic"><?php echo $typeLabel; ?> - ECKA MEDIATEQUE</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-[9px] font-black text-gray-400 uppercase mb-1">Date d'édition</p>
            <p class="text-sm font-black italic"><?php echo date('d/m/Y H:i'); ?></p>
        </div>
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-3 gap-8 bg-slate-50 p-8 rounded-3xl mb-12">
        <div>
            <p class="text-[9px] font-black text-gray-400 uppercase mb-2 tracking-widest">Total Sessions</p>
            <p class="text-2xl font-black italic"><?php echo count($rows); ?></p>
        </div>
        <div>
            <p class="text-[9px] font-black text-gray-400 uppercase mb-2 tracking-widest">Membres Actifs</p>
            <p class="text-2xl font-black italic"><?php echo count(array_unique(array_column($rows, 'member_id'))); ?></p>
        </div>
        <div>
            <p class="text-[9px] font-black text-gray-400 uppercase mb-2 tracking-widest">Période du</p>
            <p class="text-xs font-black italic"><?php echo date('d/m/Y', strtotime($dateStart)); ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-left">Membre / Adherent</th>
                <th>Poste</th>
                <th>Date</th>
                <th>Entrée</th>
                <th>Sortie</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($rows as $r): ?>
            <tr class="uppercase">
                <td class="font-black text-slate-900"><?php echo htmlspecialchars($r['nom'] . ' ' . $r['postnom']); ?></td>
                <td class="text-center font-bold text-gray-500"><?php echo $r['machine_number'] ?: 'LIVRE'; ?></td>
                <td class="text-center"><?php echo date('d/m/y', strtotime($r['date_session'])); ?></td>
                <td class="text-center"><?php echo substr($r['heure_debut'], 11, 5); ?></td>
                <td class="text-center"><?php echo $r['heure_fin'] ? substr($r['heure_fin'], 11, 5) : '--:--'; ?></td>
                <td class="text-center font-black italic text-[9px]"><?php echo $r['statut_session']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Signature Block -->
    <div class="mt-20 grid grid-cols-2 gap-20 text-center">
        <div>
            <p class="text-[10px] font-black uppercase mb-16 underline decoration-indigo-500 underline-offset-4">La Direction</p>
            <p class="text-[9px] text-gray-400">Cachet et Signature</p>
        </div>
        <div>
            <p class="text-[10px] font-black uppercase mb-16 underline decoration-indigo-500 underline-offset-4">Contrôle Technique</p>
            <p class="text-[9px] text-gray-400">Date et Signature</p>
        </div>
    </div>

    <div class="fixed bottom-10 left-0 right-0 text-center">
        <p class="text-[8px] font-bold text-gray-300 uppercase tracking-widest">Document certifié conforme - ECKA MEDIATEQUE © 2026</p>
    </div>

</body>
</html>
