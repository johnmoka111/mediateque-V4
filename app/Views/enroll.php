<!DOCTYPE html>
<html lang="fr" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecka Mediatech - Adhésion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; -webkit-font-smoothing: antialiased; background: #f8fafc; }
        .card { border: 1px solid #e2e8f0; border-radius: 1rem; background: white; }
        /* Safe Area support is now handled via Tailwind env() classes */
    </style>
</head>
<body class="h-full italic">

    <!-- Premium Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="assets/logo.png" class="h-10 w-auto object-contain">
                <div>
                    <h1 class="text-sm font-black uppercase tracking-widest leading-none">Nouvelle Adhésion</h1>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1 italic">Processus d'enrôlement</p>
                </div>
            </div>
            <div class="text-[10px] font-black uppercase text-gray-300 tracking-[0.3em] hidden sm:block">Identité Numérique</div>
        </div>
    </header>

    <main class="mx-auto max-w-3xl py-12 px-6">
        <div class="card p-10 lg:p-14 shadow-2xl shadow-slate-200">
            
            <!-- Form Stepper Indicators -->
            <div class="flex items-center justify-center space-x-4 mb-14" id="stepper">
                <div class="step-dot active w-3 h-3 rounded-full bg-indigo-600"></div>
                <div class="step-line w-10 h-1 bg-gray-100 rounded-full"></div>
                <div class="step-dot w-3 h-3 rounded-full bg-gray-100"></div>
                <div class="step-line w-10 h-1 bg-gray-100 rounded-full"></div>
                <div class="step-dot w-3 h-3 rounded-full bg-gray-100"></div>
            </div>

            <form action="save-member" method="POST" enctype="multipart/form-data" id="enroll-form" class="space-y-12">
                
                <!-- STEP 1 : Identité -->
                <div id="step-1" class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 ml-2 italic tracking-widest">Nom de famille</label>
                            <input type="text" name="nom" id="nom" required placeholder="Ex: AMANI" class="w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 font-black text-gray-900 focus:ring-1 focus:ring-indigo-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 ml-2 italic tracking-widest">Postnom / Prénom</label>
                            <input type="text" name="postnom" id="postnom" required placeholder="Lucien" class="w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 font-black text-gray-900 focus:ring-1 focus:ring-indigo-600 outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 ml-2 italic tracking-widest">Email (Optionnel)</label>
                            <input type="email" name="email" id="email" placeholder="contact@ecka.org" class="w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 font-black text-gray-900 focus:ring-1 focus:ring-indigo-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 ml-2 italic tracking-widest">Téléphone</label>
                            <input type="text" name="telephone" id="telephone" required placeholder="+243 ..." class="w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 font-black text-gray-900 focus:ring-1 focus:ring-indigo-600 outline-none">
                        </div>
                    </div>
                    <button type="button" onclick="goToStep(2)" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-[10px] uppercase tracking-[0.3em] shadow-lg hover:bg-slate-800 italic">Continuer l'enrôlement</button>
                </div>

                <!-- STEP 2 : Abonnement -->
                <div id="step-2" class="hidden space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 ml-2 italic tracking-widest">Catégorie</label>
                            <select name="categorie" id="categorie" class="w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 font-black text-gray-900 focus:ring-1 focus:ring-indigo-600 outline-none">
                                <option>Artiste</option>
                                <option>Étudiant</option>
                                <option>Chercheur</option>
                                <option>Autre</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-indigo-600 uppercase mb-3 ml-2 italic tracking-widest">Formule Choise</label>
                            <select name="formule_abonnement" id="formule_abonnement" class="w-full bg-indigo-50 border-0 rounded-2xl px-6 py-4 font-black text-indigo-900 focus:ring-1 focus:ring-indigo-600 outline-none">
                                <option value="5 USD - Ordinateur & Internet">5 USD - Ordinateur & Internet</option>
                                <option value="3 USD - Livres & Connexion">3 USD - Livres & Connexion</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 ml-2 italic tracking-widest">Durée de l'abonnement (Mois)</label>
                        <input type="number" name="validite_mois" id="validite_mois" value="1" min="1" class="w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 font-black text-center text-4xl text-gray-950 focus:ring-1 focus:ring-indigo-600 outline-none">
                    </div>
                    <div class="flex space-x-3">
                        <button type="button" onclick="goToStep(1)" class="px-8 py-5 bg-gray-100 rounded-2xl font-black text-[10px] uppercase italic text-gray-400">Précédent</button>
                        <button type="button" onclick="goToStep(3)" class="flex-1 bg-slate-900 text-white py-5 rounded-2xl font-black text-[10px] uppercase tracking-[0.3em] shadow-lg italic">Suivant</button>
                    </div>
                </div>

                <!-- STEP 3 : Photo -->
                <div id="step-3" class="hidden space-y-10 text-center">
                    <div class="relative group mx-auto w-full max-w-sm" onclick="document.getElementById('photo-input').click()">
                        <div id="photo-box" class="flex flex-col items-center justify-center p-14 bg-slate-50 border-2 border-dashed border-gray-200 rounded-[2.5rem] hover:border-indigo-500 hover:bg-indigo-50/10 transition-all cursor-pointer">
                            <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-md mb-4 text-gray-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                            </div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Capture Visuelle Requise</p>
                        </div>
                        <input id="photo-input" name="photo" type="file" class="hidden" required onchange="previewImg(event)">
                        <div id="preview-container" class="hidden relative">
                             <img id="preview" src="#" class="w-full aspect-square rounded-[2.5rem] object-cover border-4 border-white shadow-2xl">
                             <button type="button" onclick="this.parentElement.classList.add('hidden'); document.getElementById('photo-box').classList.remove('hidden');" class="absolute -top-3 -right-3 w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center shadow-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                             </button>
                        </div>
                    </div>

                    <div class="flex flex-col space-y-4">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-6 rounded-2xl font-black text-[11px] uppercase tracking-[0.4em] shadow-xl shadow-indigo-200 italic">Finaliser l'Adhésion</button>
                        <button type="button" onclick="goToStep(2)" class="text-[9px] font-black text-gray-400 uppercase tracking-widest hover:text-gray-900 transition-colors">Corriger les infos</button>
                    </div>
                </div>

            </form>
        </div>
    </main>

    <script>
        function goToStep(s) {
            document.querySelectorAll('#step-1, #step-2, #step-3').forEach(p => p.classList.add('hidden'));
            document.getElementById('step-' + s).classList.remove('hidden');
            
            // UI Stepper logic
            const dots = document.querySelectorAll('.step-dot');
            const lines = document.querySelectorAll('.step-line');
            dots.forEach((d, i) => {
                d.classList.toggle('bg-indigo-600', i < s);
                if(lines[i-1]) lines[i-1].classList.toggle('bg-indigo-600', i < s);
            });
        }

        function previewImg(e) {
            if(!e.target.files[0]) return;
            const r = new FileReader();
            r.onload = function() {
                const img = document.getElementById('preview');
                img.src = r.result;
                document.getElementById('preview-container').classList.remove('hidden');
                document.getElementById('photo-box').classList.add('hidden');
            };
            r.readAsDataURL(e.target.files[0]);
        }
    </script>
</body>
</html>
