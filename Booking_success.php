<?php
/* ---------- GET BOOKING DETAILS DIRECTLY FROM URL ---------- */
$user   = $_GET['name']   ?? 'N/A';
$turf   = $_GET['turf']   ?? 'N/A';
$date   = $_GET['date']   ?? 'N/A';
$slot   = $_GET['slot']   ?? 'N/A';
$amount = $_GET['amount'] ?? '0';
$method = $_GET['method'] ?? 'N/A';
$status = 'Booked';

$booking_id = 'TRF' . strtoupper(substr(md5($user . $date . $slot), 0, 7));

/* Method icon map */
$method_icons = [
  'card'       => '💳',
  'upi'        => '📱',
  'netbanking' => '🏦',
  'wallet'     => '👛',
];
$method_icon = $method_icons[strtolower($method)] ?? '💰';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Confirmed — TurfEase</title>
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
  --r:14px;
}

html,body{min-height:100vh;background:var(--bg);color:var(--text);font-family:'DM Sans',sans-serif}

/* Ambient glow */
body::before{
  content:'';position:fixed;inset:0;
  background:
    radial-gradient(ellipse 80% 45% at 50% 0%,rgba(0,232,122,0.08) 0%,transparent 60%),
    radial-gradient(ellipse 40% 30% at 80% 90%,rgba(0,184,95,0.04) 0%,transparent 60%);
  pointer-events:none;
}

/* WRAP */
.wrap{
  position:relative;z-index:1;
  max-width:460px;
  margin:0 auto;
  padding:30px 18px 50px;
  display:flex;flex-direction:column;align-items:center;
}

/* TOP NAV */
.topbar{width:100%;display:flex;align-items:center;justify-content:space-between;margin-bottom:36px}
.brand{font-family:'Syne',sans-serif;font-size:11px;font-weight:700;letter-spacing:.22em;text-transform:uppercase;color:var(--accent);display:flex;align-items:center;gap:7px}
.brand-bar{width:18px;height:2.5px;background:var(--accent);border-radius:2px}
.home-link{font-size:12px;color:var(--muted);text-decoration:none;display:flex;align-items:center;gap:5px;transition:color .2s}
.home-link:hover{color:var(--accent)}

/* ── SUCCESS HERO ── */
.hero{
  display:flex;flex-direction:column;align-items:center;
  margin-bottom:28px;
  animation:fadeUp .5s ease both;
}

@keyframes fadeUp{
  from{opacity:0;transform:translateY(16px)}
  to{opacity:1;transform:translateY(0)}
}

/* Ring animation */
.check-wrap{position:relative;margin-bottom:22px}

.ring-outer{
  width:88px;height:88px;
  border-radius:50%;
  background:rgba(0,232,122,0.07);
  display:flex;align-items:center;justify-content:center;
  animation:pulseRing 2.4s ease-in-out infinite;
}

@keyframes pulseRing{
  0%,100%{box-shadow:0 0 0 0 rgba(0,232,122,0.25)}
  50%{box-shadow:0 0 0 14px rgba(0,232,122,0)}
}

.ring-inner{
  width:68px;height:68px;
  border:2.5px solid var(--accent);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  background:rgba(0,232,122,0.08);
  box-shadow:0 0 24px rgba(0,232,122,0.2);
  animation:popIn .5s .1s cubic-bezier(.34,1.56,.64,1) both;
}

@keyframes popIn{from{transform:scale(0);opacity:0}to{transform:scale(1);opacity:1}}

.check-ring svg{width:32px;height:32px}
.check-ring circle{stroke:none}
.check-ring path{
  stroke:var(--accent);stroke-width:3;
  stroke-linecap:round;stroke-linejoin:round;
  fill:none;
  stroke-dasharray:48;stroke-dashoffset:48;
  animation:drawCheck .4s .55s linear forwards;
}
@keyframes drawCheck{to{stroke-dashoffset:0}}

/* confetti dots */
.confetti{position:absolute;inset:0;pointer-events:none}
.dot{
  position:absolute;width:6px;height:6px;border-radius:50%;
  animation:burst .6s .3s cubic-bezier(.22,1,.36,1) both;
}
.d1{background:#00e87a;top:0;left:50%;--tx:-28px;--ty:-32px}
.d2{background:#ffd166;top:20%;right:0;--tx:28px;--ty:-20px}
.d3{background:#ef476f;bottom:10%;right:5%;--tx:22px;--ty:24px}
.d4{background:#118ab2;bottom:0;left:30%;--tx:-18px;--ty:28px}
.d5{background:#00e87a;top:15%;left:5%;--tx:-24px;--ty:-18px}
.d6{background:#ffd166;bottom:15%;left:0;--tx:-20px;--ty:20px}

.dot{transform:scale(0) translate(var(--tx,0),var(--ty,0))}
@keyframes burst{
  0%{transform:scale(0) translate(0,0);opacity:1}
  100%{transform:scale(1) translate(var(--tx,0),var(--ty,0));opacity:0}
}

.hero h1{
  font-family:'Syne',sans-serif;
  font-size:22px;font-weight:800;
  color:var(--text);margin-bottom:6px;text-align:center;
}
.hero p{font-size:13px;color:var(--muted);text-align:center}

/* STATUS BADGE */
.status-badge{
  display:inline-flex;align-items:center;gap:6px;
  background:rgba(0,232,122,0.12);
  border:1px solid rgba(0,232,122,0.25);
  color:var(--accent);
  font-size:11px;font-weight:600;letter-spacing:.06em;
  padding:5px 14px;border-radius:20px;
  margin-top:12px;
}
.status-dot{width:7px;height:7px;border-radius:50%;background:var(--accent);animation:blink 1.4s ease-in-out infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

/* ── BOOKING ID CARD ── */
.id-card{
  width:100%;
  background:var(--card2);
  border:1px solid rgba(0,232,122,0.18);
  border-radius:var(--r);
  padding:16px 18px;
  display:flex;align-items:center;justify-content:space-between;
  margin-bottom:12px;
  animation:fadeUp .5s .15s ease both;
}
.id-label{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.12em;margin-bottom:4px}
.id-value{font-family:'Syne',sans-serif;font-size:18px;font-weight:800;color:var(--accent);letter-spacing:.06em}
.copy-btn{
  background:rgba(0,232,122,0.1);
  border:1px solid rgba(0,232,122,0.2);
  color:var(--accent);
  font-size:11px;font-weight:600;
  padding:7px 14px;border-radius:8px;
  cursor:pointer;transition:all .18s;
  font-family:'DM Sans',sans-serif;
  white-space:nowrap;
}
.copy-btn:hover{background:rgba(0,232,122,0.2);transform:scale(1.03)}
.copy-btn.copied{background:rgba(0,232,122,0.25);color:#fff}

/* ── TICKET CARD ── */
.ticket{
  width:100%;
  background:var(--card);
  border:1px solid var(--border);
  border-radius:var(--r);
  overflow:hidden;
  margin-bottom:12px;
  animation:fadeUp .5s .25s ease both;
}

.ticket-head{
  background:var(--card2);
  border-bottom:1px solid var(--border);
  padding:14px 16px;
  display:flex;align-items:center;gap:11px;
}
.t-icon{width:36px;height:36px;background:rgba(0,232,122,0.1);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
.t-name{font-family:'Syne',sans-serif;font-size:14px;font-weight:700}
.t-sub{font-size:11px;color:var(--muted);margin-top:1px}

/* Dashed tear line */
.tear-line{
  display:flex;align-items:center;
  padding:0 16px;
  position:relative;
}
.tear-line::before,.tear-line::after{
  content:'';
  width:20px;height:20px;
  background:var(--bg);
  border-radius:50%;
  flex-shrink:0;
  margin:0 -16px;
  border:1px solid var(--border);
}
.tear-dash{
  flex:1;
  border:none;
  border-top:2px dashed var(--border);
  margin:0 8px;
}

.ticket-rows{padding:4px 0}
.t-row{display:flex;align-items:center;justify-content:space-between;padding:11px 16px;border-bottom:1px solid rgba(255,255,255,0.03)}
.t-row:last-child{border-bottom:none}
.t-lbl{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--muted)}
.t-ico{width:24px;height:24px;background:rgba(255,255,255,0.04);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:12px}
.t-val{font-size:12px;font-weight:500;color:var(--text)}
.t-val.green{color:var(--accent);font-weight:700}

/* ── AMOUNT CARD ── */
.amount-card{
  width:100%;
  background:linear-gradient(120deg,rgba(0,232,122,0.09),rgba(0,184,95,0.05));
  border:1px solid rgba(0,232,122,0.18);
  border-radius:var(--r);
  padding:18px 20px;
  display:flex;align-items:center;justify-content:space-between;
  margin-bottom:20px;
  animation:fadeUp .5s .35s ease both;
}
.a-left .a-lbl{font-size:10px;text-transform:uppercase;letter-spacing:.14em;color:var(--muted);margin-bottom:4px}
.a-left .a-val{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;color:var(--accent);line-height:1}
.a-left .a-val sup{font-size:14px;vertical-align:top;margin-top:5px;display:inline-block}
.a-right{text-align:right}
.a-method{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--muted);justify-content:flex-end;margin-bottom:4px}
.a-method span{font-size:16px}
.paid-tag{display:inline-block;background:rgba(0,232,122,0.15);color:var(--accent);font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;letter-spacing:.04em}

/* ── ACTION BUTTONS ── */
.actions{
  width:100%;display:flex;flex-direction:column;gap:10px;
  animation:fadeUp .5s .45s ease both;
}

.btn-primary{
  width:100%;padding:14px;
  background:var(--accent);color:#051a0e;
  font-family:'Syne',sans-serif;font-size:14px;font-weight:800;
  border:none;border-radius:11px;cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:8px;
  text-decoration:none;
  transition:all .2s;position:relative;overflow:hidden;
}
.btn-primary::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,0.18) 0%,transparent 55%);opacity:0;transition:opacity .2s}
.btn-primary:hover{background:#00ff88;transform:translateY(-1px);box-shadow:0 8px 26px rgba(0,232,122,.3)}
.btn-primary:hover::after{opacity:1}

/* ── DOWNLOAD BUTTON ── */
.btn-download{
  width:100%;padding:14px;
  background:var(--card2);
  color:var(--accent);
  font-family:'Syne',sans-serif;font-size:14px;font-weight:800;
  border:1.5px solid rgba(0,232,122,0.3);
  border-radius:11px;cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:9px;
  text-decoration:none;
  transition:all .2s;position:relative;overflow:hidden;
  letter-spacing:.02em;
}
.btn-download .dl-icon{
  width:28px;height:28px;
  background:rgba(0,232,122,0.12);
  border-radius:7px;
  display:flex;align-items:center;justify-content:center;
  flex-shrink:0;
  transition:background .2s;
}
.btn-download .dl-icon svg{
  width:14px;height:14px;
  stroke:var(--accent);
  stroke-width:2.2;
  fill:none;
  stroke-linecap:round;stroke-linejoin:round;
}
.btn-download:hover{
  background:rgba(0,232,122,0.08);
  border-color:rgba(0,232,122,0.55);
  transform:translateY(-1px);
  box-shadow:0 6px 22px rgba(0,232,122,0.12);
}
.btn-download:hover .dl-icon{background:rgba(0,232,122,0.2)}
.btn-download .dl-badge{
  margin-left:auto;
  font-size:10px;
  font-weight:700;
  font-family:'DM Sans',sans-serif;
  color:var(--muted);
  background:rgba(255,255,255,0.04);
  padding:3px 8px;
  border-radius:6px;
  letter-spacing:.06em;
}

.btn-secondary{
  width:100%;padding:13px;
  background:transparent;color:var(--text);
  font-family:'Syne',sans-serif;font-size:13px;font-weight:700;
  border:1.5px solid var(--border);border-radius:11px;
  cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:8px;
  text-decoration:none;
  transition:all .2s;
}
.btn-secondary:hover{border-color:rgba(0,232,122,0.35);background:rgba(0,232,122,0.04);color:var(--accent)}

/* FOOT */
.foot-note{
  font-size:11px;color:#2a3f39;margin-top:24px;text-align:center;
  animation:fadeUp .5s .55s ease both;
}
</style>
</head>
<body>

<div class="wrap">

  <!-- TOP BAR -->
  <div class="topbar">
    <div class="brand"><div class="brand-bar"></div>TurfEase</div>
    <a href="home.php" class="home-link">← Home</a>
  </div>

  <!-- HERO -->
  <div class="hero">
    <div class="check-wrap">
      <div class="confetti">
        <div class="dot d1"></div>
        <div class="dot d2"></div>
        <div class="dot d3"></div>
        <div class="dot d4"></div>
        <div class="dot d5"></div>
        <div class="dot d6"></div>
      </div>
      <div class="ring-outer">
        <div class="ring-inner check-ring">
          <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="25" fill="none"/><path fill="none" d="M14 27l8 8 16-16"/></svg>
        </div>
      </div>
    </div>

    <h1>Booking Confirmed! 🎉</h1>
    <p>Your slot has been reserved successfully.</p>
    <div class="status-badge"><span class="status-dot"></span> CONFIRMED</div>
  </div>

  <!-- BOOKING ID -->
  <div class="id-card">
    <div>
      <div class="id-label">Booking ID</div>
      <div class="id-value"><?php echo $booking_id; ?></div>
    </div>
    <button class="copy-btn" onclick="copyID(this, '<?php echo $booking_id; ?>')">Copy</button>
  </div>

  <!-- TICKET -->
  <div class="ticket">
    <div class="ticket-head">
      <div class="t-icon">🏟</div>
      <div>
        <div class="t-name"><?php echo htmlspecialchars($turf); ?></div>
        <div class="t-sub">Sports Turf • Booking Ticket</div>
      </div>
    </div>

    <div class="tear-line"><div class="tear-dash"></div></div>

    <div class="ticket-rows">
      <div class="t-row">
        <span class="t-lbl"><span class="t-ico">👤</span> Player</span>
        <span class="t-val"><?php echo htmlspecialchars($user); ?></span>
      </div>
      <div class="t-row">
        <span class="t-lbl"><span class="t-ico">📅</span> Date</span>
        <span class="t-val"><?php echo htmlspecialchars($date); ?></span>
      </div>
      <div class="t-row">
        <span class="t-lbl"><span class="t-ico">⏰</span> Time Slot</span>
        <span class="t-val"><?php echo htmlspecialchars($slot); ?></span>
      </div>
      <div class="t-row">
        <span class="t-lbl"><span class="t-ico">📍</span> Turf</span>
        <span class="t-val"><?php echo htmlspecialchars($turf); ?></span>
      </div>
      <div class="t-row">
        <span class="t-lbl"><span class="t-ico">✅</span> Status</span>
        <span class="t-val green"><?php echo htmlspecialchars($status); ?></span>
      </div>
    </div>
  </div>

  <!-- AMOUNT SUMMARY -->
  <div class="amount-card">
    <div class="a-left">
      <div class="a-lbl">Amount Paid</div>
      <div class="a-val"><sup>₹</sup><?php echo htmlspecialchars($amount); ?></div>
    </div>
    <div class="a-right">
      <div class="a-method">
        <span><?php echo $method_icon; ?></span>
        <?php echo ucfirst(htmlspecialchars($method)); ?>
      </div>
      <div class="paid-tag">PAID ✓</div>
    </div>
  </div>

  <!-- ACTION BUTTONS -->
  <div class="actions">

    <a href="dashboard.php" class="btn-primary">
      🎟 View My Bookings
    </a>

    <!-- ── DOWNLOAD PDF RECEIPT ── -->
    <a href="download_receipt.php?name=<?php echo urlencode($user); ?>&turf=<?php echo urlencode($turf); ?>&date=<?php echo urlencode($date); ?>&slot=<?php echo urlencode($slot); ?>&amount=<?php echo urlencode($amount); ?>&method=<?php echo urlencode($method); ?>&booking_id=<?php echo urlencode($booking_id); ?>" class="btn-download">
      <div class="dl-icon">
        <svg viewBox="0 0 24 24">
          <path d="M12 3v13M7 11l5 5 5-5"/>
          <path d="M3 19h18"/>
        </svg>
      </div>
      Download PDF Receipt
      <span class="dl-badge">PDF</span>
    </a>

    <a href="home.php" class="btn-secondary">
      ← Back to Home
    </a>

  </div>

  <p class="foot-note">A confirmation has been saved to your account. Show your Booking ID at the turf.</p>

</div>

<script>
function copyID(btn, id){
  navigator.clipboard.writeText(id).then(()=>{
    btn.textContent = 'Copied ✓';
    btn.classList.add('copied');
    setTimeout(()=>{
      btn.textContent = 'Copy';
      btn.classList.remove('copied');
    }, 2000);
  });
}
</script>

</body>
</html>