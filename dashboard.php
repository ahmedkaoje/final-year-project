<?php
require_once 'db_config.php';
require_once 'auth_helper.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Latest assessment
$stmt = $pdo->prepare("SELECT * FROM assessments WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$user_id]);
$latest_assessment = $stmt->fetch();

// Weekly summary
$stmt = $pdo->prepare("SELECT SUM(minutes_spent) as total_min FROM screen_time WHERE user_id = ? AND log_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
$stmt->execute([$user_id]);
$weekly_minutes = $stmt->fetch()['total_min'] ?? 0;
$weekly_hours = round($weekly_minutes / 60, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Command Center | SafeScroll</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="padding-top: 100px;">
    <nav>
        <div class="container">
            <a href="dashboard.php" class="brand">SAFESCROLL</a>
            <div style="display: flex; gap: 2rem; align-items: center;">
                <div style="display: flex; gap: 1.5rem;">
                    <a href="assessment.php" style="color: var(--text-primary); text-decoration: none; font-size: 0.8rem; font-weight: 700; letter-spacing: 1px;">CHECKER</a>
                    <a href="tracker.php" style="color: var(--text-primary); text-decoration: none; font-size: 0.8rem; font-weight: 700; letter-spacing: 1px;">TRACKER</a>
                    <a href="analytics.php" style="color: var(--text-primary); text-decoration: none; font-size: 0.8rem; font-weight: 700; letter-spacing: 1px;">ANALYTICS</a>
                </div>
                <a href="logout.php" class="btn-neon btn-neon-outline" style="padding: 0.4rem 1.2rem; font-size: 0.7rem;">LOGOUT</a>
            </div>
        </div>
    </nav>

    <div id="live-status-pill" style="display: none;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 10px; height: 10px; background: #ff4d4d; border-radius: 50%; animation: pulse 1.5s infinite;"></div>
            <span id="active-platform-name" style="font-size: 0.8rem; font-weight: 800; color: white;">INSTAGRAM</span>
        </div>
        <span id="live-timer" style="font-family: monospace; font-size: 1.5rem; font-weight: 900; color: var(--accent-violet);">00:00</span>
        <button id="stop-tracking" class="btn-neon btn-neon-violet" style="padding: 0.5rem 1rem; font-size: 0.7rem; border-radius: 12px;">STOP & LOG</button>
    </div>

    <main class="container">
        <header style="margin-bottom: 4rem;">
            <p style="color: var(--accent-violet); font-weight: 800; letter-spacing: 2px; margin-bottom: 0.5rem;">COMMAND CENTER</p>
            <h1 class="hero-title" style="font-size: 3.5rem; margin-bottom: 0;">WELCOME, <span class="accent-text"><?php echo strtoupper(explode(' ', $user_name)[0]); ?></span></h1>
        </header>

        <section class="glass-panel" style="margin-bottom: 3rem; border-color: var(--accent-violet);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
                <h2 style="font-size: 1.25rem; font-weight: 900; letter-spacing: 1px;">LIVE RESEARCH LAUNCHER</h2>
                <div style="background: rgba(139, 92, 246, 0.1); color: var(--accent-violet); padding: 0.4rem 1rem; border-radius: 10px; font-size: 0.7rem; font-weight: 800; border: 1px solid var(--accent-violet);">TRACKING ENGINE ONLINE</div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1.5rem;">
                <?php 
                $platforms = [
                    ['name' => 'INSTAGRAM', 'url' => 'https://instagram.com', 'icon' => 'instagram', 'color' => '#E1306C'],
                    ['name' => 'TIKTOK', 'url' => 'https://tiktok.com', 'icon' => 'video', 'color' => '#00f2ea'],
                    ['name' => 'X', 'url' => 'https://x.com', 'icon' => 'twitter', 'color' => '#1DA1F2'],
                    ['name' => 'YOUTUBE', 'url' => 'https://youtube.com', 'icon' => 'youtube', 'color' => '#FF0000'],
                    ['name' => 'FACEBOOK', 'url' => 'https://facebook.com', 'icon' => 'facebook', 'color' => '#1877F2'],
                    ['name' => 'SNAPCHAT', 'url' => 'https://snapchat.com', 'icon' => 'ghost', 'color' => '#FFFC00']
                ];
                foreach ($platforms as $p):
                ?>
                <button class="launch-btn dash-card" data-platform="<?php echo $p['name']; ?>" data-url="<?php echo $p['url']; ?>" 
                        style="padding: 2rem; cursor: pointer; text-align: center; background: rgba(255,255,255,0.02);">
                    <div style="background: rgba(255,255,255,0.03); width: 60px; height: 60px; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; border: 1px solid rgba(255,255,255,0.05);">
                        <i data-lucide="<?php echo $p['icon']; ?>" style="color: <?php echo $p['color']; ?>; width: 28px; height: 28px;"></i>
                    </div>
                    <div style="font-size: 0.8rem; font-weight: 900; letter-spacing: 1px; color: var(--text-primary);"><?php echo $p['name']; ?></div>
                </button>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="cool-grid">
            <div class="dash-card">
                <p style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; margin-bottom: 1rem;">Risk Assessment</p>
                <div style="font-size: 2rem; font-weight: 900; color: var(--accent-violet); margin-bottom: 0.5rem;">
                    <?php echo $latest_assessment ? strtoupper($latest_assessment['result_category']) : 'NOT TESTED'; ?>
                </div>
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 2rem;">Based on your latest BSMAS check.</p>
                <a href="assessment.php" class="btn-neon btn-neon-violet" style="width: 100%; padding: 0.8rem; font-size: 0.75rem; border-radius: 16px;">RETAKE CHECK <i data-lucide="refresh-cw" style="width: 14px;"></i></a>
            </div>
            
            <div class="dash-card">
                <p style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; margin-bottom: 1rem;">Weekly Exposure</p>
                <div style="font-size: 3rem; font-weight: 900; color: var(--accent-cyan); margin-bottom: 0.5rem;">
                    <?php echo $weekly_hours; ?> <span style="font-size: 1rem; color: var(--text-secondary);">HRS</span>
                </div>
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 2rem;">Usage across all monitored platforms.</p>
                <a href="analytics.php" class="btn-neon btn-neon-outline" style="width: 100%; padding: 0.8rem; font-size: 0.75rem; border-radius: 16px;">VIEW ANALYTICS <i data-lucide="bar-chart" style="width: 14px;"></i></a>
            </div>

            <div class="dash-card" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(34, 211, 238, 0.1)); border-color: var(--accent-violet);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                    <i data-lucide="sparkles" style="color: #fbbf24; width: 20px;"></i>
                    <p style="font-weight: 900; letter-spacing: 1px; font-size: 0.85rem;">DAILY FOCUS</p>
                </div>
                <p style="font-size: 1rem; color: white; font-style: italic; margin-bottom: 2rem;">
                    "Social media is a tool, not a lifestyle. Master the scroll before it masters you."
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary);">RESEARCH CREDITS</span>
                    <span style="color: var(--accent-cyan); font-weight: 900;">2,450 XP</span>
                </div>
            </div>
        </div>
    </main>

    <style>
        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.4); opacity: 0.5; }
            100% { transform: scale(1); opacity: 1; }
        }
        .launch-btn:hover {
            border-color: var(--accent-violet) !important;
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 10px 40px rgba(139, 92, 246, 0.2);
        }
    </style>
    <script src="live_tracker.js"></script>
    <script>lucide.createIcons();</script>
</body>
</html>
