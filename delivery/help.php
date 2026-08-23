<?php
$pageTitle = 'Help & Support';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Frequently asked questions</h3>
                </div>
                <div class="accordion" id="faqAccordion">
                    <?php foreach ($helpFaqs as $q => $answer): ?>
                        <div class="accordion-item border-0 mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-light rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php echo str_replace(' ', '-', strtolower($q)); ?>">
                                    <?php echo $q; ?>
                                </button>
                            </h2>
                            <div id="faq-<?php echo str_replace(' ', '-', strtolower($q)); ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted"><?php echo $answer; ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="form-card">
                <h4 class="fw-bold mb-3">Submit a support ticket</h4>
                <div class="mb-3">
                    <label class="form-label">Issue type</label>
                    <select class="form-select">
                        <?php foreach ($serviceIssues as $issue): ?>
                            <option><?php echo $issue; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Order ID</label>
                    <input class="form-control" value="QC10241" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Describe the issue</label>
                    <textarea class="form-control" rows="4" placeholder="Add details about customer issue or app problem..."></textarea>
                </div>
                <button class="btn btn-delivery-primary w-100" type="button">Send request</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
