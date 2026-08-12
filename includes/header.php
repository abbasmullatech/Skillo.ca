<?php
// Some simple pages do not load config.php themselves.
// Load it here so shared helpers such as show_message() always exist.
if (!function_exists("show_message")) {
    require_once __DIR__ . "/../config.php";
}

if (!isset($pageTitle)) {
    $pageTitle = "Skillo.ca";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Skillo.ca</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="site-header">
        <div class="container header-row">
            <a class="logo" href="index.php">Skillo.ca</a>
            <button class="menu-button" id="menuButton" type="button">Menu</button>
            <nav id="mainMenu">
                <!-- <a href="index.php">Home</a> -->
                <a href="services.php">Services</a>
                <a href="providers.php">Providers</a>
                <a href="emergency_services.php">Emergency</a>
                <a href="products.php">Materials</a>
                <a href="Feature.php">Feature</a>
                <!-- <a href="contact.php">Contact</a>
                <a href="about.php">About</a> -->
                <?php if (isset($_SESSION["provider_id"])) { ?>
                    <a class="outline-button" href="provider_dashboard.php">My Account</a>
                <?php } else { ?>
                    <a class="outline-button" href="provider_login.php">Sign In</a>
                    <a class="blue-button" href="provider_register.php">Sign Up</a>
                <?php } ?>
            </nav>
        </div>
    </header>
    <main>
        <?php show_message(); ?>