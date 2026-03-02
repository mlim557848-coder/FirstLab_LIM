<?php
// pages/logout.php

session_start();
session_unset();     // optional but good practice
session_destroy();

// Redirect directly to login page
header("Location: login.php");
exit;
?>