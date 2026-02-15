<?php
session_start();
require 'config.php';

$siteName = "Cup of Light";

// Authentication Check
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userId = (int)$_SESSION['user_id'];

// Form Submission Check
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['confirm'])) {
    header('Location: cart.php');
    exit;
}

// Data Processing
$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$payment = trim($_POST['payment'] ?? '');

$errors = [];

// Validation
if ($name === '')    $errors[] = 'Please enter the recipient\'s name.';
if ($phone === '')   $errors[] = 'Please enter a contact number.';
if ($address === '') $errors[] = 'Please enter a shipping address.';
if (!in_array($payment, ['wechat', 'alipay', 'card'])) {
    $errors[] = 'Please select a valid payment method.';
}

// Fetch Cart Data
$cartItems = [];
$totalPrice = 0.0;

$stmt = $mysqli->prepare("
    SELECT ci.product_id, ci.quantity, p.name, p.price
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
    $errors[] = 'Your cart is empty. Order cannot be processed.';
}

// Error Handling UI
if (!empty($errors)) {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Order Failed</title>';
    echo '<style>body{font-family:sans-serif;background:#fcfcfc;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;}';
    echo '.err-box{background:#fff;padding:40px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.05);text-align:center;max-width:400px;}';
    echo 'h2{color:#e11d48;margin-bottom:20px;} p{color:#666;margin:8px 0;} a{display:inline-block;margin-top:20px;color:#c5a059;font-weight:600;text-decoration:none;}</style></head><body>';
    echo '<div class="err-box"><h2>Order Failed</h2>';
    foreach ($errors as $e) { echo '<p>• ' . htmlspecialchars($e) . '</p>'; }
    echo '<a href="cart.php">Back to Shopping Cart</a></div></body></html>';
    exit;
}

// Transaction Start: Create Order
$orderNo = date('YmdHis') . rand(1000, 9999);

$stmtOrder = $mysqli->prepare("
    INSERT INTO orders (user_id, order_no, customer_name, phone, address, payment, total_price)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
if (!$stmtOrder) die('System Error: Unable to initialize order.');

$stmtOrder->bind_param("isssssd", $userId, $orderNo, $name, $phone, $address, $payment, $totalPrice);

if (!$stmtOrder->execute()) {
    $stmtOrder->close();
    die('System Error: Failed to generate order.');
}

$orderId = $stmtOrder->insert_id;
$stmtOrder->close();

// Insert Order Items
$stmtItem = $mysqli->prepare("
    INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal)
    VALUES (?, ?, ?, ?, ?, ?)
");

foreach ($cartItems as $ci) {
    $pid   = (int)$ci['product_id'];
    $pname = $ci['name'];
    $price = (float)$ci['price'];
    $qty   = (int)$ci['quantity'];
    $sub   = $price * $qty;
    $stmtItem->bind_param("iisdid", $orderId, $pid, $pname, $price, $qty, $sub);
    $stmtItem->execute();
}
$stmtItem->close();

// Clear User Cart
$stmtClear = $mysqli->prepare("DELETE FROM cart_items WHERE user_id = ?");
$stmtClear->bind_param("i", $userId);
$stmtClear->execute();
$stmtClear->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Placed Successfully | <?php echo $siteName; ?></title>
    <!-- Google Fonts -->
    <link href="fonts.googleapis.com" rel="stylesheet">
    <style>
        :root {
            --brand-gold: #c5a059;
            --brand-dark: #1a1a1a;
            --success: #10b981;
            --bg-light: #fcfcfc;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-light); 
            display: flex; align-items: center; justify-content: center; min-height: 100vh;
        }

        .success-card {
            max-width: 480px; width: 90%; background: #ffffff;
            padding: 50px 40px; border-radius: 2px;
            box-shadow: 20px 20px 60px rgba(0,0,0,0.05);
            text-align: center; border: 1px solid rgba(0,0,0,0.05);
        }

        .icon-box {
            width: 72px; height: 72px; background: #ecfdf5; color: var(--success);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 32px; margin: 0 auto 25px;
        }

        h1 { font-family: 'Playfair Display', serif; font-size: 28px; margin-bottom: 12px; color: var(--brand-dark); }
        p { color: #666; font-size: 15px; line-height: 1.6; margin-bottom: 30px; }

        .order-badge {
            background: #f8f8f8; padding: 15px; border-radius: 4px;
            margin-bottom: 35px; border: 1px dashed #ddd;
        }
        .order-label { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #999; margin-bottom: 5px; }
        .order-id { font-family: 'Courier New', Courier, monospace; font-weight: 700; color: var(--brand-dark); font-size: 16px; }

        .btn-home {
            display: inline-block; width: 100%; padding: 16px 0;
            background: var(--brand-dark); color: #fff; text-decoration: none;
            font-size: 13px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 2px; transition: all 0.3s ease;
        }
        .btn-home:hover { background: var(--brand-gold); transform: translateY(-2px); }

        .footer-note { font-size: 12px; color: #bbb; margin-top: 25px; }
    </style>
</head>
<body>

<div class="success-card">
    <div class="icon-box">✓</div>
    <h1>Order Confirmed</h1>
    <p>Thank you for choosing Cup of Light. Your beans are being prepared for roasting and will be shipped shortly.</p>
    
    <div class="order-badge">
        <span class="order-label">Order Reference</span>
        <span class="order-id">#<?php echo htmlspecialchars($orderNo); ?></span>
    </div>

    <a href="index.php" class="btn-home">Continue Shopping</a>
    
    <div class="footer-note">
        A confirmation email will be sent to your inbox. 
        <br>© 2025 Cup of Light
    </div>
</div>

</body>
</html>
