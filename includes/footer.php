<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fetch wishlist count
$wishlistCount = 0;
if (isset($_SESSION['user_id']) || isset($_SESSION['user'])) {
    $user_id = $_SESSION['user_id'] ?? $_SESSION['user']['id'];
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $wishlistCount = $stmt->fetch()['count'];
    } catch (Exception $e) {
        $wishlistCount = 0;
    }
}
?>

<!-- ==================== FOOTER ==================== -->
<footer class="footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <h3 style="color:#fff;font-family:'Playfair Display',serif;font-weight:700;margin-bottom:20px">
                    BLU<span style="background:var(--gradient-1);-webkit-background-clip:text;-webkit-text-fill-color:transparent">VIBE</span>
                </h3>
                <p>Your premium destination for fashion, electronics, and lifestyle products.</p>
                <div class="social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Customer Service</h5>
                <ul class="footer-links">
                    <li><a href="#">My Account</a></li>
                    <li><a href="#">Order Tracking</a></li>
                    <li><a href="#">Returns</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5>Contact Info</h5>
                <ul class="footer-contact list-unstyled">
                    <li><i class="bi bi-geo-alt-fill"></i><span>123 Fashion Street, New York</span></li>
                    <li><i class="bi bi-telephone-fill"></i><span>+1 (555) 123-4567</span></li>
                    <li><i class="bi bi-envelope-fill"></i><span>support@bluvibe.com</span></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom mt-5">
            <p class="text-center text-muted">© <?= date('Y') ?> BLUVIBE. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- ==================== PREMIUM TOAST CONTAINER ==================== -->
<div id="premiumToastContainer" style="position:fixed;top:20px;right:20px;z-index:10000;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>

<!-- ==================== CART & WISHLIST SIDEBARS ==================== -->
<style>
.cart-overlay, .wishlist-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    z-index: 9997;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    pointer-events: none;
}
.cart-overlay.active, .wishlist-overlay.active {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}
.cart-sidebar, .wishlist-sidebar {
    position: fixed;
    top: 0;
    right: -450px;
    width: 450px;
    max-width: 100%;
    height: 100vh;
    background: #fff;
    z-index: 9998;
    transition: right 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    box-shadow: -5px 0 30px rgba(0,0,0,0.15);
}
.cart-sidebar.active, .wishlist-sidebar.active {
    right: 0;
}
.cart-header, .wishlist-header {
    padding: 20px;
    border-bottom: 1px solid #eee;
    flex-shrink: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.cart-items, .wishlist-items {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}
.cart-item, .wishlist-item {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
    animation: slideIn 0.3s ease;
}
@keyframes slideIn {
    from { opacity: 0; transform: translateX(20px); }
    to { opacity: 1; transform: translateX(0); }
}
.cart-item img, .wishlist-item img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 10px;
}
.cart-footer, .wishlist-footer {
    padding: 20px;
    border-top: 1px solid #eee;
    background: #f8f9fa;
    flex-shrink: 0;
}
.cart-items::-webkit-scrollbar, .wishlist-items::-webkit-scrollbar {
    width: 5px;
}
.cart-items::-webkit-scrollbar-thumb, .wishlist-items::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 10px;
}
.size-btn{width:40px;height:40px;border:2px solid #e0e0e0;border-radius:8px;background:#fff;font-weight:600;cursor:pointer;transition:all 0.2s}
.size-btn:hover,.size-btn.active{border-color:#e91e63;background:#e91e63;color:#fff}
.color-dot{width:28px;height:28px;border-radius:50%;border:3px solid transparent;cursor:pointer;transition:all 0.2s}
.color-dot:hover,.color-dot.active{border-color:#e91e63;transform:scale(1.15)}
.premium-toast {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    padding: 15px 20px;
    min-width: 280px;
    border-left: 4px solid #28a745;
    animation: toastIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    pointer-events: auto;
}
.premium-toast.error {
    border-left-color: #dc3545;
}
.premium-toast.fade-out {
    opacity: 0;
    transform: translateX(100%);
    transition: all 0.3s;
}
@keyframes toastIn {
    from { opacity: 0; transform: translateX(100%); }
    to { opacity: 1; transform: translateX(0); }
}
.toast-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #28a745;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    font-weight: bold;
    flex-shrink: 0;
}
.premium-toast.error .toast-icon {
    background: #dc3545;
}
.toast-content {
    flex: 1;
}
.toast-content strong {
    display: block;
    font-size: 0.95rem;
    margin-bottom: 2px;
}
.toast-content p {
    margin: 0;
    font-size: 0.85rem;
    color: #666;
}
.toast-close {
    background: none;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
    color: #999;
    padding: 0 5px;
    line-height: 1;
}
</style>

<!-- Cart Sidebar -->
<div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
        <h5 class="mb-0">
            <i class="bi bi-bag me-2"></i>Shopping Cart 
            (<span id="cartCountHeader"><?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0 ?></span>)
        </h5>
        <button type="button" class="btn-close" onclick="toggleCart()"></button>
    </div>
    <div class="cart-items" id="cartItems">
        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): 
            $total = 0;
        ?>
            <?php foreach($_SESSION['cart'] as $key => $item): 
                $itemTotal = ($item['price'] ?? 0) * ($item['qty'] ?? 1);
                $total += $itemTotal;
            ?>
                <div class="cart-item">
                    <img src="<?= htmlspecialchars($item['image'] ?? '') ?>" 
                         alt="<?= htmlspecialchars($item['name'] ?? 'Product') ?>" 
                         class="rounded">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><?= htmlspecialchars($item['name'] ?? 'Unknown') ?></h6>
                        <div class="text-muted small mb-1">
                            $<?= number_format($item['price'] ?? 0, 2) ?> × <?= $item['qty'] ?? 1 ?>
                        </div>
                        <div class="text-danger fw-bold">$<?= number_format($itemTotal, 2) ?></div>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex gap-2 align-items-center">
                            <a href="cart_action.php?update=<?= $key ?>&action=minus" class="btn btn-sm btn-outline-secondary" style="width:24px;height:24px;padding:0;line-height:1;">−</a>
                            <span class="small"><?= $item['qty'] ?? 1 ?></span>
                            <a href="cart_action.php?update=<?= $key ?>&action=plus" class="btn btn-sm btn-outline-secondary" style="width:24px;height:24px;padding:0;line-height:1;">+</a>
                        </div>
                        <a href="cart_action.php?remove=<?= $item['id'] ?>" 
                           class="btn btn-sm text-danger mt-auto"
                           onclick="return confirm('Remove this item?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="cart-footer">
                <div class="d-flex justify-content-between mb-3">
                    <strong>Subtotal:</strong>
                    <strong class="text-danger fs-5">$<?= number_format($total, 2) ?></strong>
                </div>
                <a href="cart.php" class="btn btn-dark w-100 mb-2">
                    <i class="bi bi-lock-fill me-2"></i>Proceed to Checkout
                </a>
                <a href="cart.php" class="btn btn-outline-secondary w-100">
                    View Full Cart
                </a>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-bag-x display-4 text-muted"></i>
                <p class="mt-3 text-muted">Your cart is empty</p>
                <p class="small text-muted">Looks like you haven't added anything yet.</p>
                <button class="btn btn-premium mt-3" onclick="toggleCart(); window.location.href='index.php'">
                    Start Shopping
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Wishlist Sidebar -->
<div class="wishlist-overlay" id="wishlistOverlay" onclick="toggleWishlist()"></div>
<div class="wishlist-sidebar" id="wishlistSidebar">
    <div class="wishlist-header">
        <h5 class="mb-0">
            <i class="bi bi-heart me-2"></i>My Wishlist 
            (<span id="wishlistCountSidebar"><?= $wishlistCount ?></span>)
        </h5>
        <button type="button" class="btn-close" onclick="toggleWishlist()"></button>
    </div>
    <div class="wishlist-items" id="wishlistItems">
        <?php
        if (isset($_SESSION['user_id']) || isset($_SESSION['user'])) {
            $user_id = $_SESSION['user_id'] ?? $_SESSION['user']['id'];
            try {
                $stmt = $pdo->prepare("
                    SELECT w.*, p.name, p.price, p.image, p.old_price, p.brand
                    FROM wishlist w 
                    JOIN products p ON w.product_id = p.id 
                    WHERE w.user_id = ? 
                    ORDER BY w.added_at DESC
                ");
                $stmt->execute([$user_id]);
                $wishlistItems = $stmt->fetchAll();
                
                if (count($wishlistItems) > 0):
                    foreach ($wishlistItems as $item):
                        $discount = $item['old_price'] ? round((1 - $item['price'] / $item['old_price']) * 100) : 0;
                    ?>
                        <div class="wishlist-item">
                            <img src="<?= htmlspecialchars($item['image']) ?>" 
                                 alt="<?= htmlspecialchars($item['name']) ?>" 
                                 class="rounded">
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                <small class="text-muted"><?= htmlspecialchars($item['brand'] ?? '') ?></small>
                                <div class="text-danger fw-bold mb-2">
                                    $<?= number_format($item['price'], 2) ?>
                                    <?php if($item['old_price']): ?>
                                        <small class="text-muted text-decoration-line-through ms-1">
                                            $<?= number_format($item['old_price'], 2) ?>
                                        </small>
                                        <span class="badge bg-success ms-1">-<?= $discount ?>%</span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="product.php?id=<?= $item['product_id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromWishlist(<?= $item['product_id'] ?>)">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php 
                    endforeach;
                else:
                ?>
                    <div class="text-center py-5">
                        <i class="bi bi-heart display-4 text-muted"></i>
                        <p class="mt-3 text-muted">Your wishlist is empty</p>
                        <p class="small text-muted">Add items you love!</p>
                    </div>
                <?php 
                endif;
            } catch (Exception $e) {
                echo '<div class="text-center py-5 text-muted">Error loading wishlist</div>';
            }
        } else {
            echo '<div class="text-center py-5">
                <i class="bi bi-heart display-4 text-muted"></i>
                <p class="mt-3 text-muted">Please login to view wishlist</p>
                <a href="login.php" class="btn btn-premium mt-3">Login Now</a>
            </div>';
        }
        ?>
    </div>
    <?php if (isset($wishlistItems) && count($wishlistItems) > 0): ?>
    <div class="wishlist-footer">
        <button class="btn btn-dark w-100" onclick="moveAllToCart()">
            <i class="bi bi-bag me-2"></i>Move All to Cart
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- ==================== QUICK VIEW MODAL ==================== -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border:none;border-radius:20px">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Quick View</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <img id="qvImage" src="" alt="" class="img-fluid rounded" style="width:100%;height:400px;object-fit:cover">
                    </div>
                    <div class="col-md-6">
                        <span id="qvBrand" class="text-uppercase text-muted small fw-bold" style="color:#e91e63"></span>
                        <h3 id="qvName" class="mb-3 fw-bold"></h3>
                        <div id="qvRating" class="mb-3"></div>
                        <div class="mb-3">
                            <span id="qvPrice" class="fw-bold" style="font-size:1.8rem;color:#e91e63"></span>
                            <span id="qvOldPrice" class="text-decoration-line-through text-muted ms-2" style="display:none"></span>
                            <span id="qvDiscount" class="badge bg-success ms-2" style="display:none"></span>
                        </div>
                        <p id="qvDescription" class="text-muted mb-4"></p>
                        <div class="mb-3"><strong>Color:</strong><div id="qvColors" class="d-flex gap-2 mt-2"></div></div>
                        <div class="mb-3"><strong>Size:</strong>
                            <div class="d-flex gap-2 mt-2">
                                <button class="size-btn active" onclick="selectSize(this)">S</button>
                                <button class="size-btn" onclick="selectSize(this)">M</button>
                                <button class="size-btn" onclick="selectSize(this)">L</button>
                                <button class="size-btn" onclick="selectSize(this)">XL</button>
                            </div>
                        </div>
                        <div class="mb-4"><strong>Quantity:</strong>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <button class="btn btn-outline-secondary btn-sm" onclick="decreaseQty()">-</button>
                                <input type="number" id="qvQty" value="1" class="form-control form-control-sm" style="width:60px;text-align:center">
                                <button class="btn btn-outline-secondary btn-sm" onclick="increaseQty()">+</button>
                            </div>
                        </div>
                        <button id="qvAddToCart" class="btn btn-premium w-100 py-3" data-pid="">
                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Quick View helpers
window.selectSize = function(btn) {
    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
};
window.increaseQty = function() {
    const i = document.getElementById('qvQty');
    if (i) i.value = parseInt(i.value) + 1;
};
window.decreaseQty = function() {
    const i = document.getElementById('qvQty');
    if (i && parseInt(i.value) > 1) i.value = parseInt(i.value) - 1;
};

// Toggle Cart
function toggleCart() {
    const sidebar = document.getElementById('cartSidebar');
    const overlay = document.getElementById('cartOverlay');
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
    document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
}

// Toggle Wishlist
function toggleWishlist() {
    const sidebar = document.getElementById('wishlistSidebar');
    const overlay = document.getElementById('wishlistOverlay');
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
    document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
}

// ✅ PREMIUM TOAST SYSTEM
function showPremiumToast(title, message, type = 'success') {
    const container = document.getElementById('premiumToastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = `premium-toast ${type === 'error' ? 'error' : ''}`;
    toast.innerHTML = `
        <div class="toast-icon">${type === 'success' ? '✓' : '✕'}</div>
        <div class="toast-content">
            <strong>${title}</strong>
            <p>${message}</p>
        </div>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
    `;
    container.appendChild(toast);
    setTimeout(() => {
        toast.classList.add('fade-out');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ✅ AJAX ADD TO CART
function addToCart(productId, qty = 1) {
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
        if (data.success) {
            const cartCount = document.getElementById('cartCount');
            const cartCountSidebar = document.getElementById('cartCountHeader');
            if (cartCount) cartCount.textContent = data.cart_count;
            if (cartCountSidebar) cartCountSidebar.textContent = data.cart_count;
            
            const cartItemsContainer = document.getElementById('cartItems');
            if (cartItemsContainer && data.cart_items_html) {
                cartItemsContainer.innerHTML = data.cart_items_html;
                const sidebar = document.getElementById('cartSidebar');
                if (sidebar) {
                    let footerDiv = sidebar.querySelector('.cart-footer');
                    if (!footerDiv) {
                        footerDiv = document.createElement('div');
                        footerDiv.className = 'cart-footer p-3 border-top bg-light mt-3';
                        sidebar.appendChild(footerDiv);
                    }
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
                }
            }
            showPremiumToast('✅ Added!', data.message);
            openCartSidebar();
        } else {
            showPremiumToast('❌ Error', data.message, 'error');
            if (data.message && data.message.includes('login')) {
                setTimeout(() => window.location.href = 'login.php', 1500);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showPremiumToast('❌ Error', 'Network error. Please try again.', 'error');
    });
}

function openCartSidebar() {
    const sidebar = document.getElementById('cartSidebar');
    const overlay = document.getElementById('cartOverlay');
    if (sidebar && overlay) {
        sidebar.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Remove from Wishlist
function removeFromWishlist(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);
    fetch('wishlist_action.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'removed' || data.status === 'added') {
            const wishlistCount = document.getElementById('wishlistCount');
            const wishlistCountSidebar = document.getElementById('wishlistCountSidebar');
            if (wishlistCount) wishlistCount.textContent = Math.max(0, parseInt(wishlistCount.textContent) - 1);
            if (wishlistCountSidebar) wishlistCountSidebar.textContent = Math.max(0, parseInt(wishlistCountSidebar.textContent) - 1);
            const item = event.target.closest('.wishlist-item');
            if (item) { item.style.opacity = '0'; item.style.transform = 'translateX(20px)'; setTimeout(() => item.remove(), 300); }
            showPremiumToast('Removed', 'Removed from wishlist');
        }
    })
    .catch(error => { console.error('Error:', error); showPremiumToast('Error', 'Could not remove from wishlist', 'error'); });
}

function moveAllToCart() { showPremiumToast('Coming Soon', 'Move all to cart feature coming soon!'); }

// Add to Wishlist
function toggleWishlistItem(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);
    fetch('wishlist_action.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'added') {
            const wishlistCount = document.getElementById('wishlistCount');
            const wishlistCountSidebar = document.getElementById('wishlistCountSidebar');
            if (wishlistCount) wishlistCount.textContent = parseInt(wishlistCount.textContent) + 1;
            if (wishlistCountSidebar) wishlistCountSidebar.textContent = parseInt(wishlistCountSidebar.textContent) + 1;
            showPremiumToast('Success', 'Added to wishlist! ❤️');
        } else if (data.status === 'removed') {
            const wishlistCount = document.getElementById('wishlistCount');
            const wishlistCountSidebar = document.getElementById('wishlistCountSidebar');
            if (wishlistCount) wishlistCount.textContent = Math.max(0, parseInt(wishlistCount.textContent) - 1);
            if (wishlistCountSidebar) wishlistCountSidebar.textContent = Math.max(0, parseInt(wishlistCountSidebar.textContent) - 1);
            showPremiumToast('Removed', 'Removed from wishlist');
        } else if (data.status === 'error') {
            showPremiumToast('Error', data.message, 'error');
            if (data.message && data.message.includes('login')) setTimeout(() => window.location.href = 'login.php', 1500);
        }
    })
    .catch(error => { console.error('Error:', error); showPremiumToast('Error', 'Could not update wishlist', 'error'); });
}

// Quick View
function quickView(productId) {
    console.log('Quick View Product ID:', productId);
    const product = window.products?.find(p => p.id == productId);
    if (!product) { console.error('Product not found:', productId); showPremiumToast('Error', 'Product not found!', 'error'); return; }
    document.getElementById('qvImage').src = product.image;
    document.getElementById('qvBrand').textContent = product.brand || 'BRAND';
    document.getElementById('qvName').textContent = product.name;
    document.getElementById('qvPrice').textContent = '$' + parseFloat(product.price).toFixed(2);
    if (product.old_price && product.old_price > product.price) {
        document.getElementById('qvOldPrice').textContent = '$' + parseFloat(product.old_price).toFixed(2);
        document.getElementById('qvOldPrice').style.display = 'inline';
        const discount = Math.round((1 - product.price / product.old_price) * 100);
        document.getElementById('qvDiscount').textContent = '-' + discount + '%';
        document.getElementById('qvDiscount').style.display = 'inline-block';
    } else {
        document.getElementById('qvOldPrice').style.display = 'none';
        document.getElementById('qvDiscount').style.display = 'none';
    }
    document.getElementById('qvDescription').textContent = product.description || 'Premium quality product with excellent features.';
    const rating = product.rating || 4.5, reviews = product.reviews || 0;
    let starsHTML = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= Math.floor(rating)) starsHTML += '<i class="bi bi-star-fill" style="color: #ffc107;"></i>';
        else if (i - rating < 1) starsHTML += '<i class="bi bi-star-half" style="color: #ffc107;"></i>';
        else starsHTML += '<i class="bi bi-star" style="color: #ffc107;"></i>';
    }
    document.getElementById('qvRating').innerHTML = starsHTML + ` <span class="text-muted">(${reviews} reviews)</span>`;
    const colorsContainer = document.getElementById('qvColors');
    colorsContainer.innerHTML = '';
    if (product.colors && product.colors.length > 0) {
        product.colors.forEach((color, index) => {
            const dot = document.createElement('div');
            dot.className = 'color-dot' + (index === 0 ? ' active' : '');
            dot.style.backgroundColor = color.trim();
            dot.onclick = function() { document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('active')); this.classList.add('active'); };
            colorsContainer.appendChild(dot);
        });
    } else { colorsContainer.innerHTML = '<span class="text-muted">No color options</span>'; }
    document.getElementById('qvAddToCart').onclick = function() {
        const qty = parseInt(document.getElementById('qvQty').value) || 1;
        addToCart(product.id, qty);
        bootstrap.Modal.getInstance(document.getElementById('quickViewModal')).hide();
    };
    const modal = new bootstrap.Modal(document.getElementById('quickViewModal'));
    modal.show();
}

function proceedToCheckout() { window.location.href = 'cart.php'; }

// ✅ NEWSLETTER SUBSCRIPTION (Working AJAX)
function subscribeNewsletter(event) {
    event.preventDefault();
    const emailInput = document.getElementById('newsletterEmail');
    const submitBtn = document.getElementById('newsletterSubmitBtn');
    const messageDiv = document.getElementById('newsletterMessage');
    const email = emailInput.value.trim();
    
    if (!email || !isValidEmail(email)) {
        showMessage('Please enter a valid email address', 'error');
        return;
    }
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Subscribing...';
    messageDiv.innerHTML = '';
    
    const formData = new FormData();
    formData.append('email', email);
    
    fetch('newsletter_subscribe.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message + (data.discount_code ? ' Code: ' + data.discount_code : ''), 'success');
            emailInput.value = '';
            if (data.discount_code) setTimeout(() => alert('🎉 Your discount code: ' + data.discount_code), 500);
        } else {
            showMessage(data.message || 'Something went wrong', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Network error. Please try again.', 'error');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-send me-2"></i>Subscribe';
        setTimeout(() => messageDiv.innerHTML = '', 5000);
    });
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function showMessage(text, type) {
    const div = document.getElementById('newsletterMessage');
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
    div.innerHTML = `<div class="alert ${alertClass} alert-dismissible fade show" role="alert"><i class="bi bi-${icon}-fill me-2"></i>${text}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>