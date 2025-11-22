<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/helpers.php';
session_start();

Auth::requireAdmin();

$users = $db->getAll('users');
$houses = $db->getAll('houses');
$cars = $db->getAll('cars');
$businesses = $db->getAll('businesses');
$transactions = $db->getAll('transactions');

$totalRevenue = array_sum(array_map(function($t) { return $t['amount'] ?? 0; }, $transactions));
$soldHouses = array_filter($houses, function($h) { return $h['is_sold']; });
$soldCars = array_filter($cars, function($c) { return $c['is_sold']; });

// Handle actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $userId = $_GET['user_id'] ?? '';
    
    if ($action === 'promote' && $userId) {
        $db->update('users', $userId, ['is_admin' => true]);
        header('Location: admin.php');
        exit;
    } elseif ($action === 'demote' && $userId) {
        $db->update('users', $userId, ['is_admin' => false]);
        header('Location: admin.php');
        exit;
    } elseif ($action === 'make_chief' && $userId) {
        $db->update('users', $userId, ['is_police_chief' => true]);
        header('Location: admin.php');
        exit;
    } elseif ($action === 'remove_chief' && $userId) {
        $db->update('users', $userId, ['is_police_chief' => false]);
        header('Location: admin.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>&#128295; Admin Panel</h1>
                <p class="text-muted">System Management</p>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="card">
            <h2>System Overview</h2>
            <div class="stats-row" style="margin-top: 1.5rem;">
                <div class="stat-box">
                    <div style="font-size: 3rem;">&#128100;</div>
                    <div class="stat-value"><?php echo count($users); ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-box">
                    <div style="font-size: 3rem;">&#128176;</div>
                    <div class="stat-value"><?php echo Helpers::formatMoney($totalRevenue); ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <div class="stat-box">
                    <div style="font-size: 3rem;">&#127968;</div>
                    <div class="stat-value"><?php echo count($houses); ?></div>
                    <div class="stat-label">Total Houses</div>
                </div>
                <div class="stat-box">
                    <div style="font-size: 3rem;">&#128663;</div>
                    <div class="stat-value"><?php echo count($cars); ?></div>
                    <div class="stat-label">Total Cars</div>
                </div>
                <div class="stat-box">
                    <div style="font-size: 3rem;">&#127970;</div>
                    <div class="stat-value"><?php echo count($businesses); ?></div>
                    <div class="stat-label">Businesses</div>
                </div>
                <div class="stat-box">
                    <div style="font-size: 3rem;">&#128179;</div>
                    <div class="stat-value"><?php echo count($transactions); ?></div>
                    <div class="stat-label">Transactions</div>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="card">
            <h2>Quick Actions</h2>
            <div class="action-grid" style="margin-top: 1rem;">
                <a href="admin_users.php" class="action-card">
                    <div class="action-icon">&#128100;</div>
                    <div class="action-title">User Management</div>
                </a>
                <a href="admin_jobs.php" class="action-card">
                    <div class="action-icon">&#128188;</div>
                    <div class="action-title">Job System</div>
                </a>
                <a href="admin_config.php" class="action-card">
                    <div class="action-icon">&#9881;</div>
                    <div class="action-title">System Config</div>
                </a>
                <a href="admin_logs.php" class="action-card">
                    <div class="action-icon">&#128196;</div>
                    <div class="action-title">Audit Logs</div>
                </a>
            </div>
        </div>
        
        <!-- Recent Users -->
        <div class="card">
            <h2>User Management</h2>
            <div class="table-responsive mt-2">
                <table>
                    <thead>
                        <tr>
                            <th>Discord Name</th>
                            <th>Bank Balance</th>
                            <th>Credit Score</th>
                            <th>Roles</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <?php $bankAccount = $db->findById('bank_accounts', $user['bank_account_id']); ?>
                            <tr>
                                <td><strong><?php echo Helpers::sanitize($user['discord_name']); ?></strong></td>
                                <td><?php echo Helpers::formatMoney($bankAccount['balance'] ?? 0); ?></td>
                                <td><?php echo $user['credit_score'] ?? 750; ?></td>
                                <td>
                                    <?php if ($user['is_admin']): ?>
                                        <span class="badge">Admin</span>
                                    <?php endif; ?>
                                    <?php if ($user['is_police_chief'] ?? false): ?>
                                        <span class="badge badge-business">Police Chief</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo Helpers::formatDate($user['created_at']); ?></td>
                                <td>
                                    <?php if (!$user['is_admin']): ?>
                                        <a href="?action=promote&user_id=<?php echo $user['id']; ?>" class="link">Make Admin</a>
                                    <?php elseif ($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="?action=demote&user_id=<?php echo $user['id']; ?>" class="link">Remove Admin</a>
                                    <?php endif; ?>
                                    &bull;
                                    <?php if (!($user['is_police_chief'] ?? false)): ?>
                                        <a href="?action=make_chief&user_id=<?php echo $user['id']; ?>" class="link">Make Chief</a>
                                    <?php else: ?>
                                        <a href="?action=remove_chief&user_id=<?php echo $user['id']; ?>" class="link">Remove Chief</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Recent Transactions -->
        <div class="card">
            <h2>Recent Transactions</h2>
            <div class="table-responsive mt-2">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Tax</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $recentTx = array_slice(array_reverse($transactions), 0, 20);
                        foreach ($recentTx as $tx): 
                        ?>
                            <tr>
                                <td><?php echo Helpers::formatDateTime($tx['timestamp']); ?></td>
                                <td><span class="badge"><?php echo ucfirst($tx['type']); ?></span></td>
                                <td><?php echo Helpers::formatMoney($tx['amount']); ?></td>
                                <td><?php echo Helpers::formatMoney($tx['tax'] ?? 0); ?></td>
                                <td><?php echo Helpers::sanitize($tx['description'] ?? 'N/A'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>