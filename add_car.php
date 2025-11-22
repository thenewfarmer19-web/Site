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

$preselectedBusiness = $_GET['business'] ?? null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $price = floatval($_POST['price']);
    $make = trim($_POST['make']);
    $model = trim($_POST['model']);
    $year = trim($_POST['year']);
    $color = trim($_POST['color']);
    $description = trim($_POST['description']);
    $business_id = !empty($_POST['business_id']) ? $_POST['business_id'] : null;
    
    if (empty($title) || $price <= 0 || empty($make) || empty($model)) {
        $error = 'Please fill all required fields';
    } else {
        $images = [];
        
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['images']['error'][$key] === 0) {
                    $filename = uniqid() . '_' . time() . '_' . basename($_FILES['images']['name'][$key]);
                    $target = 'uploads/cars/' . $filename;
                    if (move_uploaded_file($tmp_name, $target)) {
                        $images[] = $target;
                    }
                }
            }
        }
        
        $pc_config = null;
        if (!empty($_FILES['pc_config']['name'])) {
            $ext = pathinfo($_FILES['pc_config']['name'], PATHINFO_EXTENSION);
            if ($ext === 'pc') {
                $filename = uniqid() . '_' . time() . '.pc';
                $target = 'uploads/pc_configs/' . $filename;
                if (move_uploaded_file($_FILES['pc_config']['tmp_name'], $target)) {
                    $pc_config = $target;
                }
            }
        }
        
        $carData = [
            'user_id' => $user['id'],
            'business_id' => $business_id,
            'title' => $title,
            'price' => $price,
            'make' => $make,
            'model' => $model,
            'year' => $year,
            'color' => $color,
            'description' => $description,
            'images' => $images,
            'pc_config' => $pc_config,
            'is_sold' => false
        ];
        
        $carId = $db->insert('cars', $carData);
        
        header('Location: car_detail.php?id=' . $carId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Car - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>List a Vehicle</h1>
                <p class="text-muted">Add your car to the marketplace</p>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Vehicle Title *</label>
                    <input type="text" name="title" required placeholder="e.g. 2023 BMW M4 Competition">
                </div>
                
                <div class="form-group">
                    <label>Price (€) *</label>
                    <input type="number" name="price" required min="0" step="1" placeholder="75000">
                </div>
                
                <div class="form-group">
                    <label>Make *</label>
                    <input type="text" name="make" required placeholder="e.g. BMW">
                </div>
                
                <div class="form-group">
                    <label>Model *</label>
                    <input type="text" name="model" required placeholder="e.g. M4 Competition">
                </div>
                
                <div class="form-group">
                    <label>Year *</label>
                    <input type="text" name="year" required placeholder="2023">
                </div>
                
                <div class="form-group">
                    <label>Color *</label>
                    <input type="text" name="color" required placeholder="e.g. Sakhir Orange">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Describe your vehicle..."></textarea>
                </div>
                
                <?php if (!empty($myBusinesses)): ?>
                <div class="form-group">
                    <label>Sell Under Business (Optional)</label>
                    <select name="business_id">
                        <option value="">Personal Sale</option>
                        <?php foreach ($myBusinesses as $b): ?>
                            <option value="<?php echo $b['id']; ?>" <?php echo $preselectedBusiness == $b['id'] ? 'selected' : ''; ?>>
                                <?php echo Helpers::sanitize($b['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Images</label>
                    <input type="file" name="images[]" multiple accept="image/*">
                    <small class="text-muted">You can upload multiple images</small>
                </div>
                
                <div class="form-group">
                    <label>BeamNG.drive Config (.pc file) - Optional</label>
                    <input type="file" name="pc_config" accept=".pc">
                    <small class="text-muted">Upload your BeamNG.drive vehicle configuration file</small>
                </div>
                
                <button type="submit" class="btn btn-primary">Create Listing</button>
                <a href="my_vehicles.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>