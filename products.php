<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = db_connect();
$category = $_GET['category'] ?? '';
$search = trim((string)($_GET['q'] ?? ''));

$sql = 'SELECT * FROM products WHERE availability_status != :status';
$params = ['status' => 'Discontinued'];

if ($category !== '') {
    $sql .= ' AND category = :category';
    $params['category'] = $category;
}

if ($search !== '') {
    $sql .= ' AND (name LIKE :search OR description LIKE :search OR category LIKE :search)';
    $params['search'] = '%'.$search.'%';
}

$sql .= ' ORDER BY is_featured DESC, created_at DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
$categories = get_product_categories($db);

$pageTitle = 'Product Catalog | MAMA Coco\'s';
$metaDescription = 'Browse coconut raw materials including copra, copra meal, coconut coir fiber, and coconut shell charcoal.';

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <div class="section-heading text-start mb-0">
                <span class="kicker">Product Catalog</span>
                <h1>Bulk coconut raw materials for industrial buyers</h1>
                <p>Explore product categories and request a quotation for specifications, quantities, and packaging requirements.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="form-card mb-4">
                <form method="get" action="/mama-cocos/products.php" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label" for="q">Search products</label>
                        <input type="text" class="form-control" id="q" name="q" value="<?php echo e($search); ?>" placeholder="Search product name or category">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="category">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">All categories</option>
                            <?php foreach ($categories as $item): ?>
                                <option value="<?php echo e($item); ?>" <?php echo ($category === $item) ? 'selected' : ''; ?>><?php echo e($item); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-brand w-100">Filter</button>
                        <a href="<?php echo e(site_url('products.php')); ?>" class="btn btn-outline-dark">Reset</a>
                    </div>
                </form>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty-state">
                    No products match your search. Please try another keyword or category.
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php echo render_product_card($product); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
