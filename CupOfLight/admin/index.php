<?php
session_start();

// Redirect to login if not logged in
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require '../config.php';

$siteName = "Cup of Light";

// ========== Statistics ==========

// Total Products
$totalProducts = 0;
$res = $mysqli->query("SELECT COUNT(*) AS c FROM products");
if ($res) {
    $row = $res->fetch_assoc();
    $totalProducts = (int)$row['c'];
    $res->free();
}

// Standard Orders & Total Revenue
$totalOrders = 0;
$totalSales  = 0.0;
$res = $mysqli->query("SELECT COUNT(*) AS c, COALESCE(SUM(total_price),0) AS s FROM orders");
if ($res) {
    $row = $res->fetch_assoc();
    $totalOrders = (int)$row['c'];
    $totalSales  = (float)$row['s'];
    $res->free();
}

// Gift Box Orders & Revenue
$totalGiftOrders = 0;
$totalGiftSales  = 0.0;
$res = $mysqli->query("SELECT COUNT(*) AS c, COALESCE(SUM(total),0) AS s FROM gift_orders");
if ($res) {
    $row = $res->fetch_assoc();
    $totalGiftOrders = (int)$row['c'];
    $totalGiftSales  = (float)$row['s'];
    $res->free();
}

// Total Messages
$totalMessages = 0;
$res = $mysqli->query("SELECT COUNT(*) AS c FROM messages");
if ($res) {
    $row = $res->fetch_assoc();
    $totalMessages = (int)$row['c'];
    $res->free();
}

// ========== Recent Standard Orders ==========
$recentOrders = [];
$res = $mysqli->query("SELECT id, order_no, customer_name, phone, total_price, created_at FROM orders ORDER BY created_at DESC LIMIT 5");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $recentOrders[] = $row;
    }
    $res->free();
}

// ========== Recent Gift Orders ==========
$recentGiftOrders = [];
$res = $mysqli->query("SELECT id, customer_name, customer_phone, total, created_at FROM gift_orders ORDER BY created_at DESC LIMIT 5");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $recentGiftOrders[] = $row;
    }
    $res->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | <?php echo $siteName; ?> Admin</title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --danger: #ef4444;
            --success: #22c55e;
        }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }
        /* Header */
        .admin-header {
            background: #1e293b;
            color: #fff;
            padding: 0.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .admin-header-title {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.025em;
        }
        .admin-header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .admin-header-right span {
            font-size: 0.875rem;
            color: #94a3b8;
        }
        .nav-links {
            display: flex;
            gap: 15px;
        }
        .nav-links a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.2s;
        }
        .nav-links a:hover {
            color: #fbbf24;
        }
        .logout-btn {
            background: #ef4444;
            padding: 4px 12px;
            border-radius: 6px;
            color: white !important;
        }

        /* Main Content */
        .admin-main {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .section-header {
            margin-bottom: 1.5rem;
        }
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }
        .section-sub {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        .stat-card {
            background: var(--bg-card);
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .stat-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        .stat-value {
            font-size: 1.875rem;
            font-weight: 800;
            margin: 0.5rem 0;
            color: var(--primary);
        }
        .stat-extra {
            font-size: 0.75rem;
            color: var(--text-muted);
        }
        .stat-em {
            color: var(--danger);
            font-weight: 600;
            font-size: 0.875rem;
        }

        /* Tables & Cards */
        .card {
            background: var(--bg-card);
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            margin-bottom: 2.5rem;
        }
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        th {
            background: #f1f5f9;
            padding: 12px 16px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #475569;
        }
        td {
            padding: 12px 16px;
            font-size: 0.875rem;
            border-bottom: 1px solid #f1f5f9;
        }
        tr:hover td {
            background: #f8fafc;
        }
        .badge {
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            background: #e2e8f0;
        }
        .badge-gift {
            background: #fef3c7;
            color: #92400e;
        }
        .price-tag {
            color: var(--danger);
            font-weight: 600;
        }
        .empty-state {
            padding: 2rem;
            text-align: center;
            color: var(--text-muted);
        }

        @media (max-width: 768px) {
            .admin-header { flex-direction: column; gap: 1rem; text-align: center; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>

<div class="admin-header">
    <div class="admin-header-title">
        <?php echo $siteName; ?> Admin Panel
    </div>
    <div class="admin-header-right">
        <span>Admin: <strong><?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?></strong></span>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="products.php">Inventory</a>
            <a href="messages.php">Inquiries</a>
            <a href="../index.php" target="_blank">View Site</a>
            <a href="logout.php" class="logout-btn">Sign Out</a>
        </div>
    </div>
</div>

<div class="admin-main">
    <!-- Stats Section -->
    <div class="section-header">
        <h2 class="section-title">Overview</h2>
        <p class="section-sub">Real-time business performance metrics.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Products</div>
            <div class="stat-value"><?php echo $totalProducts; ?></div>
            <div class="stat-extra">Active coffee items in store.</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Standard Orders</div>
            <div class="stat-value"><?php echo $totalOrders; ?></div>
            <div class="stat-extra">
                Revenue: <span class="stat-em">¥<?php echo number_format($totalSales, 2); ?></span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Gift Box Orders</div>
            <div class="stat-value"><?php echo $totalGiftOrders; ?></div>
            <div class="stat-extra">
                Revenue: <span class="stat-em">¥<?php echo number_format($totalGiftSales, 2); ?></span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Messages</div>
            <div class="stat-value"><?php echo $totalMessages; ?></div>
            <div class="stat-extra">Total customer inquiries received.</div>
        </div>
    </div>

    <!-- Recent Standard Orders -->
    <div class="section-header">
        <h2 class="section-title">Recent Orders</h2>
        <p class="section-sub">Latest individual product purchases.</p>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <?php if (empty($recentOrders)): ?>
                <div class="empty-state">No standard orders found.</div>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Order No.</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentOrders as $o): ?>
                        <tr>
                            <td>#<?php echo $o['id']; ?></td>
                            <td><code><?php echo htmlspecialchars($o['order_no']); ?></code></td>
                            <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($o['phone']); ?></td>
                            <td><span class="price-tag">¥<?php echo number_format($o['total_price'], 2); ?></span></td>
                            <td class="stat-extra"><?php echo $o['created_at']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Gift Orders -->
    <div class="section-header">
        <h2 class="section-title">Recent Gift Boxes</h2>
        <p class="section-sub">Latest custom gift set orders.</p>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <?php if (empty($recentGiftOrders)): ?>
                <div class="empty-state">No gift box orders found.</div>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Recipient</th>
                        <th>Phone</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentGiftOrders as $go): ?>
                        <tr>
                            <td>#<?php echo $go['id']; ?></td>
                            <td><span class="badge badge-gift">Gift Box</span></td>
                            <td><?php echo htmlspecialchars($go['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($go['customer_phone']); ?></td>
                            <td><span class="price-tag">¥<?php echo number_format($go['total'], 2); ?></span></td>
                            <td class="stat-extra"><?php echo $go['created_at']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
