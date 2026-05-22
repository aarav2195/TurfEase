<?php
include 'db.php';

$turf = $_GET['turf'];

$booked_slots = [];

/* ---------- FETCH PRICE FROM DATABASE ---------- */
$price_query = mysqli_query($conn, "SELECT price FROM turf WHERE turf_name='$turf'");
$price_data  = mysqli_fetch_assoc($price_query);
$price       = $price_data['price'];

$result = mysqli_query($conn,
"SELECT time_slot FROM bookings 
WHERE turf_name='$turf' 
AND status='Booked'");

while($row = mysqli_fetch_assoc($result)){
    $booked_slots[] = $row['time_slot'];
}

if (isset($_POST['submit'])) {
    $name           = $_POST['name'];
    $turf           = $_POST['turf'];
    $date           = $_POST['date'];
    $time_slot      = $_POST['time_slot'];
    $amount         = $_POST['amount'];
    $payment_method = $_POST['payment_method'];

    header("Location: payment.php?turf=$turf&date=$date&slot=$time_slot&amount=$amount&name=$name&method=$payment_method");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Turf — PlayField</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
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
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--dark);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 16px;
    overflow-x: hidden;
  }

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

  body::after {
    content: '';
    position: fixed;
    width: 500px; height: 500px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0,232,122,.12) 0%, transparent 70%);
    top: -100px; left: -100px;
    pointer-events: none;
    z-index: 0;
  }

  .wrapper {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 480px;
  }

  .badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(0,232,122,.1);
    border: 1px solid rgba(0,232,122,.2);
    border-radius: 100px;
    padding: 6px 14px;
    font-size: 11px;
    font-weight: 600;
    color: var(--green);
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 18px;
  }
  .badge-dot {
    width: 7px; height: 7px;
    background: var(--green);
    border-radius: 50%;
    animation: pulse 1.6s infinite;
  }
  @keyframes pulse {
    0%,100% { opacity: 1; transform: scale(1); }
    50%      { opacity: .4; transform: scale(1.4); }
  }

  .page-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(42px, 10vw, 64px);
    letter-spacing: 2px;
    color: var(--text);
    line-height: 1;
    margin-bottom: 6px;
  }
  .page-title span { color: var(--green); }

  .page-sub {
    font-size: 14px;
    color: var(--muted);
    margin-bottom: 36px;
  }

  .card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 36px 32px;
    position: relative;
    overflow: hidden;
  }
  .card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--green), var(--green2), transparent);
    border-radius: 20px 20px 0 0;
  }

  .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

  .field { display: flex; flex-direction: column; margin-bottom: 20px; }
  .field.full { grid-column: 1 / -1; }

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
  label svg { opacity: .7; }

  input, select {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    padding: 12px 14px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    appearance: none;
    -webkit-appearance: none;
    width: 100%;
  }
  input::placeholder { color: var(--muted); }
  input:focus, select:focus {
    border-color: var(--green);
    box-shadow: 0 0 0 3px rgba(0,232,122,.12);
  }
  input[readonly] {
    color: var(--green);
    font-weight: 600;
    cursor: default;
  }

  .select-wrap { position: relative; }
  .select-wrap::after {
    content: '';
    position: absolute;
    right: 14px; top: 50%;
    transform: translateY(-50%);
    width: 0; height: 0;
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 6px solid var(--muted);
    pointer-events: none;
  }

  select option { background: #1a2a20; }
  select option:disabled { color: var(--muted); }

  .price-strip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface);
    border: 1px solid rgba(0,232,122,.2);
    border-radius: 12px;
    padding: 16px 18px;
    margin-bottom: 20px;
  }
  .price-label {
    font-size: 12px;
    color: var(--muted);
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  .price-amount {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 32px;
    letter-spacing: 1px;
    color: var(--green);
  }
  .price-per {
    font-size: 11px;
    color: var(--muted);
    text-align: right;
  }

  .slot-legend {
    display: flex;
    gap: 16px;
    margin-bottom: 12px;
  }
  .legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    color: var(--muted);
  }
  .legend-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
  }
  .legend-dot.avail  { background: var(--green); }
  .legend-dot.booked { background: #ff4d4d; }

  .btn {
    width: 100%;
    padding: 15px;
    background: var(--green);
    color: var(--dark);
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 20px;
    letter-spacing: 2px;
    transition: transform .2s, box-shadow .2s, background .2s;
    margin-top: 4px;
    position: relative;
    overflow: hidden;
  }
  .btn::after {
    content: '→';
    position: absolute;
    right: 20px;
    top: 50%; transform: translateY(-50%);
    font-size: 18px;
    opacity: 0;
    transition: opacity .2s, right .2s;
  }
  .btn:hover {
    background: #00f584;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,232,122,.35);
  }
  .btn:hover::after { opacity: 1; right: 16px; }
  .btn:active { transform: scale(.98); }

  .divider {
    height: 1px;
    background: var(--border);
    margin: 24px 0;
  }

  .secure {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 11px;
    color: var(--muted);
    margin-top: 18px;
    letter-spacing: .5px;
  }
  .secure svg { color: var(--green); }

  @media (max-width: 520px) {
    .card { padding: 26px 18px; }
    .row  { grid-template-columns: 1fr; }
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .wrapper { animation: fadeUp .5s ease both; }
  .card    { animation: fadeUp .55s .08s ease both; }

</style>
</head>
<body>

<div class="wrapper">

  <div class="badge">
    <span class="badge-dot"></span>
    Live Availability
  </div>

  <h1 class="page-title">Book Your <span>Turf</span></h1>
  <p class="page-sub">Secure your slot in seconds. Play more, wait less.</p>

  <div class="card">
    <form method="post">

      <div class="row">

        <!-- Name -->
        <div class="field">
          <label>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            Your Name
          </label>
          <input type="text" name="name" placeholder="e.g. Rahul Sharma" required>
        </div>

        <!-- Turf -->
        <div class="field">
          <label>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            Turf
          </label>
          <input type="text" name="turf" value="<?php echo htmlspecialchars($_GET['turf']); ?>" readonly>
        </div>

      </div><!-- .row -->

      <!-- Date -->
      <div class="field">
        <label>
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          Select Date
        </label>
        <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
      </div>

      <!-- Time Slot -->
      <div class="field">
        <label>
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 15.5"/></svg>
          Time Slot
        </label>
        <div class="slot-legend">
          <span class="legend-item"><span class="legend-dot avail"></span>Available</span>
          <span class="legend-item"><span class="legend-dot booked"></span>Booked</span>
        </div>
        <div class="select-wrap">
          <select name="time_slot" required>
            <option value="">Choose a time slot</option>
            <?php
            $slots = [
              "06:00 AM - 07:00 AM","07:00 AM - 08:00 AM",
              "08:00 AM - 09:00 AM","09:00 AM - 10:00 AM",
              "10:00 AM - 11:00 AM","06:00 PM - 07:00 PM",
              "07:00 PM - 08:00 PM","08:00 PM - 09:00 PM",
              "09:00 PM - 10:00 PM","10:00 PM - 11:00 PM"
            ];
            foreach($slots as $slot){
              if(in_array($slot,$booked_slots)){
                echo "<option disabled style='color:#ff4d4d;'>$slot — Booked</option>";
              } else {
                echo "<option value='$slot'>$slot</option>";
              }
            }
            ?>
          </select>
        </div>
      </div>

      <div class="divider"></div>

      <!-- Price (from DB) -->
      <div class="price-strip">
        <div>
          <div class="price-label">Total Amount</div>
          <div class="price-amount">₹<?php echo $price; ?></div>
        </div>
        <div class="price-per">per<br>hour</div>
      </div>

      <input type="hidden" name="amount" value="<?php echo $price; ?>">

      <!-- Payment Method -->
      <div class="field">
        <label>
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
          Payment Method
        </label>
        <div class="select-wrap">
          <select name="payment_method" required>
            <option value="">Select method</option>
            <option value="online">Online Payment</option>
          </select>
        </div>
      </div>

      <button type="submit" name="submit" class="btn">Proceed to Payment</button>

    </form>
  </div><!-- .card -->

  <p class="secure">
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    256-bit encrypted · Secure checkout
  </p>

</div><!-- .wrapper -->

</body>
</html>