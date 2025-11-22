<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/helpers.php';
session_start();

Auth::requireLogin();

$user = Auth::getCurrentUser();

$ownedHouses = array_filter($db->getAll('houses'), function($h) use ($user) {
    return isset($h['owner_id']) && $h['owner_id'] == $user['id'];
});

$myListings = array_filter($db->getAll('houses'), function($h) use ($user) {
    return $h['user_id'] == $user['id'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Properties - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>My Properties</h1>
                <p class="text-muted">View your owned properties and listings</p>
            </div>
            <a href="add_house.php" class="btn btn-primary">+ List Property</a>
        </div>
        
        <div class="section">
            <h2>Owned Properties (<?php echo count($ownedHouses); ?>)</h2>
            <?php if (empty($ownedHouses)): ?>
                <p class="text-muted">You don't own any properties yet</p>
            <?php else: ?>
                <div class="marketplace-grid">
                    <?php foreach ($ownedHouses as $house): ?>
                        <a href="house_detail.php?id=<?php echo $house['id']; ?>" class="listing-card">
                            <div class="listing-image">
                                <?php if (!empty($house['images'])): ?>
                                    <img src="<?php echo $house['images'][0]; ?>" alt="">
                                <?php else: ?>
                                    <div class="placeholder-image">&#127968;</div>
                                <?php endif; ?>
                                <span class="badge badge-success">Owned</span>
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
                                <th>Location</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myListings as $house): ?>
                                <tr>
                                    <td><?php echo Helpers::sanitize($house['title']); ?></td>
                                    <td><?php echo Helpers::formatMoney($house['price']); ?></td>
                                    <td><?php echo Helpers::sanitize($house['location']); ?></td>
                                    <td>
                                        <?php if (isset($house['is_sold']) && $house['is_sold']): ?>
                                            <span class="badge badge-sold">Sold</span>
                                        <?php else: ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="house_detail.php?id=<?php echo $house['id']; ?>" class="link">View</a>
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