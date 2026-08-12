<?php

// Connect to the database
include "config.php";


// Get all active services/trades
$sectors = $pdo->query(
    "SELECT id, name
     FROM sectors
     WHERE active = 1
     ORDER BY name"
)->fetchAll();


// Check if registration form was submitted
if (isset($_POST["register"])) {

    // Allowed certificate file types
    $allowed = array("pdf", "jpg", "jpeg", "png");

    // Get the file extension
    $extension = strtolower(
        pathinfo($_FILES["certificate"]["name"], PATHINFO_EXTENSION)
    );


    // Check file type
    if (!in_array($extension, $allowed, true)) {

        set_message("Certificate must be a PDF, JPG or PNG file.");

        // Check file size
    } elseif ($_FILES["certificate"]["size"] > 5 * 1024 * 1024) {

        set_message("Certificate file must be smaller than 5 MB.");
    } else {

        // Folder where certificates will be saved
        $uploadFolder = __DIR__ . "/uploads/certificates/";


        // Create the folder if it does not exist
        if (!is_dir($uploadFolder)) {
            mkdir($uploadFolder, 0775, true);
        }


        // Create a unique file name
        $certificateName =
            time() . "_" . basename($_FILES["certificate"]["name"]);


        // Move uploaded file to the certificates folder
        $fileSaved = move_uploaded_file(
            $_FILES["certificate"]["tmp_name"],
            $uploadFolder . $certificateName
        );


        // Check if the file was uploaded successfully
        if (!$fileSaved) {

            set_message(
                "Certificate could not be uploaded. Please choose the file again."
            );
        } else {

            // SQL query to create the provider account
            $sql = "
                INSERT INTO providers
                (
                    sector_id,
                    full_name,
                    email,
                    phone,
                    experience_years,
                    city,
                    address,
                    service_overview,
                    certificate_file,
                    password,
                    verification_status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
            ";


            try {

                // Add provider information to database
                $stmt = $pdo->prepare($sql);

                $stmt->execute(array(
                    (int)$_POST["sector_id"],
                    trim($_POST["full_name"]),
                    trim($_POST["email"]),
                    trim($_POST["phone"]),
                    (int)$_POST["experience_years"],
                    trim($_POST["city"]),
                    trim($_POST["address"]),
                    trim($_POST["service_overview"]),
                    $certificateName,
                    password_hash(
                        $_POST["password"],
                        PASSWORD_DEFAULT
                    )
                ));


                // Show success message
                set_message(
                    "Registration sent. An admin will verify your certificate before your profile is public."
                );


                // Go to provider login
                header("Location: provider_login.php");
                exit;
            } catch (PDOException $error) {

                // Email already exists
                set_message("This email is already registered.");
            }
        }
    }
}


// Page title
$pageTitle = "Provider Registration";

// Include header
include "includes/header.php";
?>


<section class="form-page">

    <div class="form-card">

        <p class="eyebrow">
            JOIN SKILLO.CA
        </p>

        <h1>
            Provider Registration
        </h1>

        <p>
            Upload your professional certificate for verification.
        </p>


        <form method="POST" enctype="multipart/form-data">

            <!-- Full name -->
            <label>Full Name</label>
            <input name="full_name" required>


            <!-- Email -->
            <label>Email</label>
            <input type="email" name="email" required>


            <!-- Phone -->
            <label>Phone</label>
            <input name="phone" required>


            <!-- Trade/service -->
            <label>Trade / Service</label>

            <select name="sector_id" required>

                <option value="">
                    Choose a service
                </option>


                <?php

                // Display all available services
                for ($i = 0; $i < count($sectors); $i++) {
                ?>

                    <option value="<?= $sectors[$i]["id"] ?>">
                        <?= e($sectors[$i]["name"]) ?>
                    </option>

                <?php
                }
                ?>

            </select>


            <!-- Experience -->
            <label>Years of Experience</label>

            <input
                type="number"
                name="experience_years"
                min="0"
                required>


            <!-- City -->
            <label>City</label>
            <input name="city" required>


            <!-- Address -->
            <label>Address</label>
            <textarea name="address" required></textarea>


            <!-- Service overview -->
            <label>Service Overview</label>
            <textarea name="service_overview" required></textarea>


            <!-- Certificate -->
            <label>
                Certificate / Licence (PDF, JPG or PNG)
            </label>

            <input
                type="file"
                name="certificate"
                accept=".pdf,.jpg,.jpeg,.png"
                required>


            <!-- Password -->
            <label>Password</label>
            <input type="password" name="password" required>


            <!-- Register button -->
            <button
                class="blue-button full-button"
                name="register">
                Register
            </button>

        </form>


        <!-- Login link -->
        <p class="center-text">
            Already registered?
            <a href="provider_login.php">Sign In</a>
        </p>

    </div>

</section>


<?php
// Include footer
include "includes/footer.php";
?>