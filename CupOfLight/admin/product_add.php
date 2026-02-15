<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require '../config.php';

$siteName = "Cup of Light";

$successMsg = '';
$errorMsg   = '';

$name = '';
$description = '';
$price = '';

// Default placeholder for front-end reference
$defaultImg = 'assets/placeholder.png';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $errorMsg = 'Product name cannot be empty.';
    } elseif ($price <= 0) {
        $errorMsg = 'Price must be greater than 0.';
    } else {

        // ---------- Image Upload (Optional) ----------
        $imagePath = null; 

        if (!empty($_FILES['image_file']['name'])) {
            if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
                $errorMsg = 'Image upload failed. Please try again.';
            } else {
                // 1) Size limit: 2MB
                $size = (int)$_FILES['image_file']['size'];
                if ($size > 2 * 1024 * 1024) {
                    $errorMsg = 'File too large (Max 2MB).';
                } else {
                    // 2) Validate mime type
                    $tmp = $_FILES['image_file']['tmp_name'];
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime  = finfo_file($finfo, $tmp);
                    finfo_close($finfo);

                    $allowed = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp',
                        'image/gif'  => 'gif',
                    ];

                    if (!isset($allowed[$mime])) {
                        $errorMsg = 'Unsupported format (JPG/PNG/WEBP/GIF only).';
                    } else {
                        // 3) Save to /uploads/ folder
                        $uploadDir = __DIR__ . '/../uploads/';
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }

                        $ext = $allowed[$mime];
                        $fileName = 'p_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                        $dest = $uploadDir . $fileName;

                        if (move_uploaded_file($tmp, $dest)) {
                            $imagePath = 'uploads/' . $fileName;
                        } else {
                            $errorMsg = 'Failed to save uploaded file.';
                        }
                    }
                }
            }
        }

        // ---------- Database Operation ----------
        if ($errorMsg === '') {
            $stmt = $mysqli->prepare("
                INSERT INTO products (name, image, description, price)
                VALUES (?, ?, ?, ?)
            ");
            if ($stmt === false) {
                $errorMsg = 'System Error: Unable to prepare SQL statement.';
            } else {
                $stmt->bind_param("sssd", $name, $imagePath, $description, $price);

                if ($stmt->execute()) {
                    $successMsg = 'Product added successfully!';
                    $name = '';
                    $description = '';
                    $price = '';
                } else {
                    $errorMsg = 'Database error. Please try again later.';
                }
                $stmt->close();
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
    <title>Add Product | <?php echo $siteName; ?> Admin</title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --danger: #ef4444;
            --success: #16a34a;
        }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }
        /* Header - Unified Style */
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
        .logout-btn { background: #ef4444; padding: 4px 12px; border-radius: 6px; color: white !important; }

        /* Content Layout */
        .admin-main { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .section-header { margin-bottom: 1.5rem; }
        .section-title { font-size: 1.5rem; font-weight: 700; margin: 0; }
        .section-sub { font-size: 0.875rem; color: var(--text-muted); margin-top: 0.25rem; }

        .card {
            background: var(--bg-card);
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        /* Form Styling */
        .form-row { display: flex; gap: 2rem; margin-bottom: 1.5rem; }
        .form-column { flex: 1; }
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #334155; }
        input[type="text"], input[type="number"], textarea, input[type="file"] {
            width: 100%; padding: 0.625rem 0.75rem; border-radius: 8px; border: 1px solid #d1d5db;
            font-size: 0.875rem; background: #fff; box-sizing: border-box; transition: all 0.2s;
        }
        textarea { min-height: 120px; resize: vertical; }
        input:focus, textarea:focus {
            outline: none; border-color: var(--primary); ring: 3px rgba(79, 70, 229, 0.1);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        /* Message Boxes */
        .alert { padding: 1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1.5rem; display: flex; align-items: center; }
        .alert-success { background: #dcfce7; color: var(--success); border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: var(--danger); border: 1px solid #fecaca; }

        .hint { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem; line-height: 1.4; }
        
        .btn-row { margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem; padding-top: 1.5rem; border-top: 1px solid #f1f5f9; }
        .btn { padding: 0.625rem 1.5rem; border-radius: 8px; border: none; font-size: 0.875rem; cursor: pointer; font-weight: 600; transition: all 0.2s; }
        .btn-secondary { background: #f1f5f9; color: #475569; }
        .btn-secondary:hover { background: #e2e8f0; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); }

        @media (max-width: 768px) {
            .form-row { flex-direction: column; gap: 0; }
            .admin-header { flex-direction: column; text-align: center; gap: 1rem; }
        }
    </style>
</head>
<body>

<div class="admin-header">
    <div class="admin-header-title">Product Management</div>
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
        <h2 class="section-title">Add New Product</h2>
        <p class="section-sub">Introduce a new coffee selection to your store catalog.</p>
    </div>

    <div class="card">
        <?php if ($successMsg): ?>
            <div class="alert alert-success">
                <strong>Success!</strong> &nbsp; <?php echo htmlspecialchars($successMsg); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($errorMsg): ?>
            <div class="alert alert-error">
                <strong>Error:</strong> &nbsp; <?php echo htmlspecialchars($errorMsg); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-column">
                    <div class="form-group">
                        <label>Product Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="name" placeholder="e.g. Ethiopia Yirgacheffe" value="<?php echo htmlspecialchars($name); ?>">
                    </div>

                    <div class="form-group">
                        <label>Price (USD/RMB) <span style="color:var(--danger)">*</span></label>
                        <input type="number" step="0.01" name="price" placeholder="0.00"
                               value="<?php echo $price !== '' ? htmlspecialchars($price) : ''; ?>">
                    </div>
                </div>

                <div class="form-column">
                    <div class="form-group">
                        <label>Product Image</label>
                        <input type="file" name="image_file" accept="image/*">
                        <div class="hint">
                            <strong>Optional:</strong> A default placeholder will be used if no image is uploaded. 
                            Supported: JPG, PNG, WEBP. Max size: 2MB.
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Product Description</label>
                <textarea name="description" placeholder="Describe the flavor profile, roast level, or origin..."><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <div class="btn-row">
                <button type="button" class="btn btn-secondary" onclick="location.href='products.php'">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
