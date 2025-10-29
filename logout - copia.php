<?php
// CBTIS52-Token: 79XZ-2025
define('UNC_FINGERPRINT', '79XZ-2025-f628f1e62bda0b1f92cfd8ce2a1b4175');

session_start();
session_destroy();
header('Location: login.php');
exit;
?>
