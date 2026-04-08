<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrôlement | MEDIATECH ROOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Outfit', sans-serif; } </style>
</head>
<body class="h-full font-sans text-gray-900 bg-gray-50/50">
<div class="min-h-full">
    <nav class="bg-indigo-600 shadow-xl border-b border-white/10">
        <div class="mx-auto max-w-7xl px-8 flex h-20 items-center justify-between">
            <a href="dashboard" class="flex items-center text-white font-black text-[10px] uppercase tracking-[0.3em] hover:opacity-80 transition group">
                <div class="p-2 bg-white/10 rounded-xl mr-3 group-hover:-translate-x-1 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </div>
                Tableau de bord
            </a>
            <div class="flex items-center space-x-4">
                <img src="assets/logo.png" class="h-8 w-auto brightness-0 invert opacity-60">
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-4xl py-16 px-8">
        <div class="bg-white shadow-2xl rounded-[3.5rem] overflow-hidden border border-gray-100">
            <div class="px-10 py-12">
                <div class="flex items-center space-x-6 mb-12">
                    <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-[1.8rem] flex items-center justify-center shadow-inner">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter leading-none">Nouvelle Identité</h1>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Génération automatique du Badge Numérique</p>
                    </div>
                </div>

                <!-- Stepper Indicators -->
                <div class="flex justify-between items-center mb-10 relative">
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-1 bg-gray-100 -z-10 rounded-full"></div>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-indigo-600 -z-10 rounded-full transition-all duration-500" id="progress-bar" style="width: 0%;"></div>
                    
                    <div class="step-indicator active flex flex-col items-center bg-white" data-step="1">
                        <div class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-black shadow-lg shadow-indigo-200 transition-colors border-4 border-white text-sm">1</div>
                        <span class="text-[9px] font-black text-indigo-600 uppercase tracking-widest mt-2 hidden sm:block">Identité</span>
                    </div>
                    <div class="step-indicator flex flex-col items-center bg-white" data-step="2">
                        <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center font-black transition-colors border-4 border-white text-sm">2</div>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-2 hidden sm:block">Abonnement</span>
                    </div>
                    <div class="step-indicator flex flex-col items-center bg-white" data-step="3">
                        <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center font-black transition-colors border-4 border-white text-sm">3</div>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-2 hidden sm:block">Validation</span>
                    </div>
                </div>

                <form action="save-member" method="POST" enctype="multipart/form-data" id="enroll-form" class="relative">
                    
                    <!-- STEP 1 : Identité -->
                    <div class="step-pane transition-all duration-500 transform opacity-100 translate-x-0" id="step-1">
                        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
                            <div class="relative group">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest group-focus-within:text-indigo-600 transition-colors">Nom de famille</label>
                                <input type="text" name="nom" id="nom" required placeholder="AMANI" class="block w-full px-6 py-5 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-black text-gray-900 placeholder-gray-300">
                            </div>
                            <div class="relative group">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest group-focus-within:text-indigo-600 transition-colors">Postnom / Prénom</label>
                                <input type="text" name="postnom" id="postnom" required placeholder="Lucien" class="block w-full px-6 py-5 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-black text-gray-900 placeholder-gray-300">
                            </div>
                            <div class="relative group">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest group-focus-within:text-indigo-600 transition-colors">Digital Contact (Email)</label>
                                <input type="email" name="email" id="email" required placeholder="contact@ecka.org" class="block w-full px-6 py-5 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-black text-gray-900 placeholder-gray-300">
                            </div>
                            <div class="relative group">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest group-focus-within:text-indigo-600 transition-colors">Mobile (WhatsApp)</label>
                                <input type="text" name="telephone" id="telephone" required placeholder="+243 ..." class="block w-full px-6 py-5 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none transition-all font-black text-gray-900 placeholder-gray-300">
                            </div>
                        </div>
                        <div class="mt-10 flex justify-end">
                            <button type="button" onclick="nextStep(1)" class="bg-indigo-600 text-white px-10 py-5 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-indigo-200 hover:scale-105 transition-transform flex items-center">
                                Suivant <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2 : Abonnement -->
                    <div class="step-pane hidden opacity-0 translate-x-10 transition-all duration-500 absolute top-0 left-0 w-full" id="step-2">
                        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
                            <div class="relative group col-span-full sm:col-span-1">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest">Catégorie Adhérent</label>
                                <div class="relative">
                                    <select name="categorie" id="categorie" class="block w-full px-6 py-5 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none appearance-none transition-all font-black text-gray-900">
                                        <option>Artiste</option>
                                        <option>Étudiant</option>
                                        <option>Chercheur</option>
                                        <option>Autre</option>
                                    </select>
                                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>
                            <div class="relative group col-span-full sm:col-span-1">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest text-indigo-600">Formule d'Abonnement</label>
                                <div class="relative">
                                    <select name="formule_abonnement" id="formule_abonnement" class="block w-full px-6 py-5 bg-indigo-50 border-2 border-indigo-100 rounded-2xl focus:bg-white focus:border-indigo-600 focus:shadow-xl outline-none appearance-none transition-all font-black text-indigo-900">
                                        <option value="5 USD - Ordinateur & Internet">5 USD - Ordinateur & Internet</option>
                                        <option value="3 USD - Livres & Connexion">3 USD - Livres & Connexion</option>
                                        <option value="Autre">Autre</option>
                                    </select>
                                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-indigo-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>
                            <div class="relative group col-span-full">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3 tracking-widest">Validité Initiale (Mois)</label>
                                <input type="number" name="validite_mois" id="validite_mois" value="1" min="1" max="12" class="block w-full px-6 py-5 bg-amber-50 border-2 border-amber-100 rounded-2xl focus:bg-white focus:border-amber-500 font-black text-amber-600 outline-none transition-all text-center text-xl">
                            </div>
                        </div>
                        <div class="mt-10 flex justify-between">
                            <button type="button" onclick="prevStep(2)" class="bg-gray-100 text-gray-600 px-8 py-5 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-gray-200 transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg> Précédent
                            </button>
                            <button type="button" onclick="nextStep(2)" class="bg-indigo-600 text-white px-10 py-5 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-indigo-200 hover:scale-105 transition-transform flex items-center">
                                Suivant <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 3 : Validation -->
                    <div class="step-pane hidden opacity-0 translate-x-10 transition-all duration-500 absolute top-0 left-0 w-full" id="step-3">
                        <div class="pt-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-6 tracking-widest text-center">Capture Visuelle (Photo d'identité)</label>
                            <div class="relative group cursor-pointer w-full max-w-sm mx-auto" onclick="document.getElementById('photo-input').click()">
                                <div id="photo-box" class="flex flex-col items-center justify-center p-12 bg-gray-50 border-4 border-dashed border-gray-100 rounded-[3rem] group-hover:border-indigo-600 group-hover:bg-indigo-50/20 transition-all duration-500 overflow-hidden">
                                    <div class="w-16 h-16 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-300 group-hover:scale-110 group-hover:text-indigo-600 transition-all mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                                    </div>
                                    <span class="text-[10px] font-black text-gray-400 group-hover:text-indigo-600 uppercase tracking-widest text-center">Choisir un fichier ou Glisser ici</span>
                                </div>
                                <input id="photo-input" name="photo" type="file" class="hidden" required onchange="handlePreview(event)">
                            </div>
                            <div class="flex justify-center">
                                <div id="preview-container" class="hidden relative mt-10">
                                    <img id="preview" src="#" class="w-48 h-48 rounded-[3rem] object-cover border-8 border-white shadow-2xl scale-105">
                                    <button type="button" onclick="resetPhoto(event)" class="absolute -top-4 -right-4 w-10 h-10 bg-rose-500 text-white rounded-full shadow-xl flex items-center justify-center hover:scale-110 active:scale-90 transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 flex justify-between items-center gap-4">
                            <button type="button" onclick="prevStep(3)" class="bg-gray-100 text-gray-600 px-8 py-5 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-gray-200 transition-colors flex items-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                            <button type="submit" id="btn-submit" class="flex-1 bg-black text-white py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.4em] shadow-2xl shadow-indigo-200/20 active:scale-95 transition-all flex items-center justify-center group relative overflow-hidden">
                                <span class="relative z-10">FINALISER L'ADHÉSION</span>
                                <div class="absolute inset-x-0 bottom-0 h-1 bg-indigo-600 group-hover:h-full transition-all opacity-20"></div>
                            </button>
                        </div>
                        <p class="text-center text-[9px] font-bold text-gray-300 uppercase tracking-widest italic mt-8">Les données seront encryptées selon le protocole de l'Espace Kwetu Art</p>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<!-- Modal Confirmation -->
<div id="confirm-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-900/40 backdrop-blur-sm" onclick="closeConfirmModal()"></div>
        <div class="relative align-bottom bg-white rounded-[3rem] p-10 text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm w-full border border-gray-100">
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-[2rem] bg-indigo-50 mb-6 shadow-inner text-indigo-600">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="text-center">
                <h3 class="text-2xl font-black text-gray-900 uppercase tracking-tighter mb-2">Confirmation</h3>
                <p class="text-sm font-bold text-gray-400 mb-8" id="confirm-msg">Voulez-vous vraiment effectuer cette action ?</p>
            </div>
            <div class="mt-5 sm:mt-6 flex flex-col gap-3">
                <button type="button" id="confirm-btn" class="w-full inline-flex justify-center rounded-2xl border border-transparent shadow-xl shadow-indigo-100 px-6 py-4 bg-indigo-600 text-xs font-black uppercase tracking-widest text-white hover:bg-indigo-700 focus:outline-none transition-all active:scale-95">Confirmer l'action</button>
                <button type="button" onclick="closeConfirmModal()" class="w-full inline-flex justify-center rounded-2xl px-6 py-4 bg-gray-50 text-xs font-black uppercase tracking-widest text-gray-400 hover:bg-gray-100 hover:text-gray-600 focus:outline-none transition-all">Conserver tel quel</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div id="toast-container" class="fixed top-10 inset-x-0 mx-auto w-max max-w-sm z-[100] flex flex-col gap-3 pointer-events-none"></div>

<script>
    function showToast(message) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        
        toast.className = `flex items-center space-x-3 px-6 py-4 rounded-[1.5rem] shadow-2xl backdrop-blur-xl border border-rose-100/50 bg-rose-50/95 transform -translate-y-8 opacity-0 scale-95 transition-all duration-500 pointer-events-auto`;
        toast.innerHTML = `
            <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-rose-600">${message}</p>
        `;
        
        container.appendChild(toast);
        
        requestAnimationFrame(() => {
            toast.classList.remove('-translate-y-8', 'opacity-0', 'scale-95');
            toast.classList.add('translate-y-0', 'opacity-100', 'scale-100');
        });
        
        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100', 'scale-100');
            toast.classList.add('-translate-y-8', 'opacity-0', 'scale-95');
            setTimeout(() => toast.remove(), 500);
        }, 3500);
    }

    let currentStep = 1;
    const totalSteps = 3;

    function validateStep(step) {
        if (step === 1) {
            const nom = document.getElementById('nom').value.trim();
            const postnom = document.getElementById('postnom').value.trim();
            const email = document.getElementById('email').value.trim();
            const telephone = document.getElementById('telephone').value.trim();
            if (!nom || !postnom || !email || !telephone) {
                showToast("Veuillez remplir tous les champs d'identité.");
                return false;
            }
        }
        if (step === 2) {
            const valid = document.getElementById('validite_mois').value;
            if (!valid || valid < 1) {
                showToast("Validité de la durée invalide.");
                return false;
            }
        }
        return true;
    }

    function updateProgressBar(step) {
        const percent = ((step - 1) / (totalSteps - 1)) * 100;
        document.getElementById('progress-bar').style.width = percent + '%';
        
        document.querySelectorAll('.step-indicator').forEach((el, index) => {
            const i = index + 1;
            const circle = el.querySelector('div');
            const text = el.querySelector('span');
            
            if (i < step) {
                circle.className = "w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-black shadow-lg shadow-indigo-200 transition-colors border-4 border-white text-sm";
                text.className = "text-[9px] font-black text-indigo-600 uppercase tracking-widest mt-2 hidden sm:block";
            } else if (i === step) {
                circle.className = "w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-black shadow-lg shadow-indigo-200 transition-colors border-4 border-white text-sm ring-4 ring-indigo-50";
                text.className = "text-[9px] font-black text-indigo-600 uppercase tracking-widest mt-2 hidden sm:block animate-pulse";
            } else {
                circle.className = "w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center font-black transition-colors border-4 border-white text-sm";
                text.className = "text-[9px] font-black text-gray-400 uppercase tracking-widest mt-2 hidden sm:block";
            }
        });
    }

    function nextStep(step) {
        if (!validateStep(step)) return;
        
        const currentPane = document.getElementById('step-' + step);
        const nextPane = document.getElementById('step-' + (step + 1));
        
        currentPane.classList.remove('opacity-100', 'translate-x-0', 'relative');
        currentPane.classList.add('opacity-0', '-translate-x-10', 'absolute');
        setTimeout(() => {
            currentPane.classList.add('hidden');
            nextPane.classList.remove('hidden');
            // Give a tiny delay so display:block applies before transition
            setTimeout(() => {
                nextPane.classList.remove('opacity-0', 'translate-x-10', 'absolute');
                nextPane.classList.add('opacity-100', 'translate-x-0', 'relative');
            }, 50);
        }, 300); // 300ms is standard for out-transition
        
        currentStep++;
        updateProgressBar(currentStep);
    }

    function prevStep(step) {
        const currentPane = document.getElementById('step-' + step);
        const prevPane = document.getElementById('step-' + (step - 1));
        
        currentPane.classList.remove('opacity-100', 'translate-x-0', 'relative');
        currentPane.classList.add('opacity-0', 'translate-x-10', 'absolute');
        
        setTimeout(() => {
            currentPane.classList.add('hidden');
            prevPane.classList.remove('hidden');
            setTimeout(() => {
                prevPane.classList.remove('opacity-0', '-translate-x-10', 'absolute');
                prevPane.classList.add('opacity-100', 'translate-x-0', 'relative');
            }, 50);
        }, 300);
        
        currentStep--;
        updateProgressBar(currentStep);
    }

    function handlePreview(event) {
        if(!event.target.files[0]) return;
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('preview');
            output.src = reader.result;
            document.getElementById('preview-container').classList.remove('hidden');
            document.getElementById('photo-box').classList.add('hidden');
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    function resetPhoto(e) {
        if(e) e.stopPropagation();
        document.getElementById('photo-input').value = '';
        document.getElementById('preview-container').classList.add('hidden');
        document.getElementById('photo-box').classList.remove('hidden');
    }

    let formCallback = null;
    function openConfirmModal(msg, onConfirm) {
        document.getElementById('confirm-msg').innerText = msg;
        document.getElementById('confirm-modal').classList.remove('hidden');
        formCallback = onConfirm;
    }
    
    function closeConfirmModal() {
        document.getElementById('confirm-modal').classList.add('hidden');
    }

    document.getElementById('confirm-btn').addEventListener('click', function() {
        closeConfirmModal();
        if(formCallback) formCallback();
    });

    document.getElementById('enroll-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const photo = document.getElementById('photo-input').value;
        if (!photo) {
            showToast("Veuillez fournir une capture visuelle (Photo).");
            return;
        }

        openConfirmModal("Voulez-vous vraiment finaliser cette adhésion de " + document.getElementById('nom').value + " ?", () => {
            const btn = document.getElementById('btn-submit');
            btn.disabled = true;
            btn.innerHTML = '<span class="animate-pulse flex items-center justify-center w-full"><svg class="w-4 h-4 mr-3 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> ENREGISTREMENT...</span>';
            btn.classList.add('opacity-80', 'cursor-not-allowed');
            document.getElementById('enroll-form').submit();
        });
    });

</script>
</body>
</html>
