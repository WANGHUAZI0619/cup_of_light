<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require '../config.php';

$siteName = "Cup of Light";

/* ---------- Get ID ---------- */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('Invalid product ID.');
}

/* ---------- Fetch product ---------- */
$stmt = $mysqli->prepare("SELECT id, name, image, description, price FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result  = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die('Product not found.');
}

/* ---------- Init ---------- */
$successMsg = '';
$errorMsg   = '';

$name        = $product['name'];
$description = $product['description'];
$price       = $product['price'];
$currentImg  = $product['image']; 

/* ---------- Handle POST ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $errorMsg = 'Product name is required.';
    } elseif ($price <= 0) {
        $errorMsg = 'Price must be greater than 0.';
    } else {

        /* ===== Image upload (optional) ===== */
        $newImagePath = $currentImg; 

        if (!empty($_FILES['image_file']['name'])) {
            if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
                $errorMsg = 'Image upload failed.';
            } else {
                if ($_FILES['image_file']['size'] > 2 * 1024 * 1024) {
                    $errorMsg = 'Image size must be less than 2MB.';
                } else {
                    $tmp = $_FILES['image_file']['tmp_name'];
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime  = finfo_file($finfo, $tmp);
                    finfo_close($finfo);

                    $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp', 'image/gif'=>'gif'];

                    if (!isset($allowed[$mime])) {
                        $errorMsg = 'Unsupported image format.';
                    } else {
                        $uploadDir = __DIR__ . '/../uploads/';
                        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                        $ext = $allowed[$mime];
                        $fileName = 'p_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                        $dest = $uploadDir . $fileName;

                        if (move_uploaded_file($tmp, $dest)) {
                            // Delete old image if exists
                            if ($currentImg && file_exists(__DIR__ . '/../' . $currentImg)) {
                                unlink(__DIR__ . '/../' . $currentImg);
                            }
                            $newImagePath = 'uploads/' . $fileName;
                        } else {
                            $errorMsg = 'Failed to save uploaded image.';
                        }
                    }
                }
            }
        }

        /* ===== Update DB ===== */
        if ($errorMsg === '') {
            $stmt = $mysqli->prepare("UPDATE products SET name = ?, image = ?, description = ?, price = ? WHERE id = ?");
            $stmt->bind_param("sssdi", $name, $newImagePath, $description, $price, $id);
            if ($stmt->execute()) {
                $successMsg = 'Product updated successfully.';
                $currentImg = $newImagePath;
            } else {
                $errorMsg = 'Failed to update database.';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product #<?php echo $id; ?> | <?php echo $siteName; ?></title>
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
        .nav-links a { color: #e2e8f0; text-decoration: none; font-size: 0.875rem; }
        .nav-links a:hover { color: #fbbf24; }
        .logout-btn { background: var(--danger); padding: 4px 12px; border-radius: 6px; color: white !important; }

        /* Main Wrapper */
        .admin-main { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .section-header { margin-bottom: 1.5rem; }
        .section-title { font-size: 1.5rem; font-weight: 700; margin: 0; }
        .section-sub { font-size: 0.875rem; color: var(--text-muted); }

        .card {
            background: var(--bg-card);
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        /* Form Controls */
        .form-row { display: flex; gap: 2rem; margin-bottom: 1.5rem; }
        .form-column { flex: 1; }
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #334155; }
        input[type="text"], input[type="number"], textarea, input[type="file"] {
            width: 100%; padding: 0.625rem 0.75rem; border-radius: 8px; border: 1px solid #d1d5db;
            font-size: 0.875rem; background: #fff; box-sizing: border-box; transition: border 0.2s;
        }
        textarea { min-height: 120px; resize: vertical; }
        input:focus, textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }

        /* Image Preview Area */
        .preview-box {
            margin-top: 10px;
            padding: 10px;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            display: inline-block;
            background: #f1f5f9;
        }
        .preview-box img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 6px;
            display: block;
        }
        .preview-label { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 5px; display: block; }

        /* Alerts */
        .alert { padding: 1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1.5rem; border: 1px solid transparent; }
        .alert-success { background: #dcfce7; color: var(--success); border-color: #bbf7d0; }
        .alert-error { background: #fee2e2; color: var(--danger); border-color: #fecaca; }

        /* Buttons */
        .btn-row { margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem; padding-top: 1.5rem; border-top: 1px solid #f1f5f9; }
        .btn { padding: 0.625rem 1.5rem; border-radius: 8px; border: none; font-size: 0.875rem; cursor: pointer; font-weight: 600; transition: opacity 0.2s; }
        .btn-secondary { background: #f1f5f9; color: #475569; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn:hover { opacity: 0.9; }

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
        <h2 class="section-title">Edit Product <span style="color:var(--text-muted); font-weight: 400;">#<?php echo $id; ?></span></h2>
        <p class="section-sub">Modify existing product information and images.</p>
    </div>

    <div class="card">
        <?php if ($successMsg): ?>
            <div class="alert alert-success"><strong>Success:</strong> <?php echo htmlspecialchars($successMsg); ?></div>
        <?php endif; ?>
        <?php if ($errorMsg): ?>
            <div class="alert alert-error"><strong>Error:</strong> <?php echo htmlspecialchars($errorMsg); ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-column">
                    <div class="form-group">
                        <label>Product Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
                    </div>
                    <div class="form-group">
                        <label>Price (USD/RMB) <span style="color:var(--danger)">*</span></label>
                        <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($price); ?>">
                    </div>
                </div>

                <div class="form-column">
                    <div class="form-group">
                        <label>Product Image</label>
                        <input type="file" name="image_file" accept="image/*">
                        <?php if ($currentImg): ?>
                            <div class="preview-box">
                                <span class="preview-label">Current Image:</span>
                                <img src="../<?php echo htmlspecialchars($currentImg); ?>" alt="Product Image">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" placeholder="Write something about this coffee..."><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <div class="btn-row">
                <button type="button" class="btn btn-secondary" onclick="location.href='products.php'">Back to Inventory</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
