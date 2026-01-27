<?php
session_start();
require_once 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = $_POST['captcha'] ?? '';
    // Check Captcha
    if (!isset($_SESSION['captcha']) || $code != $_SESSION['captcha']) {
        $error = '驗證碼錯誤';
    } else {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (loginUser($username, $password)) {
            header("Location: index.php");
            exit;
        } else {
            $error = '帳號或密碼錯誤';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1920">
    <title>會員登入 - FunTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            color: white;
        }
    </style>
</head>

<body>
    <div class="fixed-container d-flex flex-column">

        <?php include 'includes/navbar.php'; ?>

        <div class="content-section flex-grow-1 d-flex align-items-center justify-content-center">
            <div class="card login-card p-4" style="width: 400px;">
                <div class="card-body">
                    <h3 class="text-center mb-4 text-primary">會員登入</h3>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">帳號</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">密碼</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">驗證碼</label>
                            <div class="d-flex gap-2">
                                <input type="text" name="captcha" class="form-control" required style="width: 150px;">
                                <img src="includes/captcha.php" alt="Captcha"
                                    onclick="this.src='includes/captcha.php?'+Math.random()" style="cursor:pointer"
                                    title="點擊更新">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-login w-100 mt-3">登入</button>
                        <div class="mt-3 text-center">
                            <a href="register.php" class="text-secondary text-decoration-none">還沒有帳號？立即註冊</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <footer id="footer">
            <p class="m-0 text-secondary">Copyright © 2026 FunTech. All rights reserved.</p>
        </footer>
    </div>
</body>

</html>