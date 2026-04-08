<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class SettingsController extends Controller {
    public function show() {
        Auth::check();
        $settingModel = new \App\Models\Setting();
        $settings = $settingModel->getSettings();
        $this->view('settings', ['settings' => $settings]);
    }

    public function save() {
        Auth::check();
        $settingModel = new \App\Models\Setting();
        
        $logo = '';
        if (isset($_FILES['logo_watermark']) && $_FILES['logo_watermark']['error'] === 0) {
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['logo_watermark']['tmp_name']);
            finfo_close($finfo);

            if (in_array($mime, $allowed_mimes)) {
                $ext = ($mime === 'image/jpeg') ? 'jpg' : explode('/', $mime)[1];
                $logo = 'watermark_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['logo_watermark']['tmp_name'], 'uploads/' . $logo);
                $settingModel->updateLogo($logo);
            } else {
                header("Location: settings?err=Format image invalide");
                exit();
            }
        }
        
        if (isset($_POST['closing_time']) && !empty($_POST['closing_time'])) {
            $settingModel->updateClosingTime($_POST['closing_time']);
        }
        
        header("Location: settings?msg=Updated");
    }
}
?>
