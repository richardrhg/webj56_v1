<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1920">
    <title>關於我們 - FunTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="fixed-container">

        <!-- Navbar -->
        <?php include 'includes/navbar.php'; ?>

        <main id="main-content" class="content-section">
            <h2 class="section-title">關於 FunTech</h2>

            <div class="container text-light">
                <div class="row align-items-center mb-5">
                    <div class="col-6">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1000&auto=format&fit=crop"
                            class="img-fluid rounded-4 border border-info" alt="Team">
                    </div>
                    <div class="col-6 ps-5">
                        <h3 class="text-primary mb-3"><i class="fas fa-history me-2"></i>我們的歷史</h3>
                        <p class="fs-5 lh-lg text-white-50">
                            FunTech 的故事始於 2020 年，一群熱愛程式設計與遊戲開發的青少年的聚會。
                            從一個小小的工作室，發展至今已成為連接全台上千名創客的社群平台。
                        </p>
                    </div>
                </div>

                <div class="row align-items-center flex-row-reverse mb-5">
                    <div class="col-6">
                        <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=1000&auto=format&fit=crop"
                            class="img-fluid rounded-4 border border-secondary" alt="Vision">
                    </div>
                    <div class="col-6 pe-5">
                        <h3 class="text-secondary mb-3"><i class="fas fa-lightbulb me-2"></i>理念與目標</h3>
                        <p class="fs-5 lh-lg text-white-50">
                            我們的使命是打破科技的藩籬。
                            <strong>「Learning by Gaming」</strong> 是我們的核心哲學。我們希望透過遊戲化的學習歷程，
                            讓每一位成員都能無痛進入程式開發的世界，並找到改變未來的力量。
                        </p>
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