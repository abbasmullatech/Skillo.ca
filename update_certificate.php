<?php

// Connect to the database
include "config.php";


// Make sure the provider is logged in
require_provider_login();


// Check if the upload form was submitted
if (isset($_POST["upload_certificate"])) {

    // Allowed certificate file types
    $allowed = array(
        "pdf",
        "jpg",
        "jpeg",
        "png"
    );


    // Get the uploaded file extension
    $extension = strtolower(
        pathinfo(
            $_FILES["certificate"]["name"],
            PATHINFO_EXTENSION
        )
    );


    // Check if the file type is allowed
    if (!in_array($extension, $allowed, true)) {

        set_message(
            "Please upload a PDF, JPG or PNG certificate."
        );
    } else {

        // Folder where certificates are stored
        $folder = __DIR__ . "/uploads/certificates/";


        // Create the folder if it does not exist
        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }


        // Create a new file name
        $newName =
            time() . "_" .
            basename($_FILES["certificate"]["name"]);


        // Save the uploaded certificate
        $fileSaved = move_uploaded_file(
            $_FILES["certificate"]["tmp_name"],
            $folder . $newName
        );


        // Check if upload was successful
        if ($fileSaved) {

            // Update certificate and set status back to pending
            $stmt = $pdo->prepare(
                "UPDATE providers
                 SET certificate_file = ?,
                     verification_status = 'pending'
                 WHERE id = ?"
            );

            $stmt->execute(array(
                $newName,
                $_SESSION["provider_id"]
            ));


            // Tell provider that admin must verify again
            set_message(
                "New certificate uploaded. It is now waiting for admin verification."
            );


            // Return to provider dashboard
            header("Location: provider_dashboard.php");
            exit;
        } else {

            // Upload failed
            set_message(
                "Certificate could not be uploaded. Please try again."
            );
        }
    }
}


// Page title
$pageTitle = "Update Certificate";


// Include header
include "includes/header.php";
?>


<section class="form-page">

    <div class="form-card">

        <h1>
            Upload New Certificate
        </h1>

        <p>
            Select a PDF, JPG or PNG certificate.
            Admin will verify it again.
        </p>


        <form
            method="POST"
            enctype="multipart/form-data">

            <!-- Certificate file -->
            <label>
                Certificate / Licence
            </label>

            <input
                type="file"
                name="certificate"
                accept=".pdf,.jpg,.jpeg,.png"
                required>


            <!-- Upload button -->
            <button
                class="blue-button full-button"
                name="upload_certificate">
                Upload Certificate
            </button>

        </form>

    </div>

</section>


<?php
// Include footer
include "includes/footer.php";
?>