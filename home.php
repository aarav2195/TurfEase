<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TurfEase — Book Your Turf</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>

/* ─── RESET & VARIABLES ─────────────────────────────────── */
*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

:root {
  --green:       #1ddb72;
  --green-dark:  #12a354;
  --bg:          #0a0f0d;
  --surface:     #111a14;
  --surface2:    #162019;
  --border:      rgba(29,219,114,.15);
  --text:        #e8f5ee;
  --muted:       #6b8c77;
  --font-display: 'Bebas Neue', sans-serif;
  --font-body:   'DM Sans', sans-serif;
}

html { scroll-behavior: smooth; }

body {
  font-family: var(--font-body);
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  overflow-x: hidden;
}

/* ─── ANIMATED BACKGROUND ──────────────────────────────── */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background:
    radial-gradient(ellipse 60% 50% at 80% 20%, rgba(29,219,114,.07) 0%, transparent 60%),
    radial-gradient(ellipse 40% 40% at 10% 80%, rgba(18,163,84,.05) 0%, transparent 60%);
  pointer-events: none;
  z-index: 0;
}

/* ─── HEADER ────────────────────────────────────────────── */
.header {
  position: sticky;
  top: 0;
  z-index: 100;
  background: rgba(10,15,13,.85);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border-bottom: 1px solid var(--border);
  padding: 0 40px;
  height: 64px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo {
  font-family: var(--font-display);
  font-size: 28px;
  letter-spacing: 2px;
  color: var(--text);
  display: flex;
  align-items: center;
  gap: 8px;
}

.logo span { color: var(--green); }

.logo-icon {
  width: 34px;
  height: 34px;
  background: var(--green);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}

.nav {
  display: flex;
  align-items: center;
  gap: 8px;
}

.nav a {
  color: var(--muted);
  text-decoration: none;
  font-size: 14px;
  font-weight: 500;
  padding: 7px 16px;
  border-radius: 8px;
  transition: color .2s, background .2s;
}

.nav a:hover { color: var(--text); background: var(--surface); }

.nav a.active { color: var(--green); }

.nav .logout {
  color: var(--bg);
  background: var(--green);
  font-weight: 600;
  margin-left: 6px;
}

.nav .logout:hover { background: var(--green-dark); color: #fff; }

/* ─── HERO ──────────────────────────────────────────────── */
.hero {
  position: relative;
  z-index: 1;
  padding: 80px 40px 40px;
  text-align: center;
}

.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--green);
  background: rgba(29,219,114,.08);
  border: 1px solid var(--border);
  padding: 6px 16px;
  border-radius: 100px;
  margin-bottom: 24px;
  animation: fadeUp .6s ease both;
}

.hero-eyebrow::before {
  content: '';
  width: 6px; height: 6px;
  background: var(--green);
  border-radius: 50%;
  box-shadow: 0 0 8px var(--green);
}

.hero h1 {
  font-family: var(--font-display);
  font-size: clamp(52px, 8vw, 96px);
  line-height: .95;
  letter-spacing: 2px;
  margin-bottom: 16px;
  animation: fadeUp .6s .1s ease both;
}

.hero h1 em {
  font-style: normal;
  color: var(--green);
  text-shadow: 0 0 40px rgba(29,219,114,.3);
}

.hero p {
  font-size: 16px;
  color: var(--muted);
  max-width: 380px;
  margin: 0 auto 48px;
  line-height: 1.6;
  animation: fadeUp .6s .2s ease both;
}

/* ─── CARD ──────────────────────────────────────────────── */
.card {
  position: relative;
  z-index: 1;
  max-width: 480px;
  margin: 0 auto;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 32px;
  box-shadow: 0 32px 80px rgba(0,0,0,.4), 0 0 0 1px rgba(255,255,255,.03);
  animation: fadeUp .6s .3s ease both;
}

/* ─── SECTION LABEL ─────────────────────────────────────── */
.label {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--muted);
  margin-bottom: 10px;
}

/* ─── SELECT ────────────────────────────────────────────── */
.select-wrap {
  position: relative;
  margin-bottom: 28px;
}

.select-wrap::after {
  content: '▾';
  position: absolute;
  right: 16px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--green);
  pointer-events: none;
  font-size: 14px;
}

select {
  width: 100%;
  appearance: none;
  -webkit-appearance: none;
  background: var(--surface2);
  border: 1px solid var(--border);
  color: var(--text);
  font-family: var(--font-body);
  font-size: 15px;
  font-weight: 500;
  padding: 14px 40px 14px 16px;
  border-radius: 12px;
  cursor: pointer;
  transition: border-color .2s, box-shadow .2s;
  outline: none;
}

select:focus {
  border-color: var(--green);
  box-shadow: 0 0 0 3px rgba(29,219,114,.12);
}

select option { background: #111; }

/* ─── SPORT PILLS ───────────────────────────────────────── */
.sports-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
  margin-bottom: 28px;
}

.sport-btn {
  background: var(--surface2);
  border: 1px solid var(--border);
  color: var(--muted);
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  padding: 14px 8px;
  border-radius: 12px;
  cursor: pointer;
  transition: all .2s;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
}

.sport-btn .icon { font-size: 26px; line-height: 1; }
.sport-btn .name { letter-spacing: .5px; }

.sport-btn:hover {
  border-color: rgba(29,219,114,.4);
  color: var(--text);
  transform: translateY(-2px);
}

.sport-btn.active {
  background: rgba(29,219,114,.1);
  border-color: var(--green);
  color: var(--green);
  box-shadow: 0 0 20px rgba(29,219,114,.12);
}

/* ─── BUTTONS ───────────────────────────────────────────── */
.btn-primary {
  width: 100%;
  padding: 15px;
  background: var(--green);
  color: var(--bg);
  font-family: var(--font-body);
  font-size: 15px;
  font-weight: 700;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  margin-bottom: 12px;
  transition: background .2s, transform .15s, box-shadow .2s;
  letter-spacing: .5px;
}

.btn-primary:hover {
  background: var(--green-dark);
  transform: translateY(-1px);
  box-shadow: 0 8px 24px rgba(29,219,114,.25);
}

.btn-primary:active { transform: translateY(0); }

.btn-secondary {
  width: 100%;
  padding: 14px;
  background: transparent;
  color: var(--muted);
  font-family: var(--font-body);
  font-size: 14px;
  font-weight: 500;
  border: 1px solid var(--border);
  border-radius: 12px;
  cursor: pointer;
  transition: all .2s;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  text-decoration: none;
}

.btn-secondary:hover {
  border-color: rgba(29,219,114,.4);
  color: var(--text);
  background: var(--surface2);
}

/* ─── DIVIDER ───────────────────────────────────────────── */
.divider {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 16px 0;
  color: var(--muted);
  font-size: 12px;
}

.divider::before, .divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: var(--border);
}

/* ─── STATS BAR ─────────────────────────────────────────── */
.stats {
  position: relative;
  z-index: 1;
  max-width: 480px;
  margin: 24px auto 0;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1px;
  background: var(--border);
  border: 1px solid var(--border);
  border-radius: 16px;
  overflow: hidden;
  animation: fadeUp .6s .5s ease both;
}

.stat {
  background: var(--surface);
  padding: 18px 20px;
  text-align: center;
}

.stat-num {
  font-family: var(--font-display);
  font-size: 28px;
  color: var(--green);
  letter-spacing: 1px;
  line-height: 1;
}

.stat-label {
  font-size: 11px;
  color: var(--muted);
  margin-top: 4px;
  letter-spacing: .5px;
}

/* ─── ANIMATIONS ────────────────────────────────────────── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ─── RESPONSIVE ────────────────────────────────────────── */
@media (max-width: 600px) {
  .header { padding: 0 20px; }
  .nav a:not(.logout) { display: none; }
  .hero { padding: 50px 20px 30px; }
  .card { margin: 0 16px; padding: 24px; }
  .stats { margin: 20px 16px 0; }
}

</style>
</head>
<body>

<!-- HEADER -->
<header class="header">
  <div class="logo">
    <div class="logo-icon">🏏</div>
    TURFEASE
  </div>
  <nav class="nav">
    <a href="home.php" class="active">Home</a>
    <a href="dashboard.php">My Bookings</a>
    <a href="wallet.php">Wallet</a>
    <a href="logout.php" class="logout">Logout</a>
  </nav>
</header>

<!-- HERO -->
<section class="hero">
  <div class="hero-eyebrow">Book in 30 seconds</div>
  <h1>FIND YOUR<br><em>PERFECT</em><br>TURF</h1>
  <p>Discover and book premium sports turfs across Gujarat — Cricket, Football, Pickleball & More.</p>
</section>

<!-- BOOKING CARD -->
<div class="card">
  <form method="get" action="turf.php">

    <!-- City -->
    <div class="label">📍 Select City</div>
    <div class="select-wrap">
      <select name="city" required>
        <option value="">Choose a city...</option>
        <option value="Ahmedabad">Ahmedabad</option>
        <option value="Gandhinagar">Gandhinagar</option>
        <option value="Rajkot">Rajkot</option>
      </select>
    </div>

    <!-- Sport -->
    <div class="label">🏆 Choose Sport</div>
    <input type="hidden" name="sport" id="sportInput">
    <div class="sports-grid">
      <button type="button" class="sport-btn" onclick="setSport('Cricket', this)">
        <span class="icon">🏏</span>
        <span class="name">Cricket</span>
      </button>
      <button type="button" class="sport-btn" onclick="setSport('Football', this)">
        <span class="icon">⚽</span>
        <span class="name">Football</span>
      </button>
      <button type="button" class="sport-btn" onclick="setSport('PickleBall', this)">
        <span class="icon">🏓</span>
        <span class="name">Pickleball</span>
      </button>
    </div>

    <button type="submit" class="btn-primary">
      Search Available Turfs →
    </button>
  </form>

  <div class="divider">or</div>

  <a href="map.php" class="btn-secondary">
    🗺️ Browse Turfs on Map
  </a>
</div>

<!-- STATS -->
<div class="stats">
  <div class="stat">
    <div class="stat-num">120+</div>
    <div class="stat-label">Turfs Listed</div>
  </div>
  <div class="stat">
    <div class="stat-num">3</div>
    <div class="stat-label">Cities</div>
  </div>
  <div class="stat">
    <div class="stat-num">4.8★</div>
    <div class="stat-label">Avg Rating</div>
  </div>
</div>

<script>
function setSport(sport, btn) {
  document.getElementById('sportInput').value = sport;
  document.querySelectorAll('.sport-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}
</script>

</body>
</html>