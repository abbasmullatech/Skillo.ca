<?php

// Connect to the database
include "config.php";


// Check if the login form was submitted
if (isset($_POST["login"])) {

    // Get the email entered by the provider
    $email = trim($_POST["email"]);

    // Find the provider using their email
    $stmt = $pdo->prepare(
        "SELECT *
         FROM providers
         WHERE email = ?"
    );

    $stmt->execute(array($email));


    // Get provider information
    $provider = $stmt->fetch();


    // Check if provider exists and password is correct
    if (
        $provider
        && password_verify($_POST["password"], $provider["password"])
    ) {

        // Save provider information in the session
        $_SESSION["provider_id"] = $provider["id"];
        $_SESSION["provider_name"] = $provider["full_name"];


        // Send provider to dashboard
        header("Location: provider_dashboard.php");
        exit;
    }


    // Show error message
    set_message("Incorrect email or password.");
}


// Page title
$pageTitle = "Provider Login";


// Include header
include "includes/header.php";
?>


<section class="form-page">

    <div class="form-card">

        <h1>
            Provider Sign In
        </h1>


        <form method="POST" autocomplete="off">

            <!-- Email -->
            <label>
                Email
            </label>

            <input
                type="email"
                name="email"
                required>


            <!-- Password -->
            <label>
                Password
            </label>

            <input
                type="password"
                name="password"
                required>


            <!-- Login button -->
            <button
                class="blue-button full-button"
                name="login">
                Sign In
            </button>

        </form>


        <!-- Provider registration link -->
        <p class="center-text">

            <a href="provider_register.php">
                Create provider account
            </a>

        </p>

    </div>

</section>


<?php
// Include footer
include "includes/footer.php";
?>