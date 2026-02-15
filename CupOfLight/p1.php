<?php
session_start();
require 'config.php';

$siteName = "Cup of Light";
// Assuming you have a standard header/footer or global variables
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal | <?php echo $siteName; ?> - Specialty Coffee Stories</title>
    <!-- Google Fonts: Consistent with Index & Auth Pages -->
    <link href="fonts.googleapis.com" rel="stylesheet">
    <!-- Font Awesome -->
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
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--brand-dark);
            line-height: 1.7;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 25px; }

        /* Section Header Styles (Matching Index Page) */
        .section-header { text-align: center; margin: 80px 0 60px; }
        .section-header h1 { font-family: 'Playfair Display', serif; font-size: 42px; margin-bottom: 15px; }
        .section-header p { color: var(--brand-grey); font-style: italic; max-width: 600px; margin: 0 auto; }

        .news-container {
            margin: 0 auto 100px;
            max-width: 850px;
        }

        .news-item {
            background: var(--white);
            border: 1px solid rgba(0,0,0,0.05);
            padding: 40px;
            margin-bottom: 30px;
            transition: var(--transition);
            position: relative;
        }
        .news-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        }
        
        /* Decorative date badge */
        .news-date {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--brand-gold);
            font-weight: 600;
            display: block;
            margin-bottom: 15px;
        }

        .news-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--brand-dark);
            line-height: 1.3;
        }

        .news-desc {
            font-size: 16px;
            color: var(--brand-grey);
            margin-bottom: 25px;
        }

        .read-more {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--brand-dark);
            text-decoration: none;
            font-weight: 700;
            border-bottom: 2px solid var(--brand-gold);
            padding-bottom: 3px;
            transition: var(--transition);
        }
        .read-more:hover {
            color: var(--brand-gold);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .section-header h1 { font-size: 32px; }
            .news-item { padding: 30px 20px; }
        }
    </style>
</head>

<body>

<?php 
// Ensure your header.php uses the same styling as the Index page
include __DIR__.'/header.php'; 
?>

<main class="container">
    <header class="section-header">
        <h1>Journal & News</h1>
        <p>Stay updated with our latest collections, coffee culture insights, and brand announcements.</p>
    </header>

    <div class="news-container">

        <!-- News Item 1 -->
        <article class="news-item">
            <span class="news-date">November 15, 2025</span>
            <h2 class="news-title">New Arrival — The Floral Geisha Series</h2>
            <div class="news-desc">
                We are proud to introduce our Seasonal Floral Geisha Series. With elegant layers ranging from jasmine notes to bright citrus, it's the perfect choice for festive gifting.
            </div>
            <a href="#" class="read-more">Read Full Story</a>
        </article>

        <!-- News Item 2 -->
        <article class="news-item">
            <span class="news-date">October 10, 2025</span>
            <h2 class="news-title">Expansion Update: 10 New Experience Centers in 2026</h2>
            <div class="news-desc">
                To share the beauty of specialty coffee with more enthusiasts, we are excited to announce our nationwide expansion plan for the coming year.
            </div>
            <a href="#" class="read-more">Read Full Story</a>
        </article>

        <!-- News Item 3 -->
        <article class="news-item">
            <span class="news-date">August 20, 2025</span>
            <h2 class="news-title">Sustainability: Our Partnership with Local Coffee Farmers</h2>
            <div class="news-desc">
                Cup of Light remains committed to sustainable development. We have officially established long-term direct-trade partnerships with premium growers in the Yunnan highlands.
            </div>
            <a href="#" class="read-more">Read Full Story</a>
        </article>

    </div>
</main>

<?php 
// Ensure your footer.php matches the index footer
include __DIR__.'/footer.php'; 
?>

</body>
</html>
