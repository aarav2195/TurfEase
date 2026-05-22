<?php
include 'db.php';

if(isset($_POST['signup'])){
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $query  = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')";
    $result = mysqli_query($conn, $query);

    if($result){
        $success = "Registration Successful";
    } else {
        $error = "Database Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up — TurfEase</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&display=swap" rel="stylesheet">
<style>

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --green:   #00e87a;
    --green2:  #00c264;
    --dark:    #0a0f0d;
    --card:    #111915;
    --surface: #162118;
    --border:  #1f3028;
    --muted:   #4d6b57;
    --text:    #e4ede7;
    --label:   #7aad8a;
    --error:   #ff5c5c;
    --success: #00e87a;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--dark);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 16px;
    overflow: hidden;
  }

  /* Pitch grid */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
      linear-gradient(rgba(0,232,122,.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(0,232,122,.04) 1px, transparent 1px);
    background-size: 60px 60px;
    pointer-events: none;
    z-index: 0;
  }

  /* Ambient glow — top-right */
  .glow-tr {
    position: fixed;
    width: 420px; height: 420px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0,232,122,.13) 0%, transparent 70%);
    top: -120px; right: -80px;
    pointer-events: none;
    z-index: 0;
  }
  /* Ambient glow — bottom-left */
  .glow-bl {
    position: fixed;
    width: 320px; height: 320px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0,194,100,.09) 0%, transparent 70%);
    bottom: -80px; left: -80px;
    pointer-events: none;
    z-index: 0;
  }

  /* ── Wrapper ── */
  .wrapper {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 440px;
    animation: fadeUp .5s ease both;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* ── Brand row ── */
  .brand {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 32px;
  }
  .brand-icon {
    width: 38px; height: 38px;
    background: var(--green);
    border-radius: 10px;
    display: grid;
    place-items: center;
  }
  .brand-icon svg { color: var(--dark); }
  .brand-name {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 26px;
    letter-spacing: 2px;
    color: var(--text);
  }
  .brand-name span { color: var(--green); }

  /* ── Card ── */
  .card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 22px;
    padding: 38px 34px 32px;
    position: relative;
    overflow: hidden;
    animation: fadeUp .55s .06s ease both;
  }
  .card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--green), var(--green2), transparent 80%);
    border-radius: 22px 22px 0 0;
  }

  /* Corner number — decorative */
  .card-deco {
    position: absolute;
    top: 18px; right: 24px;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 80px;
    color: rgba(0,232,122,.04);
    line-height: 1;
    user-select: none;
  }

  .card-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 38px;
    letter-spacing: 1.5px;
    color: var(--text);
    line-height: 1;
    margin-bottom: 6px;
  }
  .card-title span { color: var(--green); }

  .card-sub {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 28px;
  }

  /* ── Alert messages ── */
  .alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 20px;
    animation: fadeUp .3s ease both;
  }
  .alert-error {
    background: rgba(255,92,92,.1);
    border: 1px solid rgba(255,92,92,.25);
    color: var(--error);
  }
  .alert-success {
    background: rgba(0,232,122,.1);
    border: 1px solid rgba(0,232,122,.25);
    color: var(--success);
  }
  .alert svg { flex-shrink: 0; }

  /* ── Fields ── */
  .field {
    display: flex;
    flex-direction: column;
    margin-bottom: 18px;
  }

  label {
    font-size: 11px;
    font-weight: 600;
    color: var(--label);
    letter-spacing: 1.2px;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .input-wrap {
    position: relative;
    display: flex;
    align-items: center;
  }
  .input-icon {
    position: absolute;
    left: 13px;
    color: var(--muted);
    pointer-events: none;
    display: grid;
    place-items: center;
    transition: color .2s;
  }
  .input-wrap:focus-within .input-icon { color: var(--green); }

  input {
    width: 100%;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    padding: 12px 14px 12px 40px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
  }
  input::placeholder { color: var(--muted); }
  input:focus {
    border-color: var(--green);
    box-shadow: 0 0 0 3px rgba(0,232,122,.12);
  }

  /* Password toggle */
  .toggle-pw {
    position: absolute;
    right: 13px;
    background: none;
    border: none;
    cursor: pointer;
    color: var(--muted);
    padding: 0;
    display: grid;
    place-items: center;
    transition: color .2s;
  }
  .toggle-pw:hover { color: var(--green); }

  /* ── Password strength ── */
  .strength-row {
    display: flex;
    gap: 5px;
    margin-top: 8px;
  }
  .strength-bar {
    flex: 1;
    height: 3px;
    background: var(--border);
    border-radius: 3px;
    transition: background .3s;
  }
  .strength-bar.weak   { background: #ff5c5c; }
  .strength-bar.medium { background: #f5a623; }
  .strength-bar.strong { background: var(--green); }

  .strength-label {
    font-size: 11px;
    color: var(--muted);
    margin-top: 5px;
    min-height: 14px;
    transition: color .2s;
  }

  /* ── Divider ── */
  .divider { height: 1px; background: var(--border); margin: 22px 0; }

  /* ── Submit ── */
  .btn {
    width: 100%;
    padding: 14px;
    background: var(--green);
    color: var(--dark);
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 20px;
    letter-spacing: 2px;
    transition: transform .2s, box-shadow .2s, background .2s;
    position: relative;
    overflow: hidden;
  }
  .btn::after {
    content: '→';
    position: absolute;
    right: 20px; top: 50%;
    transform: translateY(-50%);
    font-size: 17px;
    opacity: 0;
    transition: opacity .2s, right .2s;
  }
  .btn:hover {
    background: #00f584;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,232,122,.3);
  }
  .btn:hover::after { opacity: 1; right: 16px; }
  .btn:active { transform: scale(.98); }

  /* ── Footer link ── */
  .foot {
    text-align: center;
    font-size: 13px;
    color: var(--muted);
    margin-top: 22px;
  }
  .foot a {
    color: var(--green);
    text-decoration: none;
    font-weight: 600;
    transition: opacity .15s;
  }
  .foot a:hover { opacity: .8; }

  /* ── Terms ── */
  .terms {
    font-size: 11px;
    color: var(--muted);
    text-align: center;
    margin-top: 14px;
    line-height: 1.6;
  }
  .terms a { color: var(--label); text-decoration: none; }
  .terms a:hover { color: var(--green); }

  @media (max-width: 480px) {
    .card { padding: 28px 18px 24px; }
  }

</style>
</head>
<body>

<div class="glow-tr"></div>
<div class="glow-bl"></div>

<div class="wrapper">

  <!-- Brand -->
  <div class="brand">
    <div class="brand-icon">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
        <path d="M2 17l10 5 10-5"/>
        <path d="M2 12l10 5 10-5"/>
      </svg>
    </div>
    <div class="brand-name">Turf<span>Ease</span></div>
  </div>

  <!-- Card -->
  <div class="card">
    <div class="card-deco">01</div>

    <h1 class="card-title">Create <span>Account</span></h1>
    <p class="card-sub">Join thousands of players. Book your pitch in seconds.</p>

    <!-- Alerts -->
    <?php if(isset($error)): ?>
    <div class="alert alert-error">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>

    <?php if(isset($success)): ?>
    <div class="alert alert-success">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
      </svg>
      <?php echo htmlspecialchars($success); ?>
    </div>
    <?php endif; ?>

    <form method="post" id="signupForm">

      <!-- Full Name -->
      <div class="field">
        <label>
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
          Full Name
        </label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
          </span>
          <input type="text" name="name" placeholder="e.g. Rahul Sharma" required autocomplete="name">
        </div>
      </div>

      <!-- Email -->
      <div class="field">
        <label>
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/></svg>
          Email Address
        </label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/></svg>
          </span>
          <input type="email" name="email" placeholder="you@example.com" required autocomplete="email">
        </div>
      </div>

      <!-- Password -->
      <div class="field">
        <label>
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Password
        </label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </span>
          <input type="password" name="password" id="pwInput" placeholder="Min. 8 characters" required autocomplete="new-password">
          <button type="button" class="toggle-pw" id="togglePw" aria-label="Toggle password">
            <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
        <!-- Strength meter -->
        <div class="strength-row" id="strengthBars">
          <div class="strength-bar" id="bar1"></div>
          <div class="strength-bar" id="bar2"></div>
          <div class="strength-bar" id="bar3"></div>
          <div class="strength-bar" id="bar4"></div>
        </div>
        <div class="strength-label" id="strengthLabel"></div>
      </div>

      <div class="divider"></div>

      <button type="submit" name="signup" class="btn">Create My Account</button>

    </form>

    <div class="foot">
      Already have an account? <a href="login.php">Log in</a>
    </div>

    <p class="terms">
      By signing up you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
    </p>

  </div><!-- .card -->

</div><!-- .wrapper -->

<script>
  // ── Password visibility toggle ──
  const pwInput  = document.getElementById('pwInput');
  const togglePw = document.getElementById('togglePw');
  const eyeIcon  = document.getElementById('eyeIcon');

  const eyeOpen   = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
  const eyeClosed = `<line x1="17.94" y1="17.94" x2="22" y2="22"/><line x1="1" y1="1" x2="6.07" y2="6.07"/>
    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 11 7 11 7a18.45 18.45 0 0 1-3.88 4.94"/>
    <path d="M14.12 14.12A3 3 0 0 1 9.88 9.88"/>
    <path d="M1 1l4.35 4.35M9.9 4.24A10 10 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>`;

  togglePw.addEventListener('click', () => {
    const isText = pwInput.type === 'text';
    pwInput.type = isText ? 'password' : 'text';
    eyeIcon.innerHTML = isText ? eyeOpen : eyeClosed;
  });

  // ── Password strength meter ──
  const bars   = [document.getElementById('bar1'), document.getElementById('bar2'),
                  document.getElementById('bar3'), document.getElementById('bar4')];
  const label  = document.getElementById('strengthLabel');

  function calcStrength(pw) {
    let score = 0;
    if (pw.length >= 8)  score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;
    return score;
  }

  pwInput.addEventListener('input', () => {
    const pw    = pwInput.value;
    const score = pw.length ? calcStrength(pw) : 0;
    const colors = { 1: 'weak', 2: 'weak', 3: 'medium', 4: 'strong' };
    const labels = { 0: '', 1: 'Weak — add uppercase, numbers & symbols', 2: 'Fair — getting better!', 3: 'Good — add a symbol to strengthen', 4: 'Strong password ✓' };
    const labelColors = { 1: '#ff5c5c', 2: '#ff5c5c', 3: '#f5a623', 4: 'var(--green)' };

    bars.forEach((b, i) => {
      b.className = 'strength-bar';
      if (pw.length && i < score) b.classList.add(colors[score] || '');
    });

    label.textContent  = labels[score] || '';
    label.style.color  = pw.length ? (labelColors[score] || 'var(--muted)') : 'var(--muted)';
  });
</script>

</body>
</html>