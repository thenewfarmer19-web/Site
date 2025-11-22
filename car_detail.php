<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/banking.php';
require_once 'includes/helpers.php';
require_once 'includes/webhook.php';
session_start();

$id = $_GET['id'] ?? '';
$car = $db->findById('cars', $id);

if (!$car) {
    die('Car not found');
}

$seller = $db->findById('users', $car['user_id']);
$owner = isset($car['owner_id']) ? $db->findById('users', $car['owner_id']) : null;
$business = isset($car['business_id']) ? $db->findById('businesses', $car['business_id']) : null;

$isOwner = isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $car['user_id'] || $_SESSION['user_id'] == $car['owner_id']);
$canBuy = isset($_SESSION['user_id']) && !$car['is_sold'] && $_SESSION['user_id'] != $car['user_id'];

// Handle purchase
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'buy' && $canBuy) {
    $user = Auth::getCurrentUser();
    
    $result = Banking::transfer(
        $user['bank_account_id'],
        $seller['bank_account_id'],
        $car['price'],
        'Car purchase: ' . $car['title']
    );
    
    if ($result['success']) {
        $db->update('cars', $id, [
            'is_sold' => true,
            'owner_id' => $user['id']
        ]);
        
        if ($business) {
            $db->update('businesses', $business['id'], [
                'total_earnings' => ($business['total_earnings'] ?? 0) + $car['price']
            ]);
        }
        
        $db->insert('transactions', [
            'buyer_id' => $user['id'],
            'seller_id' => $seller['id'],
            'item_type' => 'car',
            'item_id' => $id,
            'business_id' => $car['business_id'] ?? null,
            'price' => $car['price'],
            'status' => 'completed'
        ]);
        
        Webhook::send(DISCORD_WEBHOOK_TRANSACTIONS, [
            'embeds' => [[
                'title' => 'Car Purchase',
                'description' => sprintf(
                    "**Vehicle:** %s\n**Price:** €%s\n**Buyer:** %s\n**Seller:** %s%s",
                    $car['title'],
                    number_format($car['price']),
                    $user['discord_name'],
                    $seller['discord_name'],
                    $business ? "\n**Business:** " . $business['name'] : ''
                ),
                'color' => 15277667,
                'timestamp' => date('c')
            ]]
        ]);
        
        header('Location: my_vehicles.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Helpers::sanitize($car['title']); ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <?php if ($car['pc_config']): ?>
            <div class="card" style="background: linear-gradient(135deg, var(--success), #059669); color: white;">
                <h3 style="color: white; margin-bottom: 1rem;">&#128190; BeamNG.drive Configuration Available!</h3>
                <p style="margin-bottom: 1rem;">This car includes a custom BeamNG.drive .pc configuration file. Download it to use the exact vehicle setup!</p>
                <a href="<?php echo $car['pc_config']; ?>" download class="btn" style="background: white; color: var(--success);">
                    &#11015; Download .pc Config
                </a>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <a href="car_marketplace.php" class="link">&larr; Back to Vehicles</a>
        </div>
        
        <div class="card">
            <?php if ($car['is_sold']): ?>
                <span class="badge badge-sold">SOLD</span>
            <?php endif; ?>
            
            <?php if ($business): ?>
                <span class="badge badge-business"><?php echo Helpers::sanitize($business['name']); ?></span>
            <?php endif; ?>
            
            <h1 style="margin: 1rem 0 0.5rem 0;"><?php echo Helpers::sanitize($car['title']); ?></h1>
            <div class="listing-price" style="font-size: 2.25rem; margin-bottom: 1rem;">
                <?php echo Helpers::formatMoney($car['price']); ?>
            </div>
            
            <div class="listing-meta mb-2">
                &#128663; <?php echo Helpers::sanitize($car['make']); ?> <?php echo Helpers::sanitize($car['model']); ?>
            </div>
            
            <div class="listing-meta mb-2">
                &#128197; <?php echo Helpers::sanitize($car['year']); ?> &bull;
                &#127912; <?php echo Helpers::sanitize($car['color']); ?>
            </div>
            
            <div class="listing-meta mb-2">
                Listed by: <?php echo Helpers::sanitize($seller['discord_name']); ?>
            </div>
            
            <?php if ($owner): ?>
                <div class="listing-meta mb-2">
                    Current Owner: <?php echo Helpers::sanitize($owner['discord_name']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($car['images'])): ?>
                <div style="margin: 2rem 0;">
                    <img src="<?php echo $car['images'][0]; ?>" 
                         style="width: 100%; max-height: 500px; object-fit: cover; border-radius: var(--radius-lg); margin-bottom: 1rem;" 
                         id="mainImage">
                    
                    <?php if (count($car['images']) > 1): ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem;">
                            <?php foreach ($car['images'] as $idx => $img): ?>
                                <img src="<?php echo $img; ?>" 
                                     style="width: 100%; height: 150px; object-fit: cover; border-radius: var(--radius); cursor: pointer; border: 3px solid transparent; transition: border 0.3s;"
                                     onclick="document.getElementById('mainImage').src = this.src; document.querySelectorAll('.thumbnail').forEach(t => t.style.borderColor = 'transparent'); this.style.borderColor = 'var(--primary)';"
                                     class="thumbnail">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <h3>Description</h3>
            <p><?php echo nl2br(Helpers::sanitize($car['description'])); ?></p>
            
            <?php if ($canBuy): ?>
                <form method="POST" style="margin-top: 2rem;">
                    <input type="hidden" name="action" value="buy">
                    <button type="submit" class="btn btn-success" style="font-size: 1.125rem; padding: 1rem 2rem;" onclick="return confirm('Purchase this vehicle for <?php echo Helpers::formatMoney($car['price']); ?>?')">
                        &#128176; Buy Now - <?php echo Helpers::formatMoney($car['price']); ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>