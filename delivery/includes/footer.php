            </main>
        </div>
    </div>

    <nav class="delivery-mobile-nav" aria-label="Mobile navigation">
        <?php foreach ($mobileNav as $nav): ?>
            <a href="<?php echo $nav['link']; ?>" class="mobile-nav-item <?php echo ($currentPage === basename($nav['link'])) ? 'active' : ''; ?>">
                <i class="bi <?php echo $nav['icon']; ?>"></i>
                <span><?php echo $nav['label']; ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="modal fade delivery-modal" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="statusModalLabel">Go offline</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Are you sure you want to go offline? You will stop receiving new deliveries.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-delivery-primary" id="confirmOfflineBtn">Go Offline</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/delivery.js"></script>
</body>
</html>
