<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Quality & Specifications | MAMA Coco\'s';
$metaDescription = 'Understanding quality standards for coconut raw materials, product grading, packaging, and buyer specifications.';

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <div class="section-heading text-start mb-0">
                <span class="kicker">Quality & Specifications</span>
                <h1>Product quality is essential for reliable processing and manufacturing</h1>
                <p>Actual quality values depend on the supplied product, documentation available, testing performed, and the specific requirements of the buyer.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-moisture"></i></div>
                        <h3>Moisture specifications</h3>
                        <p>Moisture levels are reviewed according to the product type, documentation, and the buyer's technical requirements when verified.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-sort-down"></i></div>
                        <h3>Grading</h3>
                        <p>Product grading depends on material quality, cleanliness, consistency, and the intended industrial application.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-stars"></i></div>
                        <h3>Cleanliness</h3>
                        <p>Accepted material conditions may vary by product and buyer requirement, with contamination control considered essential.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-flask"></i></div>
                        <h3>Laboratory testing</h3>
                        <p>Laboratory analysis may be available for selected lots or may require buyer-specific testing and confirmation.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-box2-heart"></i></div>
                        <h3>Packaging & storage</h3>
                        <p>Packaging and storage recommendations are based on product type, destination, and handling needs during transit and storage.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <div class="icon-wrap"><i class="bi bi-diagram-3"></i></div>
                        <h3>Traceability</h3>
                        <p>Traceability information depends on supplier documentation, batch records, and buyer requirements where supported.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <div class="detail-box">
                <h3>Buyer-specific quality requirements</h3>
                <p>Some buyers may require custom specifications related to moisture content, packing format, cleanliness, origin documentation, or intended industrial application. These requirements are discussed during quotation review and should be confirmed before final commercial arrangements.</p>
                <p>We encourage buyers to provide their technical needs early so product suitability and commercial terms can be understood clearly before supply confirmation.</p>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
