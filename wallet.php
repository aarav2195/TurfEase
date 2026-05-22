<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];

$query = mysqli_query($conn,"SELECT * FROM users WHERE email='$user_email'");
$data  = mysqli_fetch_assoc($query);

$wallet_balance = $data['wallet_balance'];
$user_name      = $data['name'];

/* FETCH RECENT TRANSACTIONS (if you have a transactions table) */
/* Uncomment below if you have one:
$tx_result = mysqli_query($conn,"SELECT * FROM transactions WHERE user_email='$user_email' ORDER BY created_at DESC LIMIT 5");
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Wallet — TurfEase</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>

:root {
  --bg: #0a0c10;
  --surface: #11141b;
  --surface2: #181d27;
  --border: rgba(255,255,255,0.07);
  --accent: #00e87a;
  --accent2: #00b85e;
  --accent-glow: rgba(0,232,122,0.15);
  --accent-glow2: rgba(0,232,122,0.06);
  --red: #ff4757;
  --blue: #4d9fff;
  --text: #eef0f5;
  --muted: #6b7280;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  overflow-x: hidden;
}

/* grid bg */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,232,122,0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,232,122,0.03) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
  z-index: 0;
}

/* radial glow behind card */
body::after {
  content: '';
  position: fixed;
  top: 30%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 600px;
  height: 600px;
  background: radial-gradient(circle, rgba(0,232,122,0.07) 0%, transparent 70%);
  pointer-events: none;
  z-index: 0;
}

/* ── NAVBAR ── */
nav {
  position: sticky;
  top: 0;
  z-index: 100;
  background: rgba(10,12,16,0.85);
  backdrop-filter: blur(16px);
  border-bottom: 1px solid var(--border);
  padding: 0 40px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 64px;
}

.nav-logo {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 26px;
  letter-spacing: 3px;
  color: var(--accent);
  text-decoration: none;
}
.nav-logo span { color: var(--text); }

.nav-right {
  display: flex;
  align-items: center;
  gap: 20px;
}

.nav-back {
  display: flex;
  align-items: center;
  gap: 6px;
  color: var(--muted);
  font-size: 13px;
  text-decoration: none;
  transition: color 0.2s;
}
.nav-back:hover { color: var(--text); }

.nav-avatar {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 14px; color: #000;
}

/* ── PAGE ── */
.wrapper {
  max-width: 520px;
  margin: 0 auto;
  padding: 60px 24px 80px;
  position: relative;
  z-index: 1;
}

/* ── LABEL ── */
.section-label {
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 2px;
  color: var(--muted);
  margin-bottom: 24px;
  animation: fadeUp 0.4s ease both;
}

/* ── MAIN WALLET CARD ── */
.wallet-card {
  background: var(--surface);
  border: 1px solid rgba(0,232,122,0.2);
  border-radius: 24px;
  padding: 36px 32px;
  text-align: center;
  position: relative;
  overflow: hidden;
  box-shadow: 0 0 60px var(--accent-glow), 0 4px 32px rgba(0,0,0,0.5);
  animation: fadeUp 0.5s 0.05s ease both;
}

/* card top stripe */
.wallet-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, transparent, var(--accent), transparent);
}

/* decorative circle */
.wallet-card::after {
  content: '';
  position: absolute;
  bottom: -60px; right: -60px;
  width: 200px; height: 200px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(0,232,122,0.07) 0%, transparent 70%);
  pointer-events: none;
}

.wallet-icon-wrap {
  width: 64px; height: 64px;
  margin: 0 auto 20px;
  background: var(--accent-glow);
  border: 1px solid rgba(0,232,122,0.25);
  border-radius: 18px;
  display: flex; align-items: center; justify-content: center;
  font-size: 28px;
  position: relative;
}

/* pulse ring */
.wallet-icon-wrap::before {
  content: '';
  position: absolute;
  inset: -6px;
  border-radius: 22px;
  border: 1px solid rgba(0,232,122,0.15);
  animation: pulse 2.5s ease-in-out infinite;
}

@keyframes pulse {
  0%,100% { opacity: 1; transform: scale(1); }
  50%      { opacity: 0.4; transform: scale(1.08); }
}

.wallet-title {
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 2px;
  color: var(--muted);
  margin-bottom: 10px;
}

.wallet-amount {
  font-family: 'Bebas Neue', sans-serif;
  font-size: clamp(52px, 12vw, 72px);
  letter-spacing: 2px;
  color: var(--accent);
  line-height: 1;
  margin-bottom: 6px;
  /* count-up handled by JS */
}

.wallet-sub {
  font-size: 13px;
  color: var(--muted);
  margin-bottom: 28px;
}

/* divider */
.divider {
  height: 1px;
  background: var(--border);
  margin: 0 -32px 24px;
}

/* chips row */
.chips {
  display: flex;
  justify-content: center;
  gap: 10px;
  flex-wrap: wrap;
}

.chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--surface2);
  border: 1px solid var(--border);
  border-radius: 100px;
  padding: 7px 16px;
  font-size: 12px;
  font-weight: 500;
  color: var(--muted);
  transition: border-color 0.2s, color 0.2s;
}

.chip:hover { border-color: rgba(0,232,122,0.25); color: var(--text); }
.chip .dot { width: 7px; height: 7px; border-radius: 50%; }
.chip.avail .dot { background: var(--accent); }
.chip.locked .dot { background: var(--muted); }

/* ── ACTION BUTTONS ── */
.actions {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-top: 20px;
  animation: fadeUp 0.5s 0.15s ease both;
}

.action-btn {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 18px 14px;
  text-align: center;
  cursor: pointer;
  text-decoration: none;
  transition: transform 0.2s, border-color 0.2s, background 0.2s;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
}

.action-btn:hover {
  transform: translateY(-3px);
  border-color: rgba(0,232,122,0.3);
  background: var(--surface2);
}

.action-btn.primary {
  border-color: rgba(0,232,122,0.25);
  background: rgba(0,232,122,0.06);
}

.action-btn.primary:hover {
  background: rgba(0,232,122,0.12);
  border-color: var(--accent);
}

.btn-icon { font-size: 22px; }
.btn-label { font-size: 13px; font-weight: 600; color: var(--text); }
.btn-sub   { font-size: 11px; color: var(--muted); }
.action-btn.primary .btn-label { color: var(--accent); }

/* ── INFO ROW ── */
.info-row {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 16px 20px;
  display: flex;
  align-items: center;
  gap: 12px;
  margin-top: 12px;
  animation: fadeUp 0.5s 0.2s ease both;
}

.info-icon {
  font-size: 18px;
  flex-shrink: 0;
}

.info-text { font-size: 13px; color: var(--muted); line-height: 1.5; }
.info-text strong { color: var(--text); font-weight: 600; }

/* ── ANIMATIONS ── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

@media(max-width: 480px){
  nav { padding: 0 20px; }
  .wallet-card { padding: 28px 20px; }
  .actions { grid-template-columns: 1fr 1fr; }
}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <a class="nav-logo" href="#"><span>TURF</span>EASE</a>
  <div class="nav-right">
    <a class="nav-back" href="dashboard.php">← My Bookings</a>
    <div class="nav-avatar"><?php echo strtoupper(substr($user_name,0,1)); ?></div>
  </div>
</nav>

<div class="wrapper">

  <div class="section-label">💳 &nbsp; Financial Overview</div>

  <!-- MAIN WALLET CARD -->
  <div class="wallet-card">

    <div class="wallet-icon-wrap">👛</div>

    <div class="wallet-title">Available Balance</div>

    <div class="wallet-amount" id="walletAmt" data-target="<?php echo $wallet_balance; ?>">
      ₹0
    </div>

    <div class="wallet-sub">
      Linked to &nbsp;<strong style="color:var(--text)"><?php echo htmlspecialchars($user_email); ?></strong>
    </div>

    <div class="divider"></div>

    <div class="chips">
      <span class="chip avail">
        <span class="dot"></span> Ready to use
      </span>
      <span class="chip locked">
        <span class="dot"></span> No pending holds
      </span>
    </div>

  </div>

  <!-- ACTION BUTTONS -->
  <div class="actions">
    <a class="action-btn primary" href="add_money.php">
      <span class="btn-icon">➕</span>
      <span class="btn-label">Add Money</span>
      <span class="btn-sub">Top up wallet</span>
    </a>
    <a class="action-btn" href="home.php">
      <span class="btn-icon">🏟️</span>
      <span class="btn-label">Book a Turf</span>
      <span class="btn-sub">Use your balance</span>
    </a>
  </div>

  <!-- INFO ROW -->
  <div class="info-row">
    <span class="info-icon">🔒</span>
    <span class="info-text">
      Your wallet is <strong>secured</strong>. Funds are only used when you confirm a booking and refunded instantly on cancellation.
    </span>
  </div>

</div><!-- /wrapper -->

<!-- count-up animation -->
<script>
(function(){
  const el = document.getElementById('walletAmt');
  const target = parseFloat(el.dataset.target) || 0;
  const duration = 900;
  const start = performance.now();

  function easeOut(t){ return 1 - Math.pow(1-t, 3); }

  function tick(now){
    const progress = Math.min((now - start) / duration, 1);
    const value = target * easeOut(progress);
    el.textContent = '₹' + value.toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2});
    if(progress < 1) requestAnimationFrame(tick);
  }

  requestAnimationFrame(tick);
})();
</script>

</body>
</html>