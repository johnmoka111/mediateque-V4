<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MEDIATECH ROOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
    </style>
</head>
<body class="h-full font-sans text-gray-900 bg-gray-50/50">
<div class="min-h-full">
    <!-- Navbar -->
    <nav class="sticky top-0 bg-white/80 backdrop-blur-xl border-b border-gray-100 z-50">
        <div class="mx-auto max-w-7xl px-6 lg:px-8 flex h-20 items-center justify-between">
            <div class="flex items-center group cursor-pointer" onclick="window.location.reload()">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200 group-hover:rotate-12 transition-transform">
                    <img src="assets/logo.png" class="h-6 w-auto brightness-0 invert" alt="ECKA">
                </div>
                <div class="ml-4">
                    <span class="block text-sm font-black text-gray-900 uppercase tracking-widest leading-none">MEDIATECH</span>
                    <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1">Room Management</span>
                </div>
            </div>
            
            <div class="hidden md:flex items-center space-x-1 p-1 bg-gray-100 rounded-2xl">
                <a href="dashboard" class="bg-white text-indigo-600 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest shadow-sm">
                    <span class="flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg> Dashboard</span>
                </a>
                <a href="members-list" class="text-gray-500 hover:text-indigo-600 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">Membres</a>
                <a href="manage-machines" class="text-gray-500 hover:text-indigo-600 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">Machines</a>
                <a href="reports" class="text-gray-500 hover:text-indigo-600 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all">Stats</a>
            </div>

            <div class="flex items-center space-x-4">
                <a href="scan" target="_blank" class="hidden sm:flex items-center bg-indigo-600 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-indigo-100 hover:scale-105 active:scale-95 transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m0 11v1m8-5h-1M4 8h-1m3.181-3.181l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg> SCANNER QR
                </a>
                <a href="logout" class="p-3 text-gray-400 hover:text-rose-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-6 lg:px-8 py-12">
        <!-- Stats Row -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Total Adhérents</p>
                <div class="flex items-end justify-between">
                    <h3 class="text-5xl font-black text-gray-900 leading-none"><?php echo $total_members; ?></h3>
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-2xl"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
                <p class="text-[10px] font-black text-amber-500 uppercase tracking-widest mb-4">Étudiants Actifs</p>
                <div class="flex items-end justify-between">
                    <h3 class="text-5xl font-black text-gray-900 leading-none"><?php echo $stats_cats['Étudiant'] ?? 0; ?></h3>
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-2xl"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg></div>
                </div>
            </div>
            <div class="bg-black p-8 rounded-[2.5rem] shadow-2xl shadow-gray-200 text-white">
                <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-4">Sessions Salle</p>
                <div class="flex items-end justify-between">
                    <h3 class="text-5xl font-black leading-none"><?php echo count($active_sessions); ?></h3>
                    <div class="p-3 bg-white/10 text-white rounded-2xl"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div>
                </div>
            </div>
            <div class="bg-indigo-600 p-8 rounded-[2.5rem] shadow-2xl shadow-indigo-100 text-white">
                <p class="text-[10px] font-black text-white/50 uppercase tracking-widest mb-4">Alertes Expiration</p>
                <div class="flex items-end justify-between">
                    <h3 class="text-5xl font-black leading-none">!</h3>
                    <div class="p-3 bg-white/20 text-white rounded-2xl"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Sessions Area -->
            <div class="bg-white rounded-[3.5rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-10 py-8 bg-gray-50/50 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-black text-gray-900 uppercase tracking-tighter">Flux Occupations</h2>
                    <a href="manage-machines" class="text-[10px] font-black text-indigo-600 uppercase tracking-widest flex items-center hover:translate-x-1 transition-transform">
                        Voir tout <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
                <div class="p-10">
                    <?php if(empty($active_sessions)): ?>
                        <div class="py-16 text-center">
                            <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-gray-200">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <p class="text-gray-400 font-bold uppercase tracking-widest text-[10px]">Aucun poste occupé en ce moment</p>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 gap-4">
                            <?php foreach($active_sessions as $s): ?>
                                <div class="p-6 bg-gray-50/50 rounded-[2rem] border border-gray-100 flex items-center justify-between hover:bg-white hover:shadow-xl hover:border-transparent transition-all group relative">
                                    <div class="flex items-center space-x-6">
                                        <div class="w-12 h-12 bg-indigo-600 text-white rounded-[1.2rem] flex items-center justify-center font-black text-sm shadow-lg shadow-indigo-100"><?php echo $s['machine_number']; ?></div>
                                        <div>
                                            <p class="text-base font-black text-gray-900 group-hover:text-indigo-600 transition-colors"><?php echo $s['nom'] . ' ' . $s['postnom']; ?></p>
                                            <div class="flex items-center space-x-3 mt-1">
                                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Début: <?php echo date('H:i', strtotime($s['heure_debut'])); ?></p>
                                                <?php if(!empty($s['heure_fin_estimee'])): ?>
                                                <span class="text-gray-200">|</span>
                                                <span class="text-[10px] font-bold text-amber-500 uppercase tracking-widest inline-flex items-center space-x-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    <span>Départ: <?php echo substr($s['heure_fin_estimee'],0,5); ?></span>
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <!-- Bouton Libérer -->
                                        <a href="liberate?id=<?php echo $s['id']; ?>" class="opacity-0 group-hover:opacity-100 transition-opacity bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-500 px-3 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest flex items-center">
                                            Libérer <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </a>

                                        <div class="flex flex-col items-end w-20">
                                            <?php
                                                $elapsed_minutes = round((time() - strtotime($s['heure_debut'])) / 60);
                                                if ($elapsed_minutes >= 60 && $elapsed_minutes % 60 !== 0) {
                                                    $dur_txt = floor($elapsed_minutes / 60) . "h" . str_pad($elapsed_minutes % 60, 2, '0', STR_PAD_LEFT) . " minutes";
                                                } else {
                                                    $dur_txt = "{$elapsed_minutes} minutes";
                                                }

                                                $fin_est = !empty($s['heure_fin_estimee']) ? $s['heure_fin_estimee'] : '15:30:00';
                                                $time_elapsed = (date('H:i:s') >= $fin_est);

                                                if ($time_elapsed):
                                            ?>
                                                <div class="w-2 h-2 bg-rose-500 rounded-full shadow-[0_0_8px_rgba(244,63,94,0.8)] animate-pulse"></div>
                                                <span class="text-[10px] font-black text-rose-500 mt-2 uppercase tracking-widest italic text-right whitespace-nowrap" title="Temps écoulé"><?php echo $dur_txt; ?></span>
                                            <?php else: ?>
                                                <div class="w-2 h-2 bg-emerald-500 rounded-full shadow-[0_0_8px_rgba(16,185,129,0.8)] animate-ping"></div>
                                                <span class="text-[10px] font-black text-emerald-500 mt-2 uppercase tracking-widest italic">Live</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Inscriptions -->
            <div class="bg-white rounded-[3.5rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-10 py-8 bg-gray-50/50 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-black text-gray-900 uppercase tracking-tighter">Inscriptions Récentes</h2>
                    <div class="flex items-center space-x-4">
                        <a href="members-list" class="text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-indigo-600 transition-colors">Tout voir</a>
                        <a href="enroll" class="w-12 h-12 bg-black text-white rounded-2xl flex items-center justify-center hover:rotate-90 transition-all shadow-xl shadow-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </a>
                    </div>
                </div>
                <div class="divide-y divide-gray-50">
                    <?php foreach($members as $m): ?>
                        <div class="px-10 py-6 flex items-center justify-between hover:bg-gray-50/50 transition cursor-pointer group" onclick="window.location.href='member-view?h=<?php echo $Security::hashId($m['id']); ?>'">
                            <div class="flex items-center space-x-6">
                                <div class="relative">
                                    <img class="h-16 w-16 rounded-[1.8rem] object-cover border-4 border-white shadow-xl shadow-gray-100 group-hover:scale-105 transition-transform" src="uploads/<?php echo $m['photo']; ?>" alt="">
                                    <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-white border-2 border-green-500 rounded-full"></div>
                                </div>
                                <div>
                                    <p class="text-base font-black text-gray-900 uppercase tracking-tighter group-hover:text-indigo-600 transition-colors"><?php echo $m['nom'] . ' ' . $m['postnom']; ?></p>
                                    <div class="flex items-center mt-1 space-x-4">
                                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest"><?php echo $m['categorie']; ?></span>
                                        <span class="text-gray-200">|</span>
                                        <?php 
                                            $remaining = ceil((strtotime($m['date_expiration']) - time()) / 86400); 
                                            $color = $remaining <= 5 ? 'text-rose-500' : 'text-gray-400';
                                        ?>
                                        <span class="text-[9px] font-black <?php echo $color; ?> italic">
                                            <?php echo $remaining > 0 ? "$remaining JOURS RESTANTS" : "EXPIRÉ"; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-xl text-gray-300 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
<!-- ========== MODAL ALERTE TEMPS ÉCOULÉ ========== -->
<div id="alert-modal" class="hidden fixed inset-0 z-[999] flex items-center justify-center">
    <div class="absolute inset-0 bg-rose-900/70 backdrop-blur-sm"></div>
    <div class="relative bg-white rounded-[3rem] p-10 max-w-sm w-full mx-4 shadow-[0_0_80px_rgba(239,68,68,0.6)] z-10">
        <!-- Icône pulsante -->
        <div class="flex items-center justify-center mb-6">
            <div class="w-20 h-20 bg-rose-100 rounded-[2rem] flex items-center justify-center animate-pulse">
                <svg class="w-10 h-10 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
        </div>
        <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tight text-center mb-1 inline-flex items-center justify-center space-x-2 w-full">
            <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span>Temps Expiré !</span>
        </h2>
        <p class="text-[10px] text-rose-500 font-black uppercase tracking-[0.3em] text-center mb-6">
            Intervenir immédiatement — Secrétariat &amp; Sécurité
        </p>

        <div id="alert-list" class="space-y-3 max-h-72 overflow-y-auto mb-6"></div>

        <button onclick="dismissAlerts()"
                class="w-full bg-rose-600 hover:bg-rose-700 text-white py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.3em] transition-all active:scale-95 shadow-xl shadow-rose-300">
            ✔ Pris en charge — Fermer
        </button>
    </div>
</div>

<!-- Son d'alarme -->
<audio id="snd-alarm" loop preload="auto">
    <source src="https://assets.mixkit.co/active_storage/sfx/209/209-preview.mp3" type="audio/mpeg">
    <source src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" type="audio/mpeg">
</audio>

<script>
// ═══════════════════════════════════════════════════════
//  SYSTÈME D'ALERTES EN TEMPS RÉEL — Dashboard Secrétariat
// ═══════════════════════════════════════════════════════
const alarmAudio  = document.getElementById('snd-alarm');
let   alertsShown = false;

/**
 * Interroge le serveur et déclenche l'alerte si des sessions ont expiré
 */
async function checkExpiredSessions() {
    try {
        const res  = await fetch('check-alerts');
        const data = await res.json();
        console.log(`[${data.server_time}] check-alerts → ${data.alerts.length} alerte(s)`);

        if (data.alerts && data.alerts.length > 0) {
            triggerAlert(data.alerts);
        }

        // Recharger la liste des sessions actives si besoin
        if (data.alerts && data.alerts.length > 0) {
            setTimeout(() => location.reload(), 62000); // reload après la prochaine vérification
        }
    } catch (e) {
        console.warn('[Alertes] Erreur réseau:', e);
    }
}

/**
 * Affiche le modal d'alerte avec les membres concernés
 */
function triggerAlert(alerts) {
    if (alertsShown) return;
    alertsShown = true;

    const list = document.getElementById('alert-list');
    list.innerHTML = '';

    alerts.forEach(a => {
        const entree = a.heure_debut        ? a.heure_debut.substring(11, 16)        : '—';
        const fin    = a.heure_fin_estimee  ? a.heure_fin_estimee.substring(0, 5)    : '15:30';
        const isDefault = !a.heure_fin_estimee;

        list.innerHTML += `
            <div class="flex items-center space-x-4 p-4 bg-rose-50 border border-rose-100 rounded-2xl">
                <img src="uploads/${a.photo || 'default.png'}"
                     onerror="this.src='assets/default_user.png'"
                     class="w-14 h-14 rounded-xl object-cover border-2 border-rose-200 shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="font-black text-gray-900 text-sm truncate">${a.nom} ${a.postnom}</p>
                    <div class="flex flex-wrap gap-2 mt-1">
                        <span class="px-2 py-0.5 bg-black text-white text-[8px] font-black rounded-lg uppercase">
                            Poste ${a.machine_number}
                        </span>
                        <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-[8px] font-bold rounded-lg">
                            Entré: <strong>${entree}</strong>
                        </span>
                        <span class="px-2 py-0.5 ${isDefault ? 'bg-orange-100 text-orange-600' : 'bg-rose-100 text-rose-700'} text-[8px] font-black rounded-lg inline-flex items-center space-x-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Fin: ${fin}${isDefault ? ' (défaut)' : ''}</span>
                        </span>
                    </div>
                </div>
            </div>`;
    });

    document.getElementById('alert-modal').classList.remove('hidden');
    playAlarm();
}

function playAlarm() {
    alarmAudio.currentTime = 0;
    const p = alarmAudio.play();
    if (p !== undefined) {
        p.catch(() => {
            // Navigateur bloque l'autoplay — afficher un bouton de lecture
            console.warn('Autoplay bloqué. Cliquez sur la page pour activer le son.');
        });
    }
}

function dismissAlerts() {
    document.getElementById('alert-modal').classList.add('hidden');
    alarmAudio.pause();
    alarmAudio.currentTime = 0;
    alertsShown = false;
}

// ── Polling ────────────────────────────────────────────
// Immédiat au chargement de la page
checkExpiredSessions();
// Puis toutes les 60 secondes
setInterval(checkExpiredSessions, 60000);

// ── Déblocage audio (requis par certains navigateurs) ──
document.body.addEventListener('click', () => {
    alarmAudio.load();
}, { once: true });
</script>
</body>
</html>
