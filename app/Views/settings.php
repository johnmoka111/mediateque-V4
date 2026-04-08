<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <title>Paramètres - MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full">
<div class="px-8 py-10 max-w-2xl mx-auto">
    <a href="dashboard" class="text-indigo-600 font-bold mb-8 block font-black uppercase text-xs">← Retour Dashboard</a>
    <div class="bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
        <h1 class="text-2xl font-black text-gray-900 mb-6 uppercase">Paramètres Salle</h1>
        
        <form action="save-settings" method="POST" enctype="multipart/form-data">
            <div class="mb-8">
                <label class="block text-xs font-black text-gray-400 uppercase mb-2">Filigrane du Logo (PDF)</label>
                <div class="flex items-center space-x-6">
                    <img src="uploads/<?php echo $settings['logo_watermark'] ?? ''; ?>" class="w-20 h-20 bg-gray-50 rounded-2xl object-contain border border-gray-100">
                    <input type="file" name="logo_watermark" class="text-xs text-indigo-600">
                </div>
            </div>
            
            <div class="mb-8">
                <label class="block text-xs font-black text-gray-400 uppercase mb-2">Heure de clôture automatique</label>
                <input type="time" name="closing_time" value="<?php echo isset($settings['closing_time']) ? date('H:i', strtotime($settings['closing_time'])) : '15:30'; ?>" class="w-full bg-gray-50 border border-gray-100 p-4 rounded-xl text-sm font-bold text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            
            <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-indigo-200">Enregistrer les réglages</button>
        </form>
    </div>
</div>
</body>
</html>
