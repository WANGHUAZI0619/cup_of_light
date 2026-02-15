<?php
session_start();

require 'config.php';

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    die('DEBUG: $mysqli is not defined. Please check if config.php exists and the path is correct.');
}

$siteName = "Cup of Light";
$contactInfo = [
    'phone' => '+86 400-888-9999',
    'email' => 'info@cupoflight.com',
    'time'  => 'Mon–Fri: 8:00–21:00 | Sat–Sun: 9:00–22:00'
];

$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

$result = $mysqli->query("SELECT id, name, image, description, price FROM products WHERE status = 1 ORDER BY id ASC");

$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $result->free();
}

// Helper function for escaping HTML
function h($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collection | <?php echo h($siteName); ?> - Specialty Coffee</title>
    <!-- Fonts & Icons (Consistent with other pages) -->
    <link href="fonts.googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="cdnjs.cloudflare.com">
    
    <style>
        :root {
            --brand-gold: #c5a059;
            --brand-dark: #1a1a1a;
            --brand-grey: #666;
            --brand-light: #fcfcfc;
            --white: #ffffff;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--brand-light); 
            color: var(--brand-dark);
            line-height: 1.7;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 25px; }

        /* General Header/Footer styles (assuming included via PHP) */
        /* If header.php/footer.php are included, these will override/complement */

        /* Header Top Bar (as in previous response) */
        .header-top { background: var(--brand-dark); color: #aaa; font-size: 11px; padding: 10px 0; letter-spacing: 1px; text-transform: uppercase; }
        .header-top-content { display: flex; justify-content: space-between; align-items: center; }
        .header-top-left span { margin-right: 25px; }
        .header-top-left i { color: var(--brand-gold); margin-right: 6px; }
        .user-entry a { color: #fff; text-decoration: none; margin-left: 15px; transition: var(--transition); }
        .user-entry a:hover { color: var(--brand-gold); }

        /* Navbar (as in previous response) */
        .navbar { background: var(--white); padding: 25px 0; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .navbar-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: var(--brand-dark); }
        .logo span { color: var(--brand-gold); }
        .nav-menu a { text-decoration: none; color: var(--brand-dark); margin: 0 15px; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 1.5px; }
        .nav-cart { position: relative; font-size: 18px; }
        .nav-cart a { color: inherit; text-decoration: none; }
        .cart-count { position: absolute; top: -8px; right: -10px; background: var(--brand-gold); color: #fff; font-size: 9px; padding: 2px 6px; border-radius: 50px; }


        /* Main Content Styling */
        .section-title { 
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            margin-top: 60px;
            margin-bottom: 10px;
            text-align: center;
        }
        .section-subtitle {
            text-align: center;
            color: var(--brand-grey);
            margin-bottom: 60px;
            font-style: italic;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-bottom: 100px;
        }

        .product-card {
            background: var(--white);
            border: 1px solid rgba(0,0,0,0.05);
            padding: 30px;
            text-align: center;
            transition: var(--transition);
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        }

        .product-img {
            height: 300px;
            margin-bottom: 25px;
            overflow: hidden;
        }
        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .product-card p {
            font-size: 14px;
            color: var(--brand-grey);
            margin-bottom: 20px;
            min-height: 40px;
            overflow: hidden;
        }

        .product-price {
            font-size: 24px;
            font-weight: 600;
            color: var(--brand-gold);
            margin-bottom: 25px;
        }

        .product-actions a {
            display: block;
            width: 100%;
            padding: 12px;
            margin-bottom: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition);
        }

        .btn-outline {
            border: 1px solid var(--brand-dark);
            color: var(--brand-dark);
        }
        .btn-outline:hover {
            background: var(--brand-dark);
            color: var(--white);
        }

        .btn-primary {
            background: var(--brand-gold);
            color: var(--white);
            border: 1px solid var(--brand-gold);
        }
        .btn-primary:hover {
            background: #b59150;
        }


        /* Footer (as in previous response) */
        .footer { background: var(--brand-dark); color: var(--brand-grey); padding: 40px 0; text-align: center; }
        .footer p { font-size: 14px; }

    </style>
</head>
<body>

<!-- Header Start -->
<div class="header-top">
    <div class="container header-top-content">
        <div class="header-top-left">
            <span><i class="fa-solid fa-phone"></i> <?php echo h($contactInfo['phone']); ?></span>
            <span><i class="fa-solid fa-envelope"></i> <?php echo h($contactInfo['email']); ?></span>
            <span><i class="fa-solid fa-clock"></i> <?php echo h($contactInfo['time']); ?></span>
        </div>
        <div class="user-entry">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <span>Welcome, <?php echo h($_SESSION['username']); ?></span>
                <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            <?php else: ?>
                <a href="login.php">Sign In</a>
                <a href="register.php" style="border: 1px solid var(--brand-gold); padding: 4px 12px; border-radius: 2px;">Join Now</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<nav class="navbar">
    <div class="container navbar-content">
        <div class="logo">Cup of <span>Light</span></div>
        <div class="nav-menu">
            <a href="index.php">Home</a>
            <a href="p1.php">Journal</a>
            <a href="company.php">Our Story</a>
            <a href="product.php">Collection</a>
            <a href="gift.php">Gift Box</a>
            <a href="message.php">Contact</a>
        </div>
        <div class="nav-cart">
            <a href="cart.php">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="cart-count"><?php echo (int)$cartCount; ?></span>
            </a>
        </div>
    </div>
</nav>
<!-- Header End -->


<main class="container">
    <h1 class="section-title">Our Collection</h1>
    <p class="section-subtitle">A curated selection of specialty coffee beans from around the world.</p>

    <div class="product-list">
        <?php foreach ($products as $p): ?>
            <div class="product-card">
                <div class="product-img">
                    <img src="<?php echo h($p['image']); ?>" 
                         alt="<?php echo h($p['name']); ?>"
                         onerror="this.onerror=null;this.src='assets/placeholder.png';">
                </div>
                <h3><?php echo h($p['name']); ?></h3>
                <p><?php echo h($p['description']); ?></p>
                <div class="product-price">$<?php echo number_format($p['price'], 2); ?></div>
                <div class="product-actions">
                    <a href="cart.php?action=add&id=<?php echo $p['id']; ?>" class="btn-outline">
                        <i class="fa-solid fa-cart-plus"></i> Add to Cart
                    </a>
                    <a href="buy.php?product_id=<?php echo $p['id']; ?>" class="btn-primary">
                        Buy Now
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<!-- Footer Start -->
<footer class="footer">
    <div class="container">
        <p>© 2025 <?php echo h($siteName); ?>. All Rights Reserved.</p>
    </div>
</footer>
<!-- Footer End -->

</body>
</html>
