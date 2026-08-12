<?php

// Connect to the database and start the session
include "config.php";

// Remove admin information from the session
unset($_SESSION["admin_id"]);
unset($_SESSION["admin_name"]);

// Send the admin back to the login page
header("Location: admin_login.php");
exit;
