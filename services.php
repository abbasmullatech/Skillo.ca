<?php

// Set page title
$pageTitle = "Services";

// Include header
include "includes/header.php";


// List of services available on Skillo.ca
$services = array(
    array("Architect", "Building design, plans and project guidance."),
    array("Electrician", "Electrical wiring, lighting and repair work."),
    array("Plumber", "Pipe installation, leaks and drain repairs."),
    array("Carpenter", "Furniture, cabinets and wood construction."),
    array("Painter", "Indoor and outdoor painting projects."),
    array("Welder", "Metal repair and welding services."),
    array("HVAC Technician", "Heating, ventilation and air conditioning help."),
    array("Architect", "Make you dream space."),
    array("Interior Designer", "Make your home special.")
);

?>

<section class="container section page-heading">

    <!-- Page heading -->
    <p class="eyebrow">OUR SERVICES</p>

    <h1>
        Skilled Help for Your Project
    </h1>

    <p>
        Browse the services available through Skillo.ca.
    </p>


    <div class="card-grid services-list">

        <?php

        // Display each service
        for ($i = 0; $i < count($services); $i++) {
        ?>

            <article class="service-card">

                <!-- Service number -->
                <div class="icon">
                    <?= $i + 1 ?>
                </div>


                <!-- Service name -->
                <h3>
                    <?= e($services[$i][0]) ?>
                </h3>


                <!-- Service description -->
                <p>
                    <?= e($services[$i][1]) ?>
                </p>


                <!-- View providers for this service -->
                <a
                    href="providers.php?service=<?= urlencode($services[$i][0]) ?>">
                    View Providers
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