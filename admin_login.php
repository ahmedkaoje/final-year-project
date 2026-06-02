<?php
require_once 'db_config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === 'Admin' && $password === 'Password123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_analytics.php");
        exit();
    } else {
        $error = "INVALID RESEARCHER CREDENTIALS.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Researcher Access | SafeScroll</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1.5rem;">
    <div class="glass-panel animate-reveal" style="width: 100%; max-width: 400px; text-align: center; border-color: var(--accent-cyan);">
        <div style="margin-bottom: 2.5rem;">
            <a href="index.php" class="brand">SAFESCROLL</a>
            <p style="color: var(--accent-cyan); font-size: 0.75rem; letter-spacing: 2px; font-weight: 800; margin-top: 0.5rem; text-transform: uppercase;">Researcher Portal</p>
        </div>

        <?php if ($error): ?>
            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid var(--danger); color: var(--danger); padding: 0.75rem; border-radius: 14px; margin-bottom: 1.5rem; font-size: 0.75rem; font-weight: 800;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div style="text-align: left; margin-bottom: 1.5rem;">
                <label style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); margin-left: 0.5rem; margin-bottom: 0.4rem; display: block;">ADMIN USERNAME</label>
                <input type="text" name="username" class="cool-input" placeholder="Admin" required>
            </div>
            <div style="text-align: left; margin-bottom: 2.5rem;">
                <label style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); margin-left: 0.5rem; margin-bottom: 0.4rem; display: block;">RESEARCH KEY</label>
                <input type="password" name="password" class="cool-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-neon btn-neon-violet" style="width: 100%; justify-content: center; background: var(--accent-cyan); box-shadow: var(--glow-cyan); border: none;">ACCESS RESEARCH HUB</button>
        </form>

        <p style="margin-top: 2rem; font-size: 0.8rem; color: var(--text-secondary);">
            Authorized access only. All actions are logged.
        </p>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
