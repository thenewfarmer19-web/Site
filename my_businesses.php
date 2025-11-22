<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/helpers.php';
session_start();

Auth::requireLogin();

$user = Auth::getCurrentUser();

$myBusinesses = array_filter($db->getAll('businesses'), function($b) use ($user) {
    return $b['owner_id'] == $user['id'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Businesses - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>My Businesses</h1>
                <p class="text-muted">Manage your companies</p>
            </div>
            <a href="create_business.php" class="btn btn-primary">+ Create Business</a>
        </div>
        
        <div class="card">
            <h2>Active Businesses (<?php echo count($myBusinesses); ?>)</h2>
            <?php if (empty($myBusinesses)): ?>
                <p class="text-muted">You don't own any businesses yet</p>
                <a href="create_business.php" class="btn btn-secondary mt-2">Create Your First Business</a>
            <?php else: ?>
                <div class="table-responsive mt-3">
                    <table>
                        <thead>
                            <tr>
                                <th>Business Name</th>
                                <th>Total Earnings</th>
                                <th>Active Listings</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myBusinesses as $business): ?>
                                <?php
                                $businessCars = array_filter($db->getAll('cars'), function($c) use ($business) {
                                    return isset($c['business_id']) && $c['business_id'] == $business['id'] && !$c['is_sold'];
                                });
                                ?>
                                <tr>
                                    <td><strong><?php echo Helpers::sanitize($business['name']); ?></strong></td>
                                    <td style="color: var(--success); font-weight: 600;">
                                        <?php echo Helpers::formatMoney($business['total_earnings'] ?? 0); ?>
                                    </td>
                                    <td><?php echo count($businessCars); ?> cars</td>
                                    <td><?php echo Helpers::formatDate($business['created_at']); ?></td>
                                    <td>
                                        <a href="business_detail.php?id=<?php echo $business['id']; ?>" class="link">View</a> &bull;
                                        <a href="add_car.php?business=<?php echo $business['id']; ?>" class="link">Add Car</a>
                                    </td>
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