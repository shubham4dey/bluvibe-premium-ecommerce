<?php
session_start();
require_once '../config/db.php';

// Handle Delete Deal
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM daily_deals WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_deals.php");
    exit();
}

// Handle Add Deal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $deal_price = $_POST['deal_price'];
    $end_date = $_POST['end_date'];
    
    // Purani deal ko inactive karein
    $stmt = $pdo->prepare("UPDATE daily_deals SET is_active = 0");
    $stmt->execute();
    
    // Nayi deal insert karein
    $stmt = $pdo->prepare("INSERT INTO daily_deals (product_id, deal_price, end_date, is_active) VALUES (?, ?, ?, 1)");
    $stmt->execute([$product_id, $deal_price, $end_date]);
    
    header("Location: manage_deals.php");
    exit();
}

// Fetch Products for Dropdown
try {
    $products = $pdo->query("SELECT id, name FROM products ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $products = [];
}

// Fetch Active Deals
try {
    $deals = $pdo->query("SELECT dd.*, p.name as product_name, p.image as product_image FROM daily_deals dd LEFT JOIN products p ON dd.product_id = p.id ORDER BY dd.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $deals = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Deals - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 20px; font-family: 'Poppins', sans-serif; }
        .card { box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: none; border-radius: 12px; }
        .btn-premium { background: #e91e63; color: #fff; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 500; }
        .btn-premium:hover { background: #c2185b; color: #fff; }
        .back-btn { margin-bottom: 20px; }
        .table img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

<div class="container">
    <!-- ✅ BACK BUTTON -->
    <a href="products.php" class="btn btn-outline-secondary back-btn">
        <i class="bi bi-arrow-left me-2"></i>Back to Products
    </a>

    <h2 class="mb-4">🎯 Manage Deal of the Day</h2>

    <div class="row">
        <!-- Add Deal Form -->
        <div class="col-md-4">
            <div class="card p-4 mb-4">
                <h5>Add New Deal</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label>Select Product</label>
                        <select name="product_id" class="form-control" required>
                            <?php foreach($products as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Deal Price ($)</label>
                        <input type="number" step="0.01" name="deal_price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Expires At</label>
                        <input type="datetime-local" name="end_date" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-premium w-100">Activate Deal</button>
                </form>
            </div>
        </div>

        <!-- Deals List -->
        <div class="col-md-8">
            <div class="card p-4">
                <h5>Current Deals</h5>
                <table class="table table-striped mt-3">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Deal Price</th>
                            <th>Expires</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($deals)): ?>
                            <?php foreach($deals as $deal): ?>
                            <tr>
                                <td><?= htmlspecialchars($deal['product_name'] ?? 'Product Deleted') ?></td>
                                <td><strong>$<?= $deal['deal_price'] ?></strong></td>
                                <td><?= date('M d, Y h:i A', strtotime($deal['end_date'])) ?></td>
                                <td>
                                    <?php if($deal['is_active'] == 1 && strtotime($deal['end_date']) > time()): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Expired</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?delete=<?= $deal['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this deal?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted">No deals found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>