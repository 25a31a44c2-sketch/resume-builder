<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header("Location: home.php");  // or home.html – but we might need to make it .php for dynamic content
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in · ResumeBuilder</title>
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
        <a href="login.php" class="nav-link active">Log in</a>
        <a href="signup.php" class="nav-link">Sign up</a>
    </nav>

    <main>
        <section class="card" style="max-width: 500px; margin: 0 auto;">
            <h2>Log in to your account</h2>
            <?php if ($error): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 0.8rem; border-radius: 18px; margin-bottom: 1rem;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['registered'])): ?>
                <div style="background: #d4edda; color: #155724; padding: 0.8rem; border-radius: 18px; margin-bottom: 1rem;">Registration successful! Please log in.</div>
            <?php endif; ?>
            <form method="post" action="login.php">
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="primary" style="width: 100%;">Log in</button>
            </form>
            <p style="text-align: center; margin-top: 1.5rem;">
                Don't have an account? <a href="signup.php">Sign up</a>
            </p>
            <p style="text-align: center; margin-top: 0.5rem;">
                <a href="#" style="font-size: 0.9rem;">Forgot password?</a>
            </p>
        </section>
    </main>

    <footer>
        © 2025 ResumeBuilder — demo project. All rights reserved.
    </footer>
</body>
</html>