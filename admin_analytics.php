<?php
require_once 'db_config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Aggregated Statistics for Research (Admin View)

// 1. Addiction Prevalence
$stmt = $pdo->query("
    SELECT result_category, COUNT(*) as total 
    FROM assessments 
    GROUP BY result_category
");
$prevalence = $stmt->fetchAll();

$prev_labels = [];
$prev_values = [];
foreach ($prevalence as $row) {
    $prev_labels[] = strtoupper($row['result_category']);
    $prev_values[] = $row['total'];
}

// 2. Population-wide Platform Usage
$stmt = $pdo->query("
    SELECT platform_name, AVG(minutes_spent) as avg_min 
    FROM screen_time 
    GROUP BY platform_name 
    ORDER BY avg_min DESC
");
$avg_usage = $stmt->fetchAll();

$u_labels = [];
$u_values = [];
foreach ($avg_usage as $row) {
    $u_labels[] = strtoupper($row['platform_name']);
    $u_values[] = round($row['avg_min'], 1);
}

// 3. General Stats
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_assessments = $pdo->query("SELECT COUNT(*) FROM assessments")->fetchColumn();
$avg_score = $pdo->query("SELECT AVG(score) FROM assessments")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Researcher Hub | SafeScroll</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="padding-top: 100px;">
    <nav>
        <div class="container">
            <a href="index.php" class="brand">SAFESCROLL <span style="font-size: 0.7rem; color: var(--accent-cyan);">RESEARCHER</span></a>
            <a href="logout.php" class="btn-neon btn-neon-outline" style="padding: 0.5rem 1.5rem;">EXIT HUB</a>
        </div>
    </nav>

    <main class="container">
        <header style="margin-bottom: 3.5rem;">
            <p style="color: var(--accent-cyan); font-weight: 800; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 0.5rem;">POPULATION ANALYTICS</p>
            <h1 class="hero-title" style="font-size: 3rem;">RESEARCH HUB</h1>
        </header>

        <div class="cool-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 3rem;">
            <div class="dash-card">
                <p style="color: var(--text-secondary); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; margin-bottom: 0.5rem;">Total Participants</p>
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--accent-violet);"><?php echo $total_users; ?></div>
            </div>
            <div class="dash-card">
                <p style="color: var(--text-secondary); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; margin-bottom: 0.5rem;">Assessments</p>
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--accent-cyan);"><?php echo $total_assessments; ?></div>
            </div>
            <div class="dash-card">
                <p style="color: var(--text-secondary); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; margin-bottom: 0.5rem;">Avg. Addiction Score</p>
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--accent-pink);"><?php echo round($avg_score, 1); ?><span style="font-size: 0.8rem; opacity: 0.5;">/30</span></div>
            </div>
        </div>

        <div class="cool-grid" style="grid-template-columns: 1fr 1.5fr;">
            <!-- Prevalence Chart -->
            <div class="glass-panel">
                <h3 style="font-size: 0.9rem; font-weight: 900; letter-spacing: 1px; margin-bottom: 2rem;">ADDICTION PREVALENCE</h3>
                <canvas id="prevChart" height="250"></canvas>
            </div>

            <!-- Avg Usage Chart -->
            <div class="glass-panel">
                <h3 style="font-size: 0.9rem; font-weight: 900; letter-spacing: 1px; margin-bottom: 2rem;">DAILY EXPOSURE PER PLATFORM</h3>
                <canvas id="avgUsageChart" height="250"></canvas>
            </div>
        </div>

        <section style="margin-top: 4rem;">
            <div class="glass-panel" style="border-color: var(--accent-cyan);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <div>
                        <h2 style="font-size: 1.5rem; font-weight: 900; letter-spacing: 1px;">DATA EXPORT Protcols</h2>
                        <p style="color: var(--text-secondary); font-size: 0.85rem; margin-top: 0.5rem;">Anonymized datasets available for SPSS, R, and Python analysis.</p>
                    </div>
                    <div style="display: flex; gap: 1rem;">
                        <button class="btn-neon btn-neon-violet" style="padding: 0.75rem 1.5rem; font-size: 0.75rem;"><i data-lucide="download" style="width: 14px;"></i> CSV EXPORT</button>
                        <button class="btn-neon btn-neon-outline" style="padding: 0.75rem 1.5rem; font-size: 0.75rem;"><i data-lucide="file-text" style="width: 14px;"></i> PDF REPORT</button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        lucide.createIcons();
        Chart.defaults.color = '#9ca3af';
        Chart.defaults.font.family = "'Outfit', sans-serif";

        // Prevalence Chart
        new Chart(document.getElementById('prevChart'), {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($prev_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($prev_values); ?>,
                    backgroundColor: ['#10b981', '#f59e0b', '#f43f5e', '#8b5cf6'],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 20, font: { size: 10, weight: 'bold' } } }
                }
            }
        });

        // Avg Usage Chart
        new Chart(document.getElementById('avgUsageChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($u_labels); ?>,
                datasets: [{
                    label: 'AVG MINUTES',
                    data: <?php echo json_encode($u_values); ?>,
                    backgroundColor: 'rgba(34, 211, 238, 0.4)',
                    borderColor: '#22d3ee',
                    borderWidth: 2,
                    borderRadius: 10
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                scales: {
                    x: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>
