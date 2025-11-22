<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $discord_name = $_POST['discord_name'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (Auth::login($discord_name, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-card">
            <h1>Welcome Back</h1>
            <p class="text-muted">Sign in to access your account</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label>Discord Username</label>
                    <input type="text" name="discord_name" required placeholder="YourName#1234">
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <p class="text-center mt-3">
                Don't have an account? <a href="signup.php">Sign up</a>
            </p>
            <p class="text-center">
                <a href="index.php">&larr; Back to Home</a>
            </p>
        </div>
    </div>
</body>
</html>