<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/banking.php';
require_once 'includes/helpers.php';
require_once 'includes/webhook.php';
session_start();

$id = $_GET['id'] ?? '';
$house = $db->findById('houses', $id);

if (!$house) {
    die('House not found');
}

$seller = $db->findById('users', $house['user_id']);
$owner = isset($house['owner_id']) ? $db->findById('users', $house['owner_id']) : null;

$isOwner = isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $house['user_id'] || $_SESSION['user_id'] == $house['owner_id']);
$canBuy = isset($_SESSION['user_id']) && !$house['is_sold'] && $_SESSION['user_id'] != $house['user_id'];

// Handle purchase
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'buy' && $canBuy) {
    $user = Auth::getCurrentUser();
    
    $result = Banking::transfer(
        $user['bank_account_id'],
        $seller['bank_account_id'],
        $house['price'],
        'House purchase: ' . $house['title']
    );
    
    if ($result['success']) {
        $db->update('houses', $id, [
            'is_sold' => true,
            'owner_id' => $user['id']
        ]);
        
        $db->insert('transactions', [
            'buyer_id' => $user['id'],
            'seller_id' => $seller['id'],
            'item_type' => 'house',
            'item_id' => $id,
            'price' => $house['price'],
            'status' => 'completed'
        ]);
        
        Webhook::send(DISCORD_WEBHOOK_TRANSACTIONS, [
            'embeds' => [[
                'title' => 'House Purchase',
                'description' => sprintf(
                    "**Property:** %s\n**Price:** €%s\n**Buyer:** %s\n**Seller:** %s",
                    $house['title'],
                    number_format($house['price']),
                    $user['discord_name'],
                    $seller['discord_name']
                ),
                'color' => 5814783,
                'timestamp' => date('c')
            ]]
        ]);
        
        header('Location: my_properties.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Helpers::sanitize($house['title']); ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="card">
            <a href="house_marketplace.php" class="link">&larr; Back to Properties</a>
        </div>
        
        <div class="card">
            <?php if ($house['is_sold']): ?>
                <span class="badge badge-sold">SOLD</span>
            <?php endif; ?>
            
            <h1 style="margin: 1rem 0 0.5rem 0;"><?php echo Helpers::sanitize($house['title']); ?></h1>
            <div class="listing-price" style="font-size: 2.25rem; margin-bottom: 1rem;">
                <?php echo Helpers::formatMoney($house['price']); ?>
            </div>
            
            <div class="listing-meta mb-2">
                &#128205; <?php echo Helpers::sanitize($house['location']); ?> &bull;
                &#128663; <?php echo $house['car_spots']; ?> parking spots
            </div>
            
            <div class="listing-meta mb-2">
                Listed by: <?php echo Helpers::sanitize($seller['discord_name']); ?>
            </div>
            
            <?php if ($owner): ?>
                <div class="listing-meta mb-2">
                    Current Owner: <?php echo Helpers::sanitize($owner['discord_name']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($house['images'])): ?>
                <div style="margin: 2rem 0;">
                    <img src="<?php echo $house['images'][0]; ?>" 
                         style="width: 100%; max-height: 500px; object-fit: cover; border-radius: var(--radius-lg); margin-bottom: 1rem;" 
                         id="mainImage">
                    
                    <?php if (count($house['images']) > 1): ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem;">
                            <?php foreach ($house['images'] as $idx => $img): ?>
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
            <p><?php echo nl2br(Helpers::sanitize($house['description'])); ?></p>
            
            <?php if ($canBuy): ?>
                <form method="POST" style="margin-top: 2rem;">
                    <input type="hidden" name="action" value="buy">
                    <button type="submit" class="btn btn-success" style="font-size: 1.125rem; padding: 1rem 2rem;" onclick="return confirm('Purchase this property for <?php echo Helpers::formatMoney($house['price']); ?>?')">
                        &#128176; Buy Now - <?php echo Helpers::formatMoney($house['price']); ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>