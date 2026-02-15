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

// Fetch all products for selection
$products = [];
$result = $mysqli->query("SELECT id, name, image, description, price FROM products WHERE status = 1 ORDER BY id ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $result->free();
}

$giftSuccess = false;
$errorMsg = '';
$createdGiftId = null;
$totalAmount = 0;
$selectedItems = [];

// Handle Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_gift'])) {
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $quantities = $_POST['quantity'] ?? [];

    $totalAmount = 0;
    $selectedItems = [];

    foreach ($products as $p) {
        $pid = $p['id'];
        $qty = isset($quantities[$pid]) ? (int)$quantities[$pid] : 0;
        if ($qty > 0) {
            $sub = $p['price'] * $qty;
            $totalAmount += $sub;
            $selectedItems[] = [
                'product_id' => $pid,
                'name'       => $p['name'],
                'price'      => $p['price'],
                'quantity'   => $qty,
                'subtotal'   => $sub,
            ];
        }
    }

    if (empty($name)) {
        $errorMsg = 'Please enter the recipient\'s name.';
    } elseif (empty($phone)) {
        $errorMsg = 'Please enter a contact number.';
    } elseif (empty($address)) {
        $errorMsg = 'Please enter the shipping address.';
    } elseif (empty($selectedItems)) {
        $errorMsg = 'Please select at least one coffee item for your gift box.';
    }

    if (empty($errorMsg)) {
        $stmt = $mysqli->prepare("INSERT INTO gift_orders (customer_name, customer_phone, customer_address, message, total, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("ssssd", $name, $phone, $address, $message, $totalAmount);
            if ($stmt->execute()) {
                $createdGiftId = $stmt->insert_id;
                $stmt->close();

                $stmtItem = $mysqli->prepare("INSERT INTO gift_items (gift_order_id, product_id, quantity) VALUES (?, ?, ?)");
                foreach ($selectedItems as $item) {
                    $stmtItem->bind_param("iii", $createdGiftId, $item['product_id'], $item['quantity']);
                    $stmtItem->execute();
                }
                $stmtItem->close();
                $giftSuccess = true;
            } else {
                $errorMsg = 'Database error: Failed to save your order.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gift Builder | <?php echo $siteName; ?></title>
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
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--brand-dark); line-height: 1.6; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* Section Header */
        .gift-header { text-align: center; margin: 60px 0 40px; }
        .gift-header h1 { font-family: 'Playfair Display', serif; font-size: 42px; margin-bottom: 10px; }
        .gift-header p { color: var(--brand-grey); font-style: italic; }

        /* Layout */
        .gift-layout { display: grid; grid-template-columns: 1.6fr 1fr; gap: 30px; margin-bottom: 80px; align-items: start; }
        
        /* Product Selection Side */
        .gift-products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
        .gift-product-card { background: var(--white); border-radius: 4px; overflow: hidden; border: 1px solid rgba(0,0,0,0.05); transition: var(--transition); }
        .gift-product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .gift-product-card img { width: 100%; height: 180px; object-fit: cover; }
        .gift-product-body { padding: 20px; }
        .gift-product-name { font-family: 'Playfair Display', serif; font-size: 18px; margin-bottom: 6px; }
        .gift-product-desc { font-size: 13px; color: var(--brand-grey); height: 40px; overflow: hidden; margin-bottom: 15px; }
        .gift-product-price { color: var(--brand-gold); font-weight: 600; font-size: 16px; }

        /* Qty Controls */
        .gift-qty-row { display: flex; align-items: center; justify-content: space-between; padding-top: 15px; border-top: 1px solid #f0f0f0; }
        .gift-qty-row label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }
        .gift-qty-input { width: 60px; padding: 6px; border: 1px solid #ddd; text-align: center; border-radius: 2px; }

        /* Form Side */
        .gift-form-box { background: var(--white); padding: 40px; border: 1px solid rgba(0,0,0,0.05); position: sticky; top: 100px; }
        .gift-form-title { font-family: 'Playfair Display', serif; font-size: 24px; margin-bottom: 10px; }
        .gift-form-subtitle { font-size: 13px; color: var(--brand-grey); margin-bottom: 25px; }
        .gift-form-group { margin-bottom: 18px; }
        .gift-form-label { display: block; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; margin-bottom: 6px; }
        .gift-form-input, .gift-form-textarea { width: 100%; padding: 12px; border: 1px solid #e0e0e0; font-size: 14px; background: #fafafa; }
        .gift-form-input:focus { border-color: var(--brand-gold); outline: none; background: #fff; }

        /* Summary */
        .gift-summary { margin-top: 25px; padding-top: 20px; border-top: 2px solid #f8f8f8; }
        .gift-summary-total { font-size: 24px; font-weight: 700; color: var(--brand-gold); }

        /* Feedback */
        .alert { padding: 15px; border-radius: 2px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #fff5f5; color: #c53030; border-left: 4px solid #c53030; }
        .alert-success { background: #f0fff4; color: #2f855a; border-left: 4px solid #2f855a; }

        .btn-submit { width: 100%; padding: 16px; background: var(--brand-dark); color: #fff; border: none; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: var(--transition); }
        .btn-submit:hover { background: var(--brand-gold); transform: translateY(-2px); }

        @media (max-width: 900px) { .gift-layout { grid-template-columns: 1fr; } .gift-form-box { position: static; } }
    </style>
</head>
<body>

<?php include __DIR__.'/header.php'; ?>

<main class="container">
    <header class="gift-header">
        <h1>Bespoke Gift Builder</h1>
        <p>Curate your own perfect box of light. Select your beans and let us handle the heart.</p>
    </header>

    <form method="post" id="giftForm">
        <div class="gift-layout">
            <!-- Left: Selection -->
            <div class="gift-products-grid">
                <?php foreach ($products as $p): ?>
                    <div class="gift-product-card">
                        <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                        <div class="gift-product-body">
                            <h3 class="gift-product-name"><?php echo htmlspecialchars($p['name']); ?></h3>
                            <p class="gift-product-desc"><?php echo htmlspecialchars($p['description']); ?></p>
                            <span class="gift-product-price">$<?php echo number_format($p['price'], 2); ?></span>
                            
                            <div class="gift-qty-row">
                                <label>Quantity</label>
                                <input type="number" name="quantity[<?php echo $p['id']; ?>]" 
                                       class="gift-qty-input" value="0" min="0" 
                                       data-price="<?php echo $p['price']; ?>">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Right: Details & Summary -->
            <div class="gift-form-box">
                <h2 class="gift-form-title">Recipient Details</h2>
                <p class="gift-form-subtitle">Complete the information below to send your gift.</p>

                <?php if (!empty($errorMsg)): ?>
                    <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $errorMsg; ?></div>
                <?php endif; ?>

                <?php if ($giftSuccess): ?>
                    <div class="alert alert-success">
                        <strong>Order Placed!</strong> Your gift box (ID: #<?php echo $createdGiftId; ?>) has been successfully created.
                    </div>
                <?php endif; ?>

                <div class="gift-form-group">
                    <label class="gift-form-label">Recipient Name</label>
                    <input type="text" name="name" class="gift-form-input" placeholder="Enter name" value="<?php echo isset($_POST['name'])?htmlspecialchars($_POST['name']):''; ?>">
                </div>

                <div class="gift-form-group">
                    <label class="gift-form-label">Phone Number</label>
                    <input type="text" name="phone" class="gift-form-input" placeholder="e.g. +86 123..." value="<?php echo isset($_POST['phone'])?htmlspecialchars($_POST['phone']):''; ?>">
                </div>

                <div class="gift-form-group">
                    <label class="gift-form-label">Shipping Address</label>
                    <textarea name="address" class="gift-form-textarea" placeholder="Full delivery address"><?php echo isset($_POST['address'])?htmlspecialchars($_POST['address']):''; ?></textarea>
                </div>

                <div class="gift-form-group">
                    <label class="gift-form-label">Gift Message (Optional)</label>
                    <textarea name="message" class="gift-form-textarea" placeholder="Write a warm note..."><?php echo isset($_POST['message'])?htmlspecialchars($_POST['message']):''; ?></textarea>
                </div>

                <div class="gift-summary">
                    <label class="gift-form-label">Total Amount</label>
                    <div class="gift-summary-total" id="liveTotal">$0.00</div>
                    <p style="font-size: 11px; color: var(--brand-grey); margin-top: 10px;">* Includes premium packaging and local delivery.</p>
                </div>

                <button type="submit" name="submit_gift" class="btn-submit" style="margin-top: 25px;">Place Gift Order</button>
            </div>
        </div>
    </form>
</main>

<?php include __DIR__.'/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const qtyInputs = document.querySelectorAll('.gift-qty-input');
    const totalDisplay = document.getElementById('liveTotal');

    function calculateTotal() {
        let total = 0;
        qtyInputs.forEach(input => {
            const price = parseFloat(input.dataset.price);
            const qty = parseInt(input.value) || 0;
            total += price * qty;
        });
        totalDisplay.textContent = '$' + total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    qtyInputs.forEach(input => {
        input.addEventListener('input', calculateTotal);
    });
    
    // Initial calc
    calculateTotal();
});
</script>

</body>
</html>
