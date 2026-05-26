<?php
session_start();
require_once '../config/db.php';

// Handle Remove Item
if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];
    if (isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($remove_id) {
            return $item['id'] != $remove_id;
        });
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        header("Location: cart.php");
        exit();
    }
}

// Handle Update Quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $key => $quantity) {
            if (isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['qty'] = max(1, (int)$quantity);
            }
        }
        header("Location: cart.php");
        exit();
    }
}

// Fetch cart items
$cart_items = [];
$total_price = 0;
$total_items = 0;

if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['id'] ?? null;
        
        if ($product_id) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            if ($product) {
                $quantity = $item['qty'] ?? 1;
                $subtotal = $product['price'] * $quantity;
                $total_price += $subtotal;
                $total_items += $quantity;
                
                $cart_items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'image' => $item['image'] ?? $product['image']
                ];
            }
        }
    }
}

include '../includes/header.php';
?>

<style>
/* Premium Cart Styles */
.cart-premium-section {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 80px 0 50px;
}

.cart-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ✅ Back Navigation Styles */
.back-nav {
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 28px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.back-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    color: white;
}

.back-btn.secondary {
    background: white;
    color: #667eea;
    border: 2px solid #667eea;
    box-shadow: none;
}

.back-btn.secondary:hover {
    background: #667eea;
    color: white;
}

.cart-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 20px;
    margin-bottom: 30px;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
}

.cart-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 15px;
}

.cart-header .cart-count-badge {
    background: rgba(255,255,255,0.2);
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 1rem;
    font-weight: 600;
}

.cart-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 30px;
    margin-bottom: 30px;
}

/* Cart Items */
.cart-items-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.08);
}

.cart-item-row {
    display: flex;
    gap: 20px;
    padding: 25px;
    border: 2px solid #f0f0f0;
    border-radius: 15px;
    margin-bottom: 20px;
    transition: all 0.3s ease;
    background: white;
}

.cart-item-row:hover {
    border-color: #667eea;
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.15);
    transform: translateY(-2px);
}

.cart-item-image {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.cart-item-details {
    flex: 1;
}

.cart-item-brand {
    color: #667eea;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.cart-item-name {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 10px;
}

.cart-item-price {
    font-size: 1.3rem;
    color: #e91e63;
    font-weight: 700;
    margin-bottom: 15px;
}

.cart-item-old-price {
    text-decoration: line-through;
    color: #999;
    margin-left: 10px;
    font-size: 1rem;
}

.quantity-control {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}

.qty-btn {
    width: 35px;
    height: 35px;
    border: 2px solid #e0e0e0;
    background: white;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.2rem;
    font-weight: 600;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.qty-btn:hover {
    border-color: #667eea;
    background: #667eea;
    color: white;
}

.qty-input {
    width: 60px;
    text-align: center;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 5px;
    font-weight: 600;
    font-size: 1rem;
}

.remove-btn {
    background: #fff5f5;
    color: #e53e3e;
    border: 2px solid #fed7d7;
    padding: 8px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s;
}

.remove-btn:hover {
    background: #e53e3e;
    color: white;
    border-color: #e53e3e;
}

/* Order Summary */
.order-summary-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.08);
    position: sticky;
    top: 100px;
}

.order-summary-header {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: white;
    padding: 20px;
    margin: -30px -30px 25px -30px;
    border-radius: 20px 20px 0 0;
    text-align: center;
}

.order-summary-header h3 {
    margin: 0;
    font-size: 1.4rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px dashed #e0e0e0;
}

.summary-row:last-of-type {
    border-bottom: none;
}

.summary-label {
    color: #666;
    font-size: 1rem;
}

.summary-value {
    font-weight: 600;
    font-size: 1rem;
    color: #1a1a2e;
}

.summary-value.free {
    color: #48bb78;
    font-weight: 700;
}

.summary-total {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 20px;
    border-radius: 12px;
    margin: 20px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.summary-total .label {
    font-size: 1.2rem;
    font-weight: 700;
}

.summary-total .amount {
    font-size: 2rem;
    font-weight: 800;
}

.checkout-btn {
    width: 100%;
    padding: 18px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    margin-bottom: 12px;
}

.checkout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
}

.continue-shopping-btn {
    width: 100%;
    padding: 15px;
    background: white;
    color: #667eea;
    border: 2px solid #667eea;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.continue-shopping-btn:hover {
    background: #667eea;
    color: white;
}

/* Empty Cart */
.empty-cart {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.08);
}

.empty-cart-icon {
    font-size: 6rem;
    margin-bottom: 20px;
}

.empty-cart h2 {
    font-size: 2rem;
    color: #1a1a2e;
    margin-bottom: 10px;
}

.empty-cart p {
    color: #666;
    font-size: 1.1rem;
    margin-bottom: 30px;
}

.back-to-shop-btn {
    display: inline-block;
    padding: 15px 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 700;
    transition: all 0.3s;
}

.back-to-shop-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
}

/* Responsive */
@media (max-width: 968px) {
    .cart-grid {
        grid-template-columns: 1fr;
    }
    
    .order-summary-card {
        position: static;
    }
    
    .cart-item-row {
        flex-direction: column;
    }
    
    .cart-item-image {
        width: 100%;
        height: 200px;
    }
    
    .back-nav {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .back-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="cart-premium-section">
    <div class="cart-container">
        
        <!-- ✅ BACK NAVIGATION BUTTONS -->
        <div class="back-nav">
            <button onclick="window.history.back()" class="back-btn">
                <i class="bi bi-arrow-left"></i> Go Back
            </button>
            <a href="index.php" class="back-btn secondary">
                <i class="bi bi-house"></i> Home
            </a>
            <a href="category.php" class="back-btn secondary">
                <i class="bi bi-grid"></i> All Products
            </a>
        </div>

        <?php if (count($cart_items) > 0): ?>
            
            <!-- Cart Header -->
            <div class="cart-header">
                <h1>
                    <i class="bi bi-cart-fill"></i>
                    Shopping Cart
                    <span class="cart-count-badge"><?= $total_items ?> Items</span>
                </h1>
            </div>

            <div class="cart-grid">
                <!-- Cart Items -->
                <div class="cart-items-card">
                    <form method="POST" action="cart.php">
                        <?php foreach ($cart_items as $key => $item): 
                            $discount = $item['product']['old_price'] ? round((1 - $item['product']['price'] / $item['product']['old_price']) * 100) : 0;
                        ?>
                        <div class="cart-item-row">
                            <img src="<?= htmlspecialchars($item['image']) ?>" 
                                 alt="<?= htmlspecialchars($item['product']['name']) ?>" 
                                 class="cart-item-image">
                            
                            <div class="cart-item-details">
                                <div class="cart-item-brand"><?= htmlspecialchars($item['product']['brand']) ?></div>
                                <h3 class="cart-item-name"><?= htmlspecialchars($item['product']['name']) ?></h3>
                                
                                <div class="cart-item-price">
                                    $<?= number_format($item['product']['price'], 2) ?>
                                    <?php if($item['product']['old_price']): ?>
                                        <span class="cart-item-old-price">$<?= number_format($item['product']['old_price'], 2) ?></span>
                                        <span class="badge bg-danger ms-2">-<?= $discount ?>% OFF</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="quantity-control">
                                    <button type="button" class="qty-btn" onclick="updateQuantity(<?= $key ?>, -1)">−</button>
                                    <input type="number" 
                                           name="qty[<?= $key ?>]" 
                                           value="<?= $item['quantity'] ?>" 
                                           min="1" 
                                           max="99"
                                           class="qty-input" 
                                           id="qty-<?= $key ?>"
                                           onchange="updateQuantity(<?= $key ?>, 0)">
                                    <button type="button" class="qty-btn" onclick="updateQuantity(<?= $key ?>, 1)">+</button>
                                </div>
                            </div>
                            
                            <div class="text-end">
                                <div style="font-size: 1.4rem; font-weight: 700; color: #e91e63; margin-bottom: 15px;">
                                    $<?= number_format($item['subtotal'], 2) ?>
                                </div>
                                <a href="cart.php?remove=<?= $item['product']['id'] ?>" 
                                   class="remove-btn"
                                   onclick="return confirm('Remove this item from cart?')">
                                    <i class="bi bi-trash me-2"></i>Remove
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <button type="submit" name="update_cart" class="btn btn-outline-primary w-100 mb-3">
                            <i class="bi bi-arrow-repeat me-2"></i>Update Cart
                        </button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="order-summary-card">
                    <div class="order-summary-header">
                        <h3><i class="bi bi-receipt"></i> Order Summary</h3>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Subtotal (<?= $total_items ?> items)</span>
                        <span class="summary-value">$<?= number_format($total_price, 2) ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Shipping</span>
                        <span class="summary-value free">FREE</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Discount</span>
                        <span class="summary-value free">-$0.00</span>
                    </div>
                    
                    <div class="summary-total">
                        <span class="label">Total Amount</span>
                        <span class="amount">$<?= number_format($total_price, 2) ?></span>
                    </div>
                    
                    <button class="checkout-btn" onclick="window.location.href='checkout.php'">
                        <i class="bi bi-lock-fill me-2"></i>Proceed to Checkout
                    </button>
                    
                    <button class="continue-shopping-btn" onclick="window.location.href='index.php'">
                        <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                    </button>
                    
                    <div class="mt-4 text-center">
                        <small class="text-muted">
                            <i class="bi bi-shield-check me-1"></i>Secure Checkout<br>
                            <i class="bi bi-truck me-1"></i>Free Shipping on orders over $50
                        </small>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Empty Cart -->
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Your Cart is Empty</h2>
                <p>Looks like you haven't added anything to your cart yet</p>
                <a href="index.php" class="back-to-shop-btn">
                    <i class="bi bi-bag me-2"></i>Start Shopping Now
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function updateQuantity(key, change) {
    const input = document.getElementById(`qty-${key}`);
    let newValue = parseInt(input.value) + change;
    if (change === 0) newValue = parseInt(input.value);
    if (newValue < 1) newValue = 1;
    if (newValue > 99) newValue = 99;
    input.value = newValue;
    
    // Auto submit form after 500ms
    setTimeout(() => {
        input.closest('form').requestSubmit();
    }, 500);
}
</script>

<?php include '../includes/footer.php'; ?>