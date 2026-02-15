<?php
session_start();

$siteName = "Cup of light";
$error = '';

// 如果已经登录，直接进后台
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // 简单写死账号密码：admin / 123456
    if ($username === 'admin' && $password === '123456') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = '用户名或密码错误';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>后台登录 | <?php echo $siteName; ?></title>
    <style>
        body {
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Microsoft YaHei",sans-serif;
            margin: 0;
            padding: 0;
            background: #111827;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #e5e7eb;
        }
        .login-box {
            background: #1f2937;
            border-radius: 12px;
            padding: 24px 28px;
            width: 320px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        .login-title {
            font-size: 18px;
            margin-bottom: 8px;
        }
        .login-subtitle {
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 16px;
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #4b5563;
            background: #111827;
            color: #e5e7eb;
            font-size: 14px;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 1px #f97316;
        }
        .btn-login {
            width: 100%;
            margin-top: 6px;
            padding: 9px 0;
            border-radius: 999px;
            border: none;
            background: #f97316;
            color: #111827;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }
        .btn-login:hover {
            background: #ea580c;
        }
        .error {
            background: #b91c1c;
            color: #fee2e2;
            font-size: 12px;
            border-radius: 6px;
            padding: 6px 8px;
            margin-bottom: 10px;
        }
        .hint {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="login-title">Cup of light 后台登录</div>
    <div class="login-subtitle">请输入后台账号密码进入订单管理</div>

    <?php if (!empty($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="username">用户名</label>
            <input type="text" id="username" name="username"
                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="password">密码</label>
            <input type="password" id="password" name="password">
        </div>
        <button type="submit" class="btn-login">登录</button>
    </form>

    <div class="hint">
        测试账号：admin<br>
        测试密码：123456
    </div>
</div>

</body>
</html>
