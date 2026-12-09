<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = db_connect();
$siteSettings = get_site_settings($db);
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Security token validation failed. Please try again.';
    } else {
        $name = sanitize_text($_POST['name'] ?? '');
        $email = sanitize_text($_POST['email'] ?? '');
        $subject = sanitize_text($_POST['subject'] ?? '');
        $messageText = sanitize_text($_POST['message'] ?? '');

        if ($name === '' || $email === '' || $subject === '' || $messageText === '') {
            $error = 'Please complete all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid business email address.';
        } elseif (rate_limited('contact_form', 5, 900)) {
            $error = 'Too many submissions. Please wait a few minutes before sending another message.';
        } else {
            $stmt = $db->prepare('INSERT INTO contact_messages (name, email, subject, message, status, created_at) VALUES (:name, :email, :subject, :message, :status, NOW())');
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $messageText,
                'status' => 'New'
            ]);
            $message = 'Your message has been received. Our team will review it and respond when appropriate.';
            $_POST = [];
        }
    }
}

$pageTitle = 'Contact MAMA Coco\'s';
$metaDescription = 'Contact MAMA Coco\'s for product inquiries, supply discussions, and buyer communication.';

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <div class="section-heading text-start mb-0">
                <span class="kicker">Contact Us</span>
                <h1>We are ready to discuss your coconut raw-material requirements</h1>
                <p>Use the inquiry form below or contact us directly using the business details listed here.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <div class="detail-box">
                        <h3>Business details</h3>
                        <ul class="spec-list">
                            <li><span>Email</span><strong><?php echo e($siteSettings['business_email'] ?? 'mamacocos1026@gmail.com'); ?></strong></li>
                            <li><span>Phone</span><strong><?php echo e($siteSettings['business_phone'] ?? '09858803675'); ?></strong></li>
                            <li><span>Location</span><strong><?php echo e($siteSettings['business_location'] ?? 'Philippines'); ?></strong></li>
                            <li><span>Business hours</span><strong><?php echo e($siteSettings['business_hours'] ?? 'Monday to Friday, 9:00 AM – 5:00 PM'); ?></strong></li>
                        </ul>
                        <div class="mt-4">
                            <a href="<?php echo e(site_url('request-quote.php')); ?>" class="btn btn-brand">Request a Quote</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-card">
                        <?php if ($message !== ''): ?>
                            <div class="alert alert-success"><?php echo e($message); ?></div>
                        <?php elseif ($error !== ''): ?>
                            <div class="alert alert-danger"><?php echo e($error); ?></div>
                        <?php endif; ?>

                        <form method="post" action="<?php echo e(site_url('contact.php')); ?>" data-validate="true">
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Full name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Business email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="subject">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="message">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-brand">Send Message</button>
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
