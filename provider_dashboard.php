<?php

// Connect to the database
include "config.php";


// Make sure the provider is logged in
require_provider_login();


// Get the logged-in provider's information
$stmt = $pdo->prepare(
    "SELECT
        providers.*,
        sectors.name AS sector_name
     FROM providers
     JOIN sectors
        ON providers.sector_id = sectors.id
     WHERE providers.id = ?"
);

$stmt->execute(array($_SESSION["provider_id"]));

$provider = $stmt->fetch();


// --------------------------------------------------
// ADD EMERGENCY SERVICE
// --------------------------------------------------

if (
    isset($_POST["add_emergency"])
    && $provider["verification_status"] === "verified"
) {

    // Get information from the form
    $serviceType = $_POST["service_type"];
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $availability = trim($_POST["emergency_availability"]);


    // Add emergency service to the database
    $stmt = $pdo->prepare(
        "INSERT INTO emergency_services
        (provider_id, service_type, title, description, availability)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute(array(
        $_SESSION["provider_id"],
        $serviceType,
        $title,
        $description,
        $availability
    ));


    // Show success message
    set_message("Emergency service added.");


    // Return to dashboard
    header("Location: provider_dashboard.php");
    exit;
}


// --------------------------------------------------
// GET PROVIDER'S EMERGENCY SERVICES
// --------------------------------------------------

$stmt = $pdo->prepare(
    "SELECT *
     FROM emergency_services
     WHERE provider_id = ?
     ORDER BY id DESC"
);

$stmt->execute(array($_SESSION["provider_id"]));

$services = $stmt->fetchAll();


// --------------------------------------------------
// GET CUSTOMER REQUESTS
// --------------------------------------------------

$stmt = $pdo->prepare(
    "SELECT
        name,
        email,
        phone,
        message,
        created_at
     FROM inquiries
     WHERE provider_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute(array($_SESSION["provider_id"]));

$requests = $stmt->fetchAll();


// Page title
$pageTitle = "Provider Dashboard";

// Include header
include "includes/header.php";
?>


<!-- ==========================================
     PROVIDER PROFILE
     ========================================== -->

<section class="container section page-heading">

    <p class="eyebrow">
        PROVIDER DASHBOARD
    </p>

    <h1>
        Welcome, <?= e($provider["full_name"]) ?>!
    </h1>


    <div class="dashboard-card">

        <h2>Your Profile</h2>


        <!-- Provider trade -->
        <p>
            <strong>Trade:</strong>
            <?= e($provider["sector_name"]) ?>
        </p>


        <!-- Certificate status -->
        <p>
            <strong>Certificate status:</strong>
            <?= e(ucfirst($provider["verification_status"])) ?>
        </p>


        <!-- Update certificate -->
        <a
            class="blue-button"
            href="update_certificate.php">
            Upload New Certificate
        </a>


        <!-- Logout -->
        <a
            class="outline-button"
            href="logout.php">
            Log Out
        </a>

    </div>

</section>



<!-- ==========================================
     ADD EMERGENCY SERVICE
     ========================================== -->

<section class="form-page">

    <div class="form-card">

        <h2>Add Emergency Service</h2>


        <?php

        // Check if provider's certificate is verified
        if ($provider["verification_status"] !== "verified") {
        ?>

            <p class="error-text">
                Your certificate must be verified before you can
                add an emergency listing.
            </p>

        <?php
        } else {
        ?>


            <form method="POST">

                <!-- Emergency service type -->
                <label>Service Type</label>

                <select name="service_type">

                    <option>Snow Removal</option>
                    <option>Storm Cleanup</option>
                    <option>Emergency Plumbing</option>
                    <option>Emergency Electrical Repair</option>
                    <option>Other Emergency Service</option>

                </select>


                <!-- Service title -->
                <label>Short Title</label>

                <input
                    name="title"
                    placeholder="24/7 snow removal"
                    required>


                <!-- Description -->
                <label>Description</label>

                <textarea
                    name="description"
                    required></textarea>


                <!-- Availability -->
                <label>Availability</label>

                <input
                    name="emergency_availability"
                    placeholder="24/7 or Weekends"
                    required>


                <!-- Submit -->
                <button
                    class="blue-button full-button"
                    name="add_emergency">
                    Add Emergency Service
                </button>

            </form>


        <?php
        }
        ?>

    </div>

</section>



<!-- ==========================================
     PROVIDER'S EMERGENCY SERVICES
     ========================================== -->

<section class="container section">

    <h2>
        Your Emergency Services
    </h2>


    <div class="table-wrap">

        <table>

            <tr>
                <th>Type</th>
                <th>Title</th>
                <th>Availability</th>
            </tr>


            <?php

            // Loop through emergency services
            for ($i = 0; $i < count($services); $i++) {
            ?>

                <tr>

                    <!-- Service type -->
                    <td>
                        <?= e($services[$i]["service_type"]) ?>
                    </td>


                    <!-- Service title -->
                    <td>
                        <?= e($services[$i]["title"]) ?>
                    </td>


                    <!-- Availability -->
                    <td>
                        <?= e($services[$i]["availability"]) ?>
                    </td>

                </tr>

            <?php
            }
            ?>

        </table>

    </div>

</section>



<!-- ==========================================
     CUSTOMER REQUESTS
     ========================================== -->

<section class="container section">

    <h2>
        Customer Requests
    </h2>


    <div class="table-wrap">

        <table>

            <tr>
                <th>Customer</th>
                <th>Contact</th>
                <th>Request</th>
                <th>Received</th>
            </tr>


            <?php

            // Show message if there are no requests
            if (count($requests) === 0) {
            ?>

                <tr>
                    <td colspan="4">
                        No customer requests yet.
                    </td>
                </tr>

            <?php
            }
            ?>


            <?php

            // Loop through customer requests
            for ($i = 0; $i < count($requests); $i++) {
            ?>

                <tr>

                    <!-- Customer name -->
                    <td>
                        <?= e($requests[$i]["name"]) ?>
                    </td>


                    <!-- Email and phone -->
                    <td>
                        <?= e($requests[$i]["email"]) ?>
                        <br>
                        <?= e($requests[$i]["phone"]) ?>
                    </td>


                    <!-- Request message -->
                    <td>
                        <?= e($requests[$i]["message"]) ?>
                    </td>


                    <!-- Request date -->
                    <td>
                        <?= e($requests[$i]["created_at"]) ?>
                    </td>

                </tr>

            <?php
            }
            ?>

        </table>

    </div>

</section>


<?php
// Include footer
include "includes/footer.php";
?>