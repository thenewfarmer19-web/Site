<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
session_start();

$error = '';
$success = '';

if (!Config::get('system.allow_registrations', true)) {
    die('Registrations are currently disabled');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $discord_name = trim($_POST['discord_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    if (empty($discord_name) || empty($password)) {
        $error = 'All fields are required';
    } elseif ($password !== $password_confirm) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        $result = Auth::register($discord_name, $password);
        
        if ($result['success']) {
            $success = 'Account created successfully! You can now login.';
        } else {
            $error = $result['error'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-card">
            <h1>Create Account</h1>
            <p class="text-muted">Join and start building your empire</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <a href="login.php">Click here to login</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label>Discord Username *</label>
                    <input type="text" name="discord_name" required placeholder="YourName#1234">
                </div>
                
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label>Confirm Password *</label>
                    <input type="password" name="password_confirm" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
            </form>
            
            <p class="text-center mt-3">
                Already have an account? <a href="login.php">Login</a>
            </p>
            <p class="text-center">
                <a href="index.php">&larr; Back to Home</a>
            </p>
        </div>
    </div>
</body>
</html>