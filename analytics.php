<?php
require_once 'db_config.php';
require_once 'auth_helper.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// 1. Fetch daily totals
$stmt = $pdo->prepare("
    SELECT log_date, SUM(minutes_spent) as total_min 
    FROM screen_time 
    WHERE user_id = ? AND log_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY log_date 
    ORDER BY log_date ASC
");
$stmt->execute([$user_id]);
$daily_data = $stmt->fetchAll();

$labels = [];
$values = [];
foreach ($daily_data as $row) {
    $labels[] = date('D', strtotime($row['log_date']));
    $values[] = round($row['total_min'] / 60, 1);
}

// 2. Platform breakdown
$stmt = $pdo->prepare("
    SELECT platform_name, SUM(minutes_spent) as total_min 
    FROM screen_time 
    WHERE user_id = ? 
    GROUP BY platform_name 
    ORDER BY total_min DESC
");
$stmt->execute([$user_id]);
$platform_data = $stmt->fetchAll();

$p_labels = [];
$p_values = [];
foreach ($platform_data as $row) {
    $p_labels[] = $row['platform_name'];
    $p_values[] = $row['total_min'];
}

// 3. Assessment history
$stmt = $pdo->prepare("SELECT * FROM assessments WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$assessments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deep Analytics | SafeScroll</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="padding-top: 100px;">
    <nav>
        <div class="container">
            <a href="dashboard.php" class="brand">SAFESCROLL</a>
            <a href="dashboard.php" class="btn-neon btn-neon-outline" style="padding: 0.5rem 1.5rem;">HUB</a>
        </div>
    </nav>

    <main class="container">
        <header style="margin-bottom: 3rem;">
            <p style="color: var(--accent-pink); font-weight: 800; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 0.5rem;">BEHAVIORAL INSIGHTS</p>
            <h1 class="hero-title" style="font-size: 3rem;">DEEP ANALYTICS</h1>
        </header>

        <div class="cool-grid" style="grid-template-columns: 1.5fr 1fr;">
            <!-- Usage Chart -->
            <div class="glass-panel">
                <h3 style="font-size: 1rem; font-weight: 900; letter-spacing: 1px; margin-bottom: 2rem;">WEEKLY EXPOSURE (HOURS)</h3>
                <canvas id="usageChart" height="150"></canvas>
            </div>

            <!-- Distribution Chart -->
            <div class="glass-panel">
                <h3 style="font-size: 1rem; font-weight: 900; letter-spacing: 1px; margin-bottom: 2rem;">PLATFORM SYNC</h3>
                <canvas id="platformChart" height="250"></canvas>
            </div>
        </div>

        <section style="margin-top: 4rem;">
            <div class="glass-panel">
                <h2 style="font-size: 1.5rem; font-weight: 900; margin-bottom: 2.5rem; letter-spacing: 1px;">HISTORICAL ARCHIVE</h2>
                <?php if (empty($assessments)): ?>
                    <p style="text-align: center; color: var(--text-secondary); padding: 4rem;">NO HISTORICAL DATA DETECTED.</p>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                            <thead>
                                <tr style="text-align: left; border-bottom: 1px solid var(--glass-border);">
                                    <th style="padding: 1rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">TIMESTAMP</th>
                                    <th style="padding: 1rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">RISK LEVEL</th>
                                    <th style="padding: 1rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">SCORE</th>
                                    <th style="padding: 1rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">PROTOCOL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assessments as $a): ?>
                                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.02); transition: var(--transition-smooth);">
                                        <td style="padding: 1.25rem 1rem; font-weight: 600; font-size: 0.9rem;"><?php echo date('d M Y', strtotime($a['created_at'])); ?></td>
                                        <td style="padding: 1.25rem 1rem;">
                                            <span style="padding: 0.3rem 0.8rem; border-radius: 10px; background: rgba(139, 92, 246, 0.1); color: var(--accent-violet); font-size: 0.7rem; font-weight: 900; border: 1px solid rgba(139, 92, 246, 0.2);">
                                                <?php echo $a['result_category']; ?>
                                            </span>
                                        </td>
                                        <td style="padding: 1.25rem 1rem; font-family: monospace; font-size: 1rem; color: var(--accent-cyan);"><?php echo $a['score']; ?>/30</td>
                                        <td style="padding: 1.25rem 1rem;">
                                            <a href="#" style="color: var(--text-secondary); text-decoration: none; font-size: 0.75rem; font-weight: 800;">[ VIEW REPORT ]</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <script>
        lucide.createIcons();

        Chart.defaults.color = '#9ca3af';
        Chart.defaults.font.family = "'Outfit', sans-serif";

        // Usage Chart
        new Chart(document.getElementById('usageChart'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'HOURS',
                    data: <?php echo json_encode($values); ?>,
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#8b5cf6',
                    pointBorderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { grid: { color: 'rgba(255,255,255,0.05)' } },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });

        // Platform Chart
        new Chart(document.getElementById('platformChart'), {
            type: 'polarArea',
            data: {
                labels: <?php echo json_encode($p_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($p_values); ?>,
                    backgroundColor: [
                        'rgba(139, 92, 246, 0.6)', 'rgba(34, 211, 238, 0.6)', 'rgba(244, 114, 182, 0.6)', 
                        'rgba(245, 158, 11, 0.6)', 'rgba(16, 185, 129, 0.6)', 'rgba(239, 68, 68, 0.6)'
                    ],
                    borderColor: 'transparent'
                }]
            },
            options: {
                responsive: true,
                scales: { r: { grid: { color: 'rgba(255,255,255,0.1)' }, angleLines: { color: 'rgba(255,255,255,0.1)' }, ticks: { display: false } } },
                plugins: { legend: { position: 'bottom', labels: { padding: 20, font: { size: 10 } } } }
            }
        });
    </script>
</body>
</html>
