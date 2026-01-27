<?php
session_start();
// Mock Login Status for Demo purposes (Toggle this logic to test logged in state)
// $_SESSION['user_id'] = 1; 

require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <!-- Viewport optimized for desktop since we are forcing 1920px -->
    <meta name="viewport" content="width=1920">
    <title>FunTech 社群網站</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="fixed-container">

        <!-- [1] Header & [2] Nav -->
        <?php include 'includes/navbar.php'; ?>

        <!-- [3] Main Content Area -->
        <main id="main-content">

            <!-- Hero Section -->
            <section class="hero-section">
                <div class="hero-overlay"></div>
                <div class="container hero-content">
                    <h1 class="hero-title">FunTech Community</h1>
                    <p class="hero-text">
                        探索科技與娛樂的無限可能。<br>
                        在這裡，每一個創意都值得被看見，每一位創客都能找到夥伴。
                    </p>
                    <a href="#join" class="btn btn-register btn-lg px-5 py-3 rounded-pill fs-4">立即加入我們</a>
                </div>
            </section>

            <!-- About Us Section -->
            <section id="about" class="content-section">
                <h2 class="section-title">關於我們</h2>
                <div class="row justify-content-center">
                    <div class="col-8">
                        <div class="about-card">
                            <p class="fs-4 lh-lg text-light">
                                FunTech 的故事源自熱愛科技與創新的社群。從最初的創業團隊到如今蓬勃發展的平台，
                                我們的使命是讓每一位成員都能在這裡找到屬於自己的創新舞台。
                                <br><br>
                                <strong class="text-primary">創新 · 合作 · 娛樂 · 科技</strong> 是我們的核心價值。
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="content-section">
                <h2 class="section-title">社群特色</h2>
                <div class="row g-5">
                    <div class="col-4">
                        <div class="feature-card text-center">
                            <i class="fas fa-rocket feature-icon"></i>
                            <h3>創新成果展示</h3>
                            <p class="mt-3 text-secondary-light">
                                分享你的最新專案，獲得來自全球社群的回饋與支持。讓創意在此發光發熱。
                            </p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="feature-card text-center">
                            <i class="fas fa-users feature-icon"></i>
                            <h3>互動與合作</h3>
                            <p class="mt-3 text-secondary-light">
                                尋找志同道合的夥伴，組建團隊，共同解決挑戰。連結是力量的泉源。
                            </p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="feature-card text-center">
                            <i class="fas fa-gamepad feature-icon"></i>
                            <h3>遊戲化學習</h3>
                            <p class="mt-3 text-secondary-light">
                                透過我們的遊戲平台，在娛樂中學習最新的網頁技術與程式邏輯。
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Join Us Section -->
            <section id="join" class="content-section text-center">
                <div class="p-5 rounded-4" style="background: linear-gradient(90deg, #1a237e, #4a148c);">
                    <h2 class="text-white mb-4">準備好開始這段旅程了嗎？</h2>
                    <p class="fs-4 text-white-50 mb-5">立即註冊 FunTech 帳號，成為未來科技社群的一份子。</p>
                    <div class="d-flex justify-content-center gap-4">
                        <a href="register.php"
                            class="btn btn-light btn-lg px-5 sorted-pill fw-bold text-primary">免費註冊</a>
                        <a href="#" class="btn btn-outline-light btn-lg px-5 sorted-pill">了解更多</a>
                    </div>
                </div>
            </section>

        </main>

        <!-- [4] Footer -->
        <footer id="footer">
            <p class="m-0 text-secondary">Copyright © 2026 FunTech. All rights reserved.</p>
        </footer>

    </div>

    <!-- Bootstrap JS & jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>

</html>