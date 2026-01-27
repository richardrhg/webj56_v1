<?php
session_start();
require_once 'includes/db.php';

$search_user = $_GET['user'] ?? '';
$search_game = $_GET['game'] ?? '';

$sql = "SELECT * FROM game_logs WHERE 1=1";
$params = [];

if (!empty($search_user)) {
    $sql .= " AND username LIKE ?";
    $params[] = "%$search_user%";
}

if (!empty($search_game)) {
    $sql .= " AND game_title LIKE ?";
    $params[] = "%$search_game%";
}

$sql .= " ORDER BY played_at DESC LIMIT 50";

$logs = [];
if ($pdo) {
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $logs = $stmt->fetchAll();
    } catch (Exception $e) {
        // Handle error mainly for demo robustness
        $error = "無法讀取資料: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1920">
    <title>遊戲歷程 - FunTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="fixed-container">

        <?php include 'includes/navbar.php'; ?>

        <main id="main-content" class="content-section">
            <h2 class="section-title">遊戲歷程</h2>

            <div class="container">
                <!-- Search Form -->
                <div class="card bg-dark border-secondary mb-5">
                    <div class="card-body">
                        <form method="get" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label text-light">搜尋玩家</label>
                                <input type="text" name="user" class="form-control"
                                    value="<?php echo htmlspecialchars($search_user); ?>" placeholder="輸入暱稱...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-light">搜尋遊戲</label>
                                <select name="game" class="form-select">
                                    <option value="">所有遊戲</option>
                                    <option value="數字挑戰" <?php if ($search_game == '數字挑戰')
                                        echo 'selected'; ?>>數字挑戰
                                    </option>
                                    <option value="記憶大考驗" <?php if ($search_game == '記憶大考驗')
                                        echo 'selected'; ?>>記憶大考驗
                                    </option>
                                    <option value="精準點擊" <?php if ($search_game == '精準點擊')
                                        echo 'selected'; ?>>精準點擊
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100"><i
                                        class="fas fa-search me-2"></i>搜尋</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Results Table -->
                <div class="card bg-transparent border-0">
                    <table class="table table-dark table-hover table-bordered border-secondary table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>玩家</th>
                                <th>遊戲名稱</th>
                                <th>分數/結果</th>
                                <th>遊玩時間</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">目前沒有資料，快去玩遊戲吧！</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td>
                                            <?php echo $log['id']; ?>
                                        </td>
                                        <td>
                                            <?php if ($log['user_id']): ?>
                                                <i class="fas fa-user-circle text-primary me-2"></i>
                                            <?php else: ?>
                                                <i class="fas fa-user-secret text-secondary me-2"></i>
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars($log['username']); ?>
                                        </td>
                                        <td><span class="badge bg-info text-dark">
                                                <?php echo htmlspecialchars($log['game_title']); ?>
                                            </span></td>
                                        <td class="fw-bold text-warning">
                                            <?php echo htmlspecialchars($log['score']); ?>
                                        </td>
                                        <td class="text-white-50">
                                            <?php echo $log['played_at']; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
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