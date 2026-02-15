<?php
session_start();
require 'config.php';

$siteName = "Cup of Light";
$contactInfo = [
    'phone' => '+86 400-888-9999',
    'email' => 'info@cupoflight.com',
    'time'  => 'Mon–Fri: 8:00–21:00 | Sat–Sun: 9:00–22:00'
];

// Authorization Check
if (empty($_SESSION['user_id'])) {
    header('Location: login.php?redirect=cart_checkout.php');
    exit;
}
$userId = (int)$_SESSION['user_id'];

// Fetch Cart Data from Database
$cartItems = [];
$totalPrice = 0.0;
$stmt = $mysqli->prepare("
    SELECT ci.product_id, ci.quantity, p.name, p.price, p.image
    FROM cart_items ci
    JOIN products p ON ci.product_id = p.id
    WHERE ci.user_id = ?
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $cartItems[] = $row;
    $totalPrice += $row['price'] * $row['quantity'];
}
$stmt->close();

if (empty($cartItems)) {
    header('Location: cart.php');
    exit;
}

$cartCount = 0;
foreach ($cartItems as $item) {
    $cartCount += (int)$item['quantity'];
}

function h($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | <?php echo h($siteName); ?></title>
    <!-- Google Fonts -->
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
        .container { max-width: 1200px; margin: 0 auto; padding: 0 25px; }

        /* --- Header Top Bar --- */
        .header-top { background: var(--brand-dark); color: #aaa; font-size: 11px; padding: 10px 0; text-transform: uppercase; letter-spacing: 1px; }
        .header-top-content { display: flex; justify-content: space-between; align-items: center; }
        .header-top-left span { margin-right: 25px; }
        .header-top-left i { color: var(--brand-gold); margin-right: 6px; }
        .user-entry a { color: #fff; text-decoration: none; margin-left: 15px; transition: var(--transition); }
        .user-entry a:hover { color: var(--brand-gold); }

        /* --- Navigation --- */
        .navbar { background: var(--white); padding: 20px 0; box-shadow: 0 10px 30px rgba(0,0,0,0.02); position: sticky; top: 0; z-index: 1000; }
        .navbar-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: var(--brand-dark); text-decoration: none; }
        .logo span { color: var(--brand-gold); }
        .nav-menu a { text-decoration: none; color: var(--brand-dark); margin: 0 15px; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 1.5px; transition: var(--transition); }
        .nav-menu a:hover { color: var(--brand-gold); }
        .cart-count { background: var(--brand-gold); color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 50px; position: relative; top: -10px; }

        /* --- Checkout Layout --- */
        .checkout-page { margin: 60px auto 100px; }
        .checkout-title { font-family: 'Playfair Display', serif; font-size: 38px; margin-bottom: 40px; text-align: center; }
        .checkout-layout { display: grid; grid-template-columns: 1.5fr 1fr; gap: 40px; }

        .card { background: var(--white); padding: 40px; border-radius: 2px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 15px 15px 45px rgba(0,0,0,0.02); }
        .card-title { font-family: 'Playfair Display', serif; font-size: 24px; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px; }

        /* --- Form Styles --- */
        .form-group { margin-bottom: 25px; }
        .form-label { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 600; margin-bottom: 8px; }
        .form-input, .form-select { width: 100%; padding: 14px; border: 1px solid #e0e0e0; font-size: 14px; background: #fafafa; transition: var(--transition); }
        .form-input:focus, .form-select:focus { outline: none; border-color: var(--brand-gold); background: #fff; box-shadow: 0 5px 15px rgba(197, 160, 89, 0.1); }

        /* --- Summary Table --- */
        .order-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .order-table th { text-align: left; font-size: 12px; text-transform: uppercase; color: var(--brand-grey); padding-bottom: 15px; }
        .order-table td { padding: 15px 0; border-top: 1px solid #f5f5f5; font-size: 14px; }
        .order-product { display: flex; align-items: center; gap: 12px; }
        .order-product img { width: 60px; height: 60px; object-fit: cover; border-radius: 2px; }
        
        .summary-total-box { padding-top: 20px; border-top: 2px solid var(--brand-dark); }
        .summary-line { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; }
        .summary-total { font-size: 24px; font-weight: 700; color: var(--brand-gold); display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }

        .btn-submit { width: 100%; padding: 18px; background: var(--brand-dark); color: #fff; border: none; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: var(--transition); margin-top: 30px; }
        .btn-submit:hover { background: var(--brand-gold); transform: translateY(-3px); }

        @media (max-width: 992px) {
            .checkout-layout { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="header-top">
        <div class="container header-top-content">
            <div class="header-top-left">
                <span><i class="fa-solid fa-phone"></i> <?php echo h($contactInfo['phone']); ?></span>
                <span><i class="fa-solid fa-envelope"></i> <?php echo h($contactInfo['email']); ?></span>
                <span><i class="fa-solid fa-clock"></i> <?php echo h($contactInfo['time']); ?></span>
            </div>
            <div class="header-top-right">
                <div class="user-entry">
                    <span>Welcome, <?php echo h($_SESSION['username']); ?></span>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar">
        <div class="container navbar-content">
            <a href="index.php" class="logo">Cup of <span>Light</span></a>
            <div class="nav-menu">
                <a href="index.php">Home</a>
                <a href="p1.php">Journal</a>
                <a href="company.php">Our Story</a>
                <a href="product.php">Collection</a>
                <a href="index.php#gift">Gift Set</a>
                <a href="message.php">Contact</a>
            </div>
            <div class="nav-cart">
                <a href="cart.php" style="text-decoration:none; color:inherit;">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="cart-count"><?php echo $cartCount; ?></span>
                </a>
            </div>
        </div>
    </nav>

    <main class="container checkout-page">
        <h1 class="checkout-title">Complete Your Order</h1>

        <div class="checkout-layout">
            <!-- Left Column: Shipping & Payment -->
            <div class="card">
                <h2 class="card-title">Shipping Details</h2>
                <form method="post" action="order_success.php" id="checkoutForm">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-input" required placeholder="Name of recipient">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Contact Number</label>
                        <input type="tel" name="phone" class="form-input" required placeholder="Phone number for delivery">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Shipping Address</label>
                        <input type="text" name="address" class="form-input" required placeholder="Full residential or office address">
                    </div>
                    
                    <h2 class="card-title" style="margin-top: 40px;">Payment Method</h2>
                    <div class="form-group">
                        <label class="form-label">Select Option</label>
                        <select name="payment" class="form-select" required>
                            <option value="">-- Choose Payment --</option>
                            <option value="wechat">WeChat Pay</option>
                            <option value="alipay">Alipay</option>
                            <option value="card">Credit / Debit Card</option>
                        </select>
                    </div>

                    <input type="hidden" name="confirm" value="1">
                    <button type="submit" class="btn-submit">Place Order & Pay</button>
                </form>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="card">
                <h2 class="card-title">Order Summary</h2>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th style="text-align:right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td>
                                <div class="order-product">
                                    <img src="<?php echo h($item['image']); ?>" alt="">
                                    <div>
                                        <strong><?php echo h($item['name']); ?></strong><br>
                                        <small style="color:var(--brand-grey);">¥<?php echo number_format($item['price'], 2); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>× <?php echo (int)$item['quantity']; ?></td>
                            <td style="text-align:right; font-weight:600;">¥<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="summary-total-box">
                    <div class="summary-line">
                        <span>Subtotal</span>
                        <span>¥<?php echo number_format($totalPrice, 2); ?></span>
                    </div>
                    <div class="summary-line">
                        <span>Shipping Fee</span>
                        <span style="color:#2f855a;">FREE</span>
                    </div>
                    <div class="summary-total">
                        <span>Total Amount</span>
                        <span>¥<?php echo number_format($totalPrice, 2); ?></span>
                    </div>
                </div>
                
                <p style="font-size: 11px; color: var(--brand-grey); margin-top: 20px; text-align: center;">
                    <i class="fa-solid fa-shield-halved"></i> Secure checkout powered by Cup of Light.
                </p>
            </div>
        </div>
    </main>

    <footer style="background:#111; color:#666; padding:40px 0; text-align:center;">
        <div class="container">
            <p>&copy; 2025 <?php echo h($siteName); ?>. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
