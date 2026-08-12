<?php

// Connect to the database
include "config.php";


// Check if registration form was submitted
if (isset($_POST["register"])) {

    try {

        // Get information from the form
        $businessName = trim($_POST["business_name"]);
        $contactName = trim($_POST["contact_name"]);
        $email = trim($_POST["email"]);
        $phone = trim($_POST["phone"]);
        $city = trim($_POST["city"]);
        $address = trim($_POST["address"]);


        // Hash the password before saving it
        $password = password_hash(
            $_POST["password"],
            PASSWORD_DEFAULT
        );


        // Add seller to the database
        $stmt = $pdo->prepare(
            "INSERT INTO sellers
            (
                business_name,
                contact_name,
                email,
                phone,
                city,
                address,
                password
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );


        $stmt->execute(array(
            $businessName,
            $contactName,
            $email,
            $phone,
            $city,
            $address,
            $password
        ));


        // Show success message
        set_message(
            "Seller registration sent for admin approval."
        );


        // Go to seller login
        header("Location: seller_login.php");
        exit;
    } catch (PDOException $error) {

        // Email already exists
        set_message(
            "This seller email is already registered."
        );
    }
}


// Page title
$pageTitle = "Seller Registration";


// Include header
include "includes/header.php";
?>


<section class="form-page">

    <div class="form-card">

        <h1>
            Seller Registration
        </h1>


        <form method="POST">

            <!-- Business name -->
            <label>Business Name</label>
            <input name="business_name" required>


            <!-- Contact name -->
            <label>Contact Name</label>
            <input name="contact_name" required>


            <!-- Email -->
            <label>Email</label>
            <input
                type="email"
                name="email"
                required>


            <!-- Phone -->
            <label>Phone</label>
            <input name="phone" required>


            <!-- City -->
            <label>City</label>
            <input name="city" required>


            <!-- Address -->
            <label>Address</label>
            <textarea name="address" required></textarea>


            <!-- Password -->
            <label>Password</label>
            <input
                type="password"
                name="password"
                required>


            <!-- Register button -->
            <button
                class="blue-button full-button"
                name="register">
                Register Seller
            </button>

        </form>


        <!-- Login link -->
        <p class="center-text">

            <a href="seller_login.php">
                Seller Sign In
            </a>

        </p>

    </div>

</section>


<?php
// Include footer
include "includes/footer.php";
?>