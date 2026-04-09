<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';

if (!isset($member)) {
    die("Membre non chargé.");
}

/**
 * Convertit n'importe quelle image en JPEG temporaire pour FPDF.
 * FPDF ne supporte que les vrais fichiers JPEG (pas WebP, PNG, GIF).
 * Retourne le chemin vers un JPEG (original ou converti), ou null si échec.
 */
function toJpegForFpdf(string $path): ?string {
    if (!file_exists($path)) return null;

    $info = @getimagesize($path);
    if (!$info) return null;

    $mime = $info['mime'];

    // Déjà un vrai JPEG → pas de conversion nécessaire
    if ($mime === 'image/jpeg') return $path;

    // Charger l'image source via GD selon son type réel
    $img = null;
    switch ($mime) {
        case 'image/png':  $img = @imagecreatefrompng($path);  break;
        case 'image/webp': $img = @imagecreatefromwebp($path); break;
        case 'image/gif':  $img = @imagecreatefromgif($path);  break;
        case 'image/bmp':  $img = @imagecreatefrombmp($path);  break;
        default: return null;
    }
    if (!$img) return null;

    // Fond blanc pour gérer la transparence (PNG, WebP avec alpha)
    $w  = imagesx($img);
    $h  = imagesy($img);
    $bg = imagecreatetruecolor($w, $h);
    imagefill($bg, 0, 0, imagecolorallocate($bg, 255, 255, 255));
    imagecopy($bg, $img, 0, 0, 0, 0, $w, $h);
    imagedestroy($img);

    // Sauvegarder en JPEG temporaire
    $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'fpdf_conv_' . md5($path) . '.jpg';
    imagejpeg($bg, $tmp, 92);
    imagedestroy($bg);

    return $tmp;
}

// Utilisation de AlphaPDF (déjà défini dans AdminController)
$pdf = new \App\Controllers\AlphaPDF('P', 'mm', array(54, 85.6)); 
$pdf->AddPage();
$pdf->SetAutoPageBreak(false);

// 1. BACKGROUND (Pure White)
$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, 54, 85.6, 'F');

// 2. PREMIUM HEADER BLOCK (Slate 950 - 40% of height)
$pdf->SetFillColor(15, 23, 42); // Slate 900
$pdf->Rect(0, 0, 54, 32, 'F');

// 3. LOGO (Discret en haut à gauche)
$logoPath = 'assets/logo.png';
if (file_exists($logoPath)) {
    $pdf->Image($logoPath, 4, 4, 12, 7); 
}

// 4. WATERMARK (Très léger dans le bloc sombre)
if (file_exists($logoPath)) {
    $pdf->SetAlpha(0.05);
    $pdf->Image($logoPath, 15, 6, 25, 25);
    $pdf->SetAlpha(1);
}

// 5. BRANDING TEXT
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 4);
$pdf->SetXY(35, 4);
$pdf->Cell(15, 3, 'MEDIATECH', 0, 0, 'R');

// 6. PHOTO (Circular à l'intersection)
$rawPhotoPath = 'uploads/' . ($member['photo'] ?: 'default.png');
// Convertir en vrai JPEG si nécessaire (WebP, PNG, etc.)
$photoPath = toJpegForFpdf($rawPhotoPath) ?? $rawPhotoPath;
$tempJpeg  = ($photoPath !== $rawPhotoPath) ? $photoPath : null; // pour suppression après usage
if (file_exists($photoPath)) {
    // Position Y à 22mm (32 - 10) pour être à cheval
    $pdf->ClippingCircle(27, 28, 11); 
    $pdf->Image($photoPath, 16, 17, 22, 22);
    $pdf->UnsetClipping();
    
    // Border for the circle
    $pdf->SetDrawColor(255, 255, 255);
    $pdf->SetLineWidth(1);
    $pdf->Circle(27, 28, 11, 'D'); 
}

// 7. MEMBER INFO
$pdf->SetXY(0, 42);

$pdf->SetTextColor(148, 163, 184); // Label
$pdf->SetFont('Arial', 'B', 4);
$pdf->Cell(54, 3, utf8_decode('PROFIL UTILISATEUR'), 0, 1, 'C');

$pdf->SetTextColor(15, 23, 42); // Name
$pdf->SetFont('Arial', 'B', 10);
$fullName = ($member['nom'] ?? '') . ' ' . ($member['postnom'] ?? '');
$pdf->Cell(54, 5, utf8_decode(strtoupper($fullName)), 0, 1, 'C');

$pdf->Ln(1.5);

$pdf->SetTextColor(79, 70, 229); // Category
$pdf->SetFont('Arial', 'B', 7);
$pdf->Cell(54, 4, utf8_decode(strtoupper($member['categorie'] ?? 'ADHERENT')), 0, 1, 'C');

// Accent Line
$pdf->SetDrawColor(241, 245, 249);
$pdf->Line(18, 58, 36, 58);

$pdf->Ln(4);

// 8. ID & VALIDITY
$pdf->SetTextColor(100, 116, 139);
$pdf->SetFont('Arial', 'B', 5);
$pdf->Cell(54, 3, 'ID SYSTEM: ' . ($member['universal_id'] ?: '---'), 0, 1, 'C');

$pdf->SetTextColor(148, 163, 184);
$pdf->SetFont('Arial', 'I', 4);
$pdf->Cell(54, 2.5, utf8_decode('VALIDE JUSQU\'AU : ') . date('d/m/Y', strtotime($member['date_expiration'])), 0, 1, 'C');

// 9. QR CODE (Bottom area)
$pdf->SetXY(0, 66);
$qrToken = $member['qr_token'] ?? 'EMPTY';
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=" . urlencode($qrToken);
$tempQr = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'qr_' . $member['id'] . '.png';
$qrData = @file_get_contents($qrUrl);
if ($qrData) {
    file_put_contents($tempQr, $qrData);
    $pdf->Image($tempQr, 20.5, 66, 13, 13, 'PNG');
    @unlink($tempQr); 
}

// 10. PASS LABEL
$pdf->SetTextColor(79, 70, 229);
$pdf->SetFont('Arial', 'B', 4);
$pdf->SetXY(0, 80);
$pdf->Cell(54, 3, 'PASS NUMERIQUE CERTIFIE', 0, 0, 'C');

ob_clean();
$pdf->Output('I', 'Carte_' . $member['nom'] . '.pdf');

// Nettoyage : supprimer le JPEG temporaire s'il a été créé par la conversion
if ($tempJpeg && file_exists($tempJpeg)) {
    @unlink($tempJpeg);
}
