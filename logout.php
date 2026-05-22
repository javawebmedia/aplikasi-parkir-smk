<?php 
// start session
session_start();
// session unser
session_unset();
// Destroy the session
session_destroy();
header('Location: login.php?logout=sukses');
exit;
?>