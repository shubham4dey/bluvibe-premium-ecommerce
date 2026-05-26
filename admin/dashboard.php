<?php
session_start();
require_once '../config/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// ================= FETCH STATS SAFELY =================

// 1. Total Products
try {
    $stmt_products = $pdo->query("SELECT COUNT(*) as count FROM products");
    $stats['products'] = $stmt_products->fetch()['count'];
} catch (Exception $e) {
    $stats['products'] = 0;
}

// 2. Total Orders
try {
    $stmt_orders = $pdo->query("SELECT COUNT(*) as count FROM orders");
    $stats['orders'] = $stmt_orders->fetch()['count'];
} catch (Exception $e) {
    $stats['orders'] = 0;
}

// 3. Total Revenue - Fixed Query
try {
    // Check if total_amount column exists, otherwise try 'total' or 'amount'
    $stmt_revenue = $pdo->query("
        SELECT COALESCE(SUM(total_amount), COALESCE(SUM(total), COALESCE(SUM(amount), 0))) as total 
        FROM orders 
        WHERE status = 'completed' OR status = 'delivered'
    ");
    $row = $stmt_revenue->fetch();
    $stats['revenue'] = $row['total'] ? $row['total'] : 0;
} catch (Exception $e) {
    $stats['revenue'] = 0;
}

// 4. Total Customers
try {
    $stmt_users = $pdo->query("SELECT COUNT(*) as count FROM users");
    $stats['users'] = $stmt_users->fetch()['count'];
} catch (Exception $e) {
    $stats['users'] = 0;
}

// 5. Pending Orders
try {
    $stmt_pending = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending' OR status = 'processing'");
    $stats['pending'] = $stmt_pending->fetch()['count'];
} catch (Exception $e) {
    $stats['pending'] = 0;
}

// 6. Recent Orders
try {
    $stmt_recent = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 5");
    $recent_orders = $stmt_recent->fetchAll();
} catch (Exception $e) {
    $recent_orders = [];
}

// 7. Low Stock Products
try {
    $stmt_low_stock = $pdo->query("SELECT * FROM products WHERE stock <= 10 ORDER BY stock ASC LIMIT 5");
    $low_stock_products = $stmt_low_stock->fetchAll();
} catch (Exception $e) {
    $low_stock_products = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLUVIBE - Admin Dashboard</title>
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #e91e63;
            --primary-dark: #c2185b;
            --sidebar-width: 260px;
            --dark: #1a1a2e;
            --light-bg: #f4f6f9;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light-bg);
            margin: 0;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--dark);
            color: #fff;
            padding: 20px 0;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }
        .sidebar-brand span { color: var(--primary); }

        .nav-menu { list-style: none; padding: 0; margin: 0; }
        .nav-item { margin-bottom: 5px; }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 25px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        .nav-link:hover, .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(233,30,99,0.2) 0%, transparent 100%);
            border-right: 4px solid var(--primary);
            padding-left: 20px;
        }
        .nav-link.logout { color: #ff6b6b; margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; }
        .nav-link.logout:hover { background: rgba(255,107,107,0.1); border-right-color: #ff6b6b; }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        /* Stats Cards */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-5px); }
        
        .stat-icon {
            width: 55px; height: 55px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: #fff;
            margin-bottom: 15px;
        }
        
        .stat-card h3 { font-size: 2rem; font-weight: 700; margin: 10px 0 5px 0; color: var(--dark); }
        .stat-card p { color: #666; margin: 0; font-size: 0.9rem; font-weight: 500; }

        /* Gradients */
        .grad-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .grad-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .grad-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .grad-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .grad-5 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .grad-6 { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); }

        /* Panels */
        .content-panel {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-top: 30px;
        }
        .panel-header { font-size: 1.2rem; font-weight: 600; color: var(--dark); margin-bottom: 20px; border-left: 4px solid var(--primary); padding-left: 15px; }

        /* Table */
        .table th { border: none; font-weight: 600; color: #888; font-size: 0.85rem; text-transform: uppercase; }
        .table td { vertical-align: middle; color: #555; font-size: 0.95rem; }
        .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-cancelled { background: #f8d7da; color: #721c24; }

        /* Low Stock Item */
        .low-stock-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0; border-bottom: 1px solid #eee;
        }
        .low-stock-item:last-child { border-bottom: none; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">SHOP<span>VIBE</span></div>
        <ul class="nav-menu">
            <li class="nav-item"><a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="products.php" class="nav-link"><i class="bi bi-box-seam"></i> Products</a></li>
            <li class="nav-item"><a href="manage_deals.php" class="nav-link"><i class="bi bi-tags"></i> Manage Deals</a></li>
            <li class="nav-item"><a href="manage_reviews.php" class="nav-link"><i class="bi bi-chat-square-dots"></i> Reviews</a></li>
            <li class="nav-item"><a href="manage_instagram.php" class="nav-link"><i class="bi bi-instagram"></i> Instagram Feed</a></li>
            <li class="nav-item"><a href="orders.php" class="nav-link"><i class="bi bi-receipt"></i> Orders</a></li>
            <li class="nav-item"><a href="../user/index.php" target="_blank" class="nav-link"><i class="bi bi-globe"></i> View Website</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link logout"><i class="bi bi-box-arrow-left"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: var(--dark);">Dashboard</h2>
                <p class="text-muted mb-0">Welcome back, Admin! Here's what's happening today.</p>
            </div>
            <div class="text-end">
                <span class="badge bg-success p-2"><i class="bi bi-check-circle me-1"></i> System Online</span>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="row g-4">
            <div class="col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon grad-1"><i class="bi bi-box-seam"></i></div>
                    <p>Total Products</p>
                    <h3><?= $stats['products'] ?></h3>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon grad-2"><i class="bi bi-cart-check"></i></div>
                    <p>Total Orders</p>
                    <h3><?= $stats['orders'] ?></h3>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon grad-3"><i class="bi bi-currency-dollar"></i></div>
                    <p>Total Revenue</p>
                    <h3>$<?= number_format($stats['revenue'], 0) ?></h3>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon grad-4"><i class="bi bi-people"></i></div>
                    <p>Total Customers</p>
                    <h3><?= $stats['users'] ?></h3>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon grad-5"><i class="bi bi-hourglass-split"></i></div>
                    <p>Pending Orders</p>
                    <h3><?= $stats['pending'] ?></h3>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon grad-6"><i class="bi bi-star"></i></div>
                    <p>Low Stock Items</p>
                    <h3><?= count($low_stock_products) ?></h3>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="row">
            <!-- Recent Orders Table -->
            <div class="col-lg-8">
                <div class="content-panel">
                    <div class="panel-header"><i class="bi bi-receipt me-2"></i>Recent Orders</div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($recent_orders) > 0): ?>
                                    <?php foreach($recent_orders as $order): ?>
                                    <tr>
                                        <td><strong>#<?= $order['id'] ?></strong></td>
                                        <td><?= htmlspecialchars($order['name'] ?? 'Guest') ?></td>
                                        <td><strong>$<?= number_format($order['total_amount'], 2) ?></strong></td>
                                        <td>
                                            <span class="badge-status status-<?= $order['status'] ?? 'pending' ?>">
                                                <?= ucfirst($order['status'] ?? 'Pending') ?>
                                            </span>
                                        </td>
                                        <td><button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">No recent orders found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Low Stock List -->
            <div class="col-lg-4">
                <div class="content-panel">
                    <div class="panel-header"><i class="bi bi-exclamation-triangle me-2"></i>Low Stock Alert</div>
                    
                    <?php if(count($low_stock_products) > 0): ?>
                        <?php foreach($low_stock_products as $item): ?>
                        <div class="low-stock-item">
                            <div>
                                <strong class="d-block text-dark"><?= htmlspecialchars($item['name']) ?></strong>
                                <small class="text-muted"><?= htmlspecialchars($item['brand']) ?></small>
                            </div>
                            <span class="badge bg-warning text-dark">Only <?= $item['stock'] ?> left</span>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-check-circle-fill text-success fs-1"></i>
                            <p class="mt-2 text-muted">All products are well stocked!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>