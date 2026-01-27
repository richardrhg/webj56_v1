<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1920">
    <title>網站地圖 - FunTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="fixed-container">

        <?php include 'includes/navbar.php'; ?>

        <main id="main-content" class="content-section">
            <h2 class="section-title">網站地圖</h2>

            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <ul class="list-group list-group-flush bg-transparent">
                            <li class="list-group-item bg-transparent text-light fs-4 border-secondary"><i
                                    class="fas fa-home me-2 text-primary"></i> <a href="index.php"
                                    class="text-decoration-none text-light">首頁</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <ul class="list-group list-group-flush bg-transparent">
                            <li class="list-group-item bg-transparent text-light fs-4 border-secondary"><i
                                    class="fas fa-info-circle me-2 text-info"></i> <a href="about.php"
                                    class="text-decoration-none text-light">關於我們</a></li>
                            <li class="list-group-item bg-transparent text-light fs-4 border-secondary"><i
                                    class="fas fa-gamepad me-2 text-success"></i> <a href="games.php"
                                    class="text-decoration-none text-light">遊戲平台</a></li>
                            <li class="list-group-item bg-transparent text-light fs-4 border-secondary"><i
                                    class="fas fa-envelope me-2 text-warning"></i> <a href="contact.php"
                                    class="text-decoration-none text-light">聯絡我們</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <ul class="list-group list-group-flush bg-transparent">
                            <li class="list-group-item bg-transparent text-light fs-4 border-secondary"><i
                                    class="fas fa-sign-in-alt me-2 text-danger"></i> <a href="login.php"
                                    class="text-decoration-none text-light">會員登入</a></li>
                            <li class="list-group-item bg-transparent text-light fs-4 border-secondary"><i
                                    class="fas fa-user-plus me-2 text-secondary"></i> <a href="register.php"
                                    class="text-decoration-none text-light">會員註冊</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>

        <footer id="footer">
            <p class="m-0 text-secondary">Copyright © 2026 FunTech. All rights reserved.</p>
        </footer>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>

</html>