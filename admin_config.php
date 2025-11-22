<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
session_start();

Auth::requireAdmin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taxRate = floatval($_POST['tax_rate']);
    $startingBalance = floatval($_POST['starting_balance']);
    $allowRegistrations = isset($_POST['allow_registrations']);
    
    Config::set('banking.tax_rate', $taxRate);
    Config::set('banking.starting_balance', $startingBalance);
    Config::set('system.allow_registrations', $allowRegistrations);
    
    $success = 'Configuration updated successfully!';
}

$currentConfig = Config::load();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Configuration - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>&#9881; System Configuration</h1>
                <p class="text-muted">Manage system settings</p>
            </div>
            <a href="admin.php" class="btn btn-secondary">Back to Admin</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h2>General Settings</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Tax Rate (%)</label>
                    <input type="number" name="tax_rate" step="0.1" value="<?php echo $currentConfig['banking']['tax_rate']; ?>">
                    <small class="text-muted">Percentage charged on all transactions</small>
                </div>
                
                <div class="form-group">
                    <label>Starting Balance (€)</label>
                    <input type="number" name="starting_balance" step="1" value="<?php echo $currentConfig['banking']['starting_balance']; ?>">
                    <small class="text-muted">Initial bank balance for new users</small>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="allow_registrations" <?php echo $currentConfig['system']['allow_registrations'] ? 'checked' : ''; ?>>
                        Allow New Registrations
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Discord Webhooks</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Transactions Webhook</div>
                    <div class="info-value" style="font-size: 0.875rem; word-break: break-all;">
                        <?php echo $currentConfig['discord']['webhook_transactions'] ? 'Configured' : 'Not Set'; ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Admin Logs Webhook</div>
                    <div class="info-value">
                        <?php echo $currentConfig['discord']['webhook_admin_logs'] ? 'Configured' : 'Not Set'; ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Police Webhook</div>
                    <div class="info-value">
                        <?php echo $currentConfig['discord']['webhook_police'] ? 'Configured' : 'Not Set'; ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Suspicious Activity Webhook</div>
                    <div class="info-value">
                        <?php echo $currentConfig['discord']['webhook_suspicious'] ? 'Configured' : 'Not Set'; ?>
                    </div>
                </div>
            </div>
            <p class="text-muted mt-2">Edit configs/config.json to change webhook URLs</p>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>