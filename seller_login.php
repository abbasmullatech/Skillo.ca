<?php

// Connect to the database
include "config.php";


// Check if login form was submitted
if (isset($_POST["login"])) {

    // Get the email entered by the seller
    $email = trim($_POST["email"]);


    // Find seller using email
    $stmt = $pdo->prepare(
        "SELECT *
         FROM sellers
         WHERE email = ?"
    );

    $stmt->execute(array($email));


    // Get seller information
    $seller = $stmt->fetch();


    // Check if seller exists and password is correct
    if (
        $seller
        && password_verify($_POST["password"], $seller["password"])
    ) {

        // Save seller ID in the session
        $_SESSION["seller_id"] = $seller["id"];


        // Send seller to dashboard
        header("Location: seller_dashboard.php");
        exit;
    }


    // Show error message
    set_message("Incorrect email or password.");
}


// Page title
$pageTitle = "Seller Login";


// Include header
include "includes/header.php";
?>


<section class="form-page">

    <div class="form-card">

        <h1>
            Seller Sign In
        </h1>


        <form method="POST">

            <!-- Seller email -->
            <label>Email</label>

            <input
                type="email"
                name="email"
                required>


            <!-- Seller password -->
            <label>Password</label>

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


        <!-- Registration link -->
        <p class="center-text">

            <a href="seller_register.php">
                Register your business
            </a>

        </p>

    </div>

</section>


<?php
// Include footer
include "includes/footer.php";
?>