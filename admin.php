<?php

// Connect to the database
include "config.php";

// Make sure only logged-in admins can access this page
require_admin_login();


// --------------------------------------------------
// PROVIDER VERIFICATION
// --------------------------------------------------

if (isset($_GET["provider_id"], $_GET["provider_status"])) {

    // Get the provider ID
    $providerId = (int) $_GET["provider_id"];

    // Check the requested status
    if ($_GET["provider_status"] === "verified") {
        $status = "verified";
    } else {
        $status = "rejected";
    }

    // Update provider status
    $stmt = $pdo->prepare(
        "UPDATE providers
         SET verification_status = ?
         WHERE id = ?"
    );

    $stmt->execute(array($status, $providerId));

    // Show success message
    set_message("Provider status updated.");

    // Return to admin page
    header("Location: admin.php");
    exit;
}


// --------------------------------------------------
// SELLER APPROVAL
// --------------------------------------------------

if (isset($_GET["seller_id"], $_GET["seller_status"])) {

    // Get the seller ID
    $sellerId = (int) $_GET["seller_id"];

    // Check the requested status
    if ($_GET["seller_status"] === "approved") {
        $status = "approved";
    } else {
        $status = "rejected";
    }

    // Update seller status
    $stmt = $pdo->prepare(
        "UPDATE sellers
         SET status = ?
         WHERE id = ?"
    );

    $stmt->execute(array($status, $sellerId));

    // Show success message
    set_message("Seller status updated.");

    // Return to admin page
    header("Location: admin.php");
    exit;
}


// --------------------------------------------------
// ADD CONSTRUCTION TIP
// --------------------------------------------------

if (isset($_POST["add_tip"])) {

    // Get the title and tip from the form
    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    // Insert the new tip into the database
    $stmt = $pdo->prepare(
        "INSERT INTO tips (title, content)
         VALUES (?, ?)"
    );

    $stmt->execute(array($title, $content));

    // Show success message
    set_message("Tip added.");

    // Return to admin page
    header("Location: admin.php");
    exit;
}


// --------------------------------------------------
// GET DATA FROM DATABASE
// --------------------------------------------------

// Get all providers and their trade name
$providers = $pdo->query(
    "SELECT providers.*, sectors.name AS trade
     FROM providers
     JOIN sectors ON providers.sector_id = sectors.id
     ORDER BY providers.id DESC"
)->fetchAll();


// Get all sellers
$sellers = $pdo->query(
    "SELECT *
     FROM sellers
     ORDER BY id DESC"
)->fetchAll();


// Get all customer requests
$requests = $pdo->query(
    "SELECT
        name AS customer_name,
        email,
        phone AS service_needed,
        message AS description
     FROM inquiries
     ORDER BY id DESC"
)->fetchAll();


// Set page title
$pageTitle = "Admin";

// Include website header
include "includes/header.php";
?>


<section class="container section page-heading admin-page">

    <!-- Page heading -->
    <p class="eyebrow">ADMIN AREA</p>
    <h1>Skillo.ca Records</h1>

    <!-- Logout button -->
    <p>
        <a class="outline-button" href="admin_logout.php">
            Admin Log Out
        </a>
    </p>


    <!-- ==========================================
         PROVIDER VERIFICATION
         ========================================== -->

    <h2>Provider Certificate Verification</h2>

    <div class="table-wrap">

        <table>

            <tr>
                <th>Provider</th>
                <th>Certificate</th>
                <th>Status</th>
                <th>Action</th>
            </tr>


            <?php foreach ($providers as $provider) { ?>

                <tr>

                    <!-- Provider name and trade -->
                    <td>
                        <?= e($provider["full_name"]) ?>
                        <br>
                        <?= e($provider["trade"]) ?>
                    </td>


                    <!-- Certificate -->
                    <td>

                        <?php if ($provider["certificate_file"] != "") { ?>

                            <a
                                href="view_certificate.php?id=<?= $provider["id"] ?>"
                                target="_blank">
                                Open certificate
                            </a>

                        <?php } ?>

                    </td>


                    <!-- Current verification status -->
                    <td>
                        <?= e($provider["verification_status"]) ?>
                    </td>


                    <!-- Verify / Reject buttons -->
                    <td>

                        <a
                            href="admin.php?provider_id=<?= $provider["id"] ?>&provider_status=verified">
                            Verify
                        </a>

                        |

                        <a
                            href="admin.php?provider_id=<?= $provider["id"] ?>&provider_status=rejected">
                            Reject
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <!-- ==========================================
         SELLER APPROVALS
         ========================================== -->

    <h2>Seller Approvals</h2>

    <div class="table-wrap">

        <table>

            <tr>
                <th>Business</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Action</th>
            </tr>


            <?php foreach ($sellers as $seller) { ?>

                <tr>

                    <!-- Business name -->
                    <td>
                        <?= e($seller["business_name"]) ?>
                    </td>


                    <!-- Contact information -->
                    <td>
                        <?= e($seller["contact_name"]) ?>
                        <br>
                        <?= e($seller["email"]) ?>
                    </td>


                    <!-- Seller status -->
                    <td>
                        <?= e($seller["status"]) ?>
                    </td>


                    <!-- Approve / Reject buttons -->
                    <td>

                        <a
                            href="admin.php?seller_id=<?= $seller["id"] ?>&seller_status=approved">
                            Approve
                        </a>

                        |

                        <a
                            href="admin.php?seller_id=<?= $seller["id"] ?>&seller_status=rejected">
                            Reject
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <!-- ==========================================
         ADD CONSTRUCTION TIP
         ========================================== -->

    <div class="form-card">

        <h2>Add a Construction Tip</h2>

        <form method="POST">

            <!-- Tip title -->
            <label>Title</label>
            <input name="title" required>


            <!-- Tip content -->
            <label>Tip</label>
            <textarea name="content" required></textarea>


            <!-- Submit button -->
            <button
                class="blue-button full-button"
                name="add_tip">
                Add Tip
            </button>

        </form>

    </div>


    <!-- ==========================================
         CUSTOMER REQUESTS
         ========================================== -->

    <h2>Customer Requests</h2>

    <div class="table-wrap">

        <table>

            <tr>
                <th>Customer</th>
                <th>Service</th>
                <th>Details</th>
            </tr>


            <?php foreach ($requests as $request) { ?>

                <tr>

                    <!-- Customer information -->
                    <td>
                        <?= e($request["customer_name"]) ?>
                        <br>
                        <?= e($request["email"]) ?>
                    </td>


                    <!-- Requested service -->
                    <td>
                        <?= e($request["service_needed"]) ?>
                    </td>


                    <!-- Customer message -->
                    <td>
                        <?= e($request["description"]) ?>
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</section>


<?php
// Include website footer
include "includes/footer.php";
?>