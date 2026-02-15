<?php
session_start();
require 'config.php';

$siteName = "Cup of Light";
$contactInfo = [
    'phone' => '+86 400-888-9999',
    'email' => 'info@cupoflight.com',
    'time'  => 'Mon–Fri: 8:00–21:00 | Sat–Sun: 9:00–22:00'
];

$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

$formSuccess = false;
$formError = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($name === '' || $content === '') {
        $formError = 'Please provide at least your name and a message.';
    } else {
        $stmt = $mysqli->prepare("INSERT INTO messages (name, email, phone, subject, content) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssss", $name, $email, $phone, $subject, $content);
            if ($stmt->execute()) {
                $formSuccess = true;
                $_POST = []; // Clear inputs
            } else {
                $formError = 'Submission failed. Please try again later.';
            }
            $stmt->close();
        } else {
            $formError = 'System error. Please try again later.';
        }
    }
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
    <title>Contact Us | <?php echo h($siteName); ?> - Specialty Coffee</title>
    <!-- Google Fonts: Consistent with Home & Auth -->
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
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); color: var(--brand-dark); line-height: 1.7; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 25px; }

        /* --- Header Styles (Internal Mock) --- */
        .header-top { background: var(--brand-dark); color: #aaa; font-size: 11px; padding: 10px 0; letter-spacing: 1px; text-transform: uppercase; }
        .header-top-content { display: flex; justify-content: space-between; align-items: center; }
        .header-top-left span { margin-right: 25px; }
        .header-top-left i { color: var(--brand-gold); margin-right: 6px; }
        .user-entry a { color: #fff; text-decoration: none; margin-left: 15px; }
        
        .navbar { background: var(--white); padding: 25px 0; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .navbar-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: var(--brand-dark); text-decoration: none; }
        .logo span { color: var(--brand-gold); }
        .nav-menu a { text-decoration: none; color: var(--brand-dark); margin: 0 15px; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 1.5px; }
        .nav-cart { position: relative; font-size: 18px; color: var(--brand-dark); }

        /* --- Contact Page Styles --- */
        .contact-page { margin: 60px auto 100px; }
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-header h1 { font-family: 'Playfair Display', serif; font-size: 42px; margin-bottom: 10px; }
        .section-header p { color: var(--brand-grey); font-style: italic; max-width: 600px; margin: 0 auto; }

        .contact-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 40px; }
        
        .contact-form-box { background: var(--white); border: 1px solid rgba(0,0,0,0.05); padding: 45px; border-radius: 4px; box-shadow: 10px 10px 40px rgba(0,0,0,0.02); }
        .contact-info-box { background: var(--brand-dark); color: #fff; padding: 45px; border-radius: 4px; }

        .form-group { margin-bottom: 25px; }
        .form-label { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 600; margin-bottom: 8px; color: var(--brand-dark); }
        .form-label span { color: var(--brand-gold); }
        
        .form-input, .form-textarea { width: 100%; padding: 14px; border: 1px solid #e5e7eb; font-size: 14px; background: #fafafa; transition: var(--transition); }
        .form-textarea { min-height: 140px; resize: vertical; }
        .form-input:focus, .form-textarea:focus { outline: none; border-color: var(--brand-gold); background: #fff; box-shadow: 0 5px 15px rgba(197, 160, 89, 0.08); }

        .btn-submit { width: 100%; border: none; padding: 16px; background: var(--brand-dark); color: #fff; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: var(--transition); }
        .btn-submit:hover { background: var(--brand-gold); transform: translateY(-2px); }

        .alert { font-size: 14px; padding: 15px; border-radius: 2px; margin-bottom: 25px; border-left: 4px solid; }
        .alert-success { background: #f0fff4; color: #2f855a; border-color: #2f855a; }
        .alert-error { background: #fff5f5; color: #c53030; border-color: #c53030; }

        .info-title { font-family: 'Playfair Display', serif; font-size: 24px; margin-bottom: 25px; color: var(--brand-gold); }
        .info-list { list-style: none; }
        .info-list li { margin-bottom: 25px; font-size: 15px; display: flex; align-items: flex-start; gap: 15px; }
        .info-list i { color: var(--brand-gold); margin-top: 5px; font-size: 18px; }
        
        @media (max-width: 900px) { .contact-layout { grid-template-columns: 1fr; } .section-header h1 { font-size: 32px; } }
    </style>
</head>
<body>

<!-- Header (Mocked to show style consistency) -->
<div class="header-top">
    <div class="container header-top-content">
        <div class="header-top-left">
            <span><i class="fa-solid fa-phone"></i> <?php echo h($contactInfo['phone']); ?></span>
            <span><i class="fa-solid fa-envelope"></i> <?php echo h($contactInfo['email']); ?></span>
            <span><i class="fa-solid fa-clock"></i> <?php echo h($contactInfo['time']); ?></span>
        </div>
        <div class="user-entry">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <span style="margin-right:15px;">Welcome, <?php echo h($_SESSION['username']); ?></span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Sign In</a>
                <a href="register.php">Register</a>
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
            <a href="gift.php">Gift Box</a>
            <a href="message.php">Contact</a>
        </div>
        <div class="nav-cart">
            <a href="cart.php" style="text-decoration:none; color:inherit;"><i class="fa-solid fa-bag-shopping"></i> <span class="cart-count"><?php echo $cartCount; ?></span></a>
        </div>
    </div>
</nav>

<main class="container contact-page">
    <header class="section-header">
        <h1>Contact Us</h1>
        <p>Whether you have a question about wholesale, partnerships, or our blends, we're here to help you find your cup of light.</p>
    </header>

    <div class="contact-layout">
        <!-- Message Form -->
        <div class="contact-form-box">
            <?php if ($formSuccess): ?>
                <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Your message has been sent successfully. We will get back to you shortly.</div>
            <?php endif; ?>
            <?php if ($formError): ?>
                <div class="alert alert-error"><i class="fa-solid fa-exclamation-circle"></i> <?php echo h($formError); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label class="form-label">Full Name <span>*</span></label>
                    <input type="text" name="name" class="form-input" placeholder="e.g. John Doe"
                           value="<?php echo isset($_POST['name']) ? h($_POST['name']) : ''; ?>">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-input" placeholder="email@example.com"
                               value="<?php echo isset($_POST['email']) ? h($_POST['email']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-input" placeholder="+86..."
                               value="<?php echo isset($_POST['phone']) ? h($_POST['phone']) : ''; ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-input" placeholder="How can we help?"
                           value="<?php echo isset($_POST['subject']) ? h($_POST['subject']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Message Content <span>*</span></label>
                    <textarea name="content" class="form-textarea" placeholder="Type your message here..."><?php
                        echo isset($_POST['content']) ? h($_POST['content']) : '';
                    ?></textarea>
                </div>
                <button type="submit" class="btn-submit">Send Message</button>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="contact-info-box">
            <h3 class="info-title">Connect with Us</h3>
            <ul class="info-list">
                <li>
                    <i class="fa-solid fa-phone-volume"></i>
                    <div>
                        <strong>Phone</strong><br>
                        <?php echo h($contactInfo['phone']); ?>
                    </div>
                </li>
                <li>
                    <i class="fa-solid fa-envelope-open-text"></i>
                    <div>
                        <strong>Email</strong><br>
                        <?php echo h($contactInfo['email']); ?>
                    </div>
                </li>
                <li>
                    <i class="fa-solid fa-clock"></i>
                    <div>
                        <strong>Business Hours</strong><br>
                        <?php echo h($contactInfo['time']); ?>
                    </div>
                </li>
                <li>
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <strong>Experience Center</strong><br>
                        Suite 1788, Nanjing West Road, Jing'an District, Shanghai (Example)
                    </div>
                </li>
            </ul>
            <p style="font-size:13px; color:#aaa; margin-top:30px; line-height:1.6;">
                Our dedicated support team will review and respond to your inquiry within 24 business hours.
            </p>
        </div>
    </div>
</main>

<footer style="background:#111; color:#666; padding:40px 0; text-align:center;">
    <div class="container">
        <p>© 2025 <?php echo h($siteName); ?>. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
