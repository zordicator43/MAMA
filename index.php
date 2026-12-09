<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = db_connect();
$featuredProducts = get_featured_products($db, 3);
$siteSettings = get_site_settings($db);
$pageTitle = "MAMA Coco's | Philippine Coconut Raw Materials";
$metaDescription = 'Philippine coconut raw materials for global processors, manufacturers, and wholesale buyers.';

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero">
        <div class="container">
            <div class="hero-inner">
                <span class="eyebrow">Philippine Coconut Supply</span>
                <h1>Philippine Coconut Raw Materials for Global Industry.</h1>
                <p>Connecting coconut raw materials with processors, manufacturers, and wholesale buyers worldwide.</p>
                <div class="hero-actions">
                    <a href="<?php echo e(site_url('products.php')); ?>" class="btn btn-brand">Explore Our Products</a>
                    <a href="<?php echo e(site_url('request-quote.php')); ?>" class="btn btn-outline-light">Request a Quote</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-box">
                        <strong>Philippines</strong>
                        <span>Sourcing origin</span>
                    </div>
                    <div class="stat-box">
                        <strong>Bulk</strong>
                        <span>Export supply</span>
                    </div>
                    <div class="stat-box">
                        <strong>Global</strong>
                        <span>Buyer network</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <span class="kicker">Featured Products</span>
                <h2>Primary coconut materials for industry and processing</h2>
                <p>We support global buyers seeking dependable coconut raw materials and bulk sourcing coordination for manufacturing and processing operations.</p>
            </div>
            <div class="product-grid">
                <?php if (empty($featuredProducts)): ?>
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        Product listings will appear here after the database has been populated with demo records.
                    </div>
                <?php else: ?>
                    <?php foreach ($featuredProducts as $product): ?>
                        <?php echo render_product_card($product); ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="section-heading text-start">
                        <span class="kicker">About MAMA Coco's</span>
                        <h2>Reliable coconut raw materials sourcing from the Philippines</h2>
                    </div>
                    <p>MAMA Coco's brings together coconut raw-material sourcing for industrial buyers seeking dependable supply for processing, manufacturing, and wholesale distribution.</p>
                    <p>Our focus is on a clear and professional sourcing approach built around product suitability, buyer communication, and transparent product specifications. We work with suppliers and buyers seeking practical, well-documented coconut materials for global trading operations.</p>
                    <div class="mt-4">
                        <a href="<?php echo e(site_url('about.php')); ?>" class="btn btn-brand">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="detail-box">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-card h-100">
                                    <div class="icon-wrap"><i class="bi bi-tree"></i></div>
                                    <h4>Product Sourcing</h4>
                                    <p>Product availability, suitability, and commercial coordination are discussed with buyers based on specific requirements.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card h-100">
                                    <div class="icon-wrap"><i class="bi bi-shield-check"></i></div>
                                    <h4>Buyer Communication</h4>
                                    <p>Clear communication supports specification review, packaging planning, and export inquiry handling.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card h-100">
                                    <div class="icon-wrap"><i class="bi bi-files"></i></div>
                                    <h4>Transparent Specs</h4>
                                    <p>Actual product details depend on the supplied lot, verified documentation, and buyer requirements.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card h-100">
                                    <div class="icon-wrap"><i class="bi bi-globe2"></i></div>
                                    <h4>Export Support</h4>
                                    <p>Bulk quotation requests and logistics coordination are managed according to destination and product requirements.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <span class="kicker">Quality & Sourcing</span>
                <h2>Documentation, specifications, and product suitability</h2>
            </div>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="product-card-body">
                        <div class="icon-wrap"><i class="bi bi-droplet-half"></i></div>
                        <h3>Moisture & Quality</h3>
                        <p>Product quality depends on the supplied lot, buyer requirements, and any testing or supplier documentation available.</p>
                    </div>
                </div>
                <div class="feature-card">
                    <div class="product-card-body">
                        <div class="icon-wrap"><i class="bi bi-clipboard-check"></i></div>
                        <h3>Product Grading</h3>
                        <p>Grade, quality expectations, and product suitability are discussed during inquiry and specification review.</p>
                    </div>
                </div>
                <div class="feature-card">
                    <div class="product-card-body">
                        <div class="icon-wrap"><i class="bi bi-box-seam"></i></div>
                        <h3>Packaging Management</h3>
                        <p>Packaging arrangements may vary by product, buyer preference, and export requirements.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <div class="cta-band text-center">
                <span class="eyebrow bg-white text-dark d-inline-block mb-3">International Buyer Support</span>
                <h3>Request a bulk quotation for your coconut raw-material requirements.</h3>
                <p class="mx-auto text-white-50" style="max-width: 700px;">Share your product interest, quantity, packaging, destination, and specification needs to begin the inquiry process.</p>
                <div class="hero-actions justify-content-center mt-4">
                    <a href="<?php echo e(site_url('request-quote.php')); ?>" class="btn btn-brand">Request a Quote</a>
                    <a href="<?php echo e(site_url('products.php')); ?>" class="btn btn-outline-light">View Products</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
