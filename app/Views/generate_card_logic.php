<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';

if (!isset($member)) {
    die("Membre non chargé.");
}

$pdf = new FPDF('L', 'mm', array(85.6, 54)); 
$pdf->AddPage();
$pdf->SetAutoPageBreak(false);

// 1. BACKGROUND
$pdf->SetFillColor(31, 41, 55);
$pdf->Rect(0, 0, 85.6, 54, 'F');

// 2. HEADER ACCENT
$pdf->SetFillColor(99, 102, 241); // Indigo
$pdf->Rect(0, 0, 85.6, 3, 'F');

// 3. PHOTO
$photoPath = 'uploads/' . ($member['photo'] ?: 'default.png');
if (file_exists($photoPath)) {
    $pdf->SetFillColor(255, 255, 255);
    $pdf->Rect(5, 8, 22, 22, 'F');
    $pdf->Image($photoPath, 6, 9, 20, 20);
} else {
    $pdf->SetFillColor(100, 100, 100);
    $pdf->Rect(5, 8, 22, 22, 'F');
}

// 4. INFO
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 12);
$fullName = ($member['nom'] ?? '') . ' ' . ($member['postnom'] ?? '');
$pdf->Text(5, 36, strtoupper($fullName));

$pdf->SetTextColor(251, 191, 36); // Amber
$pdf->SetFont('Arial', 'B', 8);
$pdf->Text(5, 41, $member['categorie'] ?? 'Membre');

$pdf->SetTextColor(156, 163, 175);
$pdf->SetFont('Arial', '', 6);
$pdf->Text(5, 46, 'ID: ' . str_pad($member['id'], 5, '0', STR_PAD_LEFT));
$pdf->Text(5, 49, 'DEBUT: ' . ($member['date_inscription']));
$pdf->Text(5, 52, 'FIN: ' . ($member['date_expiration']));

// 5. QR
$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(55, 10, 25, 25, 'F');
$pdf->SetDrawColor(99, 102, 241);
$pdf->SetLineWidth(0.5);
$pdf->Rect(55, 10, 25, 25, 'D');

$qrToken = $member['qr_token'] ?? 'EMPTY';
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qrToken);

// Try to use a local temp file for QR to avoid FPDF allow_url_fopen issues
$tempQr = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'qr_' . $member['id'] . '.png';
$qrData = @file_get_contents($qrUrl);
if ($qrData) {
    file_put_contents($tempQr, $qrData);
    $pdf->Image($tempQr, 56, 11, 23, 23, 'PNG');
    @unlink($tempQr); 
}

// 6. BRANDING
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 7);
$pdf->Text(55, 40, 'MEDIATECH ROOM');

// 7. FOOTER
$pdf->SetFillColor(99, 102, 241);
$pdf->Rect(55, 45, 25, 4, 'F');
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 5);
$pdf->Text(58, 48, 'ACCESS PASS 2026');

ob_clean(); // Ensure no output buffer issues
$pdf->Output('I', 'Carte_' . $member['nom'] . '.pdf');
