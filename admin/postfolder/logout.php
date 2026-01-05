<?php
session_start();
session_destroy();

// Clear login cookies
setcookie('error', 0, time() - 1, '/bio/');
setcookie('lock', 0, time() - 1, '/bio/');

header('location:../login.php');
exit;
?>
