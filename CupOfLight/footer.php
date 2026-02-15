<style>
    :root {
        --brand-gold: #c5a059;
        --brand-dark: #111111;
        --brand-grey: #888888;
        --brand-light-grey: #333333;
        --white: #ffffff;
        --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .footer {
        background: var(--brand-dark);
        color: var(--brand-grey);
        padding: 80px 0 40px;
        font-family: 'Inter', sans-serif;
        border-top: 1px solid var(--brand-light-grey);
    }

    .footer-content {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1.2fr;
        gap: 60px;
        margin-bottom: 60px;
    }

    .footer-col h3 {
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        color: var(--white);
        margin-bottom: 25px;
        font-weight: 700;
    }

    .footer-col p {
        font-size: 14px;
        line-height: 1.8;
        color: var(--brand-grey);
    }

    .footer-menu {
        list-style: none;
        padding: 0;
    }

    .footer-menu li {
        margin-bottom: 15px;
        font-size: 14px;
    }

    .footer-menu li a {
        text-decoration: none;
        color: var(--brand-grey);
        transition: var(--transition);
        position: relative;
    }

    .footer-menu li a:hover {
        color: var(--brand-gold);
        padding-left: 5px;
    }

    .footer-menu i {
        color: var(--brand-gold);
        margin-right: 12px;
        width: 18px;
    }

    .footer-bottom {
        border-top: 1px solid var(--brand-light-grey);
        padding-top: 30px;
        text-align: center;
    }

    .footer-bottom p {
        font-size: 12px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            gap: 40px;
            text-align: center;
        }
        .footer-menu li i {
            margin-right: 8px;
        }
    }
</style>

<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <!-- Brand Column -->
            <div class="footer-col">
                <h3>Cup of Light</h3>
                <p>Crafting moments of clarity. May every aroma of our coffee become a shimmering beam of light in your daily life.</p>
                <div style="margin-top: 20px;">
                    <a href="#" style="color: var(--white); margin-right: 15px; font-size: 18px;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color: var(--white); margin-right: 15px; font-size: 18px;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="color: var(--white); font-size: 18px;"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <!-- Navigation Column -->
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul class="footer-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="p1.php">Journal & News</a></li>
                    <li><a href="company.php">Our Story</a></li>
                    <li><a href="product.php">Collection</a></li>
                    <li><a href="message.php">Contact Us</a></li>
                </ul>
            </div>

            <!-- Contact Column -->
            <div class="footer-col">
                <h3>Contact Info</h3>
                <ul class="footer-menu">
                    <li><i class="fas fa-phone"></i> +86 400-888-9999</li>
                    <li><i class="fas fa-envelope"></i> info@cupoflight.com</li>
                    <li><i class="fas fa-clock"></i> Mon–Sun: 8:00 – 22:00</li>
                    <li><i class="fas fa-location-dot"></i> 123 Coffee Ave, Roast City</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 Cup of Light. All Rights Reserved.</p>
        </div>
    </div>
</footer>
