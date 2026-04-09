<?php
session_start();
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) require $file;
});

use App\Core\Router;

$router = new Router();

// Routes
$router->add('', 'LoginController', 'showLogin');
$router->add('login', 'LoginController', 'showLogin');
$router->add('post-login', 'LoginController', 'login');
$router->add('logout', 'LoginController', 'logout');

$router->add('dashboard', 'AdminController', 'dashboard');
$router->add('enroll', 'EnrollmentController', 'showForm');
$router->add('save-member', 'EnrollmentController', 'save');
$router->add('scan', 'ScanController', 'showScanner');
$router->add('validate-scan', 'ScanController', 'validate');
$router->add('sign-presence', 'ScanController', 'signPresence');
$router->add('check-alerts', 'ScanController', 'checkAlerts');
$router->add('close-day', 'ScanController', 'closeDay');
$router->add('finalize-session', 'ScanController', 'finalizeSession');
$router->add('assign-machine', 'MachineController', 'assign');
$router->add('manage-machines', 'MachineController', 'manage');
$router->add('machines', 'MachineController', 'manage');
$router->add('machine-save', 'MachineController', 'save');
$router->add('machine-edit', 'MachineController', 'edit');
$router->add('machine-update', 'MachineController', 'update');
$router->add('machine-delete', 'MachineController', 'delete');
$router->add('machine-liberate', 'MachineController', 'liberate');
$router->add('reports', 'AdminController', 'reports');
$router->add('audit-logs', 'AdminController', 'auditLogs');
$router->add('usage-log', 'AdminController', 'usageLog');
$router->add('usage-print', 'AdminController', 'usagePrint');
$router->add('export-pdf', 'AdminController', 'exportPDF');
$router->add('liberate', 'MachineController', 'liberate');
$router->add('generate-card', 'AdminController', 'generateCard');
$router->add('print-batch', 'AdminController', 'printBatch');
$router->add('print-machines-qr', 'AdminController', 'printMachinesQR');
$router->add('machine-qr-pdf', 'AdminController', 'machineQRPDF');
$router->add('print-books-qr', 'AdminController', 'printBooksQR');

// Gestion du Personnel
$router->add('agents', 'AgentController', 'index');
$router->add('agent-save', 'AgentController', 'save');
$router->add('agent-delete', 'AgentController', 'delete');

// Member CRUD
$router->add('members-list', 'AdminController', 'membersList');
$router->add('member-view', 'AdminController', 'viewMember');
$router->add('member-edit', 'AdminController', 'editMember');
$router->add('member-update', 'AdminController', 'updateMember');
$router->add('member-renew', 'AdminController', 'renewMember');
$router->add('member-suspend', 'AdminController', 'toggleSuspend');
$router->add('member-delete', 'AdminController', 'deleteMember');
$router->add('bulk-delete-members', 'AdminController', 'bulkDeleteMembers');
$router->add('admin-profile', 'AdminController', 'profile');
$router->add('admin-profile-update', 'AdminController', 'updateProfile');

// Bibliothèque
$router->add('library', 'BookController', 'index');
$router->add('books-list', 'BookController', 'listView');
$router->add('book-save', 'BookController', 'save');
$router->add('book-delete', 'BookController', 'delete');
$router->add('search-books', 'BookController', 'search');
$router->add('loan-book', 'BookController', 'createLoan');
$router->add('loan-receipt', 'BookController', 'receipt');
$router->add('e-library', 'BookController', 'readerPortal');
$router->add('read-book', 'BookController', 'readBook');
$router->add('my-favorites', 'BookController', 'myFavorites');
$router->add('log-read', 'BookController', 'logReadingTime');
$router->add('toggle-favorite', 'BookController', 'toggleFavorite');
$router->add('member-profile', 'MemberController', 'profile');
$router->add('member-profile-update', 'MemberController', 'updateProfile');

$router->add('settings', 'SettingsController', 'show');
$router->add('save-settings', 'SettingsController', 'save');

$url = $_GET['url'] ?? '';

ob_start();
$router->dispatch($url);
$content = ob_get_clean();

// Système Global : Filigrane + Toast Notifications Professionnelles
$msg = $_GET['msg'] ?? '';
$err = $_GET['err'] ?? '';
$success = $_GET['success'] ?? '';

$injection = <<<HTML
<style>
/* Watermark */
@keyframes kwetuFloat {
    0% { transform: translate(-50%, -50%) scale(1) rotate(0deg); opacity: 0.15; }
    50% { transform: translate(-50%, -50%) scale(1.05) rotate(1deg); opacity: 0.25; }
    100% { transform: translate(-50%, -50%) scale(1) rotate(0deg); opacity: 0.15; }
}
.kwetu-watermark {
    position: fixed;
    top: 50%;
    left: 50%;
    width: 60vw;
    max-width: 600px;
    z-index: 9999;
    pointer-events: none;
    animation: kwetuFloat 15s ease-in-out infinite;
    filter: grayscale(100%);
    mix-blend-mode: multiply;
}

/* Toasts Professional Design */
.kwetu-toast-container {
    position: fixed;
    top: 2rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10000;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    pointer-events: none;
}
.kwetu-toast {
    background: white;
    padding: 1rem 1.5rem;
    border-radius: 1.25rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(0,0,0,0.05);
    display: flex;
    items-center: center;
    gap: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
    min-width: 320px;
    pointer-events: auto;
    animation: toastIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}
@keyframes toastIn {
    from { transform: translateY(-100%) scale(0.9); opacity: 0; }
    to { transform: translateY(0) scale(1); opacity: 1; }
}
.toast-success { color: #059669; border-left: 6px solid #059669; }
.toast-error { color: #dc2626; border-left: 6px solid #dc2626; }
.toast-info { color: #4f46e5; border-left: 6px solid #4f46e5; }
/* Custom Confirmation Modal */
.kwetu-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(10px);
    z-index: 10001;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.4s ease;
}
.kwetu-modal-backdrop.active { opacity: 1; pointer-events: auto; }
.kwetu-modal {
    background: white;
    width: 90%;
    max-width: 450px;
    padding: 3.5rem;
    border-radius: 3.5rem;
    text-align: center;
    box-shadow: 0 40px 100px -20px rgba(0,0,0,0.3);
    transform: scale(0.9) translateY(20px);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.kwetu-modal-backdrop.active .kwetu-modal { transform: scale(1) translateY(0); }
</style>

<div class="kwetu-toast-container" id="kwetu-toast-container"></div>
<div id="kwetu-confirm-backdrop" class="kwetu-modal-backdrop" style="display: flex; align-items: center;">
    <div class="kwetu-modal">
        <div class="w-20 h-20 bg-rose-50 text-rose-500 rounded-[1.8rem] flex items-center justify-center mx-auto mb-8 shadow-xl shadow-rose-100">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <h3 id="kwetu-confirm-title" class="text-2xl font-black text-gray-900 uppercase tracking-tighter mb-4 leading-tight">Confirmation</h3>
        <p id="kwetu-confirm-msg" class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-10 leading-relaxed">Voulez-vous vraiment effectuer cette action ?</p>
        <div class="flex flex-col space-y-4">
            <button id="kwetu-confirm-btn" class="w-full bg-black text-white py-6 rounded-3xl font-black text-[10px] uppercase tracking-[0.4em] shadow-2xl hover:scale-105 active:scale-95 transition-all">Confirmer l'action</button>
            <button onclick="kwetuCloseConfirm()" class="w-full py-2 text-[9px] font-black text-gray-300 uppercase tracking-widest hover:text-gray-900 transition-all">Conserver tel quel</button>
        </div>
    </div>
</div>
<img src="assets/logo.png" class="kwetu-watermark" alt="Médiathèque Logo">

<script>
let confirmCallback = null;

function kwetuConfirm(message, callback, title = 'Attention !') {
    document.getElementById('kwetu-confirm-msg').innerText = message;
    document.getElementById('kwetu-confirm-title').innerText = title;
    document.getElementById('kwetu-confirm-backdrop').classList.add('active');
    confirmCallback = callback;
}

function kwetuCloseConfirm() {
    document.getElementById('kwetu-confirm-backdrop').classList.remove('active');
    confirmCallback = null;
}

document.getElementById('kwetu-confirm-btn').addEventListener('click', () => {
    if(confirmCallback) confirmCallback();
    kwetuCloseConfirm();
});

function kwetuToast(message, type = 'info') {
    const container = document.getElementById('kwetu-toast-container');
    const toast = document.createElement('div');
    toast.className = `kwetu-toast toast-\${type}`;
    
    let icon = '';
    if(type === 'success') icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>';
    else if(type === 'error') icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
    else icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';

    toast.innerHTML = `\${icon} <span>\${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'toastIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) reverse';
        setTimeout(() => toast.remove(), 500);
    }, 4000);
}

// Auto-trigger from PHP URL
window.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    if(params.has('msg')) kwetuToast(params.get('msg'), 'success');
    if(params.has('err')) kwetuToast(params.get('err'), 'error');
    if(params.has('success')) kwetuToast(params.get('success'), 'success');
});
</script>
</body>
HTML;

echo str_replace('</body>', $injection, $content);
?>
