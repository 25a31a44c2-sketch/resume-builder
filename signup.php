<?php
session_start();
$errors = $_SESSION['signup_errors'] ?? [];
$old = $_SESSION['signup_data'] ?? [];
// Clear session data after retrieving
unset($_SESSION['signup_errors'], $_SESSION['signup_data']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up · ResumeBuilder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>📄 Resume<span>Builder</span></header>
    <nav>
        <a href="home.php" class="nav-link">Home</a>
        <a href="templates.html" class="nav-link">Templates</a>
        <a href="aboutus.html" class="nav-link">About Us</a>
        <a href="builder.html" class="nav-link">Resume Builder</a>
        <a href="helpline.html" class="nav-link">Helpline</a>
        <a href="login.php" class="nav-link">Log in</a>
        <a href="signup.php" class="nav-link active">Sign up</a>
    </nav>

    <main>
        <section class="card" style="max-width: 500px; margin: 0 auto;">
            <h2>Create an account</h2>
            <?php if (!empty($errors)): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 0.8rem; border-radius: 18px; margin-bottom: 1rem;">
                    <ul style="margin-left: 1.2rem;">
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="post" action="register.php">
                <div class="form-group">
                    <label for="name">Full name</label>
                    <input type="text" id="name" name="name" placeholder="Jamie Lee" required value="<?= htmlspecialchars($old['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label for="confirm">Confirm password</label>
                    <input type="password" id="confirm" name="confirm" placeholder="••••••••" required>
                </div>
                <button type="submit" class="primary" style="width: 100%;">Sign up</button>
            </form>
            <p style="text-align: center; margin-top: 1.5rem;">
                Already have an account? <a href="login.php">Log in</a>
            </p>
        </section>
    </main>

    <footer>
        © 2025 ResumeBuilder — demo project. All rights reserved.
    </footer>
</body>
</html>