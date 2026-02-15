<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require '../config.php';

$siteName = "Cup of Light";

// Fetch all products
$products = [];
$result = $mysqli->query("SELECT id, name, image, description, price, status FROM products ORDER BY id ASC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management | <?php echo $siteName; ?></title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --danger: #ef4444;
            --success: #10b981;
        }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            line-height: 1.5;
        }
        /* Header Consistency */
        .admin-header {
            background: #1e293b;
            color: #fff;
            padding: 0.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .admin-header-title { font-size: 1.25rem; font-weight: 700; }
        .nav-links { display: flex; gap: 15px; align-items: center; }
        .nav-links a { color: #e2e8f0; text-decoration: none; font-size: 0.875rem; transition: color 0.2s; }
        .nav-links a:hover { color: #fbbf24; }
        .logout-btn { background: var(--danger); padding: 4px 12px; border-radius: 6px; color: white !important; }

        /* Main Content */
        .admin-main { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
        .page-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 1.5rem;
        }
        .section-title { font-size: 1.5rem; font-weight: 700; margin: 0; }
        .section-sub { font-size: 0.875rem; color: var(--text-muted); }

        /* Action Buttons */
        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.875rem;
            padding: 8px 16px;
            border-radius: 8px;
            background: var(--success);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s;
        }
        .btn-add:hover { opacity: 0.9; }

        /* Card & Table */
        .card {
            background: var(--bg-card);
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.875rem; min-width: 800px; }
        th {
            background: #f1f5f9;
            padding: 12px 16px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #475569;
            text-align: left;
        }
        td { padding: 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr:hover td { background: #f8fafc; }

        /* Table Components */
        img.thumb {
            width: 54px;
            height: 54px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .price { color: var(--danger); font-weight: 700; font-size: 1rem; }
        .desc-text {
            max-width: 300px;
            color: var(--text-muted);
            font-size: 0.8rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        /* Status Badges */
        .badge-status {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-on { background: #dcfce7; color: #166534; }
        .badge-off { background: #fee2e2; color: #b91c1c; }

        /* Action Buttons SM */
        .btn-group { display: flex; gap: 8px; }
        .btn-sm {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }
        .btn-edit { color: var(--primary); background: #f5f3ff; border-color: #ddd6fe; }
        .btn-edit:hover { background: #ede9fe; }
        .btn-off { color: var(--danger); background: #fff1f2; border-color: #fecdd3; }
        .btn-off:hover { background: #ffe4e6; }
        .btn-on { color: var(--success); background: #f0fdf4; border-color: #bbf7d0; }
        .btn-on:hover { background: #dcfce7; }

        .empty-msg { padding: 3rem; text-align: center; color: var(--text-muted); }

        @media (max-width: 768px) {
            .page-title-row { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .admin-header { flex-direction: column; text-align: center; gap: 1rem; }
        }
    </style>
</head>
<body>

<div class="admin-header">
    <div class="admin-header-title">Product Inventory</div>
    <div class="nav-links">
        <a href="index.php">Dashboard</a>
        <a href="products.php">Inventory</a>
        <a href="messages.php">Inquiries</a>
        <a href="../index.php" target="_blank">View Site</a>
        <a href="logout.php" class="logout-btn">Sign Out</a>
    </div>
</div>

<div class="admin-main">
    <div class="page-title-row">
        <div>
            <h2 class="section-title">Product List</h2>
            <p class="section-sub">Manage your coffee catalog: currently <strong><?php echo count($products); ?></strong> items available.</p>
        </div>
        <a href="product_add.php" class="btn-add">
            <span>+</span> Add New Product
        </a>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <?php if (empty($products)): ?>
                <div class="empty-msg">
                    <p>Your inventory is empty. Click "Add New Product" to get started.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th style="width: 80px;">Image</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Description</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><span style="color:#94a3b8">#<?php echo $p['id']; ?></span></td>
                            <td>
                                <img src="../<?php echo htmlspecialchars($p['image']); ?>" class="thumb" alt="product">
                            </td>
                            <td><strong><?php echo htmlspecialchars($p['name']); ?></strong></td>
                            <td class="price">¥<?php echo number_format($p['price'], 2); ?></td>
                            <td>
                                <?php if ((int)$p['status'] === 1): ?>
                                    <span class="badge-status badge-on">Active</span>
                                <?php else: ?>
                                    <span class="badge-status badge-off">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="desc-text"><?php echo htmlspecialchars($p['description']); ?></div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="product_edit.php?id=<?php echo $p['id']; ?>" class="btn-sm btn-edit">Edit</a>
                                    <?php if ((int)$p['status'] === 1): ?>
                                        <a href="product_toggle.php?id=<?php echo $p['id']; ?>&to=0" class="btn-sm btn-off">Hide</a>
                                    <?php else: ?>
                                        <a href="product_toggle.php?id=<?php echo $p['id']; ?>&to=1" class="btn-sm btn-on">Show</a>
                                    <?php endif; ?>
                                </div>
                            </td>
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
