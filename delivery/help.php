<?php
$pageTitle = 'Help & Support';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$deliveryBoyId = $_SESSION['delivery_boy_id'];
$successMsg    = '';
$errorMsg      = '';

// Ensure support_tickets table exists
$pdo->exec("
CREATE TABLE IF NOT EXISTS support_tickets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    delivery_boy_id INT,
    order_number VARCHAR(50),
    issue_type VARCHAR(100),
    description TEXT,
    status ENUM('open','resolved') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_boy_id) REFERENCES delivery_boys(id) ON DELETE SET NULL
)");

// Handle Support Ticket Submit POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed. Please try again.';
    } else {
        $issueType   = sanitizeInput($_POST['issue_type'] ?? '');
        $orderNumber = sanitizeInput($_POST['order_number'] ?? '');
        $description = sanitizeInput($_POST['description'] ?? '');

        if (empty($issueType) || empty($description)) {
            $errorMsg = 'Please select an issue type and enter a description.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO support_tickets (delivery_boy_id, order_number, issue_type, description)
                 VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$deliveryBoyId, $orderNumber, $issueType, $description]);
            $successMsg = 'Support ticket submitted successfully! Our team will get back to you soon.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <?php if ($successMsg): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3">
            <?php echo htmlspecialchars($successMsg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($errorMsg): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3">
            <?php echo htmlspecialchars($errorMsg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Frequently asked questions</h3>
                </div>
                <div class="accordion" id="faqAccordion">
                    <?php $idx = 0; foreach ($helpFaqs as $q => $answer): $idx++; ?>
                        <div class="accordion-item border-0 mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-light rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php echo $idx; ?>">
                                    <?php echo htmlspecialchars($q); ?>
                                </button>
                            </h2>
                            <div id="faq-<?php echo $idx; ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted"><?php echo htmlspecialchars($answer); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="form-card">
                <h4 class="fw-bold mb-3">Submit a support ticket</h4>
                <form method="post">
                    <?php echo csrfTokenInput(); ?>
                    <div class="mb-3">
                        <label class="form-label" for="issueTypeSelect">Issue type</label>
                        <select class="form-select" id="issueTypeSelect" name="issue_type" required>
                            <option value="" disabled selected>Select issue category</option>
                            <?php foreach ($serviceIssues as $issue): ?>
                                <option value="<?php echo htmlspecialchars($issue); ?>"><?php echo htmlspecialchars($issue); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="orderNumInput">Order ID (optional)</label>
                        <input class="form-control" id="orderNumInput" name="order_number" placeholder="e.g. QK20260828..." />
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="descTextarea">Describe the issue</label>
                        <textarea class="form-control" id="descTextarea" name="description" rows="4" placeholder="Add details about customer issue or app problem..." required></textarea>
                    </div>
                    <button class="btn btn-delivery-primary w-100" type="submit">Send request</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
