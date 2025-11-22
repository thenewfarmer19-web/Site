<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/helpers.php';
session_start();

Auth::requireLogin();

$user = Auth::getCurrentUser();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $price = floatval($_POST['price']);
    $location = trim($_POST['location']);
    $car_spots = intval($_POST['car_spots']);
    $description = trim($_POST['description']);
    
    if (empty($title) || $price <= 0 || empty($location)) {
        $error = 'Please fill all required fields';
    } else {
        $images = [];
        
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['images']['error'][$key] === 0) {
                    $filename = uniqid() . '_' . time() . '_' . basename($_FILES['images']['name'][$key]);
                    $target = 'uploads/houses/' . $filename;
                    if (move_uploaded_file($tmp_name, $target)) {
                        $images[] = $target;
                    }
                }
            }
        }
        
        $houseData = [
            'user_id' => $user['id'],
            'title' => $title,
            'price' => $price,
            'location' => $location,
            'car_spots' => $car_spots,
            'description' => $description,
            'images' => $images,
            'is_sold' => false
        ];
        
        $houseId = $db->insert('houses', $houseData);
        
        header('Location: house_detail.php?id=' . $houseId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add House - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>List a Property</h1>
                <p class="text-muted">Add your house to the marketplace</p>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Property Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Luxury Beachfront Villa">
                </div>
                
                <div class="form-group">
                    <label>Price (€) *</label>
                    <input type="number" name="price" required min="0" step="1" placeholder="500000">
                </div>
                
                <div class="form-group">
                    <label>Location *</label>
                    <input type="text" name="location" required placeholder="e.g. Downtown, Beachside">
                </div>
                
                <div class="form-group">
                    <label>Parking Spots *</label>
                    <input type="number" name="car_spots" required min="0" value="2">
                    <small class="text-muted">Number of vehicle parking spaces</small>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Describe your property..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Images</label>
                    <input type="file" name="images[]" multiple accept="image/*">
                    <small class="text-muted">You can upload multiple images</small>
                </div>
                
                <button type="submit" class="btn btn-primary">Create Listing</button>
                <a href="my_properties.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>