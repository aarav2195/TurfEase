<?php
if(session_status() === PHP_SESSION_NONE){
session_start();
}?>

<style>

.navbar{
background:#2f7d4f;
color:white;
padding:14px 40px;
display:flex;
justify-content:space-between;
align-items:center;
font-family:Arial;
}

.logo{
font-size:20px;
font-weight:bold;
}

.menu{
display:flex;
gap:25px;
align-items:center;
}

.menu a{
color:white;
text-decoration:none;
font-size:14px;
font-weight:500;
}

.menu a:hover{
text-decoration:underline;
}

.user{
display:flex;
align-items:center;
gap:5px;
}

</style>


</div>