<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';
session_start();

$houses = array_filter($db->getAll('houses'), function($h) {
    return !isset($h['is_sold']) || !$h['is_sold'];
});

usort($houses, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>House Marketplace - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>House Marketplace</h1>
                <p class="text-muted">Browse luxury properties</p>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="add_house.php" class="btn btn-primary">+ List Property</a>
            <?php endif; ?>
        </div>
        
        <div class="marketplace-grid">
            <?php if (empty($houses)): ?>
                <div class="empty-state">
                    <p>No properties available yet</p>
                </div>
            <?php else: ?>
                <?php foreach ($houses as $house): ?>
                    <a href="house_detail.php?id=<?php echo $house['id']; ?>" class="listing-card">
                        <div class="listing-image">
                            <?php if (!empty($house['images'])): ?>
                                <img src="<?php echo $house['images'][0]; ?>" alt="">
                            <?php else: ?>
                                <div class="placeholder-image">&#127968;</div>
                            <?php endif; ?>
                        </div>
                        <div class="listing-body">
                            <h3 class="listing-title"><?php echo Helpers::sanitize($house['title']); ?></h3>
                            <div class="listing-price"><?php echo Helpers::formatMoney($house['price']); ?></div>
                            <div class="listing-meta">
                                <?php echo Helpers::sanitize($house['location']); ?> &bull;
                                <?php echo $house['car_spots']; ?> spots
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