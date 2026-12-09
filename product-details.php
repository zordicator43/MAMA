<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = db_connect();
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if ($slug === '') {
    redirect('/mama-cocos/products.php');
}

$product = get_product_by_slug($db, $slug);
if (!$product) {
    redirect('/mama-cocos/products.php');
}

$specs = get_product_specifications($db, (int)$product['id']);
$pageTitle = e($product['name']) . ' | MAMA Coco\'s';
$metaDescription = strip_tags($product['description'] ?? '');

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <div class="section-heading text-start mb-0">
                <span class="kicker"><?php echo e($product['category'] ?? 'Product'); ?></span>
                <h1><?php echo e($product['name']); ?></h1>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-6">
                    <img src="<?php echo e(product_image_url($product['image'] ?? '')); ?>" alt="<?php echo e($product['name']); ?>" class="rounded-4 shadow-sm" style="width:100%; height: 520px; object-fit: cover;">
                </div>
                <div class="col-lg-6">
                    <div class="detail-box mb-4">
                        <h3><?php echo e($product['name']); ?></h3>
                        <p><?php echo nl2br(e($product['description'] ?? 'Product information is currently being updated.')); ?></p>
                        <div class="product-meta">
                            <span><i class="bi bi-tag"></i> <?php echo e($product['category'] ?? 'Contact us for specifications'); ?></span>
                            <span><i class="bi bi-box-seam"></i> <?php echo e($product['packaging'] ?? 'Contact us for specifications'); ?></span>
                            <span><i class="bi bi-circle-fill"></i> <?php echo e($product['availability_status'] ?? 'Subject to availability.'); ?></span>
                        </div>
                        <div class="card-actions mt-3">
                            <a href="<?php echo e(site_url('request-quote.php?product=' . urlencode($product['slug']))); ?>" class="btn btn-brand">Request a Quote</a>
                            <a href="<?php echo e(site_url('products.php')); ?>" class="btn btn-outline-dark">Back to Catalog</a>
                        </div>
                    </div>

                    <div class="detail-box">
                        <h3>Key details</h3>
                        <ul class="spec-list">
                            <li><span>Applications</span><strong><?php echo e($product['applications'] ?? 'Contact us for specifications'); ?></strong></li>
                            <li><span>Origin</span><strong>Philippines</strong></li>
                            <li><span>Minimum order</span><strong><?php echo e($product['minimum_order_quantity'] ?? 'Contact us for specifications'); ?> <?php echo e($product['unit'] ?? ''); ?></strong></li>
                            <li><span>Packaging</span><strong><?php echo e($product['packaging'] ?? 'Contact us for specifications'); ?></strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="detail-box">
                        <h3>Technical specifications</h3>
                        <?php if (empty($specs)): ?>
                            <p>Specifications are available upon inquiry and may vary by lot, documentation, and buyer requirements.</p>
                        <?php else: ?>
                            <ul class="spec-list">
                                <?php foreach ($specs as $spec): ?>
                                    <li><span><?php echo e($spec['specification_name']); ?></span><strong><?php echo e($spec['specification_value']); ?> <?php echo e($spec['unit'] ?: ''); ?></strong></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="detail-box">
                        <h3>Industrial applications</h3>
                        <p><?php echo nl2br(e($product['applications'] ?? 'Product applications depend on buyer processing requirements and downstream use.')); ?></p>
                        <h4 class="mt-4">Documentation</h4>
                        <p>Relevant documentation and specifications are provided upon inquiry and may depend on the product lot, testing results, and buyer requirements.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
