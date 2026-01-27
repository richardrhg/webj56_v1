<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
    exit;
}

$score = $input['score'] ?? '0';
$game_title = $input['title'] ?? 'Unknown Game';
$status = $input['status'] ?? ''; // Optional, maybe append to score

// Determine user
$user_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? '匿名訪客'; // Default to Anonymous

try {
    if ($pdo) {
        $stmt = $pdo->prepare("INSERT INTO game_logs (user_id, username, game_title, score) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $username, $game_title, $score]);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB Connection Failed']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>