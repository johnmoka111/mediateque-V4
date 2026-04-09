<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion du Personnel | MEDIATECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <script src="assets/js/kwetsu_modal.js"></script>
    <style> body { font-family: 'Outfit', sans-serif; } </style>
</head>
<body class="h-full font-sans text-gray-900 bg-gray-50/50">
<div class="min-h-full">
    <nav class="bg-white border-b border-gray-100 z-50 sticky top-0">
        <div class="mx-auto max-w-7xl px-8 flex h-16 items-center justify-between">
            <a href="dashboard" class="flex items-center text-indigo-600 font-black text-[10px] uppercase tracking-widest hover:translate-x-1 transition-transform group">
                <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Dashboard
            </a>
            <div class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.2em]">Agents & Sécurité</div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl py-12 px-8 flex flex-col md:flex-row gap-8 items-start">
        <!-- Form to Add Agent -->
        <div class="w-full md:w-1/3 bg-white rounded-[3rem] shadow-2xl border border-gray-100 p-8">
            <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tighter mb-2">Nouvel Agent</h2>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-8">Créer un profil de sécurité ou de gestion</p>

            <form action="agent-save" method="POST" class="space-y-6">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 tracking-widest">Nom de l'agent</label>
                    <input type="text" name="nom_agent" required placeholder="Agent X" class="block w-full px-5 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-black text-gray-900 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 tracking-widest">Nom d'utilisateur (Login)</label>
                    <input type="text" name="username" required placeholder="agentx" class="block w-full px-5 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-black text-gray-900 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 tracking-widest">Mot de passe</label>
                    <input type="password" name="password" required placeholder="••••••••" class="block w-full px-5 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-black text-gray-900 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 tracking-widest">Rôle & Permissions</label>
                    <select name="role" class="block w-full px-5 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none font-black text-gray-900 text-sm">
                        <option value="Securite">Agent de Sécurité (Scan Entrée)</option>
                        <option value="Gestionnaire">Gestionnaire (Attributions & Livres)</option>
                        <option value="Admin">Administrateur (Complet)</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-black text-white py-5 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] shadow-xl hover:scale-105 active:scale-95 transition-all">Créer l'Agent</button>
            </form>
        </div>

        <!-- List of Agents -->
        <div class="flex-1 w-full bg-white rounded-[3rem] shadow-2xl border border-gray-100 p-8">
            <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tighter mb-2">Comptes du Personnel</h2>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-8">Liste des accès hiérarchiques actifs</p>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b-2 border-gray-50">
                            <th class="py-4 px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Identité</th>
                            <th class="py-4 px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Identifiant</th>
                            <th class="py-4 px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Rôle</th>
                            <th class="py-4 px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach($agents as $a): ?>
                        <tr class="group hover:bg-gray-50/50 transition-colors">
                            <td class="py-5 px-4 font-black text-sm text-gray-900"><?php echo htmlspecialchars($a['nom_agent'] ?? 'Inconnu'); ?></td>
                            <td class="py-5 px-4 font-bold text-sm text-gray-500">@<?php echo htmlspecialchars($a['username']); ?></td>
                            <td class="py-5 px-4">
                                <?php 
                                    $color = 'bg-gray-100 text-gray-600';
                                    if ($a['role'] === 'Admin') $color = 'bg-rose-100 text-rose-600';
                                    if ($a['role'] === 'Gestionnaire') $color = 'bg-indigo-100 text-indigo-600';
                                    if ($a['role'] === 'Securite') $color = 'bg-emerald-100 text-emerald-600';
                                ?>
                                <span class="px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-widest <?php echo $color; ?>"><?php echo $a['role']; ?></span>
                            </td>
                            <td class="py-5 px-4 text-right">
                                <?php if($a['id'] != $_SESSION['user_id']): ?>
                                <a href="agent-delete?id=<?php echo $a['id']; ?>" class="text-rose-400 hover:text-rose-600 font-bold text-xs bg-rose-50 px-4 py-2 rounded-xl transition-colors" onclick="event.preventDefault(); kwetuConfirm('Supprimer cet agent ?', () => { window.location.href = this.href; })">Révocquer</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
