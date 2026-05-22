<?php
session_start();

if(!isset($_SESSION['user_email'])){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Payment Successful</title>

<style>

body{
margin:0;
font-family:Arial;
background:linear-gradient(135deg,#1c3d2b,#203a43);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
color:white;
}

.box{
background:white;
color:#333;
padding:40px;
border-radius:15px;
text-align:center;
width:400px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.success{
font-size:60px;
color:#2f7d4f;
}

h2{
margin-top:10px;
}

p{
color:#555;
margin-bottom:20px;
}

.btn{
display:inline-block;
padding:12px 25px;
background:#2f7d4f;
color:white;
text-decoration:none;
border-radius:8px;
transition:0.3s;
}

.btn:hover{
background:#1e5c38;
}

</style>

</head>

<body>

<div class="box">

<div class="success">✔</div>

<h2>Payment Successful</h2>

<p>Your turf booking has been confirmed.</p>

<a href="home.php" class="btn">Go to Home</a>

</div>

<script>

/* AUTO REDIRECT AFTER 5 SECONDS */

setTimeout(function(){
window.location.href="home.php";
},5000);

</script>

</body>
</html>