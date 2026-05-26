<?php
session_start();
include '../config/db.php';

// AJAX Handling for Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Please login first']);
        exit();
    }

    $product_id = (int)$_POST['product_id'];
    $qty = max(1, (int)($_POST['qty'] ?? 1));

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit();
    }

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'qty' => $qty
        ];
    }

    // --- Generate Cart Items HTML for Sidebar ---
    $cart_count = 0;
    $cart_total = 0;
    $cart_items_html = '';

    foreach ($_SESSION['cart'] as $key => $item) {
        $subtotal = $item['price'] * $item['qty'];
        $cart_count += $item['qty'];
        $cart_total += $subtotal;
        
        $cart_items_html .= '
        <div class="cart-item d-flex gap-3 mb-3 pb-3 border-bottom">
            <img src="' . htmlspecialchars($item['image']) . '" 
                 alt="' . htmlspecialchars($item['name']) . '" 
                 style="width:70px;height:70px;object-fit:cover" class="rounded">
            <div class="flex-grow-1">
                <h6 class="mb-1 small">' . htmlspecialchars($item['name']) . '</h6>
                <div class="text-muted small">$' . number_format($item['price'], 2) . ' × ' . $item['qty'] . '</div>
                <div class="text-danger fw-bold">$' . number_format($subtotal, 2) . '</div>
            </div>
            <a href="cart_action.php?remove=' . $item['id'] . '" 
               class="btn btn-sm text-danger"
               onclick="return confirm(\'Remove this item?\')">
                <i class="bi bi-trash"></i>
            </a>
        </div>';
    }

    // Send full response with cart data
    echo json_encode([
        'success' => true,
        'message' => 'Added to cart!',
        'cart_count' => $cart_count,
        'cart_total' => number_format($cart_total, 2),
        'cart_items_html' => $cart_items_html
    ]);
    exit();
}

// Traditional GET Handling (Remove/Update)
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';

if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];
    if (isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array_filter($_SESSION['cart'], fn($i) => $i['id'] != $remove_id);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: " . $redirect);
    exit();
}

if (isset($_GET['update']) && isset($_GET['action'])) {
    $key = (int)$_GET['update'];
    if (isset($_SESSION['cart'][$key])) {
        if ($_GET['action'] === 'plus') $_SESSION['cart'][$key]['qty']++;
        elseif ($_GET['action'] === 'minus' && $_SESSION['cart'][$key]['qty'] > 1) $_SESSION['cart'][$key]['qty']--;
    }
    header("Location: " . $redirect);
    exit();
}

header("Location: " . $redirect);
exit();
?>