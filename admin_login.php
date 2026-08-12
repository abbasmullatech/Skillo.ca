<?php

// Connect to the database and start the session
include "config.php";

// Check if the login form was submitted
if (isset($_POST["login"])) {

    // Get the email entered by the admin
    $email = trim($_POST["email"]);

    // Get the password entered by the admin
    $password = $_POST["password"];

    // Find the admin using their email
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute(array($email));

    // Get the admin record
    $admin = $stmt->fetch();

    // Check if the admin exists and the password is correct
    if ($admin && password_verify($password, $admin["password"])) {

        // Save admin information in the session
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["name"];

        // Send the admin to the admin page
        header("Location: admin.php");
        exit;
    }

    // Show an error message if login failed
    set_message("Incorrect admin email or password.");
}


// Set page title
$pageTitle = "Admin Login";

// Include header
include "includes/header.php";
?>

<section class="form-page">

    <div class="form-card">

        <h1>Admin Sign In</h1>

        <form method="POST">

            <!-- Admin email -->
            <label>Email</label>
            <input type="email" name="email" required>

            <!-- Admin password -->
            <label>Password</label>
            <input type="password" name="password" required>

            <!-- Login button -->
            <button class="blue-button full-button" name="login">
                Sign In
            </button>

        </form>

    </div>

</section>

<?php
// Include footer
include "includes/footer.php";
?>