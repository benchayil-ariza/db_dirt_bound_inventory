<?php
session_start();
session_unset();
session_destroy();
// Redirect back to login.php
header("Location: login.php");
exit();
?>