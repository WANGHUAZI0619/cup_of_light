<?php
session_start();
require __DIR__ . '/config.php';

$siteName = "Cup of Light";
$contactInfo = [
    'phone' => '+86 400-888-9999',
    'email' => 'info@cupoflight.com',
    'time'  => 'Mon–Fri: 8:00–21:00 | Sat–Sun: 9:00–22:00'
];

$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$defaultImg = 'assets/placeholder.png';
$heroImg = 'uploads/caffee.jpg'; 

if (!file_exists(__DIR__ . '/' . $heroImg)) {
    $heroImg = $defaultImg;
}

$featured = [];
$sql = "SELECT id, name, image, description, price FROM products WHERE status = 1 ORDER BY created_at DESC, id DESC LIMIT 3";
$res = $mysqli->query($sql);
if ($res) {
    $featured = $res->fetch_all(MYSQLI_ASSOC);
    $res->free();
}

function h($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | <?php echo h($siteName); ?> - Specialty Coffee</title>
    <!-- Google Fonts -->
    <link href="fonts.googleapis.com" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="cdnjs.cloudflare.com">
    
    <style>
        :root {
            --brand-gold: #c5a059;
            --brand-dark: #1a1a1a;
            --brand-grey: #666;
            --brand-light: #fdfdfd;
            --white: #ffffff;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: #fcfcfc; color: var(--brand-dark); line-height: 1.7; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 25px; }

        /* Top Bar */
        .top-bar { background: var(--brand-dark); color: #aaa; font-size: 12px; padding: 10px 0; font-weight: 300; letter-spacing: 0.5px; }
        .top-bar-content { display: flex; justify-content: space-between; align-items: center; }
        .top-info span { margin-right: 25px; }
        .top-info i { color: var(--brand-gold); margin-right: 6px; }
        .user-links a { color: #fff; text-decoration: none; margin-left: 18px; transition: var(--transition); }
        .user-links a:hover { color: var(--brand-gold); }

        /* Navbar */
        .navbar { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 20px 0; position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid rgba(0,0,0,0.05); }
        .nav-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; letter-spacing: -0.5px; }
        .logo span { color: var(--brand-gold); }
        .nav-links a { text-decoration: none; color: var(--brand-dark); margin: 0 15px; font-size: 14px; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; transition: var(--transition); }
        .nav-links a:hover { color: var(--brand-gold); }
        .nav-icons { display: flex; align-items: center; gap: 20px; }
        .cart-btn { position: relative; font-size: 20px; color: var(--brand-dark); text-decoration: none; }
        .cart-badge { position: absolute; -10px; right: -12px; background: var(--brand-gold); color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 50%; }

        /* Hero Section */
        .hero { padding: 100px 0; background: #f8f8f6; overflow: hidden; }
        .hero-flex { display: flex; align-items: center; gap: 60px; }
        .hero-content { flex: 1; }
        .hero-tagline { color: var(--brand-gold); text-transform: uppercase; letter-spacing: 3px; font-size: 13px; font-weight: 600; margin-bottom: 15px; display: block; }
        .hero-content h1 { font-family: 'Playfair Display', serif; font-size: 56px; line-height: 1.1; margin-bottom: 25px; color: #111; }
        .hero-content p { font-size: 18px; color: var(--brand-grey); margin-bottom: 40px; max-width: 500px; }
        
        .btn { padding: 16px 35px; border-radius: 4px; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-block; transition: var(--transition); letter-spacing: 1px; }
        .btn-solid { background: var(--brand-dark); color: #fff; }
        .btn-solid:hover { background: var(--brand-gold); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .btn-outline { border: 1px solid var(--brand-dark); color: var(--brand-dark); margin-left: 15px; }
        .btn-outline:hover { background: var(--brand-dark); color: #fff; }

        .hero-visual { flex: 1; position: relative; }
        .hero-visual img { width: 100%; border-radius: 2px; box-shadow: 30px 30px 0px rgba(197, 160, 89, 0.1); }

        /* Featured Section */
        .section-header { text-align: center; margin: 90px 0 60px; }
        .section-header h2 { font-family: 'Playfair Display', serif; font-size: 38px; margin-bottom: 15px; }
        .section-header p { color: var(--brand-grey); font-style: italic; }

        .products-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; margin-bottom: 100px; }
        .product-item { background: var(--white); transition: var(--transition); border-bottom: 1px solid transparent; }
        .product-item:hover { transform: translateY(-10px); }
        .img-wrapper { height: 380px; overflow: hidden; margin-bottom: 25px; background: #eee; }
        .img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.8s ease; }
        .product-item:hover .img-wrapper img { transform: scale(1.1); }
        
        .product-info h3 { font-family: 'Playfair Display', serif; font-size: 22px; margin-bottom: 10px; }
        .product-info p { font-size: 14px; color: var(--brand-grey); margin-bottom: 15px; height: 44px; overflow: hidden; }
        .price { font-size: 20px; font-weight: 600; color: var(--brand-gold); margin-bottom: 20px; display: block; }
        .view-btn { text-transform: uppercase; font-size: 12px; letter-spacing: 2px; color: var(--brand-dark); text-decoration: none; font-weight: 700; border-bottom: 2px solid var(--brand-gold); padding-bottom: 4px; }

        /* Gift Box Section */
        .gift-banner { background: var(--brand-dark); color: #fff; padding: 80px; text-align: center; border-radius: 4px; margin-bottom: 100px; }
        .gift-banner h2 { font-family: 'Playfair Display', serif; font-size: 40px; margin-bottom: 20px; }
        .gift-banner p { margin-bottom: 35px; opacity: 0.8; max-width: 600px; margin-left: auto; margin-right: auto; }

        /* Footer */
        .site-footer { background: #111; color: #666; padding: 60px 0; text-align: center; font-size: 14px; border-top: 1px solid #222; }

        @media (max-width: 992px) {
            .hero-flex { flex-direction: column; text-align: center; }
            .products-grid { grid-template-columns: 1fr 1fr; }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>

<!-- Top Information -->
<div class="top-bar">
    <div class="container top-bar-content">
        <div class="top-info">
            <span><i class="fa-solid fa-phone"></i> <?php echo h($contactInfo['phone']); ?></span>
            <span><i class="fa-solid fa-envelope"></i> <?php echo h($contactInfo['email']); ?></span>
            <span><i class="fa-solid fa-clock"></i> <?php echo h($contactInfo['time']); ?></span>
        </div>
        <div class="user-links">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <span>Welcome, <?php echo h($_SESSION['username']); ?></span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Sign In</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
            <a href="admin/login.php" target="_blank" style="color: var(--brand-gold);"><i class="fa-solid fa-lock"></i> Admin</a>
        </div>
    </div>
</div>

<!-- Navigation -->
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
            <a href="cart.php" class="cart-btn">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="cart-badge"><?php echo (int)$cartCount; ?></span>
            </a>
        </div>
    </div>
</nav>

<!-- Hero Banner -->
<section class="hero">
    <div class="container hero-flex">
        <div class="hero-content">
            <span class="hero-tagline">Premium Coffee Experience</span>
            <h1>Awaken Your Senses with Every Sip</h1>
            <p>We source the finest beans from around the globe, roasted to perfection to bring a "cup of light" into your daily ritual.</p>
            <div class="hero-cta">
                <a href="product.php" class="btn btn-solid">Shop Collection</a>
                <a href="#gift" class="btn btn-outline">Gift Builder</a>
            </div>
        </div>
        <div class="hero-visual">
            <img src="<?php echo h($heroImg); ?>" alt="Premium Coffee" 
                 onerror="this.onerror=null;this.src='<?php echo h($defaultImg); ?>';" />
        </div>
    </div>
</section>

<!-- Main Content -->
<main class="container">
    <header class="section-header">
        <h2>Seasonal Favorites</h2>
        <p>Explore our most loved blends and single-origin beans</p>
    </header>

    <div class="products-grid">
        <?php if (empty($featured)): ?>
            <div style="grid-column: 1/-1; text-align:center; padding: 50px; background: #fff;">
                <p>No products available at the moment. Please check back later.</p>
            </div>
        <?php else: ?>
            <?php foreach ($featured as $p): ?>
                <?php
                    $img = $p['image'] ?? '';
                    if (!$img || !file_exists(__DIR__ . '/' . $img)) { $img = $defaultImg; }
                    $desc = !empty($p['description']) ? trim($p['description']) : 'Exquisite coffee beans with a balanced profile and rich aroma.';
                    $price = number_format((float)$p['price'], 2);
                ?>
                <article class="product-item">
                    <div class="img-wrapper">
                        <img src="<?php echo h($img); ?>" alt="<?php echo h($p['name']); ?>"
                             onerror="this.onerror=null;this.src='<?php echo h($defaultImg); ?>';" />
                    </div>
                    <div class="product-info">
                        <h3><?php echo h($p['name']); ?></h3>
                        <p><?php echo h($desc); ?></p>
                        <span class="price">$<?php echo $price; ?></span>
                        <a href="product.php" class="view-btn">Discover More</a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Gift Section -->
    <section id="gift" class="gift-banner">
        <h2>Personalized Gift Boxes</h2>
        <p>Choose your favorite beans and accessories to create a unique gift for yourself or someone special.</p>
        <a href="gift.php" class="btn btn-solid" style="background: var(--brand-gold);">Start Customizing</a>
    </section>
</main>

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <p>&copy; 2025 <?php echo h($siteName); ?> Specialty Coffee Roasters. All Rights Reserved.</p>
        <p style="margin-top: 10px; font-size: 12px; opacity: 0.5;">Crafting moments of clarity, one cup at a time.</p>
    </div>
</footer>

</body>
</html>
