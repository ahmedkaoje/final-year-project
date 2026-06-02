<?php
require_once 'db_config.php';
require_once 'auth_helper.php';

redirectIfLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "MISSING CREDENTIALS";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR student_id = ?");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "ACCESS DENIED. INVALID CREDENTIALS.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SafeScroll</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1.5rem;">
    <div class="glass-panel animate-reveal" style="width: 100%; max-width: 420px; text-align: center; border-color: var(--accent-violet);">
        <div style="margin-bottom: 2.5rem;">
            <a href="index.php" class="brand" style="font-size: 2rem;">SAFESCROLL</a>
            <p style="color: var(--text-secondary); font-size: 0.8rem; letter-spacing: 1.5px; font-weight: 700; margin-top: 0.5rem; text-transform: uppercase;">Command Center Login</p>
        </div>

        <?php if ($error): ?>
            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid var(--danger); color: var(--danger); padding: 0.75rem; border-radius: 14px; margin-bottom: 1.5rem; font-size: 0.75rem; font-weight: 800;">
                <i data-lucide="alert-circle" style="width: 14px; vertical-align: middle; margin-right: 4px;"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div style="text-align: left; margin-bottom: 1.5rem;">
                <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-secondary); margin-left: 0.5rem; margin-bottom: 0.5rem; display: block;">USER IDENTIFIER</label>
                <input type="text" name="email" class="cool-input" placeholder="Email or Student ID" required>
            </div>
            <div style="text-align: left; margin-bottom: 2.5rem;">
                <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-secondary); margin-left: 0.5rem; margin-bottom: 0.5rem; display: block;">SECURE ACCESS KEY</label>
                <input type="password" name="password" class="cool-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-neon btn-neon-violet" style="width: 100%; justify-content: center; padding: 1.25rem;">AUTHORIZE SESSION</button>
        </form>

        <p style="margin-top: 2rem; font-size: 0.85rem; color: var(--text-secondary);">
            New user? <a href="register.php" style="color: var(--accent-violet); text-decoration: none; font-weight: 800;">REQUEST ACCESS</a>
        </p>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
