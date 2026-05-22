<?php
include 'db.php';
include 'send_email.php';
require('fpdf/fpdf.php');
/* ---------- GET USER WALLET BALANCE (PAGE LOAD TIME) ---------- */

$user = $_GET['name'];

/* Using exact column names from users table: name, wallet_balance */
$wallet_query   = mysqli_query($conn, "SELECT wallet_balance FROM users WHERE LOWER(name) = LOWER('$user')");
$wallet_data    = mysqli_fetch_assoc($wallet_query);
$wallet_balance = (float)($wallet_data['wallet_balance'] ?? 0);


/* ---------- PAYMENT SUBMIT ---------- */

if(isset($_POST['pay'])){

$name   = $_POST['name'];
$turf   = $_POST['turf'];
$date   = $_POST['date'];
$slot   = $_POST['slot'];
$amount = $_POST['amount'];
$method = $_POST['method'];

if($method == "wallet"){
  $amount_float  = (float)$amount;
  $wallet_float  = (float)$wallet_balance;

  if($wallet_float >= $amount_float){
    /* Deduct from wallet_balance using case-insensitive name match */
    mysqli_query($conn, "UPDATE users SET wallet_balance = wallet_balance - $amount_float WHERE LOWER(name) = LOWER('$name')");
  } else {
    echo "<div class='toast toast-error'><span>⚠</span> Insufficient Wallet Balance. Your balance: ₹" . number_format($wallet_balance,2) . "</div>";
    exit();
  }
}

mysqli_query($conn,"INSERT INTO bookings (user_name,turf_name,booking_date,time_slot,amount,payment_method,status)
VALUES('$name','$turf','$date','$slot','$amount','$method','Booked')");

/* ---------- GENERATE PDF ---------- */

class TurfEasePDF extends FPDF {

    function Header() {
        // Dark header background
        $this->SetFillColor(11, 15, 14);       // #0b0f0e
        $this->Rect(0, 0, 210, 50, 'F');

        // Green accent bar on left
        $this->SetFillColor(0, 232, 122);      // #00e87a
        $this->Rect(0, 0, 5, 50, 'F');

        // Brand name
        $this->SetFont('Arial', 'B', 18);
        $this->SetTextColor(0, 232, 122);
        $this->SetXY(14, 12);
        $this->Cell(0, 10, 'TurfEase', 0, 1, 'L');

        // Tagline
        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(90, 122, 112);     // #5a7a70
        $this->SetXY(14, 23);
        $this->Cell(0, 6, 'Booking Invoice', 0, 1, 'L');

        // INVOICE label on right side
        $this->SetFont('Arial', 'B', 22);
        $this->SetTextColor(255, 255, 255);
        $this->SetXY(0, 12);
        $this->Cell(196, 10, 'INVOICE', 0, 1, 'R');

        // Invoice number + date
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(90, 122, 112);
        $this->SetXY(0, 26);
        $this->Cell(196, 5, '#INV-' . time(), 0, 1, 'R');
        $this->SetXY(0, 31);
        $this->Cell(196, 5, date('d M Y'), 0, 1, 'R');
    }

    function Footer() {
        // Footer bar
        $this->SetFillColor(11, 15, 14);
        $this->Rect(0, 280, 210, 17, 'F');
        $this->SetFillColor(0, 232, 122);
        $this->Rect(0, 280, 210, 1.5, 'F');

        $this->SetY(283);
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(90, 122, 112);
        $this->Cell(0, 6, 'Thank you for choosing TurfEase  |  This is a system-generated invoice', 0, 0, 'C');
        $this->Ln(5);
        $this->SetTextColor(46, 72, 64);
        $this->Cell(0, 5, 'support@turfease.com  |  www.turfease.com', 0, 0, 'C');
    }

    // Draws a section heading with green accent
    function SectionTitle($title) {
        $this->Ln(4);
        $this->SetFillColor(0, 232, 122);
        $this->Rect($this->GetX(), $this->GetY(), 3, 7, 'F');
        $this->SetX($this->GetX() + 6);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(25, 35, 32);
        $this->Cell(0, 7, strtoupper($title), 0, 1, 'L');
        $this->Ln(1);
    }

    // Rounded rectangle
    function RoundedRect($x, $y, $w, $h, $r, $style = '') {
        $k = $this->k; $hp = $this->h;
        if ($style == 'F') $op = 'f';
        elseif ($style == 'FD' || $style == 'DF') $op = 'B';
        else $op = 'S';
        $MyArc = 4/3*(sqrt(2)-1);
        $this->_out(sprintf('%.2F %.2F m',($x+$r)*$k,($hp-$y)*$k));
        $xc=$x+$w-$r; $yc=$y+$r;
        $this->_out(sprintf('%.2F %.2F l',$xc*$k,($hp-$y)*$k));
        $this->_Arc($xc+$r*$MyArc,$yc-$r,$xc+$r,$yc-$r*$MyArc,$xc+$r,$yc);
        $xc=$x+$w-$r; $yc=$y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',($x+$w)*$k,($hp-$yc)*$k));
        $this->_Arc($xc+$r,$yc+$r*$MyArc,$xc+$r*$MyArc,$yc+$r,$xc,$yc+$r);
        $xc=$x+$r; $yc=$y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',$xc*$k,($hp-($y+$h))*$k));
        $this->_Arc($xc-$r*$MyArc,$yc+$r,$xc-$r,$yc+$r*$MyArc,$xc-$r,$yc);
        $xc=$x+$r; $yc=$y+$r;
        $this->_out(sprintf('%.2F %.2F l',($x)*$k,($hp-$yc)*$k));
        $this->_Arc($xc-$r,$yc-$r*$MyArc,$xc-$r*$MyArc,$yc-$r,$xc,$yc-$r);
        $this->_out($op);
    }
    function _Arc($x1,$y1,$x2,$y2,$x3,$y3) {
        $h=$this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
            $x1*$this->k,($h-$y1)*$this->k,
            $x2*$this->k,($h-$y2)*$this->k,
            $x3*$this->k,($h-$y3)*$this->k));
    }

    // A styled key-value row
    function DetailRow($label, $value, $highlight = false) {
        $y = $this->GetY();
        // Row background alternating
        if ($highlight) {
            $this->SetFillColor(230, 250, 240);
            $this->Rect(14, $y, 182, 9, 'F');
        }
        // Label
        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(90, 122, 112);
        $this->SetXY(16, $y + 1);
        $this->Cell(55, 7, $label, 0, 0, 'L');
        // Dotted separator
        $this->SetTextColor(200, 210, 205);
        $this->Cell(5, 7, ':', 0, 0, 'C');
        // Value
        $this->SetFont('Arial', 'B', 9);
        $this->SetTextColor(19, 26, 24);
        $this->Cell(0, 7, $value, 0, 1, 'L');
        // Bottom border
        $this->SetDrawColor(230, 235, 233);
        $this->Line(14, $this->GetY(), 196, $this->GetY());
    }
}

$pdf = new TurfEasePDF();
$pdf->SetMargins(14, 58, 14);
$pdf->SetAutoPageBreak(true, 30);
$pdf->AddPage();

// ---- Booking Summary box ----
$pdf->SectionTitle('Booking Summary');

// Box background
$bx = 14; $by = $pdf->GetY(); $bw = 182; $bh = 46;
$pdf->SetFillColor(245, 250, 248);
$pdf->SetDrawColor(200, 220, 210);
$pdf->RoundedRect($bx, $by, $bw, $bh, 3, 'DF');

$pdf->DetailRow('Player Name',  $name,  false);
$pdf->DetailRow('Turf',         $turf,  true);
$pdf->DetailRow('Booking Date', $date,  false);
$pdf->DetailRow('Time Slot',    $slot,  true);
$pdf->DetailRow('Payment Mode', ucfirst($method), false);

// ---- Amount paid strip ----
$pdf->Ln(8);
$ay = $pdf->GetY();
// Green gradient-like box (solid green bg)
$pdf->SetFillColor(0, 232, 122);
$pdf->RoundedRect(14, $ay, 182, 22, 4, 'F');

$pdf->SetXY(20, $ay + 4);
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(5, 26, 14);
$pdf->Cell(80, 6, 'TOTAL AMOUNT PAID', 0, 0, 'L');

$pdf->SetFont('Arial', 'B', 18);
$pdf->SetXY(0, $ay + 3);
$pdf->Cell(192, 8, 'Rs. ' . number_format($amount, 2), 0, 1, 'R');

$pdf->SetXY(20, $ay + 11);
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(5, 80, 40);
$pdf->Cell(0, 5, 'Payment successful  ✓  Booking confirmed', 0, 1, 'L');

// ---- Note ----
$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetTextColor(90, 122, 112);
$pdf->MultiCell(0, 5,
    "Please carry this invoice to the turf. For cancellations or rescheduling, contact us at least 4 hours in advance.",
    0, 'C');

/* RoundedRect helper — FPDF doesn't have it natively */
// (Defined below via monkey-patch trick — see class addition)

/* UNIQUE FILE NAME */
$pdf_file = "invoice_" . time() . ".pdf";

/* SAVE FILE */
$pdf->Output('F', $pdf_file);
/* GET USER EMAIL */
$user_query = mysqli_query($conn,"SELECT email FROM users WHERE LOWER(name)=LOWER('$name')");
$user_data = mysqli_fetch_assoc($user_query);

if($user_data){
    $email = $user_data['email'];
} else {
    echo "Email not found!";
    exit();
}

/* SEND EMAIL */

sendBookingEmail($email, $name, $turf, $date, $slot, $amount, $pdf_file);

header("Location: booking_success.php?name=" . urlencode($name) .
       "&turf=" . urlencode($turf) .
       "&date=" . urlencode($date) .
       "&slot=" . urlencode($slot) .
       "&amount=" . urlencode($amount) .
       "&method=" . urlencode($method));
exit();
header("Location: booking_success.php?name=" . urlencode($name) .
       "&turf="   . urlencode($turf) .
       "&date="   . urlencode($date) .
       "&slot="   . urlencode($slot) .
       "&amount=" . urlencode($amount) .
       "&method=" . urlencode($method));
exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout — TurfEase</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

:root{
  --bg:#0b0f0e;
  --card:#131a18;
  --card2:#192320;
  --border:#1e2d29;
  --accent:#00e87a;
  --text:#e4ede9;
  --muted:#5a7a70;
  --r:12px;
}

html,body{
  min-height:100vh;
  background:var(--bg);
  color:var(--text);
  font-family:'DM Sans',sans-serif;
}

body::before{
  content:'';position:fixed;inset:0;
  background:radial-gradient(ellipse 70% 35% at 50% 0%,rgba(0,232,122,0.06) 0%,transparent 65%);
  pointer-events:none;
}

/* WRAPPER */
.wrap{
  position:relative;z-index:1;
  max-width:460px;
  margin:0 auto;
  padding:26px 18px 44px;
}

/* TOP BAR */
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px}
.brand{font-family:'Syne',sans-serif;font-size:11px;font-weight:700;letter-spacing:.22em;text-transform:uppercase;color:var(--accent);display:flex;align-items:center;gap:7px}
.brand-bar{width:18px;height:2.5px;background:var(--accent);border-radius:2px}
.step-pill{font-size:11px;color:var(--muted);background:var(--card);border:1px solid var(--border);padding:4px 12px;border-radius:20px}

/* PAGE HEADER */
.page-header{margin-bottom:18px}
.eyebrow{font-size:11px;text-transform:uppercase;letter-spacing:.14em;color:var(--muted);margin-bottom:5px}
.page-header h1{font-family:'Syne',sans-serif;font-size:22px;font-weight:800;line-height:1.25;color:var(--text)}
.page-header h1 span{color:var(--accent)}

/* BOOKING CARD */
.booking-card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;margin-bottom:10px}
.bc-head{display:flex;align-items:center;gap:11px;padding:13px 15px;background:var(--card2);border-bottom:1px solid var(--border)}
.bc-icon{width:34px;height:34px;background:rgba(0,232,122,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.bc-title{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;color:var(--text)}
.bc-sub{font-size:11px;color:var(--muted);margin-top:1px}
.bc-row{display:flex;align-items:center;justify-content:space-between;padding:10px 15px;border-bottom:1px solid rgba(255,255,255,0.03)}
.bc-row:last-child{border-bottom:none}
.lbl{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--muted)}
.ico2{width:22px;height:22px;background:rgba(255,255,255,0.04);border-radius:5px;display:flex;align-items:center;justify-content:center;font-size:11px}
.val{font-size:12px;font-weight:500;color:var(--text)}

/* AMOUNT STRIP */
.amount-strip{
  background:linear-gradient(120deg,rgba(0,232,122,0.09),rgba(0,184,95,0.05));
  border:1px solid rgba(0,232,122,0.17);
  border-radius:var(--r);
  padding:13px 16px;
  display:flex;align-items:center;justify-content:space-between;
  margin-bottom:20px;
}
.albl{font-size:10px;text-transform:uppercase;letter-spacing:.14em;color:var(--muted);margin-bottom:3px}
.aval{font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:var(--accent);line-height:1}
.aval sup{font-size:13px;vertical-align:top;margin-top:4px;display:inline-block}
.amt-ico{width:34px;height:34px;background:rgba(0,232,122,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px}

/* SECTION LABEL */
.section-label{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;color:var(--text);margin-bottom:3px}
.section-sub{font-size:11px;color:var(--muted);margin-bottom:12px}

/* PAYMENT METHOD GRID */
.method-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:18px}
.method-opt{position:relative}
.method-opt input{position:absolute;opacity:0;width:0;height:0}

.method-opt label{
  display:flex;align-items:center;gap:10px;
  padding:12px 13px;
  background:var(--card);
  border:1.5px solid var(--border);
  border-radius:var(--r);
  cursor:pointer;
  transition:border-color .17s,background .17s;
}
.method-opt label:hover{border-color:rgba(0,232,122,0.3);background:rgba(0,232,122,0.03)}
.method-opt input:checked + label{border-color:var(--accent);background:rgba(0,232,122,0.07);box-shadow:0 0 0 1px var(--accent) inset}

.m-ico{width:32px;height:32px;flex-shrink:0;background:rgba(255,255,255,0.04);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;transition:background .17s}
.method-opt input:checked + label .m-ico{background:rgba(0,232,122,0.12)}

.m-name{font-size:12px;font-weight:600;color:var(--text);line-height:1.2}
.m-sub{font-size:10px;color:var(--muted);margin-top:2px}
.method-opt input:checked + label .m-name{color:var(--accent)}

.wallet-chip{display:inline-block;background:rgba(0,232,122,0.15);color:var(--accent);font-size:9px;font-weight:700;padding:2px 6px;border-radius:20px;margin-top:3px}

/* CARD SECTION */
.card-section{overflow:hidden;max-height:0;opacity:0;transition:max-height .38s cubic-bezier(.4,0,.2,1),opacity .28s}
.card-section.open{max-height:220px;opacity:1;margin-bottom:18px}

.field{display:flex;flex-direction:column;gap:5px;margin-bottom:9px}
.field:last-child{margin-bottom:0}
.field lbl{font-size:10px;text-transform:uppercase;letter-spacing:.1em;color:var(--muted)}
.field input{background:var(--card);border:1.5px solid var(--border);border-radius:9px;padding:11px 13px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:13px;outline:none;transition:border-color .17s,box-shadow .17s;width:100%}
.field input::placeholder{color:#2e4840}
.field input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(0,232,122,0.09)}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:8px}

/* DIVIDER */
.sep{height:1px;background:var(--border);margin:4px 0 16px}

/* PAY BUTTON */
.pay-btn{
  width:100%;padding:14px;
  background:var(--accent);color:#051a0e;
  font-family:'Syne',sans-serif;font-size:14px;font-weight:800;letter-spacing:.04em;
  border:none;border-radius:11px;cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:8px;
  transition:all .2s;position:relative;overflow:hidden;
}
.pay-btn::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,0.18) 0%,transparent 55%);opacity:0;transition:opacity .2s}
.pay-btn:hover{background:#00ff88;transform:translateY(-1px);box-shadow:0 8px 26px rgba(0,232,122,.3)}
.pay-btn:hover::after{opacity:1}
.pay-btn:active{transform:translateY(0)}
.arr{font-size:15px;transition:transform .2s}
.pay-btn:hover .arr{transform:translateX(4px)}

/* FOOTER */
.foot{display:flex;align-items:center;justify-content:center;gap:6px;font-size:10px;color:#2e4840;margin-top:12px}

/* SUCCESS */
.success-overlay{position:fixed;inset:0;background:rgba(5,15,11,.96);display:flex;align-items:center;justify-content:center;z-index:100;animation:fadeIn .35s ease}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
.success-card{text-align:center;padding:48px 40px;background:var(--card);border:1px solid rgba(0,232,122,.2);border-radius:18px;max-width:340px;width:90%;animation:slideUp .45s cubic-bezier(.34,1.56,.64,1)}
@keyframes slideUp{from{transform:translateY(22px);opacity:0}to{transform:translateY(0);opacity:1}}
.check-ring{width:66px;height:66px;margin:0 auto 18px;border:2.5px solid var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 0 26px rgba(0,232,122,.22);animation:popIn .45s .2s cubic-bezier(.34,1.56,.64,1) both}
@keyframes popIn{from{transform:scale(0);opacity:0}to{transform:scale(1);opacity:1}}
.check-ring svg{width:32px;height:32px}
.check-ring circle{stroke:var(--accent);stroke-width:2}
.check-ring path{stroke:var(--accent);stroke-width:3;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:48;stroke-dashoffset:48;animation:drawCheck .38s .55s linear forwards}
@keyframes drawCheck{to{stroke-dashoffset:0}}
.success-card h2{font-family:'Syne',sans-serif;font-size:21px;font-weight:800;color:var(--accent);margin-bottom:8px}
.success-card p{color:var(--muted);font-size:13px;margin-bottom:22px}
.home-btn{display:inline-block;padding:10px 26px;background:var(--accent);color:#051a0e;font-family:'Syne',sans-serif;font-size:12px;font-weight:800;border-radius:9px;text-decoration:none;transition:all .2s}
.home-btn:hover{background:#00ff88;box-shadow:0 6px 20px rgba(0,232,122,.3)}

/* TOAST */
.toast{position:fixed;top:20px;left:50%;transform:translateX(-50%);padding:12px 22px;border-radius:9px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:9px;z-index:200;animation:toastIn .28s ease}
.toast-error{background:rgba(255,77,106,.12);border:1px solid rgba(255,77,106,.35);color:#ff8fa0}
@keyframes toastIn{from{transform:translateX(-50%) translateY(-10px);opacity:0}to{transform:translateX(-50%) translateY(0);opacity:1}}
</style>
</head>
<body>

<div class="wrap">

  <!-- TOP BAR -->
  <div class="topbar">
    <div class="brand"><div class="brand-bar"></div>TurfEase</div>
    <div class="step-pill">Checkout</div>
  </div>

  <!-- PAGE HEADER -->
  <div class="page-header">
    <div class="eyebrow">Almost there</div>
    <h1>Complete your <span>Booking.</span></h1>
  </div>

  <!-- BOOKING SUMMARY CARD -->
  <div class="booking-card">
    <div class="bc-head">
      <div class="bc-icon">🏟</div>
      <div>
        <div class="bc-title"><?php echo htmlspecialchars($_GET['turf']); ?></div>
        <div class="bc-sub">Sports Turf Booking</div>
      </div>
    </div>
    <div class="bc-row">
      <span class="lbl"><span class="ico2">📅</span>Date</span>
      <span class="val"><?php echo htmlspecialchars($_GET['date']); ?></span>
    </div>
    <div class="bc-row">
      <span class="lbl"><span class="ico2">⏰</span>Time Slot</span>
      <span class="val"><?php echo htmlspecialchars($_GET['slot']); ?></span>
    </div>
    <div class="bc-row">
      <span class="lbl"><span class="ico2">👤</span>Player</span>
      <span class="val"><?php echo htmlspecialchars($_GET['name']); ?></span>
    </div>
  </div>

  <!-- AMOUNT STRIP -->
  <div class="amount-strip">
    <div>
      <div class="albl">Total Amount</div>
      <div class="aval"><sup>₹</sup><?php echo htmlspecialchars($_GET['amount']); ?></div>
    </div>
    <div class="amt-ico">💰</div>
  </div>

  <!-- FORM -->
  <form method="post">

    <div class="section-label">Payment Method</div>
    <div class="section-sub">Choose how you'd like to pay</div>

    <div class="method-grid">

      <div class="method-opt">
        <input type="radio" name="method" id="m-card" value="card" required>
        <label for="m-card" onclick="toggleCard(true)">
          <div class="m-ico">💳</div>
          <div>
            <div class="m-name">Card</div>
            <div class="m-sub">Visa / MC</div>
          </div>
        </label>
      </div>

      <div class="method-opt">
        <input type="radio" name="method" id="m-upi" value="upi">
        <label for="m-upi" onclick="toggleCard(false)">
          <div class="m-ico">📱</div>
          <div>
            <div class="m-name">UPI</div>
            <div class="m-sub">Instant</div>
          </div>
        </label>
      </div>

      <div class="method-opt">
        <input type="radio" name="method" id="m-net" value="netbanking">
        <label for="m-net" onclick="toggleCard(false)">
          <div class="m-ico">🏦</div>
          <div>
            <div class="m-name">Net Banking</div>
            <div class="m-sub">All banks</div>
          </div>
        </label>
      </div>

      <div class="method-opt">
        <input type="radio" name="method" id="m-wallet" value="wallet">
        <label for="m-wallet" onclick="toggleCard(false)">
          <div class="m-ico">👛</div>
          <div>
            <div class="m-name">Wallet</div>
            <div class="wallet-chip">₹<?php echo number_format($wallet_balance, 2); ?></div>
          </div>
        </label>
      </div>

    </div>

    <!-- Card Details (animated expand) -->
    <div class="card-section" id="cardSec">
      <div class="field">
        <lbl>Card Number</lbl>
        <input type="text" placeholder="1234  5678  9012  3456" maxlength="19" id="cardNum">
      </div>
      <div class="row2">
        <div class="field">
          <lbl>Expiry</lbl>
          <input type="text" placeholder="MM / YY" maxlength="7" id="expiry">
        </div>
        <div class="field">
          <lbl>CVV</lbl>
          <input type="password" placeholder="•••" maxlength="4">
        </div>
      </div>
    </div>

    <div class="sep"></div>

    <!-- Hidden Fields -->
    <input type="hidden" name="name"   value="<?php echo htmlspecialchars($_GET['name']); ?>">
    <input type="hidden" name="turf"   value="<?php echo htmlspecialchars($_GET['turf']); ?>">
    <input type="hidden" name="date"   value="<?php echo htmlspecialchars($_GET['date']); ?>">
    <input type="hidden" name="slot"   value="<?php echo htmlspecialchars($_GET['slot']); ?>">
    <input type="hidden" name="amount" value="<?php echo htmlspecialchars($_GET['amount']); ?>">

    <button type="submit" name="pay" class="pay-btn">
      Pay ₹<?php echo htmlspecialchars($_GET['amount']); ?>
      <span class="arr">→</span>
    </button>

    <div class="foot">🔒 Your payment info is never stored</div>

  </form>
</div>

<script>
function toggleCard(show){
  document.getElementById('cardSec').classList.toggle('open', show);
}
document.getElementById('cardNum')?.addEventListener('input',function(e){
  let v = e.target.value.replace(/\D/g,'').substring(0,16);
  e.target.value = v.replace(/(.{4})/g,'$1  ').trim();
});
document.getElementById('expiry')?.addEventListener('input',function(e){
  let v = e.target.value.replace(/\D/g,'');
  if(v.length >= 3) v = v.substring(0,2)+' / '+v.substring(2);
  e.target.value = v;
});
</script>

</body>
</html>