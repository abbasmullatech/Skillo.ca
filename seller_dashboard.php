<?php

// Connect to the database
include "config.php";


// Check if seller is logged in
if (!isset($_SESSION["seller_id"])) {
    header("Location: seller_login.php");
    exit;
}


// Get seller information
$stmt = $pdo->prepare(
    "SELECT *
     FROM sellers
     WHERE id = ?"
);

$stmt->execute(array($_SESSION["seller_id"]));

$seller = $stmt->fetch();


// Get seller's products
$stmt = $pdo->prepare(
    "SELECT *
     FROM products
     WHERE seller_id = ?"
);

$stmt->execute(array($_SESSION["seller_id"]));

$products = $stmt->fetchAll();


// Page title
$pageTitle = "Seller Dashboard";

// Include header
include "includes/header.php";
?>


<section class="container section page-heading">

    <!-- Business name -->
    <h1>
        <?= e($seller["business_name"]) ?>
    </h1>


    <!-- Approval status -->
    <p>
        Approval status:
        <strong>
            <?= e(ucfirst($seller["status"])) ?>
        </strong>
    </p>


    <?php

    // Show Add Material button if approved
    if ($seller["status"] === "approved") {
    ?>

        <a
            class="blue-button"
            href="product_add.php">
            Add Material
        </a>

    <?php
    } else {
    ?>

        <!-- Show message if not approved -->
        <p class="error-text">
            Your business must be approved before you add materials.
        </p>

    <?php
    }
    ?>


    <h2>
        Your Materials
    </h2>


    <div class="table-wrap">

        <table>

            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
            </tr>


            <?php

            // Loop through seller's products
            for ($i = 0; $i < count($products); $i++) {
            ?>

                <tr>

                    <!-- Product name -->
                    <td>
                        <?= e($products[$i]["name"]) ?>
                    </td>


                    <!-- Product category -->
                    <td>
                        <?= e($products[$i]["category"]) ?>
                    </td>


                    <!-- Product price -->
                    <td>
                        $<?= e($products[$i]["price"]) ?>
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