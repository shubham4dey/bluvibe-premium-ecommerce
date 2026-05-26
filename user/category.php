<?php
session_start();
require_once '../config/db.php';

// ✅ ENHANCED SMART IMAGE MAPPING FUNCTION
function getProductImage($product, $variations = []) {
    if (!empty($variations) && !empty($variations[0]['image']) && filter_var($variations[0]['image'], FILTER_VALIDATE_URL)) {
        return $variations[0]['image'];
    }
    if (!empty($product['image']) && filter_var($product['image'], FILTER_VALIDATE_URL)) {
        return $product['image'];
    }
    
    $name = strtolower($product['name'] ?? '');
    
    // ===== FASHION - SHOES =====
    if (strpos($name, 'formal shoe') !== false) return 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400&h=400&fit=crop';
    if (strpos($name, 'classic sneaker') !== false) return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop';
    if (strpos($name, 'men sneaker') !== false) return 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=400&h=400&fit=crop';
    if (strpos($name, 'running shoe') !== false) return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop';
    if (strpos($name, 'sneaker') !== false) return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop';
    
    // ===== FASHION - WATCHES =====
    if (strpos($name, 'men watch') !== false) return 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400&h=400&fit=crop';
    if (strpos($name, 'smart watch') !== false) return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop';
    if (strpos($name, 'watch') !== false) return 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400&h=400&fit=crop';
    
    // ===== FASHION - CLOTHING =====
    if (strpos($name, 'men casual shirt') !== false) return 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop';
    if (strpos($name, 'casual shirt') !== false || strpos($name, 'shirt') !== false) return 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop';
    if (strpos($name, 't-shirt') !== false) return 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop';
    if (strpos($name, 'leather jacket') !== false) return 'https://images.unsplash.com/photo-1551028919-ac76c9028d1e?w=400&h=400&fit=crop';
    if (strpos($name, 'denim jacket') !== false) return 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=400&h=400&fit=crop';
    if (strpos($name, 'jacket') !== false) return 'https://images.unsplash.com/photo-1551028919-ac76c9028d1e?w=400&h=400&fit=crop';
    if (strpos($name, 'floral dress') !== false || strpos($name, 'summer dress') !== false) return 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&h=400&fit=crop';
    if (strpos($name, 'dress') !== false) return 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&h=400&fit=crop';
    
    // ===== HOME & LIFESTYLE =====
    if (strpos($name, 'plant pot') !== false) return 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?w=400&h=400&fit=crop';
    if (strpos($name, 'cushion set') !== false) return 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=400&h=400&fit=crop';
    if (strpos($name, 'table lamp') !== false) return 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400&h=400&fit=crop';
    
    // ===== ELECTRONICS =====
    if (strpos($name, 'bluetooth speaker') !== false) return 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400&h=400&fit=crop';
    if (strpos($name, 'laptop stand') !== false) return 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&h=400&fit=crop';
    if (strpos($name, 'wireless headphone') !== false) return 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop';
    
    // ===== ACCESSORIES =====
    if (strpos($name, 'handbag') !== false) return 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400&h=400&fit=crop';
    
    return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop';
}

if(!isset($_GET['category']) || trim($_GET['category']) === ''){
    header("Location: index.php");
    exit;
}

$categorySlug = trim($_GET['category']);
$products = [];
$displayName = $categorySlug;

// ✅ UPDATED KEYWORD MAPPING - Added Men/Women support
$keywordMap = [
    // Main categories
    'Men' => ['cat' => 'Fashion', 'keyword' => 'men'],
    'Women' => ['cat' => 'Fashion', 'keyword' => 'women'],
    'Men\'s Essentials' => ['cat' => 'Fashion', 'keyword' => 'men'],
    'Women\'s Collection' => ['cat' => 'Fashion', 'keyword' => 'women'],
    
    // Subcategories
    't-shirts' => ['cat' => 'Fashion', 'keyword' => 'shirt'],
    'shirts' => ['cat' => 'Fashion', 'keyword' => 'shirt'],
    'jeans' => ['cat' => 'Fashion', 'keyword' => 'jeans'],
    'jackets' => ['cat' => 'Fashion', 'keyword' => 'jacket'],
    'sneakers' => ['cat' => 'Fashion', 'keyword' => 'shoe'],
    'watches' => ['cat' => 'Fashion', 'keyword' => 'watch'],
    'dresses' => ['cat' => 'Fashion', 'keyword' => 'dress'],
    'tops' => ['cat' => 'Fashion', 'keyword' => 'top'],
    'skirts' => ['cat' => 'Fashion', 'keyword' => 'skirt'],
    'handbags' => ['cat' => 'Fashion', 'keyword' => 'bag'],
    'shoes' => ['cat' => 'Fashion', 'keyword' => 'shoe'],
    'jewelry' => ['cat' => 'Fashion', 'keyword' => 'jewelry'],
    'smartphones' => ['cat' => 'Electronics', 'keyword' => 'phone'],
    'laptops' => ['cat' => 'Electronics', 'keyword' => 'laptop'],
    'headphones' => ['cat' => 'Electronics', 'keyword' => 'headphone'],
    'smartwatches' => ['cat' => 'Electronics', 'keyword' => 'watch'],
    'cameras' => ['cat' => 'Electronics', 'keyword' => 'camera'],
    'gaming' => ['cat' => 'Electronics', 'keyword' => 'game'],
];

try {
    // 1. Direct category match
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY id DESC");
    $stmt->execute([$categorySlug]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. Keyword mapping for subcategories and Men/Women
    if (count($products) == 0 && isset($keywordMap[$categorySlug])) {
        $mapping = $keywordMap[$categorySlug];
        $parentCategory = $mapping['cat'];
        $keyword = $mapping['keyword'];

        $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND (name LIKE ? OR brand LIKE ?) ORDER BY id DESC");
        $stmt->execute([$parentCategory, "%{$keyword}%", "%{$keyword}%"]);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $displayName = ucwords(str_replace('-', ' ', $categorySlug));
    }

    // 3. Categories table fallback
    if (count($products) == 0) {
        $catStmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ? OR name = ?");
        $catStmt->execute([$categorySlug, $categorySlug]);
        $category = $catStmt->fetch();
        
        if ($category) {
            $displayName = $category['name'];
            $catName = $category['name'];
            
            $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY id DESC");
            $stmt->execute([$catName]);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
} catch (Exception $e) { 
    $products = []; 
}

include '../includes/header.php';
?>

<section class="products-section py-5">
    <div class="container">
        <div class="mb-4"><a href="index.php" class="btn btn-dark">← Back To Home</a></div>
        <div class="section-header text-center mb-5">
            <div class="subtitle">Category Collection</div>
            <h2><?= htmlspecialchars($displayName) ?> Products</h2>
            <p>Explore our premium <?= htmlspecialchars($displayName) ?> collection</p>
            <div class="section-divider"></div>
        </div>
        <div class="row">
            <?php if(count($products) > 0): ?>
                <?php foreach($products as $product): 
                    $variationStmt = $pdo->prepare("SELECT * FROM product_variations WHERE product_id = ?");
                    $variationStmt->execute([$product['id']]);
                    $variations = $variationStmt->fetchAll(PDO::FETCH_ASSOC);
                    $discount = $product['old_price'] ? round((1 - $product['price'] / $product['old_price']) * 100) : 0;
                    $badgeClass = $product['old_price'] > $product['price'] ? 'badge-sale' : 'badge-new';
                    $badgeText = $product['old_price'] > $product['price'] ? $discount . '% OFF' : 'NEW';
                    $productImage = getProductImage($product, $variations);
                ?>
                <div class="col-lg-3 col-md-4 col-6 mb-4">
                    <div class="product-card">
                        <a href="product.php?id=<?= $product['id'] ?>" style="text-decoration:none;color:inherit;">
                            <div class="product-image">
                                <img src="<?= $productImage ?>" 
                                     class="product-card-image main-product-image"
                                     id="product-img-<?= $product['id'] ?>"
                                     alt="<?= htmlspecialchars($product['name']) ?>" 
                                     style="height: 300px; object-fit: cover; border-radius: 12px;"
                                     onerror="this.src='https://via.placeholder.com/400x400?text=<?= urlencode($product['name']) ?>'">
                                <span class="product-badge <?= $badgeClass ?>" style="position: absolute; top: 10px; left: 10px; background: #e91e63; color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;"><?= $badgeText ?></span>
                            </div>
                        </a>
                        <div class="product-info p-3">
                            <div class="product-brand text-uppercase" style="color: #e91e63; font-size: 0.8rem; font-weight: 600; margin-bottom: 5px;"><?= htmlspecialchars($product['brand']) ?></div>
                            <h5 class="product-title" style="font-size: 1rem; margin: 5px 0; font-weight: 600;"><a href="product.php?id=<?= $product['id'] ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($product['name']) ?></a></h5>
                            <div class="product-price mb-2"><span class="current-price" style="font-size: 1.2rem; font-weight: 700; color: #333;">$<?= number_format($product['price'],2) ?></span><?php if($product['old_price']): ?><span class="old-price text-decoration-line-through text-muted ms-2 small">$<?= number_format($product['old_price'],2) ?></span><span class="discount text-success small ms-1">-<?= $discount ?>%</span><?php endif; ?></div>
                            
                            <!-- ✅ COLOR DOTS WITH IMAGE CHANGE -->
                            <?php if(count($variations) > 0): ?>
                            <div class="product-colors d-flex gap-2 mt-2 mb-3" id="colors-<?= $product['id'] ?>">
                                <?php foreach(array_slice($variations, 0, 4) as $index => $variation): 
                                    $variationImage = !empty($variation['image']) && filter_var($variation['image'], FILTER_VALIDATE_URL) ? $variation['image'] : $productImage;
                                ?>
                                    <div class="color-dot <?= $index == 0 ? 'active' : '' ?>" 
                                         style="width: 20px; height: 20px; border-radius: 50%; background: <?= $variation['color_code'] ?>; border: 2px solid <?= $variation['color_code'] === '#000000' ? '#fff' : '#ddd' ?>; cursor: pointer;"
                                         data-image="<?= $variationImage ?>"
                                         onclick="changeProductImage(<?= $product['id'] ?>, this)"
                                         title="<?= htmlspecialchars($variation['color_name'] ?? 'Color') ?>"></div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            
                            <button type="button" onclick="addToCart(<?= $product['id'] ?>)" class="quick-add w-100" style="background: linear-gradient(135deg, #e91e63 0%, #ff6f00 100%); color: white; border: none; padding: 12px; font-weight: 600; cursor: pointer; border-radius: 8px;"><i class="bi bi-cart-plus me-2"></i>Add to Cart</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5"><i class="bi bi-box-seam fs-1 text-muted"></i><p class="mt-3 text-muted">No products found in this category.</p><a href="index.php" class="btn btn-premium mt-3">Browse All Products</a></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.product-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; }
.product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
.color-dot { transition: transform 0.2s; }
.color-dot:hover { transform: scale(1.2); }
</style>

<script>
// ✅ COLOR IMAGE CHANGE FUNCTION FOR CATEGORY PAGE
function changeProductImage(productId, element) {
    const container = document.getElementById(`colors-${productId}`);
    if (!container) return;
    
    container.querySelectorAll('.color-dot').forEach(dot => dot.classList.remove('active'));
    element.classList.add('active');
    
    const newImage = element.getAttribute('data-image');
    const productImg = document.getElementById(`product-img-${productId}`);
    
    if (newImage && productImg && newImage !== '') {
        productImg.style.opacity = '0.5';
        setTimeout(() => {
            productImg.src = newImage;
            productImg.style.opacity = '1';
        }, 150);
        
        productImg.onerror = function() {
            this.src = 'https://via.placeholder.com/400x400?text=No+Image';
        };
    }
}

// Add to Cart
function addToCart(productId) {
    const formData = new FormData();
    formData.append('add_to_cart', '1');
    formData.append('product_id', productId);
    formData.append('qty', 1);
    fetch('cart_action.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showPremiumToast('✅ Added!', 'Product added to cart!');
            const cartCount = document.getElementById('cartCount');
            if (cartCount) cartCount.textContent = data.cart_count;
        } else { showPremiumToast('❌ Error', data.message, 'error'); }
    })
    .catch(error => { console.error('Error:', error); showPremiumToast('❌ Error', 'Network error. Please try again.', 'error'); });
}

// Premium Toast
function showPremiumToast(title, message, type = 'success') {
    const toast = document.createElement('div');
    toast.style.cssText = `position: fixed; top: 20px; right: 20px; background: white; padding: 15px 25px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.2); z-index: 10000; animation: slideIn 0.3s ease; border-left: 4px solid ${type === 'success' ? '#28a745' : '#dc3545'};`;
    toast.innerHTML = `<div style="display: flex; align-items: center; gap: 12px;"><div style="width: 30px; height: 30px; border-radius: 50%; background: ${type === 'success' ? '#28a745' : '#dc3545'}; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;">${type === 'success' ? '✓' : '✕'}</div><div><strong style="display: block; font-size: 0.95rem;">${title}</strong><span style="font-size: 0.85rem; color: #666;">${message}</span></div></div>`;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.animation = 'slideOut 0.3s ease'; setTimeout(() => toast.remove(), 300); }, 3000);
}
</script>

<?php include '../includes/footer.php'; ?>