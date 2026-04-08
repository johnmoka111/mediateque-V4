<?php
require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->SetAutoPageBreak(false);

$x_start = 10;
$y_start = 10;
$card_w = 85.6;
$card_h = 54;
$margin = 5;

$count = 0;

foreach ($members as $member) {
    if ($count % 10 == 0) {
        $pdf->AddPage();
    }

    $col = ($count % 2);
    $row = floor(($count % 10) / 2);

    $x = $x_start + ($col * ($card_w + $margin));
    $y = $y_start + ($row * ($card_h + $margin));

    // Card Background
    $pdf->SetFillColor(31, 41, 55);
    $pdf->Rect($x, $y, $card_w, $card_h, 'F');
    $pdf->SetFillColor(245, 158, 11);
    $pdf->Rect($x, $y, $card_w, 2, 'F');

    // Watermark (if any)
    // $pdf->Image($watermark, $x + 20, $y + 10, 40, 0, '', '', '', false, 300, '', false, false, 0, false, false, false);
    // Note: Watermark implementation usually needs transparency or light gray color.
    
    // Photo
    $photoPath = 'uploads/' . $member['photo'];
    if (file_exists($photoPath)) {
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect($x + 5, $y + 5, 15, 18, 'F');
        $pdf->Image($photoPath, $x + 5.5, $y + 5.5, 14, 17);
    }

    // Info
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Text($x + 25, $y + 12, mb_convert_encoding(strtoupper($member['nom']), 'ISO-8859-1', 'UTF-8'));
    
    $pdf->SetTextColor(245, 158, 11);
    $pdf->SetFont('Arial', 'B', 6);
    $pdf->Text($x + 25, $y + 16, mb_convert_encoding($member['categorie'], 'ISO-8859-1', 'UTF-8'));

    $pdf->SetTextColor(156, 163, 175);
    $pdf->SetFont('Arial', '', 5);
    $pdf->Text($x + 25, $y + 22, 'ID: ' . str_pad($member['id'], 5, '0', STR_PAD_LEFT));
    $pdf->Text($x + 25, $y + 25, 'FIN: ' . $member['date_expiration']);

    // QR
    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . $member['qr_token'];
    $pdf->SetFillColor(255, 255, 255);
    $pdf->Rect($x + 65, $y + 7, 15, 15, 'F');
    $pdf->Image($qrUrl, $x + 66, $y + 8, 13, 13, 'PNG');

    $count++;
}

$pdf->Output('D', 'Batch_Cards_' . date('Y-m-d') . '.pdf');
?>
