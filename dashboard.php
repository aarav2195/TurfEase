<?php
session_start();
include 'db.php';

/* CHECK LOGIN */
if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];

/* GET USER DATA */
$user_query = mysqli_query($conn,"SELECT * FROM users WHERE email='$user_email'");
$user_data = mysqli_fetch_assoc($user_query);

$user_name = $user_data['name'];
$wallet_balance = $user_data['wallet_balance'];

/* FETCH BOOKINGS ONLY FOR THIS USER */
$result = mysqli_query($conn,
"SELECT * FROM bookings WHERE LOWER(user_name)=LOWER('$user_name') ORDER BY booking_date DESC");

$total_bookings = mysqli_num_rows($result);
$cancelled = 0;
$active = 0;
$total_spent = 0;
$bookings_array = [];

while($row = mysqli_fetch_assoc($result)){
    $bookings_array[] = $row;
    if($row['status'] == 'Cancelled') $cancelled++;
    else { $active++; $total_spent += $row['amount']; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings — TurfEase</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>

:root {
  --bg: #0a0c10;
  --surface: #11141b;
  --surface2: #181d27;
  --border: rgba(255,255,255,0.07);
  --accent: #00e87a;
  --accent2: #00b85e;
  --accent-glow: rgba(0,232,122,0.18);
  --red: #ff4757;
  --red-glow: rgba(255,71,87,0.15);
  --text: #eef0f5;
  --muted: #6b7280;
  --card-shadow: 0 4px 32px rgba(0,0,0,0.5);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  overflow-x: hidden;
}

/* ── BACKGROUND GRID ── */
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

.nav-user {
  display: flex;
  align-items: center;
  gap: 12px;
}

.nav-avatar {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  display: flex; align-items: center; justify-content: center;
  font-weight: 700;
  font-size: 14px;
  color: #000;
}

.nav-name {
  font-size: 14px;
  font-weight: 500;
  color: var(--text);
}

/* ── WRAPPER ── */
.wrapper {
  max-width: 1100px;
  margin: 0 auto;
  padding: 48px 24px 80px;
  position: relative;
  z-index: 1;
}

/* ── HEADER ── */
.page-header {
  margin-bottom: 40px;
  animation: fadeUp 0.5s ease both;
}

.page-header h1 {
  font-family: 'Bebas Neue', sans-serif;
  font-size: clamp(36px, 5vw, 56px);
  letter-spacing: 2px;
  line-height: 1;
  color: var(--text);
}

.page-header h1 span {
  color: var(--accent);
  position: relative;
}

.page-header p {
  color: var(--muted);
  font-size: 14px;
  margin-top: 8px;
}

/* ── STATS ROW ── */
.stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 40px;
}

.stat-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 22px 20px;
  animation: fadeUp 0.5s ease both;
  transition: transform 0.2s, border-color 0.2s;
  position: relative;
  overflow: hidden;
}

.stat-card:hover {
  transform: translateY(-3px);
  border-color: rgba(0,232,122,0.25);
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 2px;
  border-radius: 16px 16px 0 0;
}

.stat-card.green::before { background: var(--accent); }
.stat-card.blue::before { background: #4d9fff; }
.stat-card.orange::before { background: #ff9f43; }
.stat-card.red::before { background: var(--red); }

.stat-icon {
  font-size: 22px;
  margin-bottom: 12px;
}

.stat-value {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 32px;
  letter-spacing: 1px;
  color: var(--text);
  line-height: 1;
}

.stat-label {
  font-size: 12px;
  color: var(--muted);
  margin-top: 4px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* ── WALLET CARD ── */
.wallet-strip {
  background: linear-gradient(135deg, #0d1f16 0%, #0f241b 100%);
  border: 1px solid rgba(0,232,122,0.2);
  border-radius: 16px;
  padding: 22px 28px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 32px;
  box-shadow: 0 0 40px var(--accent-glow);
  animation: fadeUp 0.5s 0.1s ease both;
}

.wallet-left {
  display: flex;
  align-items: center;
  gap: 16px;
}

.wallet-icon {
  width: 48px; height: 48px;
  background: var(--accent-glow);
  border: 1px solid rgba(0,232,122,0.3);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 22px;
}

.wallet-label { font-size: 12px; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; }
.wallet-amount {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 36px;
  letter-spacing: 1px;
  color: var(--accent);
}

.wallet-badge {
  background: var(--accent-glow);
  border: 1px solid rgba(0,232,122,0.25);
  color: var(--accent);
  font-size: 12px;
  font-weight: 600;
  padding: 6px 14px;
  border-radius: 100px;
}

/* ── TABLE SECTION ── */
.table-section {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 20px;
  overflow: hidden;
  animation: fadeUp 0.5s 0.2s ease both;
}

.table-header {
  padding: 22px 28px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.table-title {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 22px;
  letter-spacing: 2px;
  color: var(--text);
}

.table-count {
  background: var(--surface2);
  color: var(--muted);
  font-size: 12px;
  padding: 4px 12px;
  border-radius: 100px;
  border: 1px solid var(--border);
}

.table-wrap { overflow-x: auto; }

table {
  width: 100%;
  border-collapse: collapse;
}

thead th {
  padding: 12px 20px;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 1.5px;
  color: var(--muted);
  font-weight: 600;
  text-align: left;
  background: var(--surface2);
  border-bottom: 1px solid var(--border);
}

tbody tr {
  border-bottom: 1px solid var(--border);
  transition: background 0.15s;
}

tbody tr:last-child { border-bottom: none; }

tbody tr:hover { background: rgba(255,255,255,0.02); }

tbody td {
  padding: 16px 20px;
  font-size: 14px;
  color: var(--text);
  vertical-align: middle;
}

/* turf name pill */
.turf-name {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--surface2);
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: 4px 10px;
  font-size: 13px;
  font-weight: 500;
}

/* slot pill */
.slot-pill {
  display: inline-block;
  background: rgba(77,159,255,0.1);
  border: 1px solid rgba(77,159,255,0.2);
  color: #7ab8ff;
  border-radius: 6px;
  padding: 3px 10px;
  font-size: 12px;
  font-weight: 500;
}

/* amount */
.amount-cell {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 17px;
  letter-spacing: 0.5px;
  color: var(--accent);
}

/* status badge */
.badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 12px;
  border-radius: 100px;
  font-size: 12px;
  font-weight: 600;
}

.badge-booked {
  background: rgba(0,232,122,0.1);
  border: 1px solid rgba(0,232,122,0.25);
  color: var(--accent);
}

.badge-cancelled {
  background: rgba(255,71,87,0.1);
  border: 1px solid rgba(255,71,87,0.2);
  color: var(--red);
}

.badge-dot {
  width: 6px; height: 6px;
  border-radius: 50%;
}

.badge-booked .badge-dot { background: var(--accent); }
.badge-cancelled .badge-dot { background: var(--red); }

/* cancel button */
.btn-cancel {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--red-glow);
  border: 1px solid rgba(255,71,87,0.25);
  color: var(--red);
  padding: 7px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  transition: background 0.2s, border-color 0.2s, transform 0.15s;
  font-family: 'DM Sans', sans-serif;
}

.btn-cancel:hover {
  background: rgba(255,71,87,0.2);
  border-color: rgba(255,71,87,0.4);
  transform: scale(1.03);
}

/* empty state */
.empty {
  padding: 64px 24px;
  text-align: center;
}

.empty-icon { font-size: 48px; margin-bottom: 16px; opacity: 0.4; }
.empty h3 { font-family: 'Bebas Neue', sans-serif; font-size: 24px; letter-spacing: 1px; color: var(--muted); }
.empty p { color: var(--muted); font-size: 14px; margin-top: 6px; }

/* ── ANIMATIONS ── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

.stats .stat-card:nth-child(1) { animation-delay: 0.05s; }
.stats .stat-card:nth-child(2) { animation-delay: 0.10s; }
.stats .stat-card:nth-child(3) { animation-delay: 0.15s; }
.stats .stat-card:nth-child(4) { animation-delay: 0.20s; }

@media(max-width:768px){
  nav { padding: 0 20px; }
  .wrapper { padding: 28px 16px 60px; }
  .stats { grid-template-columns: repeat(2,1fr); }
  .wallet-strip { flex-direction: column; gap: 14px; align-items: flex-start; }
  thead th, tbody td { padding: 10px 14px; }
}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <a class="nav-logo" href="#"><span>TURF</span>EASE</a>
  <div class="nav-user">
    <div class="nav-avatar"><?php echo strtoupper(substr($user_name,0,1)); ?></div>
    <span class="nav-name"><?php echo htmlspecialchars($user_name); ?></span>
  </div>
</nav>

<div class="wrapper">

  <!-- HEADER -->
  <div class="page-header">
    <h1>MY <span>BOOKINGS</span></h1>
    <p>Track and manage all your turf reservations in one place.</p>
  </div>

  <!-- STATS -->
  <div class="stats">
    <div class="stat-card green">
      <div class="stat-icon">🏟️</div>
      <div class="stat-value"><?php echo $total_bookings; ?></div>
      <div class="stat-label">Total Bookings</div>
    </div>
    <div class="stat-card blue">
      <div class="stat-icon">✅</div>
      <div class="stat-value"><?php echo $active; ?></div>
      <div class="stat-label">Active</div>
    </div>
    <div class="stat-card red">
      <div class="stat-icon">🚫</div>
      <div class="stat-value"><?php echo $cancelled; ?></div>
      <div class="stat-label">Cancelled</div>
    </div>
    <div class="stat-card orange">
      <div class="stat-icon">💸</div>
      <div class="stat-value">₹<?php echo number_format($total_spent); ?></div>
      <div class="stat-label">Total Spent</div>
    </div>
  </div>

  <!-- WALLET -->
  <div class="wallet-strip">
    <div class="wallet-left">
      <div class="wallet-icon">👛</div>
      <div>
        <div class="wallet-label">Wallet Balance</div>
        <div class="wallet-amount">₹<?php echo number_format($wallet_balance, 2); ?></div>
      </div>
    </div>
    <div class="wallet-badge">✦ Available to use</div>
  </div>

  <!-- TABLE -->
  <div class="table-section">
    <div class="table-header">
      <div class="table-title">BOOKING HISTORY</div>
      <div class="table-count"><?php echo $total_bookings; ?> records</div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Player</th>
            <th>Turf</th>
            <th>Date</th>
            <th>Slot</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php if(count($bookings_array) > 0): ?>
          <?php foreach($bookings_array as $row): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
            <td>
              <span class="turf-name">
                ⚽ <?php echo htmlspecialchars($row['turf_name']); ?>
              </span>
            </td>
            <td><?php echo date('d M Y', strtotime($row['booking_date'])); ?></td>
            <td><span class="slot-pill">🕐 <?php echo htmlspecialchars($row['time_slot']); ?></span></td>
            <td><span class="amount-cell">₹<?php echo number_format($row['amount']); ?></span></td>
            <td>
              <?php if($row['status'] == 'Booked'): ?>
                <span class="badge badge-booked"><span class="badge-dot"></span>Booked</span>
              <?php else: ?>
                <span class="badge badge-cancelled"><span class="badge-dot"></span>Cancelled</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if($row['status'] == 'Booked'): ?>
                <a class="btn-cancel"
                   href="cancel_booking.php?booking_id=<?php echo $row['booking_id']; ?>"
                   onclick="return confirm('Are you sure you want to cancel this booking?')">
                   ✕ Cancel
                </a>
              <?php else: ?>
                <span style="color:var(--muted);font-size:13px;">—</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7">
              <div class="empty">
                <div class="empty-icon">🏟️</div>
                <h3>No Bookings Yet</h3>
                <p>Start by booking your first turf session!</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div><!-- /wrapper -->
</body>
</html>