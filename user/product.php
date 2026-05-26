<?php
session_start();
require_once '../config/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$product_id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: index.php");
    exit();
}

$variationStmt = $pdo->prepare("SELECT * FROM product_variations WHERE product_id = ?");
$variationStmt->execute([$product_id]);
$variations = $variationStmt->fetchAll(PDO::FETCH_ASSOC);

$discount = $product['old_price'] ? round((1 - $product['price'] / $product['old_price']) * 100) : 0;

include '../includes/header.php';
?>

<section class="py-5" style="margin-top: 50px;">
    <div class="container">
        <div class="mb-4">
            <a href="category.php?category=<?= urlencode($product['category']) ?>" class="btn btn-outline-dark">
                ← Back to <?= htmlspecialchars($product['category']) ?>
            </a>
        </div>

        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-6 mb-4">
                <div class="p-4 rounded shadow-sm bg-light text-center">
                    <img src="<?= !empty($variations) ? $variations[0]['image'] : $product['image'] ?>" 
                         id="mainProductImage"
                         class="img-fluid" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         style="max-height: 400px; object-fit: contain;">
                </div>
                <?php if(!empty($variations)): ?>
                <div class="d-flex gap-2 mt-3 justify-content-center">
                    <?php foreach($variations as $var): ?>
                        <img src="<?= $var['image'] ?>" 
                             class="rounded border" 
                             style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;"
                             onclick="document.getElementById('mainProductImage').src='<?= $var['image'] ?>'">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6">
                <div class="text-muted text-uppercase fw-bold small"><?= htmlspecialchars($product['brand']) ?></div>
                <h1 class="fw-bold mb-3"><?= htmlspecialchars($product['name']) ?></h1>
                
                <div class="mb-3">
                    <span class="h3 text-danger">$<?= number_format($product['price'], 2) ?></span>
                    <?php if($product['old_price']): ?>
                        <span class="text-muted text-decoration-line-through h5 ms-2">$<?= number_format($product['old_price'], 2) ?></span>
                        <span class="badge bg-danger ms-2">-<?= $discount ?>% OFF</span>
                    <?php endif; ?>
                </div>

                <p class="text-muted mb-4"><?= htmlspecialchars($product['description']) ?></p>

                <!-- Quantity -->
                <div class="mb-4">
                    <label class="fw-bold mb-2">Quantity:</label>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-secondary" onclick="updateQty(-1)" style="width:40px;height:40px;padding:0;">−</button>
                        <input type="number" id="productQty" class="form-control" value="1" min="1" max="99" style="width: 80px; text-align: center;">
                        <button type="button" class="btn btn-outline-secondary" onclick="updateQty(1)" style="width:40px;height:40px;padding:0;">+</button>
                    </div>
                </div>

                <!-- Flipkart Style Buttons -->
                <div class="d-flex gap-3 mb-3">
                    <button type="button" 
                            id="addToCartBtn"
                            onclick="addToCartFlipkartStyle()" 
                            class="btn btn-outline-dark btn-lg flex-fill">
                        <i class="bi bi-cart-plus me-2"></i> Add to Cart
                    </button>
                    <button type="button" 
                            onclick="buyNow()" 
                            class="btn btn-premium btn-lg flex-fill">
                        <i class="bi bi-bag-check me-2"></i> Buy Now
                    </button>
                </div>

                <div class="mt-3 text-muted small">
                    <i class="bi bi-truck me-1"></i> Free shipping on orders over $50
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Update Quantity
function updateQty(change) {
    const qtyInput = document.getElementById('productQty');
    let newValue = parseInt(qtyInput.value) + change;
    if (newValue < 1) newValue = 1;
    if (newValue > 99) newValue = 99;
    qtyInput.value = newValue;
}

// ✅ Flipkart Style: Add to Cart and Open Cart Sidebar
function addToCartFlipkartStyle() {
    const productId = <?= $product['id'] ?>;
    const qty = document.getElementById('productQty').value;
    const btn = document.getElementById('addToCartBtn');
    
    // Show loading state
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Adding...';
    
    const formData = new FormData();
    formData.append('add_to_cart', '1');
    formData.append('product_id', productId);
    formData.append('qty', qty);
    
    fetch('cart_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Re-enable button
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-cart-plus me-2"></i> Add to Cart';
        
        if (data.success) {
            // 1. Update Header Cart Count
            const headerCount = document.getElementById('cartCount');
            const headerCountSidebar = document.getElementById('cartCountHeader');
            if (headerCount) headerCount.textContent = data.cart_count;
            if (headerCountSidebar) headerCountSidebar.textContent = data.cart_count;
            
            // 2. Update Cart Items in Sidebar
            const cartItemsContainer = document.getElementById('cartItems');
            if (cartItemsContainer && data.cart_items_html) {
                cartItemsContainer.innerHTML = data.cart_items_html;
                
                // Update/Add Cart Footer with Total
                const sidebar = document.getElementById('cartSidebar');
                if (sidebar) {
                    // Remove old footer if exists
                    const oldFooter = sidebar.querySelector('.cart-footer');
                    if (oldFooter) oldFooter.remove();
                    
                    // Add new footer
                    const footerDiv = document.createElement('div');
                    footerDiv.className = 'cart-footer p-3 border-top bg-light mt-3';
                    footerDiv.innerHTML = `
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Subtotal:</strong>
                            <strong class="text-danger fs-5">$${data.cart_total}</strong>
                        </div>
                        <a href="cart.php" class="btn btn-dark w-100 mb-2">
                            <i class="bi bi-lock-fill me-2"></i>Proceed to Checkout
                        </a>
                        <a href="cart.php" class="btn btn-outline-secondary w-100">
                            View Full Cart
                        </a>
                    `;
                    sidebar.appendChild(footerDiv);
                }
            }

            // 3. Open Cart Sidebar (Flipkart Style)
            const sidebar = document.getElementById('cartSidebar');
            const overlay = document.getElementById('cartOverlay');
            if (sidebar && overlay) {
                sidebar.classList.add('active');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        } else {
            alert('Error: ' + data.message);
            if (data.message && data.message.includes('login')) {
                window.location.href = 'login.php';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-cart-plus me-2"></i> Add to Cart';
        alert('Network error. Please try again.');
    });
}

// ✅ Buy Now - Add to Cart and Go to Checkout
function buyNow() {
    const productId = <?= $product['id'] ?>;
    const qty = document.getElementById('productQty').value;
    const btn = document.querySelector('.btn-premium');
    
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Processing...';
    
    const formData = new FormData();
    formData.append('add_to_cart', '1');
    formData.append('product_id', productId);
    formData.append('qty', qty);
    
    fetch('cart_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-bag-check me-2"></i> Buy Now';
        
        if (data.success) {
            // Direct redirect to cart page
            window.location.href = 'cart.php';
        } else {
            alert('Error: ' + data.message);
            if (data.message && data.message.includes('login')) {
                window.location.href = 'login.php';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-bag-check me-2"></i> Buy Now';
        alert('Network error. Please try again.');
    });
}
</script>

<?php include '../includes/footer.php'; ?>