<?php
if (!isset($siteName)) $siteName = "Cup of Light";
if (!isset($cartCount)) $cartCount = 0;
?>

<!-- 引入一致的字体（如果主页面没引入的话） -->
<link href="fonts.googleapis.com" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="cdnjs.cloudflare.com">

<style>
    :root {
        --brand-gold: #c5a059;
        --brand-dark: #1a1a1a;
        --brand-grey: #666;
        --white: #ffffff;
        --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    /* --- Top Info Bar --- */
    .header-top {
        background: var(--brand-dark);
        color: #aaa;
        font-size: 11px;
        padding: 10px 0;
        letter-spacing: 1px;
        text-transform: uppercase;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .header-top-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .header-top-left span {
        margin-right: 25px;
    }
    .header-top-left i {
        color: var(--brand-gold);
        margin-right: 6px;
    }
    .header-top-right a {
        color: #fff;
        text-decoration: none;
        margin-left: 15px;
        transition: var(--transition);
    }
    .header-top-right a:hover {
        color: var(--brand-gold);
    }

    /* --- Navigation Bar --- */
    .navbar {
        background: var(--white);
        padding: 25px 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }
    .navbar-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .logo {
        font-family: 'Playfair Display', serif;
        font-size: 26px;
        font-weight: 700;
        color: var(--brand-dark);
        text-decoration: none;
        letter-spacing: -0.5px;
    }
    .logo span {
        color: var(--brand-gold);
    }

    .nav-menu {
        display: flex;
        gap: 30px;
    }
    .nav-menu a {
        text-decoration: none;
        color: var(--brand-dark);
        font-size: 13px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        transition: var(--transition);
        position: relative;
    }
    .nav-menu a:after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 1px;
        background: var(--brand-gold);
        transition: var(--transition);
    }
    .nav-menu a:hover {
        color: var(--brand-gold);
    }
    .nav-menu a:hover:after {
        width: 100%;
    }

    .nav-icons {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .nav-cart {
        position: relative;
        text-decoration: none;
        color: var(--brand-dark);
        font-size: 18px;
        transition: var(--transition);
    }
    .nav-cart:hover {
        color: var(--brand-gold);
    }
    .cart-count {
        position: absolute;
        top: -8px;
        right: -10px;
        background: var(--brand-gold);
        color: #fff;
        font-size: 9px;
        padding: 2px 6px;
        border-radius: 50px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .header-top-left { display: none; }
        .nav-menu { display: none; } /* 移动端建议配合汉堡菜单按钮 */
    }
</style>

<!-- Header Structure -->
<header>
    <div class="header-top">
        <div class="container header-top-content">
            <div class="header-top-left">
                <span><i class="fa-solid fa-phone"></i> +86 400-888-9999</span>
                <span><i class="fa-solid fa-envelope"></i> info@cupoflight.com</span>
                <span><i class="fa-solid fa-clock"></i> Mon–Sun 8:00–22:00</span>
            </div>

            <div class="header-top-right">
                <?php if (empty($_SESSION['user_id'])): ?>
                    <div class="user-entry">
                        <a href="login.php">Sign In</a>
                        <a href="register.php" style="border: 1px solid var(--brand-gold); padding: 4px 12px; border-radius: 2px;">Join Now</a>
                    </div>
                <?php else: ?>
                    <div class="user-entry">
                        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                    </div>
                <?php endif; ?>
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
                <a href="index.php#gift">Gift Box</a>
                <a href="message.php">Contact</a>
            </div>

            <div class="nav-icons">
                <a href="cart.php" class="nav-cart">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="cart-count"><?php echo (int)$cartCount; ?></span>
                </a>
            </div>
        </div>
    </nav>
</header>
