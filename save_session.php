<?php
require_once 'db_config.php';
require_once 'auth_helper.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $platform = $_POST['platform'];
    $seconds = (int)$_POST['seconds'];
    $minutes = ceil($seconds / 60);
    $date = date('Y-m-d');

    if ($minutes > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO screen_time (user_id, platform_name, minutes_spent, log_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $platform, $minutes, $date]);
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => true, 'message' => 'No significant time logged']);
    }
}
?>
