<?php

// Connect to the database
include "config.php";


// Make sure only an admin can view certificates
require_admin_login();


// Get provider ID from the URL
$providerId = isset($_GET["id"])
    ? (int)$_GET["id"]
    : 0;


// Find the provider and their certificate
$stmt = $pdo->prepare(
    "SELECT full_name, certificate_file
     FROM providers
     WHERE id = ?"
);

$stmt->execute(array($providerId));

$provider = $stmt->fetch();


// Check if the provider or certificate was not found
if (
    !$provider ||
    $provider["certificate_file"] === ""
) {
    exit("Certificate record was not found.");
}


// Create the path to the certificate file
$filePath =
    __DIR__ .
    "/uploads/certificates/" .
    $provider["certificate_file"];


// Check if the actual file exists
if (!file_exists($filePath)) {

    $pageTitle = "Certificate Missing";

    // Include header
    include "includes/header.php";
?>


    <section class="form-page">

        <div class="form-card">

            <h1>
                Certificate File Is Missing
            </h1>

            <p>
                The old certificate file for
                <strong>
                    <?= e($provider["full_name"]) ?>
                </strong>
                is not in the uploads folder.
            </p>

            <p>
                Ask this provider to sign in and use
                <strong>Upload New Certificate</strong>
                from My Account.
            </p>


            <!-- Back to admin page -->
            <p>
                <a
                    class="blue-button"
                    href="admin.php">
                    Back to Admin
                </a>
            </p>

        </div>

    </section>


<?php

    // Include footer
    include "includes/footer.php";

    // Stop the page
    exit;
}


// Open the saved certificate file
header(
    "Location: uploads/certificates/" .
        rawurlencode($provider["certificate_file"])
);

exit;
?>