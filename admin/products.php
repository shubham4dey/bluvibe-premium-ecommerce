<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../config/db.php';

// Handle Delete Action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: products.php?msg=deleted");
    exit;
}

// Handle Success Message
$message = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'added') $message = '<div class="alert alert-success alert-dismissible fade show">✅ Product added successfully! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    if ($_GET['msg'] == 'deleted') $message = '<div class="alert alert-success alert-dismissible fade show">✅ Product deleted! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    if ($_GET['msg'] == 'error') $message = '<div class="alert alert-danger alert-dismissible fade show">❌ Error occurred! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

// Fetch Products from Database
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BLUVIBE — Admin Products</title>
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
    .main-content { margin-left: var(--sidebar-width); padding: 20px 30px; }
    .content-panel { background: #fff; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
    .btn-premium { background: var(--primary); color: #fff; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 500; }
    .btn-premium:hover { background: #c2185b; color: #fff; }
    .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; }
    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
    .status-in { background: rgba(40,167,69,0.1); color: #28a745; }
    .status-low { background: rgba(255,193,7,0.1); color: #856404; }
    .status-out { background: rgba(220,53,69,0.1); color: #dc3545; }
    @media (max-width: 991px) { .sidebar { transform: translateX(-100%); } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
<div class="sidebar-brand">SHOP<span>VIBE</span></div>
<ul class="sidebar-menu">
    <li><a href="dashboard.php"><i class="bi bi-grid-fill"></i> Dashboard</a></li>
    <li><a href="products.php" class="active"><i class="bi bi-bag-fill"></i> Products</a></li>
    <li><a href="manage_deals.php"><i class="bi bi-tags-fill"></i> Manage Deals</a></li>
    <li><a href="manage_reviews.php"><i class="bi bi-chat-square-text-fill"></i> Reviews</a></li>
    <li><a href="manage_instagram.php"><i class="bi bi-instagram"></i> Instagram Feed</a></li>
    <li><a href="orders.php"><i class="bi bi-receipt"></i> Orders</a></li>
    <li><a href="../user/index.php" target="_blank"><i class="bi bi-eye"></i> View Site</a></li>
    <li><a href="logout.php" class="logout-link"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
</ul>
</div>

<!-- Main Content -->
<div class="main-content">
<div class="d-flex justify-content-between align-items-center mb-4">
<h3>📦 Manage Products</h3>
<button class="btn btn-premium" data-bs-toggle="modal" data-bs-target="#addProductModal">
<i class="bi bi-plus-lg me-2"></i>Add Product
</button>
</div>

    <?= $message ?>

    <div class="content-panel">
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if(count($products) > 0): ?>
<?php foreach($products as $p): 
    $status = $p['stock'] > 10 ? 'in' : ($p['stock'] > 0 ? 'low' : 'out');
    $statusText = $p['stock'] > 10 ? 'In Stock' : ($p['stock'] > 0 ? 'Low Stock' : 'Out of Stock');
?>
<tr>
<td>#<?= $p['id'] ?></td>
<td><img src="<?= htmlspecialchars($p['image']) ?>" class="product-img" alt="<?= htmlspecialchars($p['name']) ?>"></td>
<td><strong><?= htmlspecialchars($p['name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($p['brand']) ?></small></td>
<td><span class="badge bg-secondary"><?= htmlspecialchars($p['category']) ?></span></td>
<td>
    $<?= number_format($p['price'], 2) ?>
    <?php if($p['old_price']): ?>
    <br><small class="text-decoration-line-through text-muted">$<?= number_format($p['old_price'], 2) ?></small>
    <?php endif; ?>
</td>
<td><?= $p['stock'] ?></td>
<td><span class="status-badge status-<?= $status ?>"><?= $statusText ?></span></td>
<td>
<a href="?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
<a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')"><i class="bi bi-trash"></i></a>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="8" class="text-center py-4 text-muted">No products found. <a href="#" data-bs-toggle="modal" data-bs-target="#addProductModal">Add one!</a></td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<form action="actions.php" method="POST">
<input type="hidden" name="action" value="add_product">
<div class="modal-header">
<h5 class="modal-title">Add New Product</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="row g-3">
<div class="col-md-6">
<label class="form-label">Product Name *</label>
<input type="text" name="name" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Brand *</label>
<input type="text" name="brand" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Category *</label>
<select name="category" class="form-select" required>
<option value="">Select...</option>
<option value="Fashion">Fashion</option>
<option value="Electronics">Electronics</option>
<option value="Accessories">Accessories</option>
<option value="Home">Home</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">Price ($) *</label>
<input type="number" name="price" class="form-control" step="0.01" min="0" required>
</div>
<div class="col-md-6">
<label class="form-label">Old Price (Optional)</label>
<input type="number" name="old_price" class="form-control" step="0.01" min="0">
</div>
<div class="col-md-6">
<label class="form-label">Stock Quantity *</label>
<input type="number" name="stock" class="form-control" min="0" value="10" required>
</div>
<div class="col-12">
<label class="form-label">Image URL *</label>
<input type="url" name="image" class="form-control" placeholder="https://images.unsplash.com/..." required>
</div>
<div class="col-12">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="3"></textarea>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" class="btn btn-premium">Save Product</button>
</div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }
</script>
</body>
</html>