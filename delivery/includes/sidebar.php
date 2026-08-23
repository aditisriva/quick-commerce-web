<aside class="delivery-sidebar" id="deliverySidebar">
    <div class="delivery-sidebar-inner">
        <div class="delivery-brand">
            <div class="brand-mark">Q</div>
            <div>
                <div class="brand-title">QuickCart</div>
                <small>Delivery Partner</small>
            </div>
        </div>

        <nav class="delivery-nav">
            <?php foreach ($deliveryNav as $nav): ?>
                <a href="<?php echo $nav['link']; ?>" class="delivery-nav-item <?php echo ($currentPage === basename($nav['link'])) ? 'active' : ''; ?>">
                    <i class="bi <?php echo $nav['icon']; ?>"></i>
                    <span><?php echo $nav['label']; ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</aside>
