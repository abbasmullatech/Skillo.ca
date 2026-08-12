<?php

// Connect to the database
include "config.php";


// Page title
$pageTitle = "Emergency Services";


// Include header
include "includes/header.php";


// Get the selected emergency service
// Snow Removal is the default service
$type = isset($_GET["type"])
    ? trim($_GET["type"])
    : "Snow Removal";


// Get all emergency service types
$types = $pdo->query(
    "SELECT DISTINCT service_type
     FROM emergency_services
     ORDER BY service_type"
)->fetchAll();


// Find verified and active providers
$sql = "
    SELECT
        emergency_services.*,
        providers.full_name,
        providers.phone,
        providers.city
    FROM emergency_services
    JOIN providers
        ON emergency_services.provider_id = providers.id
    WHERE emergency_services.service_type = ?
    AND emergency_services.active = 1
    AND providers.verification_status = 'verified'
";


// Prepare and run the query
$stmt = $pdo->prepare($sql);
$stmt->execute(array($type));


// Get the providers
$services = $stmt->fetchAll();

?>


<section class="container section page-heading">

    <p class="eyebrow">URGENT LOCAL HELP</p>

    <h1>
        Emergency <?= e($type) ?>
    </h1>

    <p>
        Call 911 first if there is immediate danger.
    </p>


    <!-- Emergency service selection -->
    <div class="form-card">

        <form method="GET">

            <label>Choose Emergency Service</label>

            <select name="type">

                <!-- Snow Removal is the default option -->
                <option>Snow Removal</option>


                <?php

                // Display the other emergency services
                for ($i = 0; $i < count($types); $i++) {

                    // Do not display Snow Removal twice
                    if ($types[$i]["service_type"] !== "Snow Removal") {
                ?>

                        <option
                            <?= $type === $types[$i]["service_type"]
                                ? "selected"
                                : "" ?>>
                            <?= e($types[$i]["service_type"]) ?>
                        </option>

                <?php
                    }
                }
                ?>

            </select>


            <!-- Search button -->
            <button class="blue-button full-button">
                Find Providers
            </button>

        </form>

    </div>


    <!-- Provider cards -->
    <div class="provider-grid">

        <?php

        // Show message if no providers are available
        if (count($services) === 0) {
        ?>

            <p>
                No verified
                <?= e(strtolower($type)) ?>
                providers are listed yet.
            </p>

        <?php
        }
        ?>


        <?php

        // Display each provider
        for ($i = 0; $i < count($services); $i++) {
        ?>

            <article class="provider-card">

                <!-- Service title -->
                <h3>
                    <?= e($services[$i]["title"]) ?>
                </h3>


                <!-- Provider name -->
                <p class="trade">
                    <?= e($services[$i]["full_name"]) ?>
                </p>


                <!-- Description -->
                <p>
                    <?= e($services[$i]["description"]) ?>
                </p>


                <!-- Availability -->
                <p>
                    <strong>Available:</strong>
                    <?= e($services[$i]["availability"]) ?>
                </p>


                <!-- City -->
                <p>
                    <strong>City:</strong>
                    <?= e($services[$i]["city"]) ?>
                </p>


                <!-- Phone -->
                <p>
                    <strong>Phone:</strong>
                    <?= e($services[$i]["phone"]) ?>
                </p>

            </article>

        <?php
        }
        ?>

    </div>

</section>


<?php
// Include footer
include "includes/footer.php";
?>