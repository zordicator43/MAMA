<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Export & Shipping | MAMA Coco\'s';
$metaDescription = 'Details on sourcing confirmation, bulk quotation, packaging, freight coordination, and export documentation for coconut raw materials.';

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <div class="section-heading text-start mb-0">
                <span class="kicker">Export & Shipping</span>
                <h1>Export inquiry and shipment planning for coconut raw materials</h1>
                <p>Shipping terms, delivery times, documentation, and costs depend on the product, destination, and commercial arrangement agreed with the buyer.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-search"></i></div>
                        <h3>Product sourcing & availability</h3>
                        <p>We begin with product availability review and buyer requirements, including intended application, quantity, and packaging expectations.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-list-check"></i></div>
                        <h3>Specification confirmation</h3>
                        <p>Before final quotation preparation, product specs, quality expectations, and supply conditions are reviewed with the buyer.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-calculator"></i></div>
                        <h3>Bulk quotation</h3>
                        <p>Commercial discussions include volume expectations, packaging, destination, and any documentation or lead-time considerations.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-boxes"></i></div>
                        <h3>Packaging arrangements</h3>
                        <p>Packaging options vary by product and may depend on buyer preferences, freight methods, and destination handling procedures.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-truck"></i></div>
                        <h3>Shipping & freight coordination</h3>
                        <p>Shipping methods, freight partners, delivery windows, and associated costs are governed by the agreed commercial terms and destination requirements.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-file-earmark-text"></i></div>
                        <h3>Export documentation</h3>
                        <p>Document sets and certification requirements are driven by product type, destination-country import rules, and agreed terms.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <div class="detail-box">
                <h3>Important note for buyers</h3>
                <p>Final shipping terms, lead times, freight costs, and export-document requirements depend on the specific product, destination country, supply conditions, and commercial agreement. We do not promise worldwide delivery or specific shipping rates without verification during the inquiry stage.</p>
                <p>Buyers are encouraged to share the destination port or city, preferred delivery schedule, and relevant import requirements to support a more accurate quotation review.</p>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
