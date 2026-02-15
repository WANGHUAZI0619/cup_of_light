<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require '../config.php';

$siteName = "Cup of Light";

$messages = [];
$result = $mysqli->query("
    SELECT id, name, email, phone, subject, content, created_at
    FROM messages
    ORDER BY created_at DESC
");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries | <?php echo $siteName; ?> Admin</title>
    <style>
        :root {
            --primary: #4f46e5;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --danger: #ef4444;
        }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }
        /* Header - Consistent with Index */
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
        }
        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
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

        /* Card & Table */
        .card {
            background: var(--bg-card);
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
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
            padding: 14px 16px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #475569;
            letter-spacing: 0.05em;
        }
        td {
            padding: 16px;
            font-size: 0.875rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        tr:hover td {
            background: #f8fafc;
        }
        .muted-text {
            color: var(--text-muted);
            font-size: 0.8rem;
            display: block;
            margin-top: 2px;
        }
        .content-cell {
            max-width: 400px;
            white-space: pre-wrap;
            color: #334155;
            line-height: 1.6;
        }
        .subject-badge {
            display: inline-block;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 4px;
        }
        .empty-state {
            padding: 3rem;
            text-align: center;
            color: var(--text-muted);
        }
        .timestamp {
            white-space: nowrap;
            color: #94a3b8;
            font-family: monospace;
        }

        @media (max-width: 768px) {
            .admin-header { flex-direction: column; gap: 1rem; padding: 1rem; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>

<div class="admin-header">
    <div class="admin-header-title">Inquiries Management</div>
    <div class="nav-links">
        <a href="index.php">Dashboard</a>
        <a href="products.php">Inventory</a>
        <a href="messages.php">Inquiries</a>
        <a href="../index.php" target="_blank">View Site</a>
        <a href="logout.php" class="logout-btn">Sign Out</a>
    </div>
</div>

<div class="admin-main">
    <div class="section-header">
        <h2 class="section-title">User Messages</h2>
        <p class="section-sub">Read and manage inquiries from the "Contact Us" form.</p>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <?php if (empty($messages)): ?>
                <div class="empty-state">
                    <p>No messages received yet.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 150px;">Sender</th>
                        <th style="width: 200px;">Contact Info</th>
                        <th>Message Details</th>
                        <th style="width: 160px;">Received At</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($messages as $m): ?>
                        <tr>
                            <td><span class="muted-text">#<?php echo $m['id']; ?></span></td>
                            <td><strong><?php echo htmlspecialchars($m['name']); ?></strong></td>
                            <td>
                                <?php if ($m['email']): ?>
                                    <span class="muted-text" style="color:#4f46e5;"><?php echo htmlspecialchars($m['email']); ?></span>
                                <?php endif; ?>
                                <?php if ($m['phone']): ?>
                                    <span class="muted-text"><?php echo htmlspecialchars($m['phone']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="content-cell">
                                <div class="subject-badge"><?php echo htmlspecialchars($m['subject']); ?></div>
                                <div><?php echo nl2br(htmlspecialchars($m['content'])); ?></div>
                            </td>
                            <td class="timestamp">
                                <?php echo date('M d, Y', strtotime($m['created_at'])); ?><br>
                                <small><?php echo date('H:i', strtotime($m['created_at'])); ?></small>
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
