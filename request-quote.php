<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/quote-mailer.php';

$db = db_connect();
$products = $db->query('SELECT id, name, slug FROM products WHERE availability_status != "Discontinued" ORDER BY name ASC')->fetchAll();
$preselected = $_GET['product'] ?? '';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Security token validation failed. Please try again.';
    } else {
        $company = sanitize_text($_POST['company_name'] ?? '');
        $email = sanitize_text($_POST['buyer_email'] ?? '');
        $phone = sanitize_text($_POST['contact_number'] ?? '');
        $country = sanitize_text($_POST['country'] ?? '');
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = sanitize_text($_POST['requested_quantity'] ?? '');
        $unit = sanitize_text($_POST['quantity_unit'] ?? '');
        $packaging = sanitize_text($_POST['packaging'] ?? '');
        $destination = sanitize_text($_POST['destination'] ?? '');
        $deliveryTimeframe = sanitize_text($_POST['delivery_timeframe'] ?? '');
        $specRequirements = sanitize_text($_POST['specification_requirements'] ?? '');
        $message = sanitize_text($_POST['message'] ?? '');

        if ($company === '' || $email === '' || $country === '' || $productId <= 0 || $quantity === '' || $unit === '') {
            $error = 'Please complete all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid business email address.';
        } elseif (rate_limited('quote_form', 5, 900)) {
            $error = 'Too many requests. Please wait a few minutes before submitting another inquiry.';
        } else {
            $reference = generate_reference_number();
            $stmt = $db->prepare('INSERT INTO quote_requests (reference_number, company_name, buyer_email, contact_number, country, product_id, requested_quantity, quantity_unit, packaging, destination, delivery_timeframe, specification_requirements, message, status, created_at, updated_at) VALUES (:reference_number, :company_name, :buyer_email, :contact_number, :country, :product_id, :requested_quantity, :quantity_unit, :packaging, :destination, :delivery_timeframe, :specification_requirements, :message, :status, NOW(), NOW())');
            $stmt->execute([
                'reference_number' => $reference,
                'company_name' => $company,
                'buyer_email' => $email,
                'contact_number' => $phone,
                'country' => $country,
                'product_id' => $productId,
                'requested_quantity' => $quantity,
                'quantity_unit' => $unit,
                'packaging' => $packaging,
                'destination' => $destination,
                'delivery_timeframe' => $deliveryTimeframe,
                'specification_requirements' => $specRequirements,
                'message' => $message,
                'status' => 'New'
            ]);

            $productStmt = $db->prepare('SELECT name FROM products WHERE id = :id LIMIT 1');
            $productStmt->execute(['id' => $productId]);
            $productName = (string) $productStmt->fetchColumn();
            send_quote_notification($reference, [
                'company_name' => $company,
                'buyer_email' => $email,
                'contact_number' => $phone,
                'country' => $country,
                'product_name' => $productName,
                'requested_quantity' => $quantity,
                'quantity_unit' => $unit,
                'packaging' => $packaging,
                'destination' => $destination,
                'delivery_timeframe' => $deliveryTimeframe,
                'specification_requirements' => $specRequirements,
                'message' => $message
            ], defined('MAIL_TO_EMAIL') ? MAIL_TO_EMAIL : 'mamacocos1026@gmail.com');

            $success = 'Your quotation request has been submitted successfully. Inquiry reference: ' . $reference;
            $_POST = [];
        }
    }
}

$pageTitle = 'Request a Quote | MAMA Coco\'s';
$metaDescription = 'Submit a bulk coconut raw-material quotation request to MAMA Coco\'s.';

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <div class="section-heading text-start mb-0">
                <span class="kicker">Request a Quote</span>
                <h1>Tell us about your coconut raw-material requirements</h1>
                <p>Share the product, quantity, destination, packaging needs, and technical requirements for a quotation review.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5 justify-content-center">
                <div class="col-lg-10">
                    <div class="form-card">
                        <?php if ($success !== ''): ?>
                            <div class="alert alert-success"><?php echo e($success); ?></div>
                        <?php elseif ($error !== ''): ?>
                            <div class="alert alert-danger"><?php echo e($error); ?></div>
                        <?php endif; ?>

                        <form method="post" action="<?php echo e(site_url('request-quote.php')); ?>" data-validate="true">
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="company_name">Buyer or company name</label>
                                    <input type="text" class="form-control" id="company_name" name="company_name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="buyer_email">Business email address</label>
                                    <input type="email" class="form-control" id="buyer_email" name="buyer_email" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="contact_number">Contact number</label>
                                    <input type="text" class="form-control" id="contact_number" name="contact_number">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="country">Country</label>
                                    <input type="text" class="form-control" id="country" name="country" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="product_id">Product of interest</label>
                                    <select class="form-select" id="product_id" name="product_id" required>
                                        <option value="">Select a product</option>
                                        <?php foreach ($products as $product): ?>
                                            <option value="<?php echo (int)$product['id']; ?>" <?php echo ($preselected === $product['slug']) ? 'selected' : ''; ?>><?php echo e($product['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="requested_quantity">Requested quantity</label>
                                    <input type="text" class="form-control" id="requested_quantity" name="requested_quantity" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="quantity_unit">Unit of measurement</label>
                                    <select class="form-select" id="quantity_unit" name="quantity_unit" required>
                                        <option value="">Select</option>
                                        <option value="kg">kg</option>
                                        <option value="MT">MT</option>
                                        <option value="Metric Ton">Metric Ton</option>
                                        <option value="Container">Container</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="packaging">Preferred packaging</label>
                                    <input type="text" class="form-control" id="packaging" name="packaging" placeholder="e.g., PP bags, bulk sacks, containers">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="destination">Destination port or city</label>
                                    <input type="text" class="form-control" id="destination" name="destination">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="delivery_timeframe">Preferred delivery timeframe</label>
                                    <input type="text" class="form-control" id="delivery_timeframe" name="delivery_timeframe">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="specification_requirements">Product specification requirements</label>
                                    <textarea class="form-control" id="specification_requirements" name="specification_requirements" rows="4"></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="message">Additional message</label>
                                    <textarea class="form-control" id="message" name="message" rows="5"></textarea>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-brand">Submit Inquiry</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
