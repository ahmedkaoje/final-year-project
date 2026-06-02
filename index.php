<?php
require_once 'db_config.php';
require_once 'auth_helper.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeScroll | Reclaim Your Time</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <nav>
        <div class="container">
            <a href="index.php" class="brand">SAFESCROLL</a>
            <div style="display: flex; align-items: center; gap: 2rem;">
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn-neon btn-neon-violet" style="padding: 0.6rem 1.5rem;">DASHBOARD</a>
                <?php else: ?>
                    <a href="login.php" style="color: var(--text-secondary); text-decoration: none; font-weight: 600; font-size: 0.85rem; letter-spacing: 1px;">LOGIN</a>
                    <a href="register.php" class="btn-neon btn-neon-violet" style="padding: 0.6rem 1.5rem;">GET STARTED</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <section style="padding: 180px 0 100px;">
            <div class="container" style="text-align: center;">
                <h1 class="hero-title animate-reveal">DIGITAL <br><span class="accent-text">FREEDOM</span></h1>
                <p class="animate-reveal" style="color: var(--text-secondary); font-size: 1.25rem; max-width: 600px; margin: 0 auto 3.5rem; animation-delay: 0.2s;">
                    The ultimate AI-powered social media monitor for MAAUN students. Track, analyze, and break the cycle of addiction with real-time analytics.
                </p>
                <div class="animate-reveal" style="display: flex; gap: 1.5rem; justify-content: center; animation-delay: 0.4s;">
                    <a href="register.php" class="btn-neon btn-neon-violet">START ASSESSMENT <i data-lucide="arrow-right"></i></a>
                    <a href="#vision" class="btn-neon btn-neon-outline">OUR VISION</a>
                </div>
            </div>
        </section>

        <section id="vision" class="container" style="padding: 100px 0;">
            <div class="cool-grid">
                <div class="glass-panel animate-reveal" style="animation-delay: 0.5s;">
                    <div style="width: 64px; height: 64px; background: rgba(139, 92, 246, 0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin-bottom: 2rem;">
                        <i data-lucide="zap" style="color: var(--accent-violet);"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Live Sync</h3>
                    <p style="color: var(--text-secondary);">Real-time tracking engine that captures every second of your social media usage automatically.</p>
                </div>
                <div class="glass-panel animate-reveal" style="animation-delay: 0.6s;">
                    <div style="width: 64px; height: 64px; background: rgba(34, 211, 238, 0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin-bottom: 2rem;">
                        <i data-lucide="brain" style="color: var(--accent-cyan);"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Behavior AI</h3>
                    <p style="color: var(--text-secondary);">Validated clinical assessments (BSMAS) to evaluate your digital health risk profile.</p>
                </div>
                <div class="glass-panel animate-reveal" style="animation-delay: 0.7s;">
                    <div style="width: 64px; height: 64px; background: rgba(244, 114, 182, 0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin-bottom: 2rem;">
                        <i data-lucide="bar-chart-big" style="color: var(--accent-pink);"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Data Research</h3>
                    <p style="color: var(--text-secondary);">Contribute to landmark social media research at MAAUN with fully anonymized data points.</p>
                </div>
            </div>
        </section>
    </main>

    <footer style="padding: 100px 0 50px; border-top: 1px solid var(--glass-border); margin-top: 100px;">
        <div class="container" style="text-align: center;">
            <a href="#" class="brand" style="font-size: 1.5rem;">SAFESCROLL</a>
            <p style="color: var(--text-secondary); font-size: 0.85rem; margin-top: 1.5rem;">&copy; <?php echo date('Y'); ?> Developed for MAAUN Research Initiative. All Rights Reserved.</p>
        </div>
    </footer>

    <script>lucide.createIcons();</script>
</body>
</html>
