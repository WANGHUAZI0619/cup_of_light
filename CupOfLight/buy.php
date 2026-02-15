<?php
session_start();

// Base config
$siteName = "Cup of Light";
$contactInfo = [
    'phone' => '400-888-9999',
    'email' => 'info@cupoflight.com',
    'time'  => '周一至周五：8:00 - 21:00 | 周六至周日：9:00 - 22:00'
];

// DB
require __DIR__ . '/config.php';

// Helpers
function h($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

// Cart count
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

/* =========================
 * 1) Fetch product
 * ========================= */
$productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 1;

$stmt = $mysqli->prepare("SELECT id, name, image, description, price FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result  = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

// If not found, fallback to first product
if (!$product) {
    $res = $mysqli->query("SELECT id, name, image, description, price FROM products ORDER BY id ASC LIMIT 1");
    if ($res) {
        $product = $res->fetch_assoc();
        $res->free();
    }
    $productId = $product ? (int)$product['id'] : 0;
}

if (!$product) {
    die("当前暂无可购买的商品，请稍后再试。");
}

/* =========================
 * 2) Image fallback
 * ========================= */
$defaultImg = 'assets/placeholder.png';
$img = $product['image'] ?? '';
if (!$img || !file_exists(__DIR__ . '/' . $img)) {
    $product['image'] = $defaultImg;
}

/* =========================
 * 3) Submit Order (orders + order_items, transaction)
 * ========================= */
$orderSuccess = false;
$orderError   = '';
$orderNo      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {

    $name     = trim($_POST['name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $payment  = trim($_POST['payment'] ?? '');
    $remark   = trim($_POST['remark'] ?? '');
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    $quantity = min(99, $quantity);

    // Anti-tamper
    $postProductId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    if ($postProductId !== (int)$product['id']) {
        $orderError = '商品信息异常，请刷新页面后重试。';
    }

    // Validate
    if ($orderError === '') {
        if ($name === '') {
            $orderError = '请填写收货人姓名';
        } elseif ($phone === '') {
            $orderError = '请输入联系电话';
        } elseif ($address === '') {
            $orderError = '请填写详细的收货地址';
        } elseif (!in_array($payment, ['wechat', 'alipay', 'card'], true)) {
            $orderError = '请选择有效的支付方式';
        }
    }

    // Insert
    if ($orderError === '') {
        $totalPrice = (float)$product['price'] * $quantity;
        $orderNo = date('YmdHis') . rand(1000, 9999);
        $userId  = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

        $mysqli->begin_transaction();
        try {
            // orders
            $stmt = $mysqli->prepare("
                INSERT INTO orders (user_id, order_no, customer_name, phone, address, payment, total_price)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            if (!$stmt) throw new Exception('Prepare orders failed');

            $stmt->bind_param("isssssd", $userId, $orderNo, $name, $phone, $address, $payment, $totalPrice);
            if (!$stmt->execute()) throw new Exception('Insert orders failed');

            $orderId = $stmt->insert_id;
            $stmt->close();

            // order_items
            $stmtItem = $mysqli->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            if (!$stmtItem) throw new Exception('Prepare order_items failed');

            $pid       = (int)$product['id'];
            $pname     = (string)$product['name'];
            $unitPrice = (float)$product['price'];
            $subtotal  = $totalPrice;

            $stmtItem->bind_param("iisdid", $orderId, $pid, $pname, $unitPrice, $quantity, $subtotal);
            if (!$stmtItem->execute()) throw new Exception('Insert order_items failed');

            $stmtItem->close();
            $mysqli->commit();
            $orderSuccess = true;

            if (isset($_SESSION['cart'][$pid])) unset($_SESSION['cart'][$pid]);

        } catch (Throwable $e) {
            $mysqli->rollback();
            $orderError = '系统错误：订单保存失败，请稍后再试';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo h($product['name']); ?> | <?php echo h($siteName); ?></title>

    <!-- Fonts (Correct CDN) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome (Correct CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --brand-gold: #c5a059;
            --brand-dark: #1a1a1a;
            --brand-grey: #666;
            --brand-light: #fdfdfd;
            --white: #ffffff;
            --bg-soft: #f8f8f6;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter', sans-serif; background:#fcfcfc; color:var(--brand-dark); line-height:1.7; }
        .container { max-width:1200px; margin:0 auto; padding:0 25px; }

        /* Top Bar */
        .top-bar { background:var(--brand-dark); color:#aaa; font-size:12px; padding:10px 0; font-weight:300; letter-spacing:.5px; }
        .top-bar-content { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
        .top-info span { margin-right:22px; white-space:nowrap; }
        .top-info i { color:var(--brand-gold); margin-right:6px; }
        .user-links { display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
        .user-links a { color:#fff; text-decoration:none; transition:var(--transition); }
        .user-links a:hover { color:var(--brand-gold); }
        .user-links .admin-link { color:var(--brand-gold); }

        /* Navbar */
        .navbar { background:rgba(255,255,255,.95); backdrop-filter: blur(10px); padding:20px 0; position:sticky; top:0; z-index:1000; border-bottom:1px solid rgba(0,0,0,.05); }
        .nav-content { display:flex; justify-content:space-between; align-items:center; }
        .logo { font-family:'Playfair Display', serif; font-size:28px; font-weight:700; letter-spacing:-.5px; }
        .logo span { color:var(--brand-gold); }
        .nav-links a { text-decoration:none; color:var(--brand-dark); margin:0 15px; font-size:14px; font-weight:500; text-transform:uppercase; letter-spacing:1px; transition:var(--transition); }
        .nav-links a:hover, .nav-links a.active { color:var(--brand-gold); }
        .nav-icons { display:flex; align-items:center; gap:20px; }
        .cart-btn { position:relative; font-size:20px; color:var(--brand-dark); text-decoration:none; }
        .cart-badge { position:absolute; top:-10px; right:-12px; background:var(--brand-gold); color:#fff; font-size:10px; padding:2px 6px; border-radius:999px; }

        /* Page Header */
        .page-hero { padding:60px 0 20px; background:var(--bg-soft); border-bottom:1px solid rgba(0,0,0,.05); }
        .page-hero h1 { font-family:'Playfair Display', serif; font-size:44px; line-height:1.1; margin-bottom:10px; }
        .page-hero p { color:var(--brand-grey); max-width:760px; }
        .crumb { margin-top:14px; font-size:12px; color:#888; text-transform:uppercase; letter-spacing:1px; }
        .crumb a { color:#888; text-decoration:none; }
        .crumb a:hover { color:var(--brand-gold); }

        /* Layout */
        .checkout-wrap { display:grid; grid-template-columns: 1fr 1fr; gap:40px; padding:55px 0 90px; }
        .card { background:var(--white); border:1px solid rgba(0,0,0,.06); box-shadow: 0 12px 30px rgba(0,0,0,.06); }
        .card-pad { padding:28px; }

        /* Product panel */
        .product-img { height:420px; overflow:hidden; background:#eee; }
        .product-img img { width:100%; height:100%; object-fit:cover; transition:transform .8s ease; }
        .card:hover .product-img img { transform:scale(1.05); }

        .p-title { font-family:'Playfair Display', serif; font-size:26px; margin:18px 0 10px; }
        .p-desc { color:var(--brand-grey); font-size:14px; margin-bottom:18px; min-height:44px; }
        .p-price { font-size:22px; font-weight:700; color:var(--brand-gold); padding-top:18px; border-top:1px solid rgba(0,0,0,.06); }

        /* Qty */
        .qty { margin-top:18px; display:flex; align-items:center; gap:12px; }
        .qty label { font-size:12px; color:#777; text-transform:uppercase; letter-spacing:1.4px; }
        .qty-controls { margin-left:auto; display:flex; align-items:center; gap:10px; }
        .qty-btn { width:40px; height:40px; border:1px solid var(--brand-dark); background:transparent; cursor:pointer; transition:var(--transition); display:flex; align-items:center; justify-content:center; }
        .qty-btn:hover:not(:disabled) { background:var(--brand-dark); color:#fff; transform:translateY(-2px); }
        .qty-btn:disabled { opacity:.35; cursor:not-allowed; }
        .qty-input { width:80px; height:40px; text-align:center; border:1px solid rgba(0,0,0,.15); outline:none; font-size:14px; }

        /* Form */
        .form-title { font-family:'Playfair Display', serif; font-size:26px; margin-bottom:18px; }
        .hint { font-size:12px; color:#888; margin-bottom:18px; }
        .field { margin-bottom:14px; }
        .field label { display:block; font-size:12px; color:#777; text-transform:uppercase; letter-spacing:1.4px; margin-bottom:6px; }
        .field input, .field select {
            width:100%;
            padding:12px 14px;
            border:1px solid rgba(0,0,0,.15);
            outline:none;
            background:#fff;
            transition:var(--transition);
            font-size:14px;
        }
        .field input:focus, .field select:focus { border-color:var(--brand-gold); box-shadow: 0 0 0 4px rgba(197,160,89,.15); }

        .error-box {
            background:#fff3f3;
            border:1px solid rgba(220, 38, 38, .25);
            color:#b42318;
            padding:12px 14px;
            font-size:14px;
            margin-bottom:14px;
            display:flex;
            gap:10px;
            align-items:flex-start;
        }
        .error-box i { margin-top:3px; }

        /* Summary */
        .summary { margin-top:18px; padding-top:18px; border-top:1px solid rgba(0,0,0,.06); }
        .sum-row { display:flex; justify-content:space-between; font-size:14px; color:#444; padding:10px 0; border-bottom:1px solid rgba(0,0,0,.05); }
        .sum-row:last-child { border-bottom:none; }
        .sum-total { display:flex; justify-content:space-between; font-size:16px; font-weight:700; padding-top:14px; margin-top:6px; border-top:2px solid rgba(197,160,89,.5); }
        .sum-total span:last-child { color:var(--brand-gold); }

        /* Buttons */
        .btn {
            padding:14px 18px;
            text-decoration:none;
            font-size:13px;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:1.8px;
            transition:var(--transition);
            border-radius:2px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:10px;
        }
        .btn-solid { background:var(--brand-dark); color:#fff; border:1px solid var(--brand-dark); }
        .btn-solid:hover { background:var(--brand-gold); border-color:var(--brand-gold); transform:translateY(-2px); box-shadow:0 12px 20px rgba(0,0,0,.10); }
        .btn-outline { background:transparent; color:var(--brand-dark); border:1px solid var(--brand-dark); }
        .btn-outline:hover { background:var(--brand-dark); color:#fff; transform:translateY(-2px); }
        .btn-full { width:100%; }

        .side-actions { margin-top:14px; display:grid; grid-template-columns:1fr 1fr; gap:12px; }

        /* Modal */
        .modal { position:fixed; inset:0; background:rgba(0,0,0,.55); display:flex; align-items:center; justify-content:center; z-index:9999; opacity:0; pointer-events:none; transition:opacity .25s ease; }
        .modal.active { opacity:1; pointer-events:auto; }
        .modal-card { background:#fff; width:min(520px, 92vw); padding:34px 28px; text-align:center; box-shadow:0 30px 60px rgba(0,0,0,.2); }
        .modal-icon { font-size:54px; color:#16a34a; margin-bottom:14px; }
        .modal-title { font-family:'Playfair Display', serif; font-size:26px; margin-bottom:6px; }
        .modal-text { color:var(--brand-grey); margin-bottom:14px; }
        .order-no { display:inline-block; background:var(--bg-soft); padding:10px 14px; font-family:monospace; margin:12px 0 18px; }

        /* Footer */
        .site-footer { background:#111; color:#666; padding:60px 0; text-align:center; font-size:14px; border-top:1px solid #222; }

        @media (max-width: 992px){
            .nav-links { display:none; }
            .checkout-wrap { grid-template-columns:1fr; }
            .product-img { height:360px; }
        }
    </style>
</head>
<body>

<!-- Top bar -->
<div class="top-bar">
    <div class="container top-bar-content">
        <div class="top-info">
            <span><i class="fa-solid fa-phone"></i> <?php echo h($contactInfo['phone']); ?></span>
            <span><i class="fa-solid fa-envelope"></i> <?php echo h($contactInfo['email']); ?></span>
            <span><i class="fa-solid fa-clock"></i> <?php echo h($contactInfo['time']); ?></span>
        </div>
        <div class="user-links">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <span style="color:#fff;">Welcome, <?php echo h($_SESSION['username']); ?></span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Sign In</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
            <a class="admin-link" href="admin/login.php" target="_blank"><i class="fa-solid fa-lock"></i> Admin</a>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar">
    <div class="container nav-content">
        <div class="logo">Cup of <span>Light</span></div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="p1.php">Journal</a>
            <a href="company.php">Our Story</a>
            <a href="product.php">Collection</a>
            <a href="gift.php">Gift Set</a>
            <a href="message.php">Contact</a>
        </div>
        <div class="nav-icons">
            <a href="cart.php" class="cart-btn" title="Cart">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="cart-badge"><?php echo (int)$cartCount; ?></span>
            </a>
        </div>
    </div>
</nav>

<!-- Page hero -->
<section class="page-hero">
    <div class="container">
        <h1>Checkout</h1>
        <p>Confirm your order details and delivery information. We’ll prepare your coffee with care.</p>
        <div class="crumb">
            <a href="index.php">Home</a> / <a href="product.php">Collection</a> / Checkout
        </div>
    </div>
</section>

<main class="container">
    <div class="checkout-wrap">

        <!-- Left: Product -->
        <section class="card">
            <div class="product-img">
                <img src="<?php echo h($product['image']); ?>"
                     alt="<?php echo h($product['name']); ?>"
                     loading="lazy"
                     onerror="this.onerror=null;this.src='<?php echo h($defaultImg); ?>';">
            </div>
            <div class="card-pad">
                <div class="p-title"><?php echo h($product['name']); ?></div>
                <div class="p-desc"><?php echo h($product['description']); ?></div>
                <div class="p-price">¥<?php echo number_format((float)$product['price'], 2); ?></div>

                <div class="qty">
                    <label>Quantity</label>
                    <div class="qty-controls">
                        <button class="qty-btn" id="decreaseBtn" type="button"><i class="fa-solid fa-minus"></i></button>
                        <input class="qty-input" id="quantityInput" type="number" value="1" min="1" max="99">
                        <button class="qty-btn" id="increaseBtn" type="button"><i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>

                <div class="side-actions">
                    <a href="product.php" class="btn btn-outline btn-full"><i class="fa-solid fa-arrow-left"></i> Back</a>
                    <a href="cart.php" class="btn btn-outline btn-full"><i class="fa-solid fa-bag-shopping"></i> Cart</a>
                </div>
            </div>
        </section>

        <!-- Right: Form -->
        <section class="card">
            <div class="card-pad">
                <div class="form-title">Delivery Details</div>
                <div class="hint">Please fill in accurate information to avoid delivery delays.</div>

                <?php if (!empty($orderError)) : ?>
                    <div class="error-box">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <div><?php echo h($orderError); ?></div>
                    </div>
                <?php endif; ?>

                <form id="checkoutForm" method="POST" action="">
                    <input type="hidden" name="submit_order" value="1">
                    <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                    <input type="hidden" name="quantity" id="formQuantity" value="1">

                    <div class="field">
                        <label for="name">Recipient Name *</label>
                        <input id="name" name="name" type="text" required
                               value="<?php echo isset($_POST['name']) ? h($_POST['name']) : ''; ?>"
                               placeholder="Your full name">
                    </div>

                    <div class="field">
                        <label for="phone">Phone Number *</label>
                        <input id="phone" name="phone" type="tel" required
                               value="<?php echo isset($_POST['phone']) ? h($_POST['phone']) : ''; ?>"
                               placeholder="e.g., +60 12-345 6789">
                    </div>

                    <div class="field">
                        <label for="address">Delivery Address *</label>
                        <input id="address" name="address" type="text" required
                               value="<?php echo isset($_POST['address']) ? h($_POST['address']) : ''; ?>"
                               placeholder="State / City / Street / Unit No.">
                    </div>

                    <div class="field">
                        <label for="payment">Payment Method *</label>
                        <select id="payment" name="payment" required>
                            <option value="" disabled <?php echo !isset($_POST['payment']) ? 'selected' : ''; ?>>Select a method</option>
                            <option value="wechat" <?php echo (isset($_POST['payment']) && $_POST['payment'] === 'wechat') ? 'selected' : ''; ?>>WeChat Pay</option>
                            <option value="alipay" <?php echo (isset($_POST['payment']) && $_POST['payment'] === 'alipay') ? 'selected' : ''; ?>>Alipay</option>
                            <option value="card"   <?php echo (isset($_POST['payment']) && $_POST['payment'] === 'card') ? 'selected' : ''; ?>>Card</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="remark">Order Notes</label>
                        <input id="remark" name="remark" type="text"
                               value="<?php echo isset($_POST['remark']) ? h($_POST['remark']) : ''; ?>"
                               placeholder="Any special instructions? (optional)">
                    </div>

                    <div class="summary">
                        <div class="sum-row">
                            <span><?php echo h($product['name']); ?></span>
                            <span>¥<?php echo number_format((float)$product['price'], 2); ?></span>
                        </div>
                        <div class="sum-row">
                            <span>Quantity</span>
                            <span id="summaryQuantity">1</span>
                        </div>
                        <div class="sum-row">
                            <span>Shipping</span>
                            <span>¥0.00</span>
                        </div>
                        <div class="sum-total">
                            <span>Total</span>
                            <span id="totalPrice">¥<?php echo number_format((float)$product['price'], 2); ?></span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-solid btn-full" style="margin-top:18px;">
                        <i class="fa-solid fa-check"></i> Place Order
                    </button>
                </form>
            </div>
        </section>

    </div>
</main>

<!-- Success modal -->
<div class="modal" id="successModal">
    <div class="modal-card">
        <div class="modal-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div class="modal-title">Order Confirmed</div>
        <div class="modal-text">Thank you! We’ll arrange your delivery shortly.</div>
        <?php if ($orderSuccess) : ?>
            <div class="order-no">Order No: <?php echo h($orderNo); ?></div>
        <?php endif; ?>
        <button class="btn btn-solid" id="closeModalBtn" type="button">Done</button>
    </div>
</div>

<footer class="site-footer">
    <div class="container">
        <p>&copy; 2025 <?php echo h($siteName); ?> Specialty Coffee Roasters. All Rights Reserved.</p>
        <p style="margin-top:10px; font-size:12px; opacity:.55;">Crafting moments of clarity, one cup at a time.</p>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const decreaseBtn     = document.getElementById('decreaseBtn');
    const increaseBtn     = document.getElementById('increaseBtn');
    const quantityInput   = document.getElementById('quantityInput');
    const formQuantity    = document.getElementById('formQuantity');
    const summaryQuantity = document.getElementById('summaryQuantity');
    const totalPrice      = document.getElementById('totalPrice');
    const productPrice    = <?php echo (float)$product['price']; ?>;

    function updateQuantityAndPrice() {
        let q = parseInt(quantityInput.value);
        if (isNaN(q)) q = 1;
        q = Math.max(1, Math.min(99, q));

        quantityInput.value = q;
        formQuantity.value = q;
        summaryQuantity.textContent = q;

        totalPrice.textContent = '¥' + (productPrice * q).toFixed(2);
        decreaseBtn.disabled = q <= 1;
    }

    decreaseBtn.addEventListener('click', function() {
        quantityInput.value = parseInt(quantityInput.value || '1') - 1;
        updateQuantityAndPrice();
    });

    increaseBtn.addEventListener('click', function() {
        quantityInput.value = parseInt(quantityInput.value || '1') + 1;
        updateQuantityAndPrice();
    });

    quantityInput.addEventListener('input', updateQuantityAndPrice);
    quantityInput.addEventListener('change', updateQuantityAndPrice);
    updateQuantityAndPrice();

    // Confirm submit
    const checkoutForm = document.getElementById('checkoutForm');
    checkoutForm.addEventListener('submit', function(e) {
        const name    = document.getElementById('name').value.trim();
        const phone   = document.getElementById('phone').value.trim();
        const address = document.getElementById('address').value.trim();
        const payment = document.getElementById('payment').value;
        if (!name || !phone || !address || !payment) return;

        const q = parseInt(quantityInput.value || '1');
        const total = (productPrice * q).toFixed(2);

        const msg =
`Confirm your purchase?

Product: <?php echo addslashes($product['name']); ?>

Quantity: ${q}
Total: ¥${total}

Address: ${address}
Phone: ${phone}`;

        if (!confirm(msg)) e.preventDefault();
    });

    // Success modal
    const successModal = document.getElementById('successModal');
    const closeModalBtn = document.getElementById('closeModalBtn');

    <?php if ($orderSuccess) : ?>
        successModal.classList.add('active');
    <?php endif; ?>

    closeModalBtn.addEventListener('click', function() {
        successModal.classList.remove('active');
        setTimeout(() => window.location.href = 'index.php', 250);
    });

    successModal.addEventListener('click', function(e) {
        if (e.target === successModal) successModal.classList.remove('active');
    });
});
</script>

</body>
</html>
