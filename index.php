<?php
// Load the database connection and helper functions before the shared header.
include "config.php";
$pageTitle = "Home";
include "includes/header.php";
?>
<section class="hero">
    <div class="container">
        <p class="eyebrow">LOCAL SKILLED WORKERS</p>
        <h1>Find the Right Skill for Every Job</h1>
        <p class="hero-text">Skillo.ca helps customers find trusted local workers for home and business projects.</p>
        <a class="blue-button large-button" href="providers.php">Find a Worker</a>
        <a class="outline-button large-button" href="provider_register.php">Join as a Provider</a>
    </div>
</section>

<section class="container section">
    <p class="eyebrow">EMERGENCY HELP</p>
    <h2>Emergency Snow Removal</h2>
    <p class="section-intro">Find verified local providers for urgent snow removal, storm cleanup and other emergency work.</p>
    <p class="center-text"><a class="blue-button large-button" href="emergency_services.php?type=Snow%20Removal">Find Snow Removal</a></p>
</section>

<section class="container section">
    <h2>Popular Services</h2>
    <p class="section-intro">Choose a service and find a worker who can help.</p>
    <div class="card-grid">
        <article class="service-card">
            <h3>Electrician</h3>
            <p>Wiring, lighting and electrical repairs.</p>
        </article>
        <article class="service-card">
            <h3>Plumber</h3>
            <p>Pipes, drains and plumbing repairs.</p>
        </article>
        <article class="service-card">
            <h3>Carpenter</h3>
            <p>Woodwork, cabinets and home projects.</p>
        </article>
        <article class="service-card">
            <h3>Painter</h3>
            <p>Interior and exterior painting services.</p>
        </article>
    </div>
</section>

<section class="light-section">
    <div class="container simple-steps">
        <h2>How Skillo.ca Works</h2>
        <div class="three-grid">
            <div>
                <h3>1. Choose a Service</h3>
                <p>Select the type of skilled worker you need.</p>
            </div>
            <div>
                <h3>2. View Providers</h3>
                <p>See provider experience and contact details.</p>
            </div>
            <div>
                <h3>3. Request Help</h3>
                <p>Send a simple service request.</p>
            </div>
        </div>
    </div>
</section>
<?php include "includes/footer.php"; ?>