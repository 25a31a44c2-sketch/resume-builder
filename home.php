<?php
session_start();
$loggedIn = isset($_SESSION['user_id']);
$userName = $loggedIn ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home · ResumeBuilder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>📄 Resume<span>Builder</span></header>
    <nav>
        <a href="home.php" class="nav-link active">Home</a>
        <a href="templates.html" class="nav-link">Templates</a>
        <a href="aboutus.html" class="nav-link">About Us</a>
        <a href="builder.html" class="nav-link">Resume Builder</a>
        <a href="helpline.html" class="nav-link">Helpline</a>
        <?php if ($loggedIn): ?>
            <span style="color: #1e2b3c; padding: 0.5rem 1rem;">Welcome, <?= htmlspecialchars($userName) ?></span>
            <a href="logout.php" class="nav-link">Logout</a>
        <?php else: ?>
            <a href="login.php" class="nav-link">Log in</a>
            <a href="signup.php" class="nav-link">Sign up</a>
        <?php endif; ?>
    </nav>

    <main>
        <section class="card">
            <h2>Home</h2>
            <p class="lead">Build a resume that stands out — fast, free, and professional.</p>
            <p>Whether you're a student, freelancer, or executive, our builder helps you create an ATS-friendly resume in minutes. Explore our <strong><a href="templates.html">templates</a></strong> or jump straight to the <strong><a href="builder.html">Resume Builder</a></strong>.</p>
            
            <div class="highlight-box">
                ⚡ 20+ designer templates · real‑time preview · export to PDF · no sign‑up required
            </div>

            <div class="feature-grid">
                <div class="feature">📝 Easy step‑by‑step editor</div>
                <div class="feature">🎯 ATS keyword optimizer</div>
                <div class="feature">📄 Download as PDF or DOCX</div>
                <div class="feature">🌟 Modern, clean templates</div>
            </div>

            <div class="stats-row">
                <div class="stat-block">
                    <span class="stat-number">200k+</span>
                    <span class="stat-label">resumes created</span>
                </div>
                <div class="stat-block">
                    <span class="stat-number">4.8/5</span>
                    <span class="stat-label">user rating</span>
                </div>
                <div class="stat-block">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">templates</span>
                </div>
            </div>
        </section>
    </main>

    <footer>
        © 2025 ResumeBuilder — demo project. All rights reserved.
    </footer>
</body>
</html>