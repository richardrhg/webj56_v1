<nav class="navbar navbar-expand-lg fixed-top-custom" id="header">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="images/logo.png" alt="FunTech Logo">
        </a>
        <div class="collapse navbar-collapse justify-content-center" id="link-nav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="index.php">首頁</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">關於我們</a></li>
                <li class="nav-item"><a class="nav-link" href="games.php">遊戲平台</a></li>
                <li class="nav-item"><a class="nav-link" href="history.php">遊戲歷程</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">聯絡我們</a></li>
                <li class="nav-item"><a class="nav-link" href="sitemap.php">網站地圖</a></li>
            </ul>
        </div>
        <div class="user-nav" id="user-nav">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php" class="btn btn-outline-light" id="profile-link">
                    <i class="fas fa-user-circle me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
                </a>
                <a href="logout.php" class="btn btn-login ms-2" id="logout-link">登出</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-login" id="login-link">登入</a>
                <a href="register.php" class="btn btn-register" id="register-link">註冊</a>
            <?php endif; ?>
        </div>
    </div>
</nav>