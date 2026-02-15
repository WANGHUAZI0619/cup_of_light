<?php
session_start();
require 'config.php';

// Site Information
$siteName = "Cup of Light";
$contactInfo = [
    'phone' => '+86 400-888-9999',
    'email' => 'info@cupoflight.com',
    'time'  => 'Mon–Fri: 8:00–21:00 | Sat–Sun: 9:00–22:00'
];

// Authentication Check
if (empty($_SESSION['user_id'])) {
    header('Location: login.php?redirect=cart.php');
    exit;
}

$userId = (int)$_SESSION['user_id'];
$message = "";

// Fetch Cart Count
$cartCount = 0;
$stmtCount = $mysqli->prepare("SELECT IFNULL(SUM(quantity), 0) AS c FROM cart_items WHERE user_id = ?");
if ($stmtCount) {
    $stmtCount->bind_param("i", $userId);
    $stmtCount->execute();
    $resCount = $stmtCount->get_result();
    if ($row = $resCount->fetch_assoc()) {
        $cartCount = (int)$row['c'];
    }
    $stmtCount->close();
}

// === Actions: Add / Update / Remove / Clear ===
$action = $_GET['action'] ?? '';

if ($action === 'add' && isset($_GET['id'])) {
    $productId = (int)$_GET['id'];
    $qty = 1;

    $stmtP = $mysqli->prepare("SELECT id FROM products WHERE id = ? AND (status IS NULL OR status = 1)");
    $stmtP->bind_param("i", $productId);
    $stmtP->execute();
    $resP = $stmtP->get_result();
    $productExists = $resP->fetch_assoc();
    $stmtP->close();

    if ($productExists) {
        $stmt = $mysqli->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)");
        if ($stmt) {
            $stmt->bind_param("iii", $userId, $productId, $qty);
            $stmt->execute();
            $stmt->close();
            $message = "Item successfully added to cart.";
        }
    } else {
        $message = "Product not found or unavailable.";
    }
    header('Location: cart.php');
    exit;
}

if ($action === 'remove' && isset($_GET['id'])) {
    $productId = (int)$_GET['id'];
    $stmt = $mysqli->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
    if ($stmt) {
        $stmt->bind_param("ii", $userId, $productId);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: cart.php');
    exit;
}

if ($action === 'clear') {
    $stmt = $mysqli->prepare("DELETE FROM cart_items WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (!empty($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $pid => $q) {
            $pid = (int)$pid;
            $q = (int)$q;
            if ($q <= 0) {
                $stmt = $mysqli->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
                if ($stmt) {
                    $stmt->bind_param("ii", $userId, $pid);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                $stmt = $mysqli->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
                if ($stmt) {
                    $stmt->bind_param("iii", $q, $userId, $pid);
                    $stmt->execute();
                    $stmt->close();
                }
            }
        }
    }
    header('Location: cart.php');
    exit;
}

// === Fetch Cart Data ===
$cartItems = [];
$totalPrice = 0;
$stmtCart = $mysqli->prepare("SELECT ci.product_id, ci.quantity, p.name, p.price, p.image FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.user_id = ?");
if ($stmtCart) {
    $stmtCart->bind_param("i", $userId);
    $stmtCart->execute();
    $resCart = $stmtCart->get_result();
    while ($row = $resCart->fetch_assoc()) {
        $cartItems[] = $row;
        $totalPrice += $row['price'] * $row['quantity'];
    }
    $stmtCart->close();
}

function h($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart | <?php echo h($siteName); ?></title>
    <!-- Google Fonts & Icons -->
    <link href="fonts.googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="cdnjs.cloudflare.com">
    
    <style>
        :root {
            --brand-gold: #c5a059;
            --brand-dark: #1a1a1a;
            --brand-grey: #666;
            --bg-light: #fcfcfc;
            --white: #ffffff;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--brand-dark); line-height: 1.6; }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 25px; }

        /* Navigation Styles */
        .header-top { background: var(--brand-dark); color: #aaa; font-size: 12px; padding: 10px 0; }
        .header-top-content { display: flex; justify-content: space-between; align-items: center; }
        .header-top-left span { margin-right: 20px; }
        .header-top-left i { color: var(--brand-gold); margin-right: 5px; }
        .user-links a { color: #fff; text-decoration: none; margin-left: 15px; transition: var(--transition); }
        .user-links a:hover { color: var(--brand-gold); }

        .navbar { background: var(--white); padding: 20px 0; position: sticky; top: 0; z-index: 1000; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .navbar-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: var(--brand-dark); text-decoration: none; }
        .logo span { color: var(--brand-gold); }
        .nav-menu a { text-decoration: none; color: var(--brand-dark); margin: 0 15px; font-size: 14px; font-weight: 500; transition: var(--transition); }
        .nav-menu a:hover { color: var(--brand-gold); }
        .nav-cart { position: relative; font-size: 18px; color: var(--brand-dark); }
        .cart-badge { position: absolute; top: -10px; right: -12px; background: var(--brand-gold); color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 50px; font-weight: 600; }

        /* Cart Page Styles */
        .cart-page { margin: 60px auto 100px; }
        .cart-header { font-family: 'Playfair Display', serif; font-size: 36px; margin-bottom: 40px; text-align: center; }
        .cart-message { background: #f0fdf4; color: #166534; padding: 12px 20px; border-radius: 4px; margin-bottom: 25px; font-size: 14px; text-align: center; border-left: 4px solid #16a34a; }

        .cart-table { width: 100%; border-collapse: collapse; background: var(--white); border-radius: 2px; overflow: hidden; box-shadow: 15px 15px 45px rgba(0,0,0,0.02); }
        .cart-table th { padding: 20px; background: #fafafa; text-align: left; font-size: 13px; text-transform: uppercase; color: var(--brand-grey); border-bottom: 1px solid #eee; }
        .cart-table td { padding: 25px 20px; border-bottom: 1px solid #f5f5f5; vertical-align: middle; transition: var(--transition); }
        .cart-table tr:hover td { background: #fdfdfd; }

        .cart-product { display: flex; align-items: center; gap: 20px; }
        .cart-product img { width: 70px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid #eee; }
        .cart-product-info strong { font-size: 16px; display: block; margin-bottom: 5px; }
        
        .qty-input { width: 60px; padding: 8px; border: 1px solid #e0e0e0; text-align: center; border-radius: 4px; font-weight: 600; }
        .cart-actions-link { color: #999; text-decoration: none; font-size: 13px; transition: var(--transition); }
        .cart-actions-link:hover { color: #b91c1c; }

        .cart-summary { margin-top: 40px; padding: 40px; background: var(--white); border: 1px solid rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; border-radius: 4px; }
        .total-label { font-size: 14px; color: var(--brand-grey); margin-bottom: 5px; display: block; }
        .cart-total { font-size: 32px; font-weight: 700; color: var(--brand-gold); font-family: 'Playfair Display', serif; }

        .btn-group { display: flex; gap: 15px; }
        .btn { padding: 14px 30px; border-radius: 4px; font-size: 14px; font-weight: 600; cursor: pointer; transition: var(--transition); text-decoration: none; display: inline-block; border: none; }
        .btn-primary { background: var(--brand-dark); color: #fff; }
        .btn-primary:hover { background: var(--brand-gold); transform: translateY(-2px); }
        .btn-secondary { background: transparent; color: var(--brand-dark); border: 1px solid var(--brand-dark); }
        .btn-secondary:hover { background: var(--brand-dark); color: #fff; }

        .cart-empty { padding: 80px 40px; text-align: center; background: var(--white); border: 1px solid rgba(0,0,0,0.05); border-radius: 8px; }
        .cart-empty i { font-size: 50px; color: #eee; margin-bottom: 20px; }

        @media (max-width: 768px) {
            .cart-summary { flex-direction: column; gap: 25px; text-align: center; }
            .cart-table th:nth-child(2), .cart-table td:nth-child(2) { display: none; }
        }
    </style>
</head>
<body>

    <!-- Header Info -->
    <div class="header-top">
        <div class="container header-top-content">
            <div class="header-top-left">
                <span><i class="fa-solid fa-phone"></i> <?php echo h($contactInfo['phone']); ?></span>
                <span><i class="fa-solid fa-envelope"></i> <?php echo h($contactInfo['email']); ?></span>
                <span><i class="fa-solid fa-clock"></i> <?php echo h($contactInfo['time']); ?></span>
            </div>
            <div class="user-links">
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <span>Welcome, <?php echo h($_SESSION['username']); ?></span>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
                <a href="admin/index.php" target="_blank" style="color:var(--brand-gold)"><i class="fa-solid fa-user-shield"></i> Admin</a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container navbar-content">
            <a href="index.php" class="logo">Cup of <span>Light</span></a>
            <div class="nav-menu">
                <a href="index.php">Home</a>
                <a href="p1.php">Journal</a>
                <a href="company.php">Story</a>
                <a href="product.php">Collection</a>
                <a href="gift.php">Gifts</a>
                <a href="message.php">Contact</a>
            </div>
            <div class="nav-cart">
                <a href="cart.php" style="color:inherit;"><i class="fa-solid fa-bag-shopping"></i></a>
                <span class="cart-badge"><?php echo (int)$cartCount; ?></span>
            </div>
        </div>
    </nav>

    <main class="container cart-page">
        <h1 class="cart-header">Shopping Cart</h1>

        <?php if ($message): ?>
            <div class="cart-message"><?php echo h($message); ?></div>
        <?php endif; ?>

        <?php if (empty($cartItems)): ?>
            <div class="cart-empty">
                <i class="fa-solid fa-box-open"></i>
                <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 15px;">Your cart is empty</h2>
                <p style="color:var(--brand-grey); margin-bottom: 25px;">Go pick some of your favorite specialty coffees.</p>
                <a href="product.php" class="btn btn-primary">Start Shopping</a>
            </div>
        <?php else: ?>
            <form method="post" action="cart.php">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product Details</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                            <tr>
                                <td>
                                    <div class="cart-product">
                                        <img src="<?php echo h($item['image']); ?>" alt="">
                                        <div class="cart-product-info">
                                            <strong><?php echo h($item['name']); ?></strong>
                                            <span style="font-size: 12px; color: #999;">Premium Roast</span>
                                        </div>
                                    </div>
                                </td>
                                <td style="color: #666;">$<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" name="qty[<?php echo $item['product_id']; ?>]" value="<?php echo (int)$item['quantity']; ?>" min="1" class="qty-input">
                                </td>
                                <td style="font-weight: 600; color: var(--brand-dark);">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td style="text-align: center;">
                                    <a href="cart.php?action=remove&id=<?php echo $item['product_id']; ?>" class="cart-actions-link" onclick="return confirm('Are you sure you want to remove this item?')"><i class="fa-solid fa-trash-can"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="cart-summary">
                    <div>
                        <a href="cart.php?action=clear" class="cart-actions-link" style="color:#b91c1c" onclick="return confirm('Clear entire cart?')"><i class="fa-solid fa-eraser"></i> Clear Cart</a>
                    </div>
                    <div style="text-align: right;">
                        <span class="total-label">Grand Total</span>
                        <div class="cart-total">$<?php echo number_format($totalPrice, 2); ?></div>
                        <div class="btn-group" style="margin-top: 25px;">
                            <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                            <a href="cart_checkout.php" class="btn btn-primary">Checkout <i class="fa-solid fa-chevron-right" style="font-size: 10px; margin-left: 5px;"></i></a>
                        </div>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer style="background: #111; color: #666; padding: 40px 0; text-align: center; border-top: 1px solid #222;">
        <div class="container">
            <p>© 2025 <?php echo h($siteName); ?> | Crafted with passion for specialty coffee</p>
        </div>
    </footer>

</body>
</html>
