<?php
$pageTitle = 'Help & Support | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero text-center">
        <h1 class="section-title mb-1">How can we help you?</h1>
        <div class="section-subtitle mb-0">Search or browse the most common questions</div>
        <div class="help-search">
            <div class="search-wrap" style="max-width: 620px; margin: 0 auto;">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control" placeholder="Search help topics...">
            </div>
        </div>
    </div>

    <div class="accordion" id="faqAccordion">
        <?php foreach ($faqs as $index => $faq): ?>
            <div class="accordion-item faq-item mb-3">
                <h2 class="accordion-header" id="faqHeading<?php echo $index; ?>">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?php echo $index; ?>" aria-expanded="false" aria-controls="faqCollapse<?php echo $index; ?>">
                        <?php echo $faq['question']; ?>
                    </button>
                </h2>
                <div id="faqCollapse<?php echo $index; ?>" class="accordion-collapse collapse" aria-labelledby="faqHeading<?php echo $index; ?>" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted">
                        <?php echo $faq['answer']; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="section-card mt-4">
        <h3 class="section-title mb-3">Contact support</h3>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="quick-link-card h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="notif-icon"><i class="bi bi-chat-dots"></i></div>
                        <div>
                            <div class="fw-bold">Live Chat</div>
                            <div class="text-muted small">Available 9 AM - 9 PM</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="quick-link-card h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="notif-icon"><i class="bi bi-telephone"></i></div>
                        <div>
                            <div class="fw-bold">Call Support</div>
                            <div class="text-muted small">+91 98765 43210</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="quick-link-card h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="notif-icon"><i class="bi bi-envelope"></i></div>
                        <div>
                            <div class="fw-bold">Email Support</div>
                            <div class="text-muted small">support@quickcart.in</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <h5 class="mb-3">Submit a support ticket</h5>
            <form class="row g-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Your name">
                </div>
                <div class="col-md-6">
                    <input type="email" class="form-control" placeholder="Email address">
                </div>
                <div class="col-12">
                    <textarea class="form-control" rows="4" placeholder="Describe your issue"></textarea>
                </div>
                <div class="col-12">
                    <button type="button" class="btn btn-success">Submit ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
