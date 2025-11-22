<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/helpers.php';
session_start();

$id = $_GET['id'] ?? '';
$business = $db->findById('businesses', $id);

if (!$business) {
    die('Business not found');
}

$owner = $db->findById('users', $business['owner_id']);
$isOwner = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $business['owner_id'];

$businessCars = array_filter($db->getAll('cars'), function($c) use ($id) {
    return isset($c['business_id']) && $c['business_id'] == $id && !$c['is_sold'];
});

$soldCars = array_filter($db->getAll('cars'), function($c) use ($id) {
    return isset($c['business_id']) && $c['business_id'] == $id && $c['is_sold'];
});

$transactions = array_filter($db->getAll('transactions'), function($t) use ($id) {
    return isset($t['business_id']) && $t['business_id'] == $id;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Helpers::sanitize($business['name']); ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="card">
            <a href="business_portal.php" class="link">&larr; Back to Businesses</a>
        </div>
        
        <div class="card">
            <div style="text-align: center; font-size: 5rem; margin-bottom: 1.5rem;">&#127970;</div>
            <h1 style="text-align: center; margin-bottom: 0.5rem;">
                <?php echo Helpers::sanitize($business['name']); ?>
            </h1>
            <p class="text-muted text-center mb-3">
                Owner: <?php echo Helpers::sanitize($owner['discord_name']); ?>
            </p>
            
            <?php if ($business['description']): ?>
                <p class="text-center"><?php echo nl2br(Helpers::sanitize($business['description'])); ?></p>
            <?php endif; ?>
        </div>
        
        <?php if ($isOwner): ?>
            <div class="card">
                <h3>&#128202; Business Dashboard</h3>
                <div class="stats-row" style="margin-top: 1.5rem;">
                    <div class="stat-box">
                        <h4 style="margin-bottom: 0.5rem;">Total Earnings</h4>
                        <div style="font-size: 2rem; font-weight: 800; color: var(--success);">
                            <?php echo Helpers::formatMoney($business['total_earnings'] ?? 0); ?>
                        </div>
                    </div>
                    <div class="stat-box">
                        <h4 style="margin-bottom: 0.5rem;">Cars Sold</h4>
                        <div style="font-size: 2rem; font-weight: 800;">
                            <?php echo count($soldCars); ?>
                        </div>
                    </div>
                    <div class="stat-box">
                        <h4 style="margin-bottom: 0.5rem;">Active Listings</h4>
                        <div style="font-size: 2rem; font-weight: 800;">
                            <?php echo count($businessCars); ?>
                        </div>
                    </div>
                </div>
                <a href="add_car.php?business=<?php echo $business['id']; ?>" class="btn btn-primary mt-3">
                    + Add Car to Business
                </a>
            </div>
            
            <?php if (!empty($transactions)): ?>
            <div class="card">
                <h3>&#128179; Sales History</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Vehicle</th>
                                <th>Buyer</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_reverse($transactions) as $t): ?>
                                <?php 
                                $car = $db->findById('cars', $t['item_id']);
                                $buyer = $db->findById('users', $t['buyer_id']);
                                ?>
                                <tr>
                                    <td><?php echo Helpers::formatDate($t['created_at']); ?></td>
                                    <td><?php echo $car ? Helpers::sanitize($car['title']) : 'N/A'; ?></td>
                                    <td><?php echo Helpers::sanitize($buyer['discord_name']); ?></td>
                                    <td style="color: var(--success); font-weight: 600;">
                                        <?php echo Helpers::formatMoney($t['price']); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="card">
            <h3>&#128663; Cars for Sale (<?php echo count($businessCars); ?>)</h3>
            <?php if (empty($businessCars)): ?>
                <p class="text-muted">No cars available</p>
            <?php else: ?>
                <div class="marketplace-grid" style="margin-top: 1.5rem;">
                    <?php foreach ($businessCars as $car): ?>
                        <a href="car_detail.php?id=<?php echo $car['id']; ?>" class="listing-card">
                            <div class="listing-image">
                                <?php if (!empty($car['images'])): ?>
                                    <img src="<?php echo $car['images'][0]; ?>" alt="">
                                <?php else: ?>
                                    <div class="placeholder-image">&#128663;</div>
                                <?php endif; ?>
                            </div>
                            <div class="listing-body">
                                <h3 class="listing-title"><?php echo Helpers::sanitize($car['title']); ?></h3>
                                <div class="listing-price"><?php echo Helpers::formatMoney($car['price']); ?></div>
                                <div class="listing-meta">
                                    <?php echo Helpers::sanitize($car['year']); ?> &bull;
                                    <?php echo Helpers::sanitize($car['color']); ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>