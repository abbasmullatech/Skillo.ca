<?php

// Connect to the database
include "config.php";

// Message shown after submitting the form
$message = "";


// Get selected service from the URL
$selectedService = isset($_GET["service"]) ? $_GET["service"] : "";


// Get provider ID from the URL
$providerId = isset($_GET["provider_id"]) ? (int)$_GET["provider_id"] : 0;


// No provider selected by default
$provider = null;


// Find the selected provider
if ($providerId > 0) {

    $stmt = $pdo->prepare(
        "SELECT id, full_name
         FROM providers
         WHERE id = ?
         AND verification_status = 'verified'"
    );

    $stmt->execute(array($providerId));

    $provider = $stmt->fetch();
}


// Check if the request form was submitted
if (isset($_POST["send_request"])) {

    // Get information from the form
    $customerName = trim($_POST["customer_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $description = trim($_POST["description"]);


    // Get the provider ID
    $selectedProviderId = isset($_POST["provider_id"])
        ? (int)$_POST["provider_id"]
        : null;


    // Save the service request
    $stmt = $pdo->prepare(
        "INSERT INTO inquiries
        (provider_id, name, email, phone, message)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute(array(
        $selectedProviderId,
        $customerName,
        $email,
        $phone,
        $description
    ));


    // Show success message
    $message = "Thank you! Your service request was saved.";
}


// Page title
$pageTitle = "Service Request";

// Include header
include "includes/header.php";
?>


<section class="form-page">

    <div class="form-card">

        <p class="eyebrow">CONTACT US</p>

        <h1>Request a Service</h1>


        <!-- Show selected provider or general message -->
        <p>
            <?php
            if ($provider) {
                echo "Send a request to " . e($provider["full_name"]) . ".";
            } else {
                echo "Tell us what kind of help you need.";
            }
            ?>
        </p>


        <!-- Show success message -->
        <?php if ($message != "") { ?>
            <p class="message">
                <?= e($message) ?>
            </p>
        <?php } ?>


        <form method="POST" id="requestForm">

            <!-- Keep provider ID hidden -->
            <?php if ($provider) { ?>
                <input
                    type="hidden"
                    name="provider_id"
                    value="<?= $provider["id"] ?>">
            <?php } ?>


            <!-- Customer name -->
            <label for="customerName">Customer Name</label>
            <input
                id="customerName"
                type="text"
                name="customer_name"
                required>


            <!-- Customer email -->
            <label for="customerEmail">Email</label>
            <input
                id="customerEmail"
                type="email"
                name="email"
                required>


            <!-- Customer phone -->
            <label for="customerPhone">Phone</label>
            <input
                id="customerPhone"
                type="text"
                name="phone"
                required>


            <!-- Service selection -->
            <label for="serviceNeeded">Service Needed</label>

            <select
                id="serviceNeeded"
                name="service_needed"
                required>

                <option value="">Choose a service</option>

                <?php

                // List of available services
                $options = array(
                    "Architect",
                    "Electrician",
                    "Plumber",
                    "Carpenter",
                    "Painter",
                    "Welder",
                    "HVAC Technician"
                );


                // Display each service
                for ($i = 0; $i < count($options); $i++) {

                    $selected = "";

                    // Select the service from the URL
                    if ($selectedService == $options[$i]) {
                        $selected = "selected";
                    }
                ?>

                    <option <?= $selected ?>>
                        <?= e($options[$i]) ?>
                    </option>

                <?php } ?>

            </select>


            <!-- Description -->
            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                required></textarea>


            <!-- Submit button -->
            <button
                class="blue-button full-button"
                type="submit"
                name="send_request">
                Send Request
            </button>

        </form>

    </div>

</section>


<?php
// Include footer
include "includes/footer.php";
?>