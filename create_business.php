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
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    
    if (empty($name)) {
        $error = 'Business name is required';
    } else {
        $logo = null;
        if (!empty($_FILES['logo']['name'])) {
            $filename = uniqid() . '_' . time() . '_' . basename($_FILES['logo']['name']);
            $target = 'uploads/businesses/' . $filename;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
                $logo = $target;
            }
        }
        
        $businessData = [
            'owner_id' => $user['id'],
            'name' => $name,
            'description' => $description,
            'logo' => $logo,
            'total_earnings' => 0
        ];
        
        $businessId = $db->insert('businesses', $businessData);
        
        header('Location: business_detail.php?id=' . $businessId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Business - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>Create New Business</h1>
                <p class="text-muted">Start your own company</p>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Business Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Premium Motors">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Tell customers about your business..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Logo (Optional)</label>
                    <input type="file" name="logo" accept="image/*">
                </div>
                
                <button type="submit" class="btn btn-primary">Create Business</button>
                <a href="business_portal.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>