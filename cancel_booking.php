<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];

if(isset($_GET['booking_id'])){

$booking_id = $_GET['booking_id'];

/* GET BOOKING */
$query = mysqli_query($conn,
"SELECT * FROM bookings WHERE booking_id='$booking_id'");

$data = mysqli_fetch_assoc($query);

$amount = $data['amount'];

/* GET USER NAME FROM EMAIL */
$user_query = mysqli_query($conn,
"SELECT * FROM users WHERE email='$user_email'");

$user_data = mysqli_fetch_assoc($user_query);

$user_name = $user_data['name'];

/* CANCEL BOOKING */
mysqli_query($conn,
"UPDATE bookings SET status='Cancelled' WHERE booking_id='$booking_id'");

/* ADD MONEY TO WALLET */
mysqli_query($conn,
"UPDATE users 
SET wallet_balance = wallet_balance + $amount
WHERE email='$user_email'");

}

header("Location: dashboard.php");
exit();
?>