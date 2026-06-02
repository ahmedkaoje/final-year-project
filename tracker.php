<?php
require_once 'db_config.php';
require_once 'auth_helper.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['log_date'];
    $platforms = $_POST['platform']; 
    $minutes = $_POST['minutes']; 

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO screen_time (user_id, platform_name, minutes_spent, log_date) VALUES (?, ?, ?, ?)");
        
        foreach ($platforms as $index => $name) {
            $min = (int)$minutes[$index];
            if ($min > 0) {
                $stmt->execute([$user_id, $name, $min, $date]);
            }
        }
        
        $pdo->commit();
        $success = "SESSION DATA LOGGED SUCCESSFULLY";
    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Error logging screen time: " . $e->getMessage());
    }
}

$common_platforms = ['INSTAGRAM', 'TIKTOK', 'FACEBOOK', 'X / TWITTER', 'YOUTUBE', 'SNAPCHAT'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual Tracker | SafeScroll</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="padding-top: 100px;">
    <nav>
        <div class="container">
            <a href="dashboard.php" class="brand">SAFESCROLL</a>
            <a href="dashboard.php" class="btn-neon btn-neon-outline" style="padding: 0.5rem 1.5rem;">BACK</a>
        </div>
    </nav>

    <main class="container" style="max-width: 650px;">
        <header style="margin-bottom: 3rem; text-align: center;">
            <p style="color: var(--accent-cyan); font-weight: 800; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 0.5rem;">DATA INGESTION</p>
            <h1 class="hero-title" style="font-size: 2.5rem;">MANUAL LOG</h1>
        </header>

        <?php if ($success): ?>
            <div class="animate-reveal" style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success); color: var(--success); padding: 1.25rem; border-radius: 20px; margin-bottom: 2.5rem; text-align: center; font-weight: 800; font-size: 0.8rem; letter-spacing: 1px;">
                <i data-lucide="check-circle" style="vertical-align: middle; margin-right: 8px; width: 18px;"></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="glass-panel">
            <div style="margin-bottom: 2.5rem;">
                <label style="font-size: 0.7rem; font-weight: 900; color: var(--text-secondary); letter-spacing: 1px; margin-bottom: 0.75rem; display: block;">TARGET LOG DATE</label>
                <input type="date" name="log_date" class="cool-input" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <p style="margin-bottom: 1.5rem; font-size: 0.75rem; font-weight: 900; letter-spacing: 1px; color: var(--text-secondary);">EXPOSURE DURATION (MINUTES)</p>
            
            <div style="display: grid; gap: 1rem;">
                <?php foreach ($common_platforms as $platform): ?>
                    <div style="display: flex; align-items: center; gap: 1.5rem; background: rgba(255,255,255,0.02); padding: 0.75rem 1.25rem; border-radius: 16px; border: 1px solid var(--glass-border);">
                        <div style="flex: 1; font-weight: 700; font-size: 0.9rem; color: var(--text-primary);">
                            <input type="hidden" name="platform[]" value="<?php echo $platform; ?>">
                            <?php echo $platform; ?>
                        </div>
                        <div style="width: 100px;">
                            <input type="number" name="minutes[]" class="cool-input" style="padding: 0.6rem 1rem; border-radius: 12px; text-align: center;" placeholder="0" min="0">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="margin-top: 3rem;">
                <button type="submit" class="btn-neon btn-neon-violet" style="width: 100%; justify-content: center; padding: 1.25rem;">COMMIT LOG TO DATABASE</button>
            </div>
        </form>

        <div style="margin-top: 2.5rem; text-align: center; color: var(--text-secondary); font-size: 0.8rem; font-weight: 500;">
            <i data-lucide="info" style="width: 14px; vertical-align: middle; margin-right: 4px; color: var(--accent-cyan);"></i>
            Sync with your smartphone "Screen Time" settings for maximum accuracy.
        </div>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>
