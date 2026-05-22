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
<title>Browse by Map — Turfease</title>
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

body::before{
  content:'';position:fixed;inset:0;
  background:
    radial-gradient(ellipse 70% 35% at 50% 0%,rgba(0,232,122,0.07) 0%,transparent 60%),
    radial-gradient(ellipse 40% 30% at 90% 100%,rgba(0,184,95,0.04) 0%,transparent 60%);
  pointer-events:none;z-index:0;
}

/* WRAP */
.wrap{position:relative;z-index:1;max-width:960px;margin:0 auto;padding:28px 20px 50px}

/* TOP BAR */
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px}
.brand{font-family:'Syne',sans-serif;font-size:11px;font-weight:700;letter-spacing:.22em;text-transform:uppercase;color:var(--accent);display:flex;align-items:center;gap:7px}
.brand-bar{width:18px;height:2.5px;background:var(--accent);border-radius:2px}
.back-btn{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--muted);text-decoration:none;border:1px solid var(--border);padding:6px 14px;border-radius:20px;transition:all .18s}
.back-btn:hover{color:var(--accent);border-color:rgba(0,232,122,0.3)}

/* PAGE HEADER */
.page-header{margin-bottom:24px}
.eyebrow{font-size:11px;text-transform:uppercase;letter-spacing:.14em;color:var(--muted);margin-bottom:6px;display:flex;align-items:center;gap:7px}
.eyebrow::before{content:'';display:inline-block;width:16px;height:1.5px;background:var(--muted)}
.page-header h1{font-family:'Syne',sans-serif;font-size:26px;font-weight:800;color:var(--text);line-height:1.2}
.page-header h1 span{color:var(--accent)}
.page-header p{font-size:13px;color:var(--muted);margin-top:6px}

/* CITY FILTER PILLS */
.city-bar{
  display:flex;align-items:center;gap:8px;
  margin-bottom:16px;
  flex-wrap:wrap;
}
.city-label{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.1em;margin-right:4px}

.city-pill{
  padding:6px 16px;
  border-radius:20px;
  font-size:12px;font-weight:500;
  border:1.5px solid var(--border);
  background:var(--card);
  color:var(--muted);
  cursor:pointer;
  transition:all .18s;
  font-family:'DM Sans',sans-serif;
}
.city-pill:hover{border-color:rgba(0,232,122,0.35);color:var(--text)}
.city-pill.active{border-color:var(--accent);background:rgba(0,232,122,0.08);color:var(--accent);font-weight:600}

/* MAP CONTAINER */
.map-card{
  background:var(--card);
  border:1px solid var(--border);
  border-radius:var(--r);
  overflow:hidden;
  position:relative;
}

.map-card-head{
  display:flex;align-items:center;justify-content:space-between;
  padding:14px 18px;
  background:var(--card2);
  border-bottom:1px solid var(--border);
}
.map-card-head-left{display:flex;align-items:center;gap:10px}
.map-ico{width:34px;height:34px;background:rgba(0,232,122,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.map-title{font-family:'Syne',sans-serif;font-size:14px;font-weight:700}
.map-sub{font-size:11px;color:var(--muted);margin-top:1px}

.live-badge{display:flex;align-items:center;gap:6px;font-size:11px;color:var(--accent);background:rgba(0,232,122,0.1);border:1px solid rgba(0,232,122,0.2);padding:4px 12px;border-radius:20px}
.live-dot{width:7px;height:7px;border-radius:50%;background:var(--accent);animation:blink 1.4s ease-in-out infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

/* MAP IFRAME */
.map-frame-wrap{
  position:relative;
  width:100%;
  height:480px;
}
.map-frame-wrap iframe{
  width:100%;height:100%;
  border:none;display:block;
  filter:invert(0.92) hue-rotate(180deg) saturate(0.7) brightness(0.85);
  transition:filter .3s;
}
.map-frame-wrap:hover iframe{
  filter:invert(0.88) hue-rotate(180deg) saturate(0.85) brightness(0.9);
}

/* MAP OVERLAY BADGE */
.map-overlay{
  position:absolute;
  bottom:16px;left:16px;
  background:rgba(11,15,14,0.88);
  backdrop-filter:blur(8px);
  border:1px solid var(--border);
  border-radius:10px;
  padding:10px 14px;
  display:flex;align-items:center;gap:10px;
  pointer-events:none;
}
.map-overlay .pin{font-size:20px}
.map-overlay .loc-text{font-size:12px;color:var(--text);font-weight:500}
.map-overlay .loc-sub{font-size:11px;color:var(--muted)}

/* STATS ROW */
.stats-row{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:10px;
  margin-top:12px;
}
.stat-card{
  background:var(--card);
  border:1px solid var(--border);
  border-radius:var(--r);
  padding:16px;
  display:flex;align-items:center;gap:12px;
  transition:border-color .18s;
}
.stat-card:hover{border-color:rgba(0,232,122,0.2)}
.stat-ico{width:36px;height:36px;background:rgba(0,232,122,0.08);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
.stat-val{font-family:'Syne',sans-serif;font-size:18px;font-weight:800;color:var(--accent)}
.stat-lbl{font-size:11px;color:var(--muted);margin-top:1px}

/* BOTTOM ACTIONS */
.bottom-row{
  display:flex;align-items:center;justify-content:space-between;
  margin-top:20px;
  gap:10px;
  flex-wrap:wrap;
}
.info-note{
  display:flex;align-items:center;gap:7px;
  font-size:11px;color:var(--muted);
}
.btn-primary{
  display:inline-flex;align-items:center;gap:8px;
  padding:12px 24px;
  background:var(--accent);color:#051a0e;
  font-family:'Syne',sans-serif;font-size:13px;font-weight:800;
  border:none;border-radius:10px;cursor:pointer;
  text-decoration:none;
  transition:all .2s;
}
.btn-primary:hover{background:#00ff88;transform:translateY(-1px);box-shadow:0 8px 26px rgba(0,232,122,.3)}

@media(max-width:600px){
  .stats-row{grid-template-columns:1fr 1fr}
  .map-frame-wrap{height:320px}
  .page-header h1{font-size:22px}
}
</style>
</head>
<body>

<div class="wrap">

  <!-- TOP BAR -->
  <div class="topbar">
    <div class="brand"><div class="brand-bar"></div>Turfease</div>
    <a href="dashboard.php" class="back-btn">← Back to Home</a>
  </div>

  <!-- HEADER -->
  <div class="page-header">
    <div class="eyebrow">Explore</div>
    <h1>Browse Turfs <span>by Map</span></h1>
    <p>Select your city and find nearby turfs in seconds.</p>
  </div>

  <!-- CITY PILLS -->
  <div class="city-bar">
    <span class="city-label">City</span>
    <button class="city-pill active" onclick="changeCity('Ahmedabad', this)">📍 Ahmedabad</button>
    <button class="city-pill" onclick="changeCity('Gandhinagar', this)">📍 Gandhinagar</button>
    <button class="city-pill" onclick="changeCity('Rajkot', this)">📍 Rajkot</button>
    <button class="city-pill" onclick="changeCity('Surat', this)">📍 Surat</button>
    <button class="city-pill" onclick="changeCity('Vadodara', this)">📍 Vadodara</button>
  </div>

  <!-- MAP CARD -->
  <div class="map-card">

    <div class="map-card-head">
      <div class="map-card-head-left">
        <div class="map-ico">🗺️</div>
        <div>
          <div class="map-title" id="mapTitle">Ahmedabad Turfs</div>
          <div class="map-sub">Interactive map · Click to explore</div>
        </div>
      </div>
      <div class="live-badge"><span class="live-dot"></span> Live</div>
    </div>

    <div class="map-frame-wrap">
      <iframe
        id="mapFrame"
        loading="lazy"
        allowfullscreen
        referrerpolicy="no-referrer-when-downgrade"
        src="https://www.google.com/maps?q=sports+turf+Ahmedabad&output=embed">
      </iframe>

      <!-- Overlay -->
      <div class="map-overlay">
        <span class="pin">📍</span>
        <div>
          <div class="loc-text" id="overlayCity">Ahmedabad, Gujarat</div>
          <div class="loc-sub">Showing nearby turfs</div>
        </div>
      </div>
    </div>

  </div>

  <!-- STATS ROW -->
  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-ico">🏟</div>
      <div>
        <div class="stat-val">25+</div>
        <div class="stat-lbl">Turfs Available</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-ico">🏙</div>
      <div>
        <div class="stat-val">5</div>
        <div class="stat-lbl">Cities Covered</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-ico">⚡</div>
      <div>
        <div class="stat-val">Instant</div>
        <div class="stat-lbl">Booking</div>
      </div>
    </div>
  </div>

  <!-- BOTTOM ROW -->
  <div class="bottom-row">
    <div class="info-note">🔒 Location used only to show nearby turfs</div>
    <a href="turfs.php" class="btn-primary">Browse All Turfs →</a>
  </div>

</div>

<script>
const cityData = {
  'Ahmedabad': { label: 'Ahmedabad, Gujarat', title: 'Ahmedabad Turfs' },
  'Gandhinagar': { label: 'Gandhinagar, Gujarat', title: 'Gandhinagar Turfs' },
  'Rajkot': { label: 'Rajkot, Gujarat', title: 'Rajkot Turfs' },
  'Surat': { label: 'Surat, Gujarat', title: 'Surat Turfs' },
  'Vadodara': { label: 'Vadodara, Gujarat', title: 'Vadodara Turfs' },
};

function changeCity(city, btn){
  /* Update active pill */
  document.querySelectorAll('.city-pill').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');

  /* Update map */
  const frame = document.getElementById('mapFrame');
  frame.src = `https://www.google.com/maps?q=sports+turf+${encodeURIComponent(city)}&output=embed`;

  /* Update labels */
  document.getElementById('mapTitle').textContent    = cityData[city].title;
  document.getElementById('overlayCity').textContent = cityData[city].label;
}
</script>

</body>
</html>