<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($query)==1){
        $user = mysqli_fetch_assoc($query);
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: home.php");
        exit();
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – TurfEase</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --green:       #22c55e;
    --green-dim:   #16a34a;
    --green-glow:  rgba(34,197,94,0.25);
    --bg:          #060d08;
    --surface:     #0e1a11;
    --border:      rgba(34,197,94,0.18);
    --text:        #f0fdf4;
    --muted:       #6b8f72;
  }

  body {
    min-height: 100vh;
    background: var(--bg);
    font-family: 'DM Sans', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
  }

  /* ── Animated field lines background ── */
  .bg-scene {
    position: fixed; inset: 0; pointer-events: none; z-index: 0;
  }
  .bg-scene svg {
    width: 100%; height: 100%;
    opacity: 0.07;
  }
  .field-line {
    stroke: var(--green);
    stroke-width: 1.5;
    fill: none;
    stroke-dasharray: 600;
    stroke-dashoffset: 600;
    animation: drawLine 3s ease forwards;
  }
  .field-line:nth-child(2) { animation-delay: .4s; }
  .field-line:nth-child(3) { animation-delay: .8s; }
  .field-line:nth-child(4) { animation-delay: 1.2s; }
  .field-line:nth-child(5) { animation-delay: 1.5s; stroke-dasharray: 900; stroke-dashoffset: 900; }
  @keyframes drawLine {
    to { stroke-dashoffset: 0; }
  }

  /* glow orbs */
  .orb {
    position: fixed;
    border-radius: 50%;
    filter: blur(80px);
    pointer-events: none;
    z-index: 0;
    animation: floatOrb 8s ease-in-out infinite alternate;
  }
  .orb-1 { width:420px; height:420px; background:rgba(34,197,94,0.08); top:-100px; left:-80px; }
  .orb-2 { width:300px; height:300px; background:rgba(34,197,94,0.06); bottom:-60px; right:-60px; animation-delay: -4s; }
  @keyframes floatOrb {
    from { transform: translate(0, 0) scale(1); }
    to   { transform: translate(30px, 20px) scale(1.1); }
  }

  /* ── Card ── */
  .card {
    position: relative; z-index: 1;
    width: 420px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 48px 40px 40px;
    box-shadow: 0 0 0 1px rgba(34,197,94,0.05),
                0 32px 80px rgba(0,0,0,0.6),
                0 0 60px var(--green-glow);
    animation: cardIn .6s cubic-bezier(.22,1,.36,1) both;
  }
  @keyframes cardIn {
    from { opacity:0; transform: translateY(28px) scale(.97); }
    to   { opacity:1; transform: translateY(0) scale(1); }
  }

  /* ── Brand ── */
  .brand {
    display: flex; align-items: center; gap: 14px;
    margin-bottom: 32px;
    animation: fadeUp .5s .15s both;
  }
  .brand-icon {
    width: 52px; height: 52px;
    background: linear-gradient(135deg, var(--green), var(--green-dim));
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px;
    box-shadow: 0 0 24px var(--green-glow);
    flex-shrink: 0;
  }
  .brand-text {
    display: flex; flex-direction: column;
  }
  .brand-name {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 32px;
    color: var(--text);
    letter-spacing: 2px;
    line-height: 1;
  }
  .brand-sub {
    font-size: 11px;
    color: var(--muted);
    letter-spacing: 3px;
    text-transform: uppercase;
    font-weight: 500;
    margin-top: 3px;
  }

  /* ── Heading ── */
  .heading {
    margin-bottom: 28px;
    animation: fadeUp .5s .25s both;
  }
  .heading h1 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 38px;
    color: var(--text);
    letter-spacing: 2px;
    line-height: 1;
  }
  .heading p {
    font-size: 13.5px;
    color: var(--muted);
    margin-top: 6px;
    font-weight: 400;
  }

  /* ── Error ── */
  .error-box {
    display: flex; align-items: center; gap: 10px;
    background: rgba(239,68,68,0.1);
    border: 1px solid rgba(239,68,68,0.3);
    border-radius: 10px;
    padding: 12px 14px;
    margin-bottom: 20px;
    color: #fca5a5;
    font-size: 13px;
    animation: shake .4s ease;
  }
  @keyframes shake {
    0%,100% { transform: translateX(0); }
    20%     { transform: translateX(-6px); }
    40%     { transform: translateX(6px); }
    60%     { transform: translateX(-4px); }
    80%     { transform: translateX(4px); }
  }

  /* ── Form ── */
  .form { animation: fadeUp .5s .35s both; }

  .field {
    position: relative;
    margin-bottom: 16px;
  }
  .field label {
    display: block;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--muted);
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 7px;
  }
  .field-wrap {
    position: relative;
  }
  .field-icon {
    position: absolute; left: 14px; top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 16px;
    pointer-events: none;
    transition: color .2s;
  }
  .field input {
    width: 100%;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 12px;
    padding: 14px 14px 14px 44px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 14.5px;
    outline: none;
    transition: border-color .2s, background .2s, box-shadow .2s;
  }
  .field input::placeholder { color: rgba(107,143,114,.55); }
  .field input:focus {
    border-color: var(--green);
    background: rgba(34,197,94,0.05);
    box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
  }
  .field input:focus ~ .field-icon,
  .field-wrap:focus-within .field-icon { color: var(--green); }

  /* toggle password */
  .toggle-pw {
    position: absolute; right: 14px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    color: var(--muted); cursor: pointer; font-size: 16px;
    transition: color .2s;
  }
  .toggle-pw:hover { color: var(--green); }

  /* ── Forgot ── */
  .forgot {
    text-align: right;
    margin: -6px 0 22px;
  }
  .forgot a {
    font-size: 12.5px;
    color: var(--muted);
    text-decoration: none;
    transition: color .2s;
  }
  .forgot a:hover { color: var(--green); }

  /* ── Button ── */
  .btn-login {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, var(--green), var(--green-dim));
    border: none;
    border-radius: 12px;
    color: #022c12;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 18px;
    letter-spacing: 2.5px;
    cursor: pointer;
    position: relative; overflow: hidden;
    transition: transform .15s, box-shadow .2s;
    box-shadow: 0 4px 24px rgba(34,197,94,0.3);
  }
  .btn-login::after {
    content: '';
    position: absolute; inset: 0;
    background: white;
    opacity: 0;
    transition: opacity .2s;
  }
  .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(34,197,94,0.4); }
  .btn-login:hover::after { opacity: .06; }
  .btn-login:active { transform: translateY(0); }

  /* ── Divider ── */
  .divider {
    display: flex; align-items: center; gap: 12px;
    margin: 22px 0;
    color: var(--muted);
    font-size: 12px;
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  .divider::before, .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
  }

  /* ── Footer ── */
  .footer {
    text-align: center;
    font-size: 13px;
    color: var(--muted);
    animation: fadeUp .5s .45s both;
  }
  .footer a {
    color: var(--green);
    text-decoration: none;
    font-weight: 600;
    transition: opacity .2s;
  }
  .footer a:hover { opacity: .75; }

  /* ── Ticket strip ── */
  .ticket {
    margin-top: 28px;
    padding: 14px 16px;
    background: rgba(34,197,94,0.06);
    border: 1px dashed rgba(34,197,94,0.2);
    border-radius: 10px;
    display: flex; align-items: center; gap: 12px;
    animation: fadeUp .5s .5s both;
  }
  .ticket-icon { font-size: 22px; }
  .ticket-text { font-size: 12px; color: var(--muted); line-height: 1.5; }
  .ticket-text strong { color: var(--green); font-weight: 600; }

  @keyframes fadeUp {
    from { opacity:0; transform: translateY(14px); }
    to   { opacity:1; transform: translateY(0); }
  }

</style>
</head>
<body>

<!-- Background -->
<div class="bg-scene">
  <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice">
    <!-- Centre circle -->
    <circle class="field-line" cx="720" cy="450" r="160"/>
    <!-- Centre spot -->
    <circle cx="720" cy="450" r="5" fill="#22c55e" opacity="0.3"/>
    <!-- Half-way line -->
    <line class="field-line" x1="720" y1="0" x2="720" y2="900"/>
    <!-- Penalty arcs -->
    <path class="field-line" d="M 400 350 Q 500 450 400 550"/>
    <path class="field-line" d="M 1040 350 Q 940 450 1040 550"/>
    <!-- Outer border -->
    <rect class="field-line" x="60" y="60" width="1320" height="780" rx="8"/>
  </svg>
</div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<!-- Card -->
<div class="card">

  <div class="brand">
    <div class="brand-icon">🏏</div>
    <div class="brand-text">
      <span class="brand-name">TurfEase</span>
      <span class="brand-sub">Book · Play · Win</span>
    </div>
  </div>

  <div class="heading">
    <h1>Welcome</h1>
    <p>Sign in to manage your bookings</p>
  </div>

  <?php if(isset($error)): ?>
  <div class="error-box">
    <span>⚠</span>
    <span><?php echo htmlspecialchars($error); ?></span>
  </div>
  <?php endif; ?>

  <div class="form">
    <form method="post" autocomplete="on">

      <div class="field">
        <label>Email Address</label>
        <div class="field-wrap">
          <span class="field-icon">✉</span>
          <input type="email" name="email" placeholder="you@example.com" required autocomplete="email">
        </div>
      </div>

      <div class="field">
        <label>Password</label>
        <div class="field-wrap">
          <span class="field-icon">🔒</span>
          <input type="password" name="password" id="pw-input" placeholder="Enter your password" required autocomplete="current-password">
          <button type="button" class="toggle-pw" onclick="togglePw()" id="pw-toggle" aria-label="Toggle password">👁</button>
        </div>
      </div>

      <div class="forgot">
        <a href="#">Forgot password?</a>
      </div>

      <button type="submit" name="login" class="btn-login">SIGN IN</button>

    </form>
  </div>

  <div class="divider">or</div>

  <div class="footer">
    New to TurfEase? <a href="signup.php">Create an account →</a>
  </div>

  <div class="ticket">
    <div class="ticket-icon">🏟</div>
    <div class="ticket-text">
      <strong>Instant Booking</strong><br>
      Reserve turfs in seconds. Real-time availability.
    </div>
  </div>

</div>

<script>
  function togglePw() {
    const input = document.getElementById('pw-input');
    const btn   = document.getElementById('pw-toggle');
    if (input.type === 'password') {
      input.type = 'text';
      btn.textContent = '🙈';
    } else {
      input.type = 'password';
      btn.textContent = '👁';
    }
  }
</script>
</body>
</html>