<?php
require_once 'db_config.php';
require_once 'auth_helper.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success = false;
$result = null;

$questions = [
    "You spend a lot of time thinking about social media or planning how to use it.",
    "You feel an urge to use social media more and more.",
    "You use social media in order to forget about personal problems.",
    "You have tried to cut down on the use of social media without success.",
    "You become restless or troubled if you are prohibited from using social media.",
    "You use social media so much that it has had a negative impact on your job/studies."
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $scores = $_POST['q'];
    $total_score = array_sum($scores);
    
    $category = "";
    if ($total_score <= 12) $category = "LOW RISK";
    elseif ($total_score <= 18) $category = "MODERATE";
    elseif ($total_score <= 24) $category = "AT RISK";
    else $category = "HIGH RISK";

    $responses = json_encode($scores);

    try {
        $stmt = $pdo->prepare("INSERT INTO assessments (user_id, score, result_category, responses) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $total_score, $category, $responses]);
        $success = true;
        $result = ["score" => $total_score, "category" => $category];
    } catch (PDOException $e) {
        die("Error saving assessment: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Risk Assessment | SafeScroll</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .question-row {
            padding: 1.5rem;
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
            transition: var(--transition-smooth);
        }
        .question-row:hover { background: rgba(255,255,255,0.02); }
        .question-row:last-child { border-bottom: none; }
        .options { display: flex; gap: 1rem; }
        .option-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }
        .option-item label { font-size: 0.65rem; color: var(--text-secondary); font-weight: 800; }
        
        input[type="radio"] {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid var(--glass-border);
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition-smooth);
        }
        input[type="radio"]:checked {
            border-color: var(--accent-violet);
            background: var(--accent-violet);
            box-shadow: 0 0 10px var(--accent-violet);
        }

        .result-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(3, 7, 18, 0.95);
            backdrop-filter: blur(20px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 1.5rem;
        }
    </style>
</head>
<body style="padding-top: 100px;">
    <nav>
        <div class="container">
            <a href="dashboard.php" class="brand">SAFESCROLL</a>
            <a href="dashboard.php" class="btn-neon btn-neon-outline" style="padding: 0.5rem 1rem;">CANCEL</a>
        </div>
    </nav>

    <main class="container" style="max-width: 900px;">
        <header style="margin-bottom: 3rem; text-align: center;">
            <p style="color: var(--accent-violet); font-weight: 800; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 0.5rem;">CLINICAL EVALUATION</p>
            <h1 class="hero-title" style="font-size: 2.5rem;">ADDICTION CHECKER</h1>
        </header>

        <?php if ($success): ?>
            <div class="result-overlay">
                <div class="glass-panel animate-reveal" style="max-width: 500px; text-align: center; border-color: var(--accent-violet);">
                    <div style="background: rgba(139, 92, 246, 0.2); width: 80px; height: 80px; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; border: 1px solid var(--accent-violet);">
                        <i data-lucide="shield-check" style="color: var(--accent-violet); width: 40px; height: 40px;"></i>
                    </div>
                    <p style="font-weight: 800; color: var(--text-secondary); letter-spacing: 1px; font-size: 0.75rem;">EVALUATION COMPLETE</p>
                    <h2 style="font-size: 2.5rem; font-weight: 900; margin: 0.5rem 0;" class="accent-text"><?php echo $result['category']; ?></h2>
                    <p style="color: var(--text-secondary); margin-bottom: 2rem;">Clinical Score: <b><?php echo $result['score']; ?> / 30</b></p>
                    
                    <div style="text-align: left; background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 20px; margin-bottom: 2.5rem; border: 1px solid var(--glass-border);">
                        <p style="font-size: 0.7rem; font-weight: 900; color: var(--accent-violet); margin-bottom: 0.5rem;">NEBULA RECOMMENDATION</p>
                        <p style="font-size: 0.9rem; color: var(--text-primary);">
                            <?php if ($result['score'] > 20): ?>
                                High dependency detected. We recommend activating strict "Focus Hub" limits and scheduling a 48-hour digital detox to reset your neural pathways.
                            <?php else: ?>
                                Optimized digital health. You maintain a balanced relationship with social media. Continue using SafeScroll to monitor periodic trends.
                            <?php endif; ?>
                        </p>
                    </div>

                    <a href="dashboard.php" class="btn-neon btn-neon-violet" style="width: 100%; justify-content: center;">RETURN TO HUB</a>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" class="glass-panel" style="padding: 0; overflow: hidden;">
            <?php foreach ($questions as $index => $q): ?>
                <div class="question-row">
                    <p style="font-weight: 600; flex: 1;"><?php echo ($index + 1) . ". " . $q; ?></p>
                    <div class="options">
                        <?php 
                        $labels = ["RARE", "SELDOM", "SOMETIMES", "OFTEN", "ALWAYS"];
                        for ($i = 1; $i <= 5; $i++): 
                        ?>
                            <div class="option-item">
                                <input type="radio" name="q[<?php echo $index; ?>]" value="<?php echo $i; ?>" required>
                                <label><?php echo $labels[$i-1]; ?></label>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <div style="padding: 2.5rem; text-align: center; background: rgba(255,255,255,0.02);">
                <button type="submit" class="btn-neon btn-neon-violet" style="padding: 1.25rem 4rem;">SUBMIT DATA FOR ANALYSIS</button>
            </div>
        </form>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>
