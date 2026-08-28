<?php
$pageTitle = 'Reviews & Ratings';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle Moderation actions POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            if ($action === 'approve') {
                $stmt = $pdo->prepare("UPDATE reviews SET status = 'approved', updated_at = NOW() WHERE id = ?");
                $stmt->execute([$id]);
                $successMsg = 'Review approved successfully!';
            } elseif ($action === 'hide') {
                $stmt = $pdo->prepare("UPDATE reviews SET status = 'rejected', updated_at = NOW() WHERE id = ?");
                $stmt->execute([$id]);
                $successMsg = 'Review hidden successfully!';
            } elseif ($action === 'delete') {
                $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
                $stmt->execute([$id]);
                $successMsg = 'Review deleted successfully!';
            }
        }
    }
}

// ----------------------------------------------------
// QUERY REVIEWS FROM DATABASE
// ----------------------------------------------------
$statusFilter = sanitizeInput($_GET['status'] ?? 'all');

$sql = "SELECT r.*, u.name AS customer_name, p.name AS product_name 
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        JOIN products p ON r.product_id = p.id
        WHERE 1=1";
$params = [];

if ($statusFilter === 'approved') {
    $sql .= " AND r.status = 'approved'";
} elseif ($statusFilter === 'pending') {
    $sql .= " AND r.status = 'pending'";
} elseif ($statusFilter === 'rejected') {
    $sql .= " AND r.status = 'rejected'";
}

$sql .= " ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reviews = $stmt->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Reviews & Ratings</h1>
        <p class="page-subtitle">Moderate customer feedback and product ratings.</p>
    </div>
</div>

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

<div class="toolbar">
    <form method="get" class="col-md-3 px-0">
        <select name="status" class="form-select filter-box" onchange="this.form.submit()">
            <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>Status: All</option>
            <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending Approval</option>
            <option value="approved" <?php echo $statusFilter === 'approved' ? 'selected' : ''; ?>>Approved / Published</option>
            <option value="rejected" <?php echo $statusFilter === 'rejected' ? 'selected' : ''; ?>>Hidden / Rejected</option>
        </select>
    </form>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Rating</th>
                    <th>Review Comment</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reviews)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No reviews found.</td></tr>
                <?php else: ?>
                    <?php foreach ($reviews as $rev): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($rev['customer_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($rev['product_name']); ?></td>
                            <td class="text-warning">
                                <?php 
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $rev['rating']) echo '★';
                                    else echo '☆';
                                }
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($rev['review']); ?></td>
                            <td><?php echo date('d M Y', strtotime($rev['created_at'])); ?></td>
                            <td>
                                <?php
                                $badge = 'badge-warning';
                                if ($rev['status'] === 'approved') $badge = 'badge-success';
                                elseif ($rev['status'] === 'rejected') $badge = 'badge-secondary';
                                ?>
                                <span class="badge-status <?php echo $badge; ?>">
                                    <?php echo ucfirst($rev['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <?php if ($rev['status'] !== 'approved'): ?>
                                        <form method="post" class="d-inline">
                                            <?php echo csrfTokenInput(); ?>
                                            <input type="hidden" name="action" value="approve">
                                            <input type="hidden" name="id" value="<?php echo $rev['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2" title="Approve"><i class="bi bi-check-lg"></i> Approve</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($rev['status'] !== 'rejected'): ?>
                                        <form method="post" class="d-inline">
                                            <?php echo csrfTokenInput(); ?>
                                            <input type="hidden" name="action" value="hide">
                                            <input type="hidden" name="id" value="<?php echo $rev['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-warning py-1 px-2" title="Hide"><i class="bi bi-eye-slash"></i> Hide</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this review permanently?')">
                                        <?php echo csrfTokenInput(); ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $rev['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
