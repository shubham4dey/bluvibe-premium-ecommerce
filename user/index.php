<?php
session_start();
require_once '../config/db.php';
include '../includes/header.php';

// ✅ ENHANCED SMART IMAGE MAPPING FUNCTION
function getProductImage($product, $variations = []) {
    // Pehle check karein agar variations hain aur unme images hain
    if (!empty($variations) && !empty($variations[0]['image']) && filter_var($variations[0]['image'], FILTER_VALIDATE_URL)) {
        return $variations[0]['image'];
    }
    
    // Agar database mein image hai aur valid hai
    if (!empty($product['image']) && filter_var($product['image'], FILTER_VALIDATE_URL)) {
        return $product['image'];
    }
    
    // Product name ke according exact images
    $name = strtolower($product['name'] ?? '');
    $category = strtolower($product['category'] ?? '');
    $brand = strtolower($product['brand'] ?? '');
    
    // ===== FASHION - SHOES =====
    if (strpos($name, 'formal shoe') !== false || strpos($name, 'formal shoes') !== false) {
        return 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'classic sneaker') !== false) {
        return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'men sneaker') !== false) {
        return 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'running shoe') !== false || strpos($name, 'running shoes') !== false) {
        return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'sneaker') !== false) {
        return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop';
    }
    
    // ===== FASHION - WATCHES =====
    if (strpos($name, 'men watch') !== false) {
        return 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'smart watch') !== false) {
        return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'watch') !== false) {
        return 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400&h=400&fit=crop';
    }
    
    // ===== FASHION - CLOTHING =====
    if (strpos($name, 'men casual shirt') !== false) {
        return 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'casual shirt') !== false || strpos($name, 'shirt') !== false) {
        return 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop';
    }
    if (strpos($name, 't-shirt') !== false) {
        return 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'leather jacket') !== false) {
        return 'https://images.unsplash.com/photo-1551028919-ac76c9028d1e?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'denim jacket') !== false) {
        return 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'jacket') !== false) {
        return 'https://images.unsplash.com/photo-1551028919-ac76c9028d1e?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'floral dress') !== false || strpos($name, 'summer dress') !== false) {
        return 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'dress') !== false) {
        return 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&h=400&fit=crop';
    }
    
    // ===== HOME & LIFESTYLE =====
    if (strpos($name, 'plant pot') !== false) {
        return 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'cushion set') !== false) {
        return 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'table lamp') !== false) {
        return 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400&h=400&fit=crop';
    }
    
    // ===== ELECTRONICS =====
    if (strpos($name, 'bluetooth speaker') !== false) {
        return 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'laptop stand') !== false) {
        return 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'wireless headphone') !== false) {
        return 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop';
    }
    
    // Default fallback
    return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop';
}

// Safely fetch Deal of the Day
$deal = null;
try {
    $dealStmt = $pdo->query("
        SELECT p.*, dd.deal_price, dd.end_date 
        FROM daily_deals dd 
        JOIN products p ON dd.product_id = p.id 
        WHERE dd.is_active = 1 
        AND dd.end_date > NOW() 
        ORDER BY dd.id DESC 
        LIMIT 1
    ");
    $deal = $dealStmt->fetch();
} catch (Exception $e) {
    $deal = null;
}

if ($deal) {
    $dealDiscount = round((1 - $deal['deal_price'] / $deal['price']) * 100);
}

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pass products to JavaScript
$products_js = json_encode(array_map(function($p) {
    // Fetch variations for this product
    global $pdo;
    $variationStmt = $pdo->prepare("SELECT * FROM product_variations WHERE product_id = ?");
    $variationStmt->execute([$p['id']]);
    $variations = $variationStmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'id' => $p['id'],
        'name' => $p['name'],
        'brand' => $p['brand'],
        'price' => (float)$p['price'],
        'old_price' => $p['old_price'] ? (float)$p['old_price'] : null,
        'image' => getProductImage($p, $variations),
        'variations' => array_map(function($v) {
            return [
                'color' => $v['color_name'] ?? 'Default',
                'color_code' => $v['color_code'] ?? '#000',
                'image' => !empty($v['image']) && filter_var($v['image'], FILTER_VALIDATE_URL) ? $v['image'] : ''
            ];
        }, $variations),
        'category' => explode(',', $p['category'] ?? 'all'),
        'badge' => $p['old_price'] > $p['price'] ? 'sale' : 'new',
        'rating' => 4.5,
        'reviews' => rand(50, 300),
        'colors' => $p['colors'] ? explode(',', $p['colors']) : ['#000', '#e91e63', '#2196f3'],
        'description' => $p['description'] ?? 'Premium quality product.'
    ];
}, $products));
?>

<!-- ==================== HERO SLIDER ==================== -->
<section class="hero-slider" id="home">
    <div class="hero-slide" id="heroSlide" style="background-image: url('https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=1600&h=900&fit=crop')">
        <div class="container">
            <div class="hero-content animate__animated animate__fadeInUp">
                <div class="subtitle">New Collection 2026</div>
                <h1>Discover Your Perfect Style</h1>
                <p>Explore our premium collection of fashion, electronics & lifestyle products curated just for you.</p>
                <div class="price-tag">From $29.99 <span class="old-price">$99.99</span></div>
                <div class="d-flex gap-3">
                    <button class="btn-premium" onclick="scrollToShop()">Shop Now</button>
                    <button class="btn-outline-premium">View Lookbook</button>
                </div>
            </div>
        </div>
    </div>
    <button class="slider-arrow prev" onclick="prevSlide()"><i class="bi bi-chevron-left"></i></button>
    <button class="slider-arrow next" onclick="nextSlide()"><i class="bi bi-chevron-right"></i></button>
    <div class="slider-controls">
        <div class="slider-dot active" onclick="goToSlide(0)"></div>
        <div class="slider-dot" onclick="goToSlide(1)"></div>
        <div class="slider-dot" onclick="goToSlide(2)"></div>
    </div>
</section>

<!-- ==================== FEATURES BAR ==================== -->
<section class="features-bar">
    <div class="container"><div class="row">
        <div class="col-6 col-md-3"><div class="feature-item"><div class="icon"><i class="bi bi-truck"></i></div><h5>Free Shipping</h5><p>On orders over $50</p></div></div>
        <div class="col-6 col-md-3"><div class="feature-item"><div class="icon"><i class="bi bi-arrow-repeat"></i></div><h5>Easy Returns</h5><p>30-day return policy</p></div></div>
        <div class="col-6 col-md-3"><div class="feature-item"><div class="icon"><i class="bi bi-shield-check"></i></div><h5>Secure Payment</h5><p>100% secure checkout</p></div></div>
        <div class="col-6 col-md-3"><div class="feature-item"><div class="icon"><i class="bi bi-headset"></i></div><h5>24/7 Support</h5><p>Dedicated support</p></div></div>
    </div></div>
</section>

<!-- ==================== CATEGORIES ==================== -->
<section class="categories-section" id="categories">
    <div class="container">
        <div class="section-header"><div class="subtitle">Browse</div><h2>Shop by Category</h2><p>Find exactly what you're looking for</p><div class="section-divider"></div></div>
        <div class="row g-4">
            <?php
            $categoryStmt = $pdo->query("SELECT category, COUNT(*) as total FROM products GROUP BY category");
            $categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);
            $categoryImages = [
                'Fashion' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400',
                'Accessories' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400',
                'Electronics' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=400',
                'Home' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=400'
            ];
            foreach($categories as $category):
                $catName = $category['category'];
                $catImage = $categoryImages[$catName] ?? 'https://picsum.photos/400';
            ?>
            <div class="col-lg-2 col-md-4 col-6">
                <a href="category.php?category=<?= urlencode($catName) ?>" style="text-decoration:none;">
                    <div class="category-card position-relative overflow-hidden rounded-4">
                        <img src="<?= $catImage ?>" class="w-100" style="height:230px; object-fit:cover;">
                        <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background:linear-gradient(transparent, rgba(0,0,0,0.8)); color:white;">
                            <h5><?= htmlspecialchars($catName) ?></h5><p class="mb-0"><?= $category['total'] ?> Items</p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== PRODUCTS ==================== -->
<section class="products-section" id="shop">
    <div class="container">
        <div class="section-header"><div class="subtitle">Our Collection</div><h2>Trending Products</h2><p>Handpicked items that are making waves this season</p><div class="section-divider"></div></div>
        
        <ul class="nav product-tabs justify-content-center mb-5" id="productTabs">
            <li class="nav-item"><a class="nav-link active" href="#" data-filter="all">All</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-filter="new">New Arrivals</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-filter="sale">On Sale</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-filter="best">Best Sellers</a></li>
        </ul>
        
        <div class="row" id="productsGrid">
            <?php if(count($products) > 0): ?>
                <?php foreach($products as $product): 
                    $variationStmt = $pdo->prepare("SELECT * FROM product_variations WHERE product_id = ?");
                    $variationStmt->execute([$product['id']]);
                    $variations = $variationStmt->fetchAll(PDO::FETCH_ASSOC);
                    $discount = $product['old_price'] ? round((1 - $product['price'] / $product['old_price']) * 100) : 0;
                    $badgeClass = $product['old_price'] > $product['price'] ? 'badge-sale' : 'badge-new';
                    $badgeText = $product['old_price'] > $product['price'] ? $discount . '% OFF' : 'NEW';
                    
                    // ✅ Get working image for this product
                    $productImage = getProductImage($product, $variations);
                ?>
                <div class="col-6 col-md-4 col-lg-3" data-category="<?= strtolower($product['category']) ?>">
                    <div class="product-card" data-id="<?= $product['id'] ?>">
                        <div class="product-image">
                            <img src="<?= $productImage ?>" 
                                 class="product-card-image main-product-image"
                                 id="product-img-<?= $product['id'] ?>"
                                 alt="<?= htmlspecialchars($product['name']) ?>" 
                                 loading="lazy"
                                 onerror="this.src='https://via.placeholder.com/400x400?text=<?= urlencode($product['name']) ?>'">
                            <span class="product-badge <?= $badgeClass ?>"><?= $badgeText ?></span>
                            
                            <div class="product-actions">
                                <button class="action-btn" onclick="toggleWishlistItem('<?= $product['id'] ?>')"><i class="bi bi-heart"></i></button>
                                <button class="action-btn" onclick="quickView('<?= $product['id'] ?>')"><i class="bi bi-eye"></i></button>
                                <button class="action-btn" onclick="shareProduct('<?= addslashes($product['name']) ?>')"><i class="bi bi-share"></i></button>
                            </div>
                            
                            <button type="button" 
                                    onclick="addToCart(<?= $product['id'] ?>)" 
                                    class="quick-add">
                                <i class="bi bi-cart-plus me-2"></i>Add to Cart
                            </button>
                        </div>
                        <div class="product-info">
                            <div class="brand"><?= htmlspecialchars($product['brand']) ?></div>
                            <h5><?= htmlspecialchars($product['name']) ?></h5>
                            <div class="rating">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                                <span class="count">(<?= rand(50, 300) ?>)</span>
                            </div>
                            <div class="price">
                                $<?= number_format($product['price'], 2) ?>
                                <?php if($product['old_price']): ?>
                                    <span class="old">$<?= number_format($product['old_price'], 2) ?></span>
                                    <span class="discount">-<?= $discount ?>%</span>
                                <?php endif; ?>
                            </div>
                            
                            <!-- ✅ COLOR DOTS WITH WORKING IMAGE CHANGE -->
                            <?php if(count($variations) > 0): ?>
                            <div class="product-colors" id="colors-<?= $product['id'] ?>">
                                <?php foreach($variations as $index => $variation): 
                                    $variationImage = !empty($variation['image']) && filter_var($variation['image'], FILTER_VALIDATE_URL) ? $variation['image'] : $productImage;
                                ?>
                                    <div class="color-dot <?= $index == 0 ? 'active' : '' ?>" 
                                         style="background:<?= $variation['color_code'] ?>; border: 2px solid <?= $variation['color_code'] === '#000000' ? '#fff' : '#ddd' ?>"
                                         data-image="<?= $variationImage ?>"
                                         onclick="changeProductImage(<?= $product['id'] ?>, this)"
                                         title="<?= htmlspecialchars($variation['color_name'] ?? 'Color') ?>"></div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-box-seam fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">No products found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ==================== DYNAMIC DEAL OF THE DAY ==================== -->
<section class="deal-section" id="deals" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); padding: 80px 0; color: white;">
    <div class="container">
        <?php if($deal): ?>
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="deal-content">
                    <div class="subtitle" style="color: #ffd700;">⚡ Deal of the Day</div>
                    <h2 style="color: white; font-size: 3rem; margin: 20px 0;"><?= htmlspecialchars($deal['name']) ?></h2>
                    <p style="color: rgba(255,255,255,0.8); font-size: 1.1rem;"><?= htmlspecialchars(substr($deal['description'], 0, 150)) ?>...</p>
                    
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span style="font-size:3rem;font-weight:800;color:#fff">$<?= number_format($deal['deal_price'], 2) ?></span>
                        <span style="font-size:1.5rem;color:rgba(255,255,255,0.5);text-decoration:line-through">$<?= number_format($deal['price'], 2) ?></span>
                        <span style="background:#ff4d6d;color:#fff;padding:10px 20px;border-radius:50px;font-size:1rem;font-weight:700">-<?= $dealDiscount ?>% OFF</span>
                    </div>
                    
                    <div class="countdown mb-4" id="dealCountdown" data-end="<?= $deal['end_date'] ?>">
                        <div class="row text-center">
                            <div class="col-3"><div style="background:rgba(255,255,255,0.1);padding:15px;border-radius:10px;"><div class="number" id="days" style="font-size:2rem;font-weight:bold;">00</div><div class="label" style="font-size:0.9rem;text-transform:uppercase;">Days</div></div></div>
                            <div class="col-3"><div style="background:rgba(255,255,255,0.1);padding:15px;border-radius:10px;"><div class="number" id="hours" style="font-size:2rem;font-weight:bold;">00</div><div class="label" style="font-size:0.9rem;text-transform:uppercase;">Hours</div></div></div>
                            <div class="col-3"><div style="background:rgba(255,255,255,0.1);padding:15px;border-radius:10px;"><div class="number" id="minutes" style="font-size:2rem;font-weight:bold;">00</div><div class="label" style="font-size:0.9rem;text-transform:uppercase;">Minutes</div></div></div>
                            <div class="col-3"><div style="background:rgba(255,255,255,0.1);padding:15px;border-radius:10px;"><div class="number" id="seconds" style="font-size:2rem;font-weight:bold;">00</div><div class="label" style="font-size:0.9rem;text-transform:uppercase;">Seconds</div></div></div>
                        </div>
                    </div>
                    
                    <button type="button" 
                            onclick="addToCart(<?= $deal['id'] ?>)" 
                            class="btn btn-premium btn-lg" 
                            style="background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); border: none; padding: 15px 40px; font-size: 1.1rem;">
                        <i class="bi bi-cart-plus me-2"></i>Add to Cart - $<?= number_format($deal['deal_price'], 2) ?>
                    </button>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0 text-center">
                <div class="deal-image">
                    <img src="<?= getProductImage($deal) ?>" alt="<?= htmlspecialchars($deal['name']) ?>" style="max-width:100%;height:auto;border-radius:20px;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="text-center text-white">
            <h2>🎉 No Active Deals</h2>
            <p>Check back later for amazing deals!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ==================== DYNAMIC CATEGORY BANNERS ==================== -->
<section class="category-banners-section py-5">
    <div class="container">
        <div class="row g-4">
            <?php
            try {
                $bannerStmt = $pdo->query("SELECT * FROM category_banners WHERE is_active = 1 ORDER BY display_order ASC LIMIT 2");
                $banners = $bannerStmt->fetchAll();
                
                if(count($banners) > 0):
                    foreach($banners as $banner):
                        $gradientColors = explode(',', $banner['gradient_overlay']);
                        $gradient = count($gradientColors) >= 2 
                            ? "linear-gradient(135deg, {$gradientColors[0]}, {$gradientColors[1]})"
                            : "linear-gradient(135deg, rgba(233,30,99,0.8), rgba(255,111,0,0.8))";
            ?>
                <div class="col-md-6">
                    <div class="promo-banner-premium" style="background-image: url('<?= htmlspecialchars($banner['image_url']) ?>');">
                        <div class="banner-overlay" style="background: <?= $gradient ?>;">
                            <div class="banner-content">
                                <?php if(!empty($banner['subtitle'])): ?>
                                    <span class="banner-subtitle"><?= htmlspecialchars($banner['subtitle']) ?></span>
                                <?php endif; ?>
                                <h3 class="banner-title"><?= htmlspecialchars($banner['title']) ?></h3>
                                <a href="category.php?category=<?= urlencode($banner['title']) ?>" class="btn-banner-premium">
                                    <?= htmlspecialchars($banner['button_text']) ?>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                    endforeach;
                else:
            ?>
                <!-- Fallback Static Banners with Correct Links -->
                <div class="col-md-6">
                    <div class="promo-banner-premium" style="background-image: url('https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&h=400&fit=crop');">
                        <div class="banner-overlay" style="background: linear-gradient(135deg, rgba(233,30,99,0.8), rgba(255,111,0,0.8));">
                            <div class="banner-content">
                                <span class="banner-subtitle">New Arrivals</span>
                                <h3 class="banner-title">Women's Collection</h3>
                                <a href="category.php?category=Women" class="btn-banner-premium">
                                    Shop Now <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="promo-banner-premium" style="background-image: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=400&fit=crop');">
                        <div class="banner-overlay" style="background: linear-gradient(135deg, rgba(26,26,46,0.9), rgba(22,33,62,0.8));">
                            <div class="banner-content">
                                <span class="banner-subtitle">Trending Now</span>
                                <h3 class="banner-title">Men's Essentials</h3>
                                <a href="category.php?category=Men" class="btn-banner-premium">
                                    Explore <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                endif;
            } catch(Exception $e) {
                echo '<div class="col-12 text-center text-muted">Unable to load banners</div>';
            }
            ?>
        </div>
    </div>
</section>

<style>
/* Premium Category Banners */
.category-banners-section {
    padding: 60px 0;
    background: #fff;
}

.promo-banner-premium {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    height: 400px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}

.promo-banner-premium:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
}

.banner-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    padding: 40px;
    transition: all 0.4s ease;
}

.banner-content {
    position: relative;
    z-index: 2;
    color: #fff;
    max-width: 100%;
}

.banner-subtitle {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 2px;
    animation: fadeInUp 0.6s ease;
}

.banner-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 25px;
    line-height: 1.2;
    animation: fadeInUp 0.6s ease 0.1s both;
}

.btn-banner-premium {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #e91e63 0%, #ff6f00 100%);
    color: #fff;
    padding: 14px 35px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    animation: fadeInUp 0.6s ease 0.2s both;
    border: 2px solid rgba(255,255,255,0.2);
}

.btn-banner-premium:hover {
    transform: translateX(10px);
    background: linear-gradient(135deg, #ff6f00 0%, #e91e63 100%);
    box-shadow: 0 10px 30px rgba(233,30,99,0.4);
}

.btn-banner-premium i {
    transition: transform 0.3s ease;
}

.btn-banner-premium:hover i {
    transform: translateX(5px);
}

.promo-banner-premium:hover .banner-overlay {
    background: rgba(0,0,0,0.7) !important;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 768px) {
    .promo-banner-premium { height: 350px; }
    .banner-title { font-size: 2rem; }
    .banner-overlay { padding: 30px; }
}
</style>

<!-- ==================== BRANDS ==================== -->
<section class="brands-section"><div class="container"><div class="row align-items-center justify-content-center">
    <div class="col-4 col-md-2"><div class="brand-item"><i class="bi bi-apple"></i></div></div>
    <div class="col-4 col-md-2"><div class="brand-item"><i class="bi bi-google"></i></div></div>
    <div class="col-4 col-md-2"><div class="brand-item"><i class="bi bi-microsoft"></i></div></div>
    <div class="col-4 col-md-2"><div class="brand-item"><i class="bi bi-meta"></i></div></div>
    <div class="col-4 col-md-2"><div class="brand-item"><i class="bi bi-amazon"></i></div></div>
    <div class="col-4 col-md-2"><div class="brand-item"><i class="bi bi-spotify"></i></div></div>
</div></div></section>

<!-- ==================== DYNAMIC TESTIMONIALS ==================== -->
<section class="testimonials-section" id="blog">
    <div class="container">
        <div class="section-header">
            <div class="subtitle">Reviews</div>
            <h2>What Our Customers Say</h2>
            <div class="section-divider"></div>
        </div>
        
        <div class="row g-4">
            <?php
            try {
                $stmt = $pdo->query("
                    SELECT r.*, p.name as product_name, p.image as product_image 
                    FROM reviews r 
                    LEFT JOIN products p ON r.product_id = p.id 
                    WHERE r.is_approved = 1 
                    ORDER BY r.created_at DESC 
                    LIMIT 6
                ");
                $testimonials = $stmt->fetchAll();
                
                if(count($testimonials) > 0):
                    foreach($testimonials as $testimonial):
                        $initials = strtoupper(substr($testimonial['user_name'], 0, 1));
            ?>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <div class="testimonial-avatar">
                                <?php if(!empty($testimonial['user_email'])): ?>
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($testimonial['user_name']) ?>&background=e91e63&color=fff" 
                                         alt="<?= htmlspecialchars($testimonial['user_name']) ?>">
                                <?php else: ?>
                                    <div class="avatar-placeholder"><?= $initials ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="testimonial-user">
                                <h6><?= htmlspecialchars($testimonial['user_name']) ?></h6>
                                <?php if($testimonial['is_verified']): ?>
                                    <span class="verified-badge">
                                        <i class="bi bi-patch-check-fill"></i> Verified Buyer
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">Customer</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="testimonial-rating mb-3">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="bi bi-star<?= $i <= $testimonial['rating'] ? '-fill' : '' ?>" 
                                   style="color: <?= $i <= $testimonial['rating'] ? '#ffc107' : '#ddd' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        
                        <?php if($testimonial['product_name']): ?>
                            <div class="product-tag mb-2">
                                <small class="text-muted">
                                    <i class="bi bi-box me-1"></i>
                                    <?= htmlspecialchars($testimonial['product_name']) ?>
                                </small>
                            </div>
                        <?php endif; ?>
                        
                        <p class="testimonial-text">"<?= htmlspecialchars($testimonial['review_text']) ?>"</p>
                        
                        <div class="testimonial-footer">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                <?= date('M d, Y', strtotime($testimonial['created_at'])) ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php 
                    endforeach;
                else:
            ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-chat-square-text fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">No reviews yet. Be the first to review!</p>
                </div>
            <?php 
                endif;
            } catch(Exception $e) {
                echo '<div class="col-12 text-center text-muted">Unable to load reviews</div>';
            }
            ?>
        </div>
    </div>
</section>

<style>
.testimonial-card {
    background: #fff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
    height: 100%;
}
.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.12);
}
.testimonial-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}
.testimonial-avatar img,
.avatar-placeholder {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}
.avatar-placeholder {
    background: linear-gradient(135deg, #e91e63, #ff6f00);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
}
.testimonial-user h6 {
    margin: 0;
    font-weight: 600;
    font-size: 1rem;
}
.verified-badge {
    font-size: 0.75rem;
    color: #4CAF50;
    display: flex;
    align-items: center;
    gap: 5px;
}
.product-tag {
    background: #f5f5f5;
    padding: 5px 12px;
    border-radius: 20px;
    display: inline-block;
    margin-bottom: 10px;
}
.testimonial-text {
    color: #666;
    font-style: italic;
    line-height: 1.8;
    margin: 15px 0;
    font-size: 0.95rem;
}
.testimonial-footer {
    border-top: 1px solid #f0f0f0;
    padding-top: 15px;
    margin-top: 15px;
}
</style>

<!-- ==================== NEWSLETTER ==================== -->
<section class="newsletter-section" id="contact">
    <div class="container">
        <div class="newsletter-content">
            <h2>Stay in the Loop</h2>
            <p>Subscribe and get 15% off.</p>
            
            <form class="newsletter-form" id="newsletterForm" onsubmit="subscribeNewsletter(event)">
                <input 
                    type="email" 
                    id="newsletterEmail"
                    placeholder="Enter your email address" 
                    required
                    autocomplete="email"
                >
                <button type="submit" id="newsletterSubmitBtn">
                    <i class="bi bi-send me-2"></i>Subscribe
                </button>
            </form>
            
            <div id="newsletterMessage" class="mt-3"></div>
        </div>
    </div>
</section>

<!-- ==================== DYNAMIC INSTAGRAM FEED ==================== -->
<section class="instagram-section">
    <div class="section-header mt-5 mb-4">
        <div class="subtitle">@VIBE</div>
        <h2>Follow Us on Instagram</h2>
        <div class="section-divider"></div>
        <p class="text-muted">Stay connected with our latest styles and updates</p>
    </div>
    
    <div class="insta-grid">
        <?php
        try {
            $instaStmt = $pdo->query("SELECT * FROM instagram_posts WHERE is_active = 1 ORDER BY display_order ASC LIMIT 6");
            $instaPosts = $instaStmt->fetchAll();
            
            if(count($instaPosts) > 0):
                foreach($instaPosts as $post):
        ?>
            <div class="insta-item">
                <a href="<?= htmlspecialchars($post['post_url'] ?? '#') ?>" target="_blank">
                    <img src="<?= htmlspecialchars($post['image_url']) ?>" 
                         alt="<?= htmlspecialchars($post['caption'] ?? 'Instagram Post') ?>"
                         loading="lazy">
                    <div class="insta-overlay">
                        <i class="bi bi-instagram"></i>
                        <?php if(!empty($post['caption'])): ?>
                            <span class="insta-caption"><?= htmlspecialchars(substr($post['caption'], 0, 50)) ?>...</span>
                        <?php endif; ?>
                    </div>
                </a>
            </div>
        <?php 
                endforeach;
            else:
                $fallbackImages = [
                    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=400&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=400&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=400&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1492707892479-7bc8d5a4ee93?w=400&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=400&h=400&fit=crop'
                ];
                foreach($fallbackImages as $img):
        ?>
            <div class="insta-item">
                <img src="<?= $img ?>" alt="Instagram">
                <div class="insta-overlay">
                    <i class="bi bi-instagram"></i>
                </div>
            </div>
        <?php 
                endforeach;
            endif;
        } catch(Exception $e) {
            $fallbackImages = [
                'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&h=400&fit=crop',
                'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=400&h=400&fit=crop'
            ];
            foreach($fallbackImages as $img):
        ?>
            <div class="insta-item">
                <img src="<?= $img ?>" alt="Instagram">
                <div class="insta-overlay">
                    <i class="bi bi-instagram"></i>
                </div>
            </div>
        <?php 
            endforeach;
        }
        ?>
    </div>
    
    <div class="text-center mt-4">
        <a href="https://instagram.com" target="_blank" class="btn btn-premium">
            <i class="bi bi-instagram me-2"></i>Follow @BLUVIBE
        </a>
    </div>
</section>

<style>
.insta-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 8px;
    margin-bottom: 40px;
}

.insta-item {
    position: relative;
    aspect-ratio: 1;
    overflow: hidden;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.insta-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.insta-item:hover img {
    transform: scale(1.1);
}

.insta-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(233,30,99,0.9) 0%, rgba(255,111,0,0.8) 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
    padding: 15px;
    text-align: center;
}

.insta-item:hover .insta-overlay {
    opacity: 1;
}

.insta-overlay i {
    color: #fff;
    font-size: 2.5rem;
    margin-bottom: 10px;
    animation: bounceIn 0.6s ease;
}

.insta-caption {
    color: #fff;
    font-size: 0.9rem;
    font-weight: 500;
    line-height: 1.4;
}

@keyframes bounceIn {
    0% { transform: scale(0); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}

@media (max-width: 991px) {
    .insta-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
}

@media (max-width: 576px) {
    .insta-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<!-- ==================== JAVASCRIPT ==================== -->
<script>
window.products = <?= $products_js ?>;
let currentSlide = 0;

// ✅ COLOR IMAGE CHANGE FUNCTION - WORKING PROPERLY
function changeProductImage(productId, element) {
    // Remove active class from all dots in this product
    const container = document.getElementById(`colors-${productId}`);
    if (!container) return;
    
    container.querySelectorAll('.color-dot').forEach(dot => dot.classList.remove('active'));
    
    // Add active class to clicked dot
    element.classList.add('active');
    
    // Get new image from data attribute
    const newImage = element.getAttribute('data-image');
    const productImg = document.getElementById(`product-img-${productId}`);
    
    // Change image if valid
    if (newImage && productImg && newImage !== '') {
        // Smooth transition
        productImg.style.opacity = '0.5';
        setTimeout(() => {
            productImg.src = newImage;
            productImg.style.opacity = '1';
        }, 150);
        
        // Fallback if image fails to load
        productImg.onerror = function() {
            this.src = 'https://via.placeholder.com/400x400?text=No+Image';
        };
    }
}

// Product Filters
document.querySelectorAll('#productTabs .nav-link').forEach(tab => {
    tab.addEventListener('click', (e) => {
        e.preventDefault();
        document.querySelectorAll('#productTabs .nav-link').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const filter = tab.dataset.filter;
        document.querySelectorAll('.product-card').forEach(card => {
            if (filter === 'all' || card.dataset.category.includes(filter)) card.closest('.col-6').style.display = '';
            else card.closest('.col-6').style.display = 'none';
        });
    });
});

function filterByCategory(category) {
    document.querySelectorAll('.product-card').forEach(card => {
        const cat = card.closest('.col-6').dataset.category;
        if (cat.toLowerCase().includes(category.toLowerCase())) card.closest('.col-6').style.display = '';
        else card.closest('.col-6').style.display = 'none';
    });
    document.getElementById('shop').scrollIntoView({ behavior: 'smooth' });
}

// Color Dots - Updated to use changeProductImage
document.addEventListener('click', function(e){
    if(e.target.classList.contains('color-dot')){
        const dot = e.target;
        const card = dot.closest('.product-card');
        const productId = card?.dataset.id;
        if (productId) {
            changeProductImage(productId, dot); // ✅ Now changes image
        }
    }
});

// Simple Functions
function scrollToShop() { document.getElementById('shop').scrollIntoView({ behavior: 'smooth' }); }
function shareProduct(name) { showPremiumToast('Link Copied!', 'Product link copied to clipboard'); }

// ✅ COUNTDOWN TIMER
function updateCountdown() {
    const countdownEl = document.getElementById('dealCountdown');
    if (!countdownEl) return;
    const endDate = new Date(countdownEl.dataset.end).getTime();
    const now = new Date().getTime();
    const distance = endDate - now;
    if (distance > 0) {
        document.getElementById('days').textContent = String(Math.floor(distance / (1000 * 60 * 60 * 24))).padStart(2, '0');
        document.getElementById('hours').textContent = String(Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
        document.getElementById('minutes').textContent = String(Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
        document.getElementById('seconds').textContent = String(Math.floor((distance % (1000 * 60)) / 1000)).padStart(2, '0');
    }
}
setInterval(updateCountdown, 1000);
updateCountdown();

// Hero Slider
const slides = [
    { bg: 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1600&h=900&fit=crop', title: 'Discover Your Perfect Style' },
    { bg: 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1600&h=900&fit=crop', title: 'Up to 70% Off Everything' },
    { bg: 'https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=1600&h=900&fit=crop', title: 'Elevate Your Lifestyle' }
];
function updateSlide() { 
    const slide = document.getElementById('heroSlide');
    slide.style.backgroundImage = `url('${slides[currentSlide].bg}')`;
    slide.querySelector('h1').textContent = slides[currentSlide].title;
    document.querySelectorAll('.slider-dot').forEach((dot, i) => { dot.classList.toggle('active', i === currentSlide); });
}
function nextSlide() { currentSlide = (currentSlide + 1) % slides.length; updateSlide(); }
function prevSlide() { currentSlide = (currentSlide - 1 + slides.length) % slides.length; updateSlide(); }
function goToSlide(index) { currentSlide = index; updateSlide(); }
setInterval(nextSlide, 5000);

// Scroll Effects
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar-main');
    if (window.scrollY > 100) navbar?.classList.add('scrolled'); else navbar?.classList.remove('scrolled');
});
</script>

<?php include '../includes/footer.php'; ?>