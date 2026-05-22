<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';
include 'header.php';

$city  = $_GET['city'] ?? '';
$sport = $_GET['sport'] ?? '';

$sql = "SELECT * FROM turf WHERE 1=1";
if ($city != '')  $sql .= " AND city='$city'";
if ($sport != '') $sql .= " AND LOWER(sport) = LOWER('$sport')";

$result = mysqli_query($conn, $sql);

function getSportImage($sport) {
    switch (strtolower($sport)) {
        case 'cricket':    return "turf_images/cricket.jpg";
        case 'football':   return "turf_images/football.jpg";
        case 'pickleball': return "turf_images/pickleball.jpg";
        default:           return "turf_images/default.jpg";
    }
}

function getSportIcon($sport) {
    switch (strtolower($sport)) {
        case 'cricket':    return "🏏";
        case 'football':   return "⚽";
        case 'pickleball': return "🏓";
        default:           return "🏟️";
    }
}

function getSportColor($sport) {
    switch (strtolower($sport)) {
        case 'cricket':    return "#f59e0b";
        case 'football':   return "#3b82f6";
        case 'pickleball': return "#a855f7";
        default:           return "#1ddb72";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Turfs — TurfEase</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>

*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

:root {
  --green:      #1ddb72;
  --green-dark: #12a354;
  --bg:         #0a0f0d;
  --surface:    #111a14;
  --surface2:   #162019;
  --border:     rgba(29,219,114,.15);
  --text:       #e8f5ee;
  --muted:      #6b8c77;
  --font-display: 'Bebas Neue', sans-serif;
  --font-body:    'DM Sans', sans-serif;
}

body {
  font-family: var(--font-body);
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  overflow-x: hidden;
}

body::before {
  content: '';
  position: fixed;
  inset: 0;
  background:
    radial-gradient(ellipse 60% 40% at 80% 10%, rgba(29,219,114,.06) 0%, transparent 60%),
    radial-gradient(ellipse 40% 40% at 5%  80%, rgba(18,163,84,.05)  0%, transparent 60%);
  pointer-events: none;
  z-index: 0;
}

/* HEADER */
.header {
  position: sticky; top: 0; z-index: 100;
  background: rgba(10,15,13,.88);
  backdrop-filter: blur(16px);
  border-bottom: 1px solid var(--border);
  padding: 0 40px; height: 64px;
  display: flex; align-items: center; justify-content: space-between;
}

.logo {
  font-family: var(--font-display);
  font-size: 28px; letter-spacing: 2px;
  display: flex; align-items: center; gap: 8px;
  text-decoration: none; color: var(--text);
}

.logo span { color: var(--green); }

.logo-icon {
  width: 34px; height: 34px;
  background: var(--green); border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px;
}

.nav { display: flex; align-items: center; gap: 8px; }

.nav a {
  color: var(--muted); text-decoration: none;
  font-size: 14px; font-weight: 500;
  padding: 7px 16px; border-radius: 8px;
  transition: color .2s, background .2s;
}

.nav a:hover { color: var(--text); background: var(--surface); }

.nav .logout {
  color: var(--bg); background: var(--green);
  font-weight: 600; margin-left: 6px;
}

.nav .logout:hover { background: var(--green-dark); color: #fff; }

/* PAGE TOP */
.page-top {
  position: relative; z-index: 1;
  padding: 48px 40px 32px;
  display: flex; align-items: flex-end;
  justify-content: space-between; flex-wrap: wrap; gap: 20px;
  max-width: 1300px; margin: 0 auto;
}

.page-title {
  font-family: var(--font-display);
  font-size: clamp(36px, 5vw, 56px);
  letter-spacing: 2px; line-height: 1;
}

.page-title span { color: var(--green); }

.breadcrumb {
  display: flex; align-items: center; gap: 8px;
  font-size: 13px; color: var(--muted); margin-bottom: 10px;
}

.breadcrumb a { color: var(--green); text-decoration: none; }
.breadcrumb a:hover { text-decoration: underline; }

.filter-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

.chip {
  display: flex; align-items: center; gap: 6px;
  padding: 7px 14px; border-radius: 100px;
  font-size: 13px; font-weight: 600;
  background: rgba(29,219,114,.1);
  border: 1px solid var(--green); color: var(--green);
}

.chip-muted {
  background: var(--surface);
  border-color: var(--border); color: var(--muted);
}

.result-count { font-size: 13px; color: var(--muted); }
.result-count strong { color: var(--text); }

/* GRID */
.container {
  position: relative; z-index: 1;
  max-width: 1300px; margin: 0 auto;
  padding: 0 40px 60px;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
}

/* TURF CARD */
.card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 18px; overflow: hidden;
  transition: transform .25s, box-shadow .25s, border-color .25s;
  animation: fadeUp .5s ease both;
}

.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 24px 60px rgba(0,0,0,.5);
  border-color: rgba(29,219,114,.35);
}

.card:nth-child(1){animation-delay:.05s}
.card:nth-child(2){animation-delay:.10s}
.card:nth-child(3){animation-delay:.15s}
.card:nth-child(4){animation-delay:.20s}
.card:nth-child(5){animation-delay:.25s}
.card:nth-child(6){animation-delay:.30s}

.img-wrap {
  position: relative; height: 190px; overflow: hidden;
}

.img-wrap img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .4s;
}

.card:hover .img-wrap img { transform: scale(1.06); }

.sport-badge {
  position: absolute; top: 14px; left: 14px;
  display: flex; align-items: center; gap: 6px;
  padding: 5px 12px; border-radius: 100px;
  font-size: 12px; font-weight: 700; letter-spacing: .5px;
  backdrop-filter: blur(10px);
  background: rgba(10,15,13,.72);
  border: 1px solid rgba(255,255,255,.1);
}

.img-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(10,15,13,.65) 0%, transparent 55%);
}

.info { padding: 20px; }

.turf-name {
  font-size: 18px; font-weight: 700;
  margin-bottom: 6px; line-height: 1.3;
}

.turf-location {
  display: flex; align-items: center; gap: 5px;
  font-size: 13px; color: var(--muted); margin-bottom: 16px;
}

.info-row {
  display: flex; align-items: center; justify-content: space-between;
  border-top: 1px solid var(--border); padding-top: 16px;
}

.price-label {
  font-size: 11px; color: var(--muted);
  letter-spacing: 1px; text-transform: uppercase; margin-bottom: 2px;
}

.price-value {
  font-family: var(--font-display);
  font-size: 26px; color: var(--green);
  letter-spacing: 1px; line-height: 1;
}

.price-value sub {
  font-family: var(--font-body);
  font-size: 12px; color: var(--muted); font-weight: 500;
}

.book-btn {
  display: inline-flex; align-items: center; gap: 6px;
  background: var(--green); color: var(--bg);
  font-family: var(--font-body); font-size: 13px; font-weight: 700;
  padding: 10px 20px; border-radius: 10px; text-decoration: none;
  transition: background .2s, transform .15s, box-shadow .2s;
}

.book-btn:hover {
  background: var(--green-dark); color: #fff;
  transform: translateY(-1px);
  box-shadow: 0 8px 20px rgba(29,219,114,.25);
}

/* EMPTY STATE */
.empty-state {
  text-align: center; padding: 80px 20px;
  animation: fadeUp .5s ease both;
}

.empty-icon { font-size: 64px; margin-bottom: 20px; opacity: .6; }

.empty-state h3 {
  font-family: var(--font-display);
  font-size: 32px; letter-spacing: 1px; margin-bottom: 10px;
}

.empty-state p {
  color: var(--muted); font-size: 15px; margin-bottom: 28px;
}

.btn-back {
  display: inline-flex; align-items: center; gap: 8px;
  background: var(--green); color: var(--bg);
  font-family: var(--font-body); font-size: 14px; font-weight: 700;
  padding: 12px 28px; border-radius: 10px; text-decoration: none;
  transition: background .2s;
}

.btn-back:hover { background: var(--green-dark); color: #fff; }

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(22px); }
  to   { opacity: 1; transform: translateY(0); }
}

@media (max-width: 640px) {
  .header    { padding: 0 20px; }
  .nav a:not(.logout) { display: none; }
  .page-top  { padding: 30px 20px 20px; }
  .container { padding: 0 16px 48px; }
  .grid      { grid-template-columns: 1fr; }
}

</style>
</head>
<body>

<header class="header">
  <a href="home.php" class="logo">
    <div class="logo-icon">🏏</div>
    TURF<span>EASE</span>
  </a>
  <nav class="nav">
    <a href="home.php">Home</a>
    <a href="dashboard.php">My Bookings</a>
    <a href="wallet.php">Wallet</a>
    <a href="logout.php" class="logout">Logout</a>
  </nav>
</header>

<div class="page-top">
  <div>
    <div class="breadcrumb">
      <a href="home.php">Home</a> ›
      <?php if ($city)  echo " " . htmlspecialchars($city); ?>
      <?php if ($sport) echo " › " . htmlspecialchars($sport); ?>
    </div>
    <h1 class="page-title">AVAILABLE <span>TURFS</span></h1>
  </div>

  <div class="filter-row">
    <?php if ($city): ?>
      <div class="chip">📍 <?php echo htmlspecialchars($city); ?></div>
    <?php endif; ?>
    <?php if ($sport): ?>
      <div class="chip"><?php echo getSportIcon($sport); ?> <?php echo htmlspecialchars($sport); ?></div>
    <?php endif; ?>
    <?php if (!$city && !$sport): ?>
      <div class="chip chip-muted">All Locations · All Sports</div>
    <?php endif; ?>
    <span class="result-count"><strong><?php echo mysqli_num_rows($result); ?></strong> found</span>
  </div>
</div>

<div class="container">
  <?php if (mysqli_num_rows($result) > 0): ?>
    <div class="grid">
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="card">
          <div class="img-wrap">
            <img src="<?php echo getSportImage($row['sport']); ?>" alt="<?php echo htmlspecialchars($row['turf_name']); ?>">
            <div class="img-overlay"></div>
            <div class="sport-badge" style="color:<?php echo getSportColor($row['sport']); ?>">
              <?php echo getSportIcon($row['sport']); ?> <?php echo htmlspecialchars($row['sport']); ?>
            </div>
          </div>
          <div class="info">
            <div class="turf-name"><?php echo htmlspecialchars($row['turf_name']); ?></div>
            <div class="turf-location">
              📍 <?php echo htmlspecialchars($row['area']); ?>, <?php echo htmlspecialchars($row['city']); ?>
            </div>
            <div class="info-row">
              <div>
                <div class="price-label">Per Hour</div>
                <div class="price-value">₹<?php echo $row['price']; ?> <sub>/ hr</sub></div>
              </div>
              <a class="book-btn" href="book.php?turf=<?php echo urlencode($row['turf_name']); ?>&price=<?php echo $row['price']; ?>">
                Book Now →
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>

  <?php else: ?>
    <div class="empty-state">
      <div class="empty-icon">🏟️</div>
      <h3>NO TURFS FOUND</h3>
      <p>No turfs match your selected filters.<br>Try a different city or sport.</p>
      <a href="home.php" class="btn-back">← Change Filters</a>
    </div>
  <?php endif; ?>
</div>

</body>
</html>