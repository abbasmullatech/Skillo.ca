<?php

// Connect to the database
include "config.php";


// Get all active products from approved sellers
$items = $pdo->query(
    "SELECT
        products.*,
        sellers.business_name,
        sellers.city
     FROM products
     JOIN sellers
        ON products.seller_id = sellers.id
     WHERE sellers.status = 'approved'
     AND products.active = 1
     ORDER BY products.id DESC"
)->fetchAll();


// Page title
$pageTitle = "Construction Materials";

// Include header
include "includes/header.php";
?>


<section class="container section page-heading">

    <p class="eyebrow">
        MATERIALS
    </p>

    <h1>
        Construction Materials
    </h1>


    <div class="provider-grid">

        <?php

        // Loop through all products
        for ($i = 0; $i < count($items); $i++) {
        ?>

            <article class="provider-card">

                <!-- Product name -->
                <h3>
                    <?= e($items[$i]["name"]) ?>
                </h3>


                <!-- Product category -->
                <p class="trade">
                    <?= e($items[$i]["category"]) ?>
                </p>


                <!-- Product description -->
                <p>
                    <?= e($items[$i]["description"]) ?>
                </p>


                <!-- Product price -->
                <p>
                    <strong>
                        $<?= number_format((float)$items[$i]["price"], 2) ?>
                    </strong>
                </p>


                <!-- Seller information -->
                <p>
                    <?= e($items[$i]["business_name"]) ?>
                    ·
                    <?= e($items[$i]["city"]) ?>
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