<?php
require_once 'db_config.php';
require_once 'auth_helper.php';

redirectIfLoggedIn();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $student_id = trim($_POST['student_id']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($full_name) || empty($email) || empty($student_id) || empty($password)) {
        $error = "ALL FIELDS ARE MANDATORY.";
    } elseif ($password !== $confirm_password) {
        $error = "ENCRYPTION KEYS DO NOT MATCH.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, student_id, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $student_id, $hashed_password]);
            $success = "IDENTITY CREATED. YOU MAY NOW AUTHORIZE.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "IDENTIFIER ALREADY REGISTERED IN DATABASE.";
            } else {
                $error = "SYSTEM ERROR. RETRY INITIATION.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initiate | SafeScroll</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 2rem;">
    <div class="glass-panel animate-reveal" style="width: 100%; max-width: 500px; text-align: center; border-color: var(--accent-violet);">
        <div style="margin-bottom: 2.5rem;">
            <a href="index.php" class="brand" style="font-size: 2rem;">SAFESCROLL</a>
            <p style="color: var(--text-secondary); font-size: 0.8rem; letter-spacing: 1.5px; font-weight: 700; margin-top: 0.5rem; text-transform: uppercase;">Identity Initiation</p>
        </div>

        <?php if ($error): ?>
            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid var(--danger); color: var(--danger); padding: 0.75rem; border-radius: 14px; margin-bottom: 1.5rem; font-size: 0.75rem; font-weight: 800;">
                <i data-lucide="alert-circle" style="width: 14px; vertical-align: middle; margin-right: 4px;"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success); color: var(--success); padding: 1rem; border-radius: 14px; margin-bottom: 1.5rem; font-size: 0.8rem; font-weight: 800;">
                <i data-lucide="check-circle" style="width: 16px; vertical-align: middle; margin-right: 6px;"></i> <?php echo $success; ?>
                <a href="login.php" style="color: var(--success); text-decoration: underline; margin-left: 10px;">LOGIN NOW</a>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div style="text-align: left; margin-bottom: 1.25rem;">
                <label style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); margin-left: 0.5rem; margin-bottom: 0.4rem; display: block;">FULL NAME</label>
                <input type="text" name="full_name" class="cool-input" placeholder="e.g. John Doe" required>
            </div>
            
            <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                <div style="text-align: left;">
                    <label style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); margin-left: 0.5rem; margin-bottom: 0.4rem; display: block;">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="cool-input" placeholder="name@maaun.edu.ng" required>
                </div>
                <div style="text-align: left;">
                    <label style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); margin-left: 0.5rem; margin-bottom: 0.4rem; display: block;">STUDENT ID</label>
                    <input type="text" name="student_id" class="cool-input" placeholder="MAAUN/001" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                <div style="text-align: left;">
                    <label style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); margin-left: 0.5rem; margin-bottom: 0.4rem; display: block;">ACCESS KEY</label>
                    <input type="password" name="password" class="cool-input" placeholder="••••••••" required>
                </div>
                <div style="text-align: left;">
                    <label style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); margin-left: 0.5rem; margin-bottom: 0.4rem; display: block;">CONFIRM KEY</label>
                    <input type="password" name="confirm_password" class="cool-input" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-neon btn-neon-violet" style="width: 100%; justify-content: center; padding: 1.1rem;">INITIATE IDENTITY</button>
        </form>

        <p style="margin-top: 2rem; font-size: 0.85rem; color: var(--text-secondary);">
            Already have an identity? <a href="login.php" style="color: var(--accent-violet); text-decoration: none; font-weight: 800;">AUTHORIZE ACCESS</a>
        </p>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
