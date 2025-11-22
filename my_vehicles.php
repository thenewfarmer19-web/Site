<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/helpers.php';
session_start();

Auth::requireLogin();

$user = Auth::getCurrentUser();

$ownedCars = array_filter($db->getAll('cars'), function($c) use ($user) {
    return isset($c['owner_id']) && $c['owner_id'] == $user['id'];
});

$myListings = array_filter($db->getAll('cars'), function($c) use ($user) {
    return $c['user_id'] == $user['id'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Vehicles - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>My Vehicles</h1>
                <p class="text-muted">View your owned vehicles and listings</p>
            </div>
            <a href="add_car.php" class="btn btn-primary">+ List Vehicle</a>
        </div>
        
        <div class="section">
            <h2>Owned Vehicles (<?php echo count($ownedCars); ?>)</h2>
            <?php if (empty($ownedCars)): ?>
                <p class="text-muted">You don't own any vehicles yet</p>
            <?php else: ?>
                <div class="marketplace-grid">
                    <?php foreach ($ownedCars as $car): ?>
                        <a href="car_detail.php?id=<?php echo $car['id']; ?>" class="listing-card">
                            <div class="listing-image">
                                <?php if (!empty($car['images'])): ?>
                                    <img src="<?php echo $car['images'][0]; ?>" alt="">
                                <?php else: ?>
                                    <div class="placeholder-image">&#128663;</div>
                                <?php endif; ?>
                                <span class="badge badge-success">Owned</span>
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
        
        <div class="section">
            <h2>My Listings (<?php echo count($myListings); ?>)</h2>
            <?php if (empty($myListings)): ?>
                <p class="text-muted">No active listings</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Price</th>
                                <th>Year</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myListings as $car): ?>
                                <tr>
                                    <td><?php echo Helpers::sanitize($car['title']); ?></td>
                                    <td><?php echo Helpers::formatMoney($car['price']); ?></td>
                                    <td><?php echo Helpers::sanitize($car['year']); ?></td>
                                    <td>
                                        <?php if (isset($car['is_sold']) && $car['is_sold']): ?>
                                            <span class="badge badge-sold">Sold</span>
                                        <?php else: ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="car_detail.php?id=<?php echo $car['id']; ?>" class="link">View</a>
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