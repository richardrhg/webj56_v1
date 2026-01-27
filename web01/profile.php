<?php
session_start();
require_once 'includes/db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user = null;
$isAdmin = ($_SESSION['user_id'] == 0);

if ($isAdmin) {
    $user = ['username' => 'Admin', 'email' => 'admin@funtech.com', 'created_at' => '2020-01-01 00:00:00'];
} else {
    // Fetch user data
    // Note: In a real scenario we catch errors.
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1920">
    <title>個人檔案 - FunTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="fixed-container">

        <?php include 'includes/navbar.php'; ?>

        <main id="main-content" class="content-section">
            <h2 class="section-title">個人檔案</h2>

            <div class="row justify-content-center">
                <div class="col-6">
                    <div class="card bg-dark border-primary">
                        <div class="card-header bg-transparent border-primary text-center pt-4">
                            <i class="fas fa-user-circle fa-6x text-primary mb-3"></i>
                            <h3 class="text-light">
                                <?php echo htmlspecialchars($user['username'] ?? 'Unknown'); ?>
                            </h3>
                        </div>
                        <div class="card-body p-5">
                            <div class="mb-4">
                                <label class="text-secondary small text-uppercase">使用者名稱 (Username)</label>
                                <p class="fs-4 text-white">
                                    <?php echo htmlspecialchars($user['username'] ?? '-'); ?>
                                </p>
                            </div>

                            <div class="mb-4">
                                <label class="text-secondary small text-uppercase">電子郵件 (Email)</label>
                                <p class="fs-4 text-white">
                                    <?php echo htmlspecialchars($user['email'] ?? '尚未設定'); ?>
                                </p>
                            </div>

                            <div class="mb-4">
                                <label class="text-secondary small text-uppercase">加入時間 (Joined)</label>
                                <p class="fs-4 text-white">
                                    <?php echo htmlspecialchars($user['created_at'] ?? 'N/A'); ?>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-primary text-center p-3">
                            <a href="#" class="btn btn-outline-secondary disabled">編輯資料 (尚未開放)</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer id="footer">
            <p class="m-0 text-secondary">Copyright © 2026 FunTech. All rights reserved.</p>
        </footer>
    </div>
</body>

</html>