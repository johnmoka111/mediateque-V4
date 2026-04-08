<?php
namespace App\Core;

function generateQRToken($length = 20) {
    return bin2hex(random_bytes($length));
}

function generateUniversalId($category) {
    // 1ere lettre propre (sans accent) de la catégorie
    $firstChar = mb_strtoupper(mb_substr(trim($category), 0, 1, 'UTF-8'), 'UTF-8');
    $accents = ['É'=>'E', 'È'=>'E', 'Ê'=>'E', 'À'=>'A', 'Â'=>'A', 'Î'=>'I', 'Ô'=>'O', 'Ù'=>'U', 'Ç'=>'C'];
    $catChar = $accents[$firstChar] ?? $firstChar;
    
    // Par sécurité, si ce n'est pas une lettre de A à Z, on met Q (Quelconque)
    if (!preg_match('/^[A-Z]$/', $catChar)) {
        $catChar = 'Q';
    }
    
    // Génération de 6 caractères aléatoires hautement sécurisés (sans ambiguïté visuelle O/0, I/1)
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $randomStr = '';
    for ($i = 0; $i < 6; $i++) {
        $randomStr .= $chars[random_int(0, strlen($chars) - 1)];
    }
    
    // Format "C-XXXXXX" = 8 caractères exactement, indéchiffrable et unique
    return $catChar . '-' . $randomStr;
}

function calculateExpiryDate($startDate) {
    return date('Y-m-d', strtotime($startDate . ' +12 months'));
}
?>
