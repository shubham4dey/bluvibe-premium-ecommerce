<?php
session_start();
require_once '../config/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_reviews.php?msg=deleted");
    exit();
}

// Handle Approve/Unapprove
if (isset($_GET['toggle_approve'])) {
    $stmt = $pdo->prepare("UPDATE reviews SET is_approved = NOT is_approved WHERE id = ?");
    $stmt->execute([$_GET['toggle_approve']]);
    header("Location: manage_reviews.php?msg=updated");
    exit();
}

// Fetch all reviews
$stmt = $pdo->query("SELECT r.*, p.name as product_name FROM reviews r LEFT JOIN products p ON r.product_id = p.id ORDER BY r.created_at DESC");
$reviews = $stmt->fetchAll();

// Fetch stats
$stats = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as pending
    FROM reviews
")->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLUVIBE — Manage Reviews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #e91e63; --secondary: #1a1a2e; --sidebar-width: 260px; }
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }
        .sidebar { position: fixed; top: 0; left: 0; width: var(--sidebar-width); height: 100vh; background: var(--secondary); color: #fff; padding: 20px; z-index: 1000; }
        .sidebar-brand { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; text-align: center; padding: 15px 0; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; }
        .sidebar-brand span { color: var(--primary); }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li { margin-bottom: 5px; }
        .sidebar-menu a { display: flex; align-items: center; padding: 12px 15px; color: rgba(255,255,255,0.7); text-decoration: none; border-left: 4px solid transparent; transition: 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255,255,255,0.05); color: #fff; border-left-color: var(--primary); }
        .sidebar-menu a i { margin-right: 12px; width: 20px; text-align: center; }
        .sidebar-menu a.logout-link { color: #ff6b6b; margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .sidebar-menu a.logout-link:hover { background: rgba(255,107,107,0.1); border-left-color: #ff6b6b; }
        .main-content { margin-left: var(--sidebar-width); padding: 20px 30px; }
        .content-panel { background: #fff; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .btn-premium { background: var(--primary); color: #fff; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 500; }
        .btn-premium:hover { background: #c2185b; color: #fff; }
        .stat-card { color: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; }
        .stat-card h3 { font-size: 2rem; margin: 0; }
        .stat-card p { margin: 5px 0 0 0; opacity: 0.9; }
        @media (max-width: 991px) { .sidebar { transform: translateX(-100%); } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">SHOP<span>VIBE</span></div>
    <ul class="sidebar-menu">
        <li><a href="products.php"><i class="bi bi-grid-fill"></i> Dashboard</a></li>
        <li><a href="products.php"><i class="bi bi-bag-fill"></i> Products</a></li>
        <li><a href="manage_deals.php"><i class="bi bi-tags-fill"></i> Manage Deals</a></li>
        <li><a href="manage_reviews.php" class="active"><i class="bi bi-chat-square-text-fill"></i> Reviews</a></li>
        <li><a href="orders.php"><i class="bi bi-receipt"></i> Orders</a></li>
        <li><a href="../user/index.php" target="_blank"><i class="bi bi-eye"></i> View Site</a></li>
        <li><a href="logout.php" class="logout-link"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📝 Manage Reviews & Testimonials</h2>
        <a href="products.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            ✅ Review updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h3><?= $stats['total'] ?></h3>
                <p>Total Reviews</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <h3><?= $stats['approved'] ?></h3>
                <p>Approved</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <h3><?= $stats['pending'] ?></h3>
                <p>Pending Approval</p>
            </div>
        </div>
    </div>

    <div class="content-panel">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Product</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($reviews) > 0): ?>
                        <?php foreach($reviews as $review): ?>
                        <tr>
                            <td>#<?= $review['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($review['user_name']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($review['user_email']) ?></small>
                            </td>
                            <td>
                                <?php if($review['product_name']): ?>
                                    <span class="badge bg-info"><?= htmlspecialchars($review['product_name']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">General</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="text-warning">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= $review['rating'] ? '-fill' : '' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </td>
                            <td>
                                <small><?= htmlspecialchars(substr($review['review_text'], 0, 80)) ?>...</small>
                            </td>
                            <td>
                                <?php if($review['is_approved']): ?>
                                    <span class="badge bg-success">✓ Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('M d, Y', strtotime($review['created_at'])) ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="?toggle_approve=<?= $review['id'] ?>" 
                                       class="btn btn-sm btn-<?= $review['is_approved'] ? 'warning' : 'success' ?>" 
                                       title="<?= $review['is_approved'] ? 'Unapprove' : 'Approve' ?>">
                                        <i class="bi bi-<?= $review['is_approved'] ? 'x-circle' : 'check-circle' ?>"></i>
                                    </a>
                                    <a href="?delete=<?= $review['id'] ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Delete this review?')"
                                       title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-chat-square-text fs-1 d-block mb-3"></i>
                                No reviews found. They will appear here once users submit them!
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }
</script>
</body>
</html>