<?php

// Connect to the database
include "config.php";


// Get selected service from the URL
$service = isset($_GET["service"])
    ? trim($_GET["service"])
    : "";


// Get verified providers
$sql = "
    SELECT
        providers.*,
        sectors.name AS sector_name
    FROM providers
    JOIN sectors
        ON providers.sector_id = sectors.id
    WHERE providers.verification_status = 'verified'
";


// If a service was selected, only show that service
if ($service !== "") {
    $sql .= " AND sectors.name = ?";
}


// Sort providers by name
$sql .= " ORDER BY providers.full_name";


// Prepare the query
$stmt = $pdo->prepare($sql);


// Run the query
if ($service !== "") {
    $stmt->execute(array($service));
} else {
    $stmt->execute(array());
}


// Get providers
$providers = $stmt->fetchAll();


// Set page title
if ($service !== "") {
    $pageTitle = $service . " Providers";
} else {
    $pageTitle = "Providers";
}


// Include header
include "includes/header.php";
?>


<section class="container section page-heading">

    <p class="eyebrow">
        VERIFIED LOCAL PROVIDERS
    </p>


    <h1>

        <?php
        if ($service !== "") {
            echo e($service) . " Providers";
        } else {
            echo "Meet Our Skilled Workers";
        }
        ?>

    </h1>


    <p>
        Every profile below has a verified certificate.
    </p>


    <div class="provider-grid">


        <?php

        // Check if there are no providers
        if (count($providers) === 0) {
        ?>

            <p>
                No verified

                <?php
                if ($service !== "") {
                    echo e($service) . " providers";
                } else {
                    echo "providers";
                }
                ?>

                are available yet.
            </p>

        <?php
        }
        ?>


        <?php

        // Loop through all providers
        for ($i = 0; $i < count($providers); $i++) {
        ?>

            <article class="provider-card">

                <!-- Provider's first initial -->
                <div class="avatar">
                    <?= e(
                        strtoupper(
                            substr(
                                $providers[$i]["full_name"],
                                0,
                                1
                            )
                        )
                    ) ?>
                </div>


                <!-- Provider name -->
                <h3>
                    <?= e($providers[$i]["full_name"]) ?>
                </h3>


                <!-- Trade -->
                <p class="trade">
                    <?= e($providers[$i]["sector_name"]) ?>
                </p>


                <!-- Service description -->
                <p>
                    <?= e($providers[$i]["service_overview"]) ?>
                </p>


                <!-- City -->
                <p>
                    <strong>City:</strong>
                    <?= e($providers[$i]["city"]) ?>
                </p>


                <!-- Experience -->
                <p>
                    <strong>Experience:</strong>
                    <?= e($providers[$i]["experience_years"]) ?>
                    years
                </p>


                <!-- Phone -->
                <p>
                    <strong>Phone:</strong>
                    <?= e($providers[$i]["phone"]) ?>
                </p>


                <!-- Request service -->
                <a
                    class="blue-button"
                    href="contact.php?service=<?= urlencode($providers[$i]["sector_name"]) ?>&provider_id=<?= $providers[$i]["id"] ?>">
                    Request Service
                </a>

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