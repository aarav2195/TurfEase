<?php
require('fpdf/fpdf.php');

/* GET ALL DATA */
$name       = $_GET['name'];
$turf       = $_GET['turf'];
$date       = $_GET['date'];
$slot       = $_GET['slot'];
$amount     = $_GET['amount'];
$method     = $_GET['method'];
$booking_id = $_GET['booking_id'];

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetMargins(15, 15, 15);

/* ── TOP ACCENT BAR ── */
$pdf->SetFillColor(0, 180, 90);
$pdf->Rect(0, 0, 210, 18, 'F');

/* ── LOGO / BRAND ── */
$pdf->SetY(5);
$pdf->SetFont('Arial', 'B', 20);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 10, 'TurfEase', 0, 1, 'C');

/* ── INVOICE TITLE ── */
$pdf->Ln(6);
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetTextColor(0, 150, 70);
$pdf->Cell(0, 10, 'BOOKING INVOICE', 0, 1, 'C');

/* ── DIVIDER ── */
$pdf->SetDrawColor(0, 180, 90);
$pdf->SetLineWidth(0.8);
$pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
$pdf->Ln(6);

/* ── BOOKING META (two-column layout) ── */
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(80, 80, 80);

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(40, 7, 'Booking ID:', 0, 0);
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(80, 80, 80);
$pdf->Cell(50, 7, $booking_id, 0, 0);

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(40, 7, 'Date:', 0, 0);
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(80, 80, 80);
$pdf->Cell(0, 7, $date, 0, 1);

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(40, 7, 'Player Name:', 0, 0);
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(80, 80, 80);
$pdf->Cell(50, 7, $name, 0, 0);

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(40, 7, 'Status:', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(0, 160, 70);
$pdf->Cell(0, 7, 'Confirmed', 0, 1);

$pdf->Ln(6);

/* ── THIN DIVIDER ── */
$pdf->SetDrawColor(200, 200, 200);
$pdf->SetLineWidth(0.3);
$pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
$pdf->Ln(6);

/* ── TABLE HEADER ── */
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFillColor(0, 150, 70);
$pdf->SetDrawColor(0, 130, 60);
$pdf->SetLineWidth(0);

$pdf->Cell(75, 11, 'Turf',      1, 0, 'C', true);
$pdf->Cell(65, 11, 'Time Slot', 1, 0, 'C', true);
$pdf->Cell(40, 11, 'Amount (Rs)', 1, 1, 'C', true);

/* ── TABLE ROW (zebra shade) ── */
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(40, 40, 40);
$pdf->SetFillColor(235, 255, 245);
$pdf->SetDrawColor(180, 220, 200);

$pdf->Cell(75, 11, $turf,   1, 0, 'C', true);
$pdf->Cell(65, 11, $slot,   1, 0, 'C', true);
$pdf->Cell(40, 11, $amount, 1, 1, 'C', true);

$pdf->Ln(4);

/* ── TOTAL ROW ── */
$pdf->SetFont('Arial', 'B', 13);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFillColor(0, 120, 60);
$pdf->SetDrawColor(0, 100, 50);

$pdf->Cell(140, 12, 'Total Paid', 1, 0, 'R', true);
$pdf->Cell(40,  12, 'Rs. ' . $amount, 1, 1, 'C', true);

$pdf->Ln(8);

/* ── PAYMENT METHOD BADGE ── */
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(0, 130, 60);
$pdf->SetFillColor(230, 255, 240);
$pdf->SetDrawColor(0, 180, 90);
$pdf->SetLineWidth(0.4);
$pdf->Cell(0, 10, '  Payment Method:  ' . strtoupper($method), 1, 1, 'L', true);

$pdf->Ln(12);

/* ── FOOTER ── */
$pdf->SetDrawColor(0, 180, 90);
$pdf->SetLineWidth(0.5);
$pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
$pdf->Ln(4);

$pdf->SetFont('Arial', 'I', 10);
$pdf->SetTextColor(130, 130, 130);
$pdf->MultiCell(0, 7, "Thank you for booking with TurfEase.\nThis is a system-generated invoice. Please keep it for your records.", 0, 'C');

/* ── DOWNLOAD ── */
$pdf->Output('D', 'TurfEase_Invoice.pdf');
?>