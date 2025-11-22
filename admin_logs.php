<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/helpers.php';
session_start();

Auth::requireAdmin();

$logs = $db->getAll('audit_logs');
usort($logs, function($a, $b) {
    return strtotime($b['timestamp']) - strtotime($a['timestamp']);
});

$logs = array_slice($logs, 0, 100); // Last 100 logs
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>&#128196; Audit Logs</h1>
                <p class="text-muted">System activity history</p>
            </div>
            <a href="admin.php" class="btn btn-secondary">Back to Admin</a>
        </div>
        
        <div class="card">
            <h2>Recent Activity (Last 100)</h2>
            <?php if (empty($logs)): ?>
                <p class="text-muted">No logs yet</p>
            <?php else: ?>
                <div class="table-responsive mt-2">
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>User ID</th>
                                <th>Action</th>
                                <th>Details</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?php echo Helpers::formatDateTime($log['timestamp']); ?></td>
                                    <td><code><?php echo $log['user_id']; ?></code></td>
                                    <td><span class="badge"><?php echo Helpers::sanitize($log['action']); ?></span></td>
                                    <td><?php echo Helpers::sanitize($log['details']); ?></td>
                                    <td><code><?php echo $log['ip']; ?></code></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>