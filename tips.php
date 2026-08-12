<?php

// Connect to the database
include "config.php";


// Get all construction tips
$tips = $pdo->query(
    "SELECT *
     FROM tips
     ORDER BY id DESC"
)->fetchAll();


// Page title
$pageTitle = "Construction Tips";


// Include header
include "includes/header.php";
?>


<section class="container section page-heading">

    <!-- Page heading -->
    <p class="eyebrow">
        HELPFUL INFORMATION
    </p>

    <h1>
        Construction Tips
    </h1>


    <div class="card-grid">

        <?php

        // Loop through all tips
        for ($i = 0; $i < count($tips); $i++) {
        ?>

            <article class="service-card">

                <!-- Tip title -->
                <h3>
                    <?= e($tips[$i]["title"]) ?>
                </h3>


                <!-- Tip content -->
                <p>
                    <?= e($tips[$i]["content"]) ?>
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