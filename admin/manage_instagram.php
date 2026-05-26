<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM instagram_posts WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_instagram.php?msg=deleted");
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $image_url = $_POST['image_url'];
    $post_url = $_POST['post_url'] ?? '#';
    $caption = $_POST['caption'];
    $display_order = $_POST['display_order'] ?? 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $stmt = $pdo->prepare("UPDATE instagram_posts SET image_url=?, post_url=?, caption=?, display_order=?, is_active=? WHERE id=?");
        $stmt->execute([$image_url, $post_url, $caption, $display_order, $is_active, $_POST['id']]);
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO instagram_posts (image_url, post_url, caption, display_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$image_url, $post_url, $caption, $display_order, $is_active]);
    }
    header("Location: manage_instagram.php?msg=saved");
    exit();
}

// Fetch posts
$stmt = $pdo->query("SELECT * FROM instagram_posts ORDER BY display_order ASC, id DESC");
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Instagram Feed - BLUVIBE Admin</title>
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
        .insta-preview { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid #eee; }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">SHOP<span>VIBE</span></div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="bi bi-grid-fill"></i> Dashboard</a></li>
        <li><a href="products.php"><i class="bi bi-bag-fill"></i> Products</a></li>
        <li><a href="manage_deals.php"><i class="bi bi-tags-fill"></i> Manage Deals</a></li>
        <li><a href="manage_reviews.php"><i class="bi bi-chat-square-text-fill"></i> Reviews</a></li>
        <li><a href="manage_instagram.php" class="active"><i class="bi bi-instagram"></i> Instagram Feed</a></li>
        <li><a href="orders.php"><i class="bi bi-receipt"></i> Orders</a></li>
        <li><a href="../user/index.php" target="_blank"><i class="bi bi-eye"></i> View Site</a></li>
        <li><a href="logout.php" class="logout-link"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📸 Manage Instagram Feed</h2>
        <button class="btn btn-premium" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-lg me-2"></i>Add Post
        </button>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success">✅ Post saved successfully!</div>
    <?php endif; ?>

    <div class="content-panel">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Image</th>
                        <th>Caption</th>
                        <th>Post URL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($posts as $post): ?>
                    <tr>
                        <td><?= $post['display_order'] ?></td>
                        <td><img src="<?= htmlspecialchars($post['image_url']) ?>" class="insta-preview" alt="Post"></td>
                        <td><?= htmlspecialchars(substr($post['caption'], 0, 50)) ?>...</td>
                        <td><a href="<?= htmlspecialchars($post['post_url']) ?>" target="_blank">View Post</a></td>
                        <td><?= $post['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick='editPost(<?= json_encode($post) ?>)'><i class="bi bi-pencil"></i></button>
                            <a href="?delete=<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this post?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Add Instagram Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Image URL *</label>
                        <input type="url" name="image_url" id="imageUrl" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Instagram Post URL</label>
                        <input type="url" name="post_url" id="postUrl" class="form-control" placeholder="https://instagram.com/p/...">
                    </div>
                    <div class="mb-3">
                        <label>Caption</label>
                        <textarea name="caption" id="caption" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Display Order</label>
                        <input type="number" name="display_order" id="displayOrder" class="form-control" value="0">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="isActive" class="form-check-input" checked>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-premium">Save Post</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editPost(post) {
    document.getElementById('editId').value = post.id;
    document.getElementById('imageUrl').value = post.image_url;
    document.getElementById('postUrl').value = post.post_url;
    document.getElementById('caption').value = post.caption;
    document.getElementById('displayOrder').value = post.display_order;
    document.getElementById('isActive').checked = post.is_active == 1;
    new bootstrap.Modal(document.getElementById('addModal')).show();
}
</script>
</body>
</html>