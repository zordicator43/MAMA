<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'About MAMA Coco\'s | Coconut Raw Materials Sourcing';
$metaDescription = 'Learn about MAMA Coco\'s sourcing approach, values, and global buyer communication for coconut raw materials.';

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <div class="section-heading text-start mb-0">
                <div class="about-brand-header">
                    <img src="images/jpcoco.png" alt="MAMA Coco's logo" class="about-brand-logo">
                    <div class="about-brand-copy">
                        <span class="kicker">About Us</span>
                        <h1>MAMA Coco's</h1>
                    </div>
                </div>
                <p>Remember Me! inspires a warm family identity while supporting a professional B2B sourcing and export-ready coconut raw-material business.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-7">
                    <h2>Professional coconut sourcing for global industrial buyers</h2>
                    <p>MAMA Coco's focuses on connecting coconut raw materials with international buyers, industrial processors, and distributors requiring dependable sourcing support.</p>
                    <p>Our business approach is aligned with practical, transparent communication and product suitability. We support buyer inquiries for coconut-based raw materials and help facilitate product and specification discussions with clear documentation where available.</p>
                </div>
                <div class="col-lg-5">
                    <img  src="images/coco10.jpg"  class="rounded-4 shadow-sm" style="height: 420px; object-fit: cover; width: 100%;">
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-bullseye"></i></div>
                        <h3>Mission</h3>
                        <p>To connect international buyers with quality-focused coconut raw-material sourcing opportunities from the Philippines in a professional and efficient manner.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-eye"></i></div>
                        <h3>Vision</h3>
                        <p>To be a trusted and dependable sourcing partner for coconut-based raw materials serving manufacturing and processing industries globally.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-heart"></i></div>
                        <h3>Core Values</h3>
                        <p>Trust, responsibility, transparency, professional communication, and respect for buyer requirements form the basis of our working standards.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="detail-box">
                        <h3>Our sourcing approach</h3>
                        <p>We review product suitability and sourcing needs based on industry application, quantity requirements, destination conditions, and buyer specification expectations.</p>
                        <p>Actual material characteristics, packaging, and availability are confirmed through inquiry and supplier documentation before commercial arrangements are finalized.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="detail-box">
                        <h3>Transparent product specifications</h3>
                        <p>Product specifications and technical details are shared based on documented information, testing results when available, and the buyer's stated requirements.</p>
                        <p>When exact values are not yet verified, we communicate clearly that specifications are subject to confirmation and availability.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
