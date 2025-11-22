<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';
session_start();

$businesses = $db->getAll('businesses');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Portal - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>Business Portal</h1>
                <p class="text-muted">Explore dealerships and companies</p>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="create_business.php" class="btn btn-primary">+ Create Business</a>
            <?php endif; ?>
        </div>
        
        <div class="marketplace-grid">
            <?php if (empty($businesses)): ?>
                <div class="empty-state">
                    <p>No businesses yet. Be the first!</p>
                </div>
            <?php else: ?>
                <?php foreach ($businesses as $business): ?>
                    <a href="business_detail.php?id=<?php echo $business['id']; ?>" class="listing-card">
                        <div class="listing-image">
                            <div class="placeholder-image">&#127970;</div>
                        </div>
                        <div class="listing-body">
                            <h3 class="listing-title"><?php echo Helpers::sanitize($business['name']); ?></h3>
                            <p><?php echo Helpers::sanitize($business['description'] ?? ''); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>