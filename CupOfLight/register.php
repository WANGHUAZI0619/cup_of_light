<?php
session_start();
require 'config.php';

$siteName = "Cup of Light";
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Simple Validation
    if ($username === '') {
        $errors[] = 'Please enter a username.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }
    if ($password !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }

    // Check if email already exists
    if (empty($errors)) {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'This email is already registered. Please sign in.';
        }
        $stmt->close();
    }

    // Insert into database
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $mysqli->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $username, $email, $hash);
            if ($stmt->execute()) {
                $success = true;
            } else {
                $errors[] = 'System Error: Registration failed, please try again later.';
            }
            $stmt->close();
        } else {
            $errors[] = 'System Error: Unable to create account.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | <?php echo $siteName; ?></title>
    <!-- Google Fonts: Consistent with Home & Login -->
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
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-image: radial-gradient(circle at 2px 2px, #eee 1px, transparent 0);
            background-size: 40px 40px;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: var(--white);
            padding: 50px 40px;
            border-radius: 2px;
            box-shadow: 20px 20px 60px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
            position: relative;
        }

        /* Top Accent Line */
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: var(--brand-gold);
        }

        .logo-header {
            text-align: center;
            margin-bottom: 35px;
        }
        .logo-header a {
            text-decoration: none;
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--brand-dark);
        }
        .logo-header a span { color: var(--brand-gold); }

        .auth-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin-bottom: 8px;
            text-align: center;
        }
        .auth-sub {
            text-align: center;
            font-size: 14px;
            color: var(--brand-grey);
            margin-bottom: 30px;
            font-style: italic;
        }

        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--brand-dark);
        }
        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e0e0e0;
            font-size: 14px;
            transition: var(--transition);
            background: #fafafa;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--brand-gold);
            background: var(--white);
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.1);
        }

        .auth-btn {
            width: 100%;
            padding: 16px;
            background: var(--brand-dark);
            color: var(--white);
            border: none;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }
        .auth-btn:hover {
            background: var(--brand-gold);
            transform: translateY(-2px);
        }

        .auth-footer {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
            color: var(--brand-grey);
        }
        .auth-footer a {
            color: var(--brand-dark);
            text-decoration: none;
            font-weight: 600;
            border-bottom: 1px solid var(--brand-gold);
            padding-bottom: 2px;
            transition: var(--transition);
        }
        .auth-footer a:hover { color: var(--brand-gold); }

        .alert {
            padding: 15px;
            font-size: 13px;
            margin-bottom: 25px;
            border-left: 3px solid;
        }
        .alert-error {
            background: #fff5f5;
            color: #c53030;
            border-color: #c53030;
        }
        .alert-success {
            background: #f0fff4;
            color: #2f855a;
            border-color: #2f855a;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 35px;
            font-size: 12px;
            color: var(--brand-grey);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .back-link:hover { color: var(--brand-gold); }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="logo-header">
        <a href="index.php">Cup of <span>Light</span></a>
    </div>

    <h1 class="auth-title">Join Our Story</h1>
    <p class="auth-sub">Create an account to track your orders and favorites</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e) echo '<i class="fa-solid fa-circle-exclamation"></i> ' . htmlspecialchars($e) . '<br>'; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            Account created successfully! You can now <a href="login.php" style="font-weight:700; color:inherit;">Sign In</a>.
        </div>
    <?php else: ?>
        <form method="post">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="username" class="form-input" placeholder="e.g. John Doe"
                       value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-input" placeholder="john@example.com"
                       value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Min. 6 characters" required>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-input" placeholder="Repeat your password" required>
            </div>
            <button type="submit" class="auth-btn">Create Account</button>
        </form>
    <?php endif; ?>

    <div class="auth-footer">
        Already have an account? <a href="login.php">Sign In</a>
    </div>

    <a href="index.php" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Home
    </a>
</div>

</body>
</html>
