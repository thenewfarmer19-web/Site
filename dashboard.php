<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/banking.php';
require_once 'includes/helpers.php';
session_start();

Auth::requireLogin();

$user = Auth::getCurrentUser();
$bankAccount = Banking::getAccount($user['bank_account_id']);

// Get user's properties
$ownedHouses = array_filter($db->getAll('houses'), function($h) use ($user) {
    return isset($h['owner_id']) && $h['owner_id'] == $user['id'];
});

$ownedCars = array_filter($db->getAll('cars'), function($c) use ($user) {
    return isset($c['owner_id']) && $c['owner_id'] == $user['id'];
});

// Get user's listings
$myHouseListings = array_filter($db->getAll('houses'), function($h) use ($user) {
    return $h['user_id'] == $user['id'];
});

$myCarListings = array_filter($db->getAll('cars'), function($c) use ($user) {
    return $c['user_id'] == $user['id'];
});

// Get user's businesses
$myBusinesses = array_filter($db->getAll('businesses'), function($b) use ($user) {
    return $b['owner_id'] == $user['id'];
});

// Recent transactions
$recentTransactions = Banking::getTransactionHistory($user['bank_account_id'], 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>Welcome, <?php echo Helpers::sanitize($user['discord_name']); ?>!</h1>
                <p class="text-muted">Manage your empire from here</p>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-icon">&#128176;</div>
                <div class="stat-content">
                    <div class="stat-label">Bank Balance</div>
                    <div class="stat-value"><?php echo Helpers::formatMoney($bankAccount['balance']); ?></div>
                </div>
                <a href="banking.php" class="stat-link">View Bank &rarr;</a>
            </div>
            
            <div class="stat-box">
                <div class="stat-icon">&#127968;</div>
                <div class="stat-content">
                    <div class="stat-label">Properties Owned</div>
                    <div class="stat-value"><?php echo count($ownedHouses); ?></div>
                </div>
                <a href="my_properties.php" class="stat-link">View All &rarr;</a>
            </div>
            
            <div class="stat-box">
                <div class="stat-icon">&#128663;</div>
                <div class="stat-content">
                    <div class="stat-label">Vehicles Owned</div>
                    <div class="stat-value"><?php echo count($ownedCars); ?></div>
                </div>
                <a href="my_vehicles.php" class="stat-link">View All &rarr;</a>
            </div>
            
            <div class="stat-box">
                <div class="stat-icon">&#127970;</div>
                <div class="stat-content">
                    <div class="stat-label">Businesses</div>
                    <div class="stat-value"><?php echo count($myBusinesses); ?></div>
                </div>
                <a href="my_businesses.php" class="stat-link">View All &rarr;</a>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="dashboard-section">
            <h2>Quick Actions</h2>
            <div class="action-grid">
                <a href="add_house.php" class="action-card">
                    <div class="action-icon">&#127968;</div>
                    <div class="action-title">List Property</div>
                </a>
                <a href="add_car.php" class="action-card">
                    <div class="action-icon">&#128663;</div>
                    <div class="action-title">List Vehicle</div>
                </a>
                <a href="create_business.php" class="action-card">
                    <div class="action-icon">&#127970;</div>
                    <div class="action-title">Create Business</div>
                </a>
                <a href="banking.php" class="action-card">
                    <div class="action-icon">&#128176;</div>
                    <div class="action-title">Transfer Money</div>
                </a>
            </div>
        </div>
        
        <!-- Recent Transactions -->
        <div class="dashboard-section">
            <h2>Recent Transactions</h2>
            <?php if (empty($recentTransactions)): ?>
                <p class="text-muted">No transactions yet</p>
            <?php else: ?>
                <div class="transaction-list">
                    <?php foreach ($recentTransactions as $tx): ?>
                        <div class="transaction-item">
                            <div class="transaction-info">
                                <div class="transaction-type">
                                    <?php echo ucfirst($tx['type']); ?>
                                </div>
                                <div class="transaction-desc">
                                    <?php echo Helpers::sanitize($tx['description']); ?>
                                </div>
                                <div class="transaction-time">
                                    <?php echo Helpers::timeAgo($tx['timestamp']); ?>
                                </div>
                            </div>
                            <div class="transaction-amount <?php echo $tx['to_account_id'] == $user['bank_account_id'] ? 'positive' : 'negative'; ?>">
                                <?php echo $tx['to_account_id'] == $user['bank_account_id'] ? '+' : '-'; ?>
                                <?php echo Helpers::formatMoney($tx['amount']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="banking.php" class="btn btn-secondary mt-2">View All Transactions</a>
            <?php endif; ?>
        </div>
        
        <!-- My Listings -->
        <div class="dashboard-section">
            <h2>My Active Listings</h2>
            <div class="listing-summary">
                <p>Houses: <?php echo count(array_filter($myHouseListings, function($h) { return !$h['is_sold']; })); ?> active</p>
                <p>Cars: <?php echo count(array_filter($myCarListings, function($c) { return !$c['is_sold']; })); ?> active</p>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>