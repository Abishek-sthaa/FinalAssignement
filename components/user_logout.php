<?php
session_start();

// clear session
$_SESSION = [];
session_destroy();

// clear persistent login cookie
if(isset($_COOKIE['user_id'])){
   setcookie('user_id', '', time() - 3600, '/');
}

header('location:../home.php');
exit();
?>
