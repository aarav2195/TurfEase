<?php
session_start();
include 'db.php';

$user = $_SESSION['user_name'];

$result = mysqli_query($conn,"SELECT * FROM bookings WHERE user_name='$user'");
?>

<!DOCTYPE html>
<html>
<head>

<title>My Bookings</title>

<style>

body{
font-family:Arial;
background:#f4f6f8;
}

.container{
width:800px;
margin:50px auto;
}

.card{
background:white;
padding:20px;
margin-bottom:15px;
border-radius:8px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.btn{
background:#e74c3c;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:4px;
}

</style>

</head>

<body>

<div class="container">

<h2>My Bookings</h2>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="card">

<p><b>Turf:</b> <?php echo $row['turf_name']; ?></p>
<p><b>Date:</b> <?php echo $row['booking_date']; ?></p>
<p><b>Slot:</b> <?php echo $row['time_slot']; ?></p>
<p><b>Status:</b> <?php echo $row['status']; ?></p>

<?php if($row['status']=="Booked"){ ?>

<a class="btn" href="cancel_booking.php?id=<?php echo $row['id']; ?>">
Cancel Booking
</a>

<?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>