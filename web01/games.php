<?php
session_start();
// List games dynamically
$games = [];
$games_dir = __DIR__ . '/games'; // Use relative path for simplicity in environment

// Check if /games exists, if not, mock it for demo
if (!is_dir($games_dir)) {
    // Create folders for demo
    if (!file_exists($games_dir))
        mkdir($games_dir);

    // Demo Game 1
    if (!file_exists($games_dir . '/1'))
        mkdir($games_dir . '/1');
    file_put_contents($games_dir . '/1/index.html', '<html><body><h1>數字挑戰</h1><button onclick="opener.receiveGameResult({score: 100, status: \'Completed\'}); window.close();">完成遊戲 (100分)</button></body></html>');
    file_put_contents($games_dir . '/1/game.json', json_encode(["title" => "數字挑戰", "description" => "依序點擊數字，按升序完成挑戰！"], JSON_UNESCAPED_UNICODE));

    // Demo Game 2
    if (!file_exists($games_dir . '/2'))
        mkdir($games_dir . '/2');
    file_put_contents($games_dir . '/2/index.html', '<html><body><h1>記憶大考驗</h1><button onclick="opener.receiveGameResult({score: 85, status: \'Completed\'}); window.close();">完成遊戲 (85分)</button></body></html>');
    file_put_contents($games_dir . '/2/game.json', json_encode(["title" => "記憶大考驗", "description" => "翻開卡牌，找出所有相同的配對。"], JSON_UNESCAPED_UNICODE));
}

// Read games
if ($handle = opendir($games_dir)) {
    while (false !== ($entry = readdir($handle))) {
        if ($entry != "." && $entry != "..") {
            $json_path = $games_dir . '/' . $entry . '/game.json';
            if (file_exists($json_path)) {
                $data = json_decode(file_get_contents($json_path), true);
                $data['path'] = 'games/' . $entry . '/index.html';
                $games[] = $data;
            }
        }
    }
    closedir($handle);
}
?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1920">
    <title>遊戲平台 - FunTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script>
        let activeGameTitle = '';

        // Global function to receive game results (Requirement Module 5)
        function receiveGameResult(data) {
            console.log("Game Result Received:", data);

            // Format the result for display
            let score = data.score !== undefined ? data.score : 'N/A';
            let status = data.status !== undefined ? data.status : 'Unknown';

            // Auto-save to database via AJAX
            if (activeGameTitle) {
                fetch('includes/save_score.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        title: activeGameTitle,
                        score: score,
                        status: status
                    })
                })
                    .then(r => r.json())
                    .then(resp => {
                        if (resp.success) console.log("Score saved!");
                        else console.error("Save failed:", resp.message);
                    })
                    .catch(err => console.error("Fetch error:", err));
            }

            let message = `
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <h4 class="alert-heading"><i class="fas fa-trophy text-warning me-2"></i>遊戲結束！</h4>
                    <p>遊戲: <strong>${activeGameTitle}</strong></p>
                    <p>狀態: <strong>${status}</strong></p>
                    <p class="mb-0">得分: <strong>${score}</strong> (已記錄至歷程)</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;

            document.getElementById('game-result-area').innerHTML = message;
        }

        function openGame(url, title) {
            activeGameTitle = title;
            window.open(url, 'GameWindow', 'width=800,height=600');
        }
    </script>
</head>

<body>
    <div class="fixed-container">

        <?php include 'includes/navbar.php'; ?>

        <main id="main-content" class="content-section">
            <h2 class="section-title">遊戲平台</h2>

            <div class="container">
                <!-- Game Result Display Area -->
                <div id="game-result-area" class="mb-4"></div>

                <div class="row g-4">
                    <?php foreach ($games as $game): ?>
                        <div class="col-6">
                            <div class="card bg-dark border-secondary h-100">
                                <div class="card-body">
                                    <h3 class="card-title text-primary">
                                        <?php echo htmlspecialchars($game['title']); ?>
                                    </h3>
                                    <p class="card-text text-light fs-5">
                                        <?php echo htmlspecialchars($game['description']); ?>
                                    </p>
                                    <button
                                        onclick="openGame('<?php echo $game['path']; ?>', '<?php echo htmlspecialchars($game['title']); ?>')"
                                        class="btn btn-login btn-lg mt-3">
                                        <i class="fas fa-play me-2"></i>開始遊戲
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (empty($games)): ?>
                        <div class="col-12 text-center text-secondary">
                            <p>目前沒有可用的遊戲。</p>
                        </div>
                    <?php endif; ?>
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