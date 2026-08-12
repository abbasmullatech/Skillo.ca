<?php

// Connect to the database
include "config.php";


// Check if the seller is logged in
if (!isset($_SESSION["seller_id"])) {
    header("Location: seller_login.php");
    exit;
}


// Check if the seller is approved
$stmt = $pdo->prepare("SELECT status FROM sellers WHERE id = ?");
$stmt->execute(array($_SESSION["seller_id"]));

$status = $stmt->fetchColumn();


// Send unapproved sellers back to their dashboard
if ($status !== "approved") {
    header("Location: seller_dashboard.php");
    exit;
}


// Check if the Add Material form was submitted
if (isset($_POST["add"])) {

    // Get information from the form
    $productName = trim($_POST["product_name"]);
    $category = trim($_POST["category"]);
    $brand = trim($_POST["brand"]);
    $price = (float)$_POST["price"];
    $description = trim($_POST["description"]);


    // Add the material to the database
    $stmt = $pdo->prepare(
        "INSERT INTO products
        (seller_id, name, category, brand, price, description)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute(array(
        $_SESSION["seller_id"],
        $productName,
        $category,
        $brand,
        $price,
        $description
    ));


    // Show success message
    set_message("Material added.");


    // Go back to seller dashboard
    header("Location: seller_dashboard.php");
    exit;
}


// Page title
$pageTitle = "Add Material";

// Include header
include "includes/header.php";
?>


<section class="form-page">

    <div class="form-card">

        <h1>Add Construction Material</h1>


        <form method="POST">

            <!-- Product name -->
            <label>Product Name</label>
            <input name="product_name" required>


            <!-- Product category -->
            <label>Category</label>
            <input
                name="category"
                placeholder="Cement, steel, tools"
                required>


            <!-- Product brand -->
            <label>Brand</label>
            <input name="brand" required>


            <!-- Product price -->
            <label>Price (CAD)</label>
            <input
                type="number"
                name="price"
                step="0.01"
                required>


            <!-- Product description -->
            <label>Description</label>
            <textarea name="description" required></textarea>


            <!-- Submit button -->
            <button
                class="blue-button full-button"
                name="add">
                Add Material
            </button>

        </form>

    </div>

</section>


<?php
// Include footer
include "includes/footer.php";
?>