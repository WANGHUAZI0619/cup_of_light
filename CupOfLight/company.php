<?php
session_start();
require 'config.php';

$siteName = "Cup of Light";
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Story | <?php echo $siteName; ?> - Crafting Moments of Light</title>
    <!-- Fonts & Icons -->
    <link href="fonts.googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="cdnjs.cloudflare.com">
    
    <style>
        :root {
            --brand-gold: #c5a059;
            --brand-dark: #1a1a1a;
            --brand-grey: #666;
            --bg-light: #fcfcfc;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--brand-dark);
            line-height: 1.8;
        }

        .story-wrapper {
            max-width: 800px;
            margin: 80px auto 120px;
            padding: 0 20px;
        }

        .story-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .story-tagline {
            color: var(--brand-gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 13px;
            font-weight: 600;
            display: block;
            margin-bottom: 15px;
        }

        .story-title {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            margin-bottom: 30px;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .story-text {
            color: var(--brand-grey);
            font-size: 17px;
            margin-bottom: 35px;
            font-weight: 400;
        }

        .story-highlight {
            background: #fff;
            padding: 40px;
            border-left: 3px solid var(--brand-gold);
            box-shadow: 10px 10px 40px rgba(0,0,0,0.03);
            margin: 50px 0;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-style: italic;
            color: var(--brand-dark);
            line-height: 1.5;
        }

        .philosophy-list {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }

        .philosophy-list li {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            font-size: 15px;
            display: flex;
            align-items: center;
        }

        .philosophy-list li i {
            color: var(--brand-gold);
            margin-right: 12px;
            font-size: 12px;
        }

        .sub-heading {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin-bottom: 20px;
            color: var(--brand-dark);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .story-title { font-size: 32px; }
            .philosophy-list { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<?php include __DIR__.'/header.php'; ?>

<main class="container">
    <div class="story-wrapper">
        
        <header class="story-header">
            <span class="story-tagline">Est. 2020</span>
            <h1 class="story-title">Crafting Moments of Light</h1>
        </header>

        <p class="story-text">
            Founded in 2020, <strong>Cup of Light</strong> is a contemporary specialty coffee brand born from a simple desire: to make every cup of coffee a "beam of light" in daily life—warm, delicate, and restorative.
        </p>

        <div class="story-highlight">
            "Return coffee to its true essence; return life to its elegant simplicity."
        </div>

        <h2 class="sub-heading">Our Philosophy</h2>
        <ul class="philosophy-list">
            <li><i class="fa-solid fa-check"></i> Sourcing Premium Beans</li>
            <li><i class="fa-solid fa-check"></i> Promoting Coffee Culture</li>
            <li><i class="fa-solid fa-check"></i> Sustainable & Nature-friendly</li>
            <li><i class="fa-solid fa-check"></i> Aesthetically Minded Designs</li>
            <li><i class="fa-solid fa-check"></i> Human-centric Service</li>
            <li><i class="fa-solid fa-check"></i> Craftsmanship in Every Roast</li>
        </ul>

        <h2 class="sub-heading">Our Journey</h2>
        <p class="story-text">
            What began as a boutique roasting studio has blossomed into a multi-city experience. Today, Cup of Light bridges the gap between our curated online boutique and physical concept stores across the country. We continue to explore the infinite possibilities of the bean, ensuring that beauty is discovered in every ordinary moment.
        </p>

        <h2 class="sub-heading">Vision for 2025 and Beyond</h2>
        <p class="story-text">
            As we move through 2025, our mission is to expand our footprint further, building a global community for coffee enthusiasts who seek a purer, more therapeutic flavor experience. We are not just serving coffee; we are building a culture of clarity.
        </p>

    </div>
</main>

<?php include __DIR__.'/footer.php'; ?>

</body>
</html>

