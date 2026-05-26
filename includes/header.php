<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection check (make sure db.php is included if not global)
// Assuming $pdo is available globally or included in config
if (!isset($pdo)) {
    require_once '../config/db.php'; 
}

// ✅ DYNAMIC WISHLIST COUNT FETCHING
$wishlistCount = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $row = $stmt->fetch();
        $wishlistCount = $row['count'];
    } catch (Exception $e) {
        $wishlistCount = 0;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLUVIBE — Premium E-Commerce Store</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Animate.css -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../asset/css/style.css">
</head>
<body>

    <!-- ==================== TOAST CONTAINER ==================== -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- ==================== TOP BAR ==================== -->
    <div class="top-bar d-none d-md-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="marquee-text">🔥 MEGA SALE — Up to 70% OFF! Free Shipping on Orders $50+</span>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#"><i class="bi bi-telephone-fill"></i> +1 (555) 123-4567</a>
                    <span class="separator">|</span>
                    <a href="#"><i class="bi bi-envelope-fill"></i> support@bluvibe.com</a>
                    <span class="separator">|</span>
                    <a href="#">Track Order</a>
                    <span class="separator">|</span>
                    <a href="#">Store Locator</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== NAVBAR ==================== -->
    <nav class="navbar navbar-expand-lg navbar-main sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">BLU<span>VIBE</span></a>

            <div class="d-none d-lg-flex search-bar-wrapper mx-4">
                <input type="text" placeholder="Search for products, brands and more..." id="searchInput">
                <button class="search-btn"><i class="bi bi-search"></i></button>
            </div>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#home">Home</a>
                    </li>
                    <li class="nav-item position-static">
                        <a class="nav-link" href="index.php#shop">
                            Shop <i class="bi bi-chevron-down" style="font-size:0.7rem"></i>
                        </a>
                        <div class="mega-menu">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-3">
                                        <h6>Men's Fashion</h6>
                                        <ul>
                                            <li><a href="category.php?category=t-shirts">T-Shirts</a></li>
                                            <li><a href="category.php?category=shirts">Shirts</a></li>
                                            <li><a href="category.php?category=jeans">Jeans</a></li>
                                            <li><a href="category.php?category=jackets">Jackets</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3">
                                        <h6>Women's Fashion</h6>
                                        <ul>
                                            <li><a href="category.php?category=dresses">Dresses</a></li>
                                            <li><a href="category.php?category=tops">Tops</a></li>
                                            <li><a href="category.php?category=skirts">Skirts</a></li>
                                            <li><a href="category.php?category=handbags">Handbags</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3">
                                        <h6>Electronics</h6>
                                        <ul>
                                            <li><a href="category.php?category=smartphones">Smartphones</a></li>
                                            <li><a href="category.php?category=laptops">Laptops</a></li>
                                            <li><a href="category.php?category=headphones">Headphones</a></li>
                                            <li><a href="category.php?category=smartwatches">Smartwatches</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="index.php#deals" class="d-block mb-3">
                                            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=300&h=200&fit=crop" class="w-100 rounded-3" alt="Sale">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#categories">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#deals">Deals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#blog">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>

                <div class="nav-icons d-flex align-items-center gap-1">
                    <!-- ✅ WISHLIST BUTTON WITH DYNAMIC COUNT -->
                    <button class="icon-btn" title="Wishlist" onclick="toggleWishlist()">
                        <i class="bi bi-heart"></i>
                        <span class="badge-count" id="wishlistCount"><?= $wishlistCount ?></span>
                    </button>
                    
                    <button class="icon-btn" title="Cart" onclick="toggleCart()">
                        <i class="bi bi-bag"></i>
                        <span class="badge-count" id="cartCount">
                            <?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0 ?>
                        </span>
                    </button>
                    
                    <?php if(isset($_SESSION['user']) || isset($_SESSION['user_id'])): ?>
                        <div class="d-flex align-items-center gap-2 ms-2">
                            <span style="font-weight:600; font-size:14px;">
                                Hi, <?= htmlspecialchars($_SESSION['user']['name'] ?? $_SESSION['user_name'] ?? 'User') ?>
                            </span>
                            <a href="logout.php" class="btn btn-sm btn-dark">
                                Logout
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="icon-btn" title="Account">
                            <i class="bi bi-person"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>