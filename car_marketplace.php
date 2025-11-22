<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';
session_start();

$cars = array_filter($db->getAll('cars'), function($c) {
    return !isset($c['is_sold']) || !$c['is_sold'];
});

usort($cars, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Marketplace - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>Car Marketplace</h1>
                <p class="text-muted">Find your perfect ride</p>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="add_car.php" class="btn btn-primary">+ List Vehicle</a>
            <?php endif; ?>
        </div>
        
        <div class="marketplace-grid">
            <?php if (empty($cars)): ?>
                <div class="empty-state">
                    <p>No vehicles available yet</p>
                </div>
            <?php else: ?>
                <?php foreach ($cars as $car): ?>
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
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>