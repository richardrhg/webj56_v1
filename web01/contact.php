<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1920">
    <title>聯絡我們 - FunTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="fixed-container">

        <?php include 'includes/navbar.php'; ?>

        <main id="main-content" class="content-section">
            <h2 class="section-title">聯絡我們</h2>

            <div class="row justify-content-center">
                <div class="col-8">
                    <div class="card bg-dark border-secondary">
                        <div class="card-body p-5">
                            <form action="#" method="post"> <!-- No backend processing required for CSS demo -->
                                <div class="mb-3">
                                    <label for="name" class="form-label text-light">姓名</label>
                                    <input type="text" class="form-control" id="name" placeholder="您的姓名">
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label text-light">Email</label>
                                    <input type="email" class="form-control" id="email" placeholder="name@example.com">
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label text-light">留言內容</label>
                                    <textarea class="form-control" id="message" rows="5"></textarea>
                                </div>
                                <button type="submit" class="btn btn-login w-100 fs-5">送出訊息</button>
                            </form>
                        </div>
                    </div>

                    <div class="mt-5 text-center text-secondary">
                        <p><i class="fas fa-map-marker-alt me-2"></i> 台北市數位科技園區 101 號</p>
                        <p><i class="fas fa-phone me-2"></i> (02) 1234-5678</p>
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