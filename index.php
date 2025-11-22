<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$houses = $db->getAll('houses');
$cars = $db->getAll('cars');
$businesses = $db->getAll('businesses');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo SITE_TAGLINE; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="hero">
        <div class="hero-content">
            <h1 class="hero-title"><?php echo SITE_NAME; ?></h1>
            <p class="hero-subtitle"><?php echo SITE_TAGLINE; ?></p>
            <p class="hero-description">Your Virtual Empire Starts Here</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($houses); ?></div>
                    <div class="stat-label">Properties</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($cars); ?></div>
                    <div class="stat-label">Vehicles</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($businesses); ?></div>
                    <div class="stat-label">Businesses</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="portals">
        <a href="house_marketplace.php" class="portal-card">
            <div class="portal-icon">&#127968;</div>
            <h3 class="portal-title">Properties</h3>
            <p class="portal-desc">Browse luxury homes and estates</p>
        </a>
        
        <a href="car_marketplace.php" class="portal-card">
            <div class="portal-icon">&#128663;</div>
            <h3 class="portal-title">Vehicles</h3>
            <p class="portal-desc">Find your perfect ride</p>
        </a>
        
        <a href="business_portal.php" class="portal-card">
            <div class="portal-icon">&#127970;</div>
            <h3 class="portal-title">Businesses</h3>
            <p class="portal-desc">Explore dealerships & companies</p>
        </a>
        
        <a href="job_center.php" class="portal-card">
            <div class="portal-icon">&#128188;</div>
            <h3 class="portal-title">Job Center</h3>
            <p class="portal-desc">Find employment opportunities</p>
        </a>
        
        <a href="login.php" class="portal-card highlight">
            <div class="portal-icon">&#128100;</div>
            <h3 class="portal-title">Login</h3>
            <p class="portal-desc">Access your account</p>
        </a>
    </div>
    
    <footer class="footer">
        <p>&copy; 2025 <?php echo SITE_NAME; ?> &bull; <?php echo SITE_TAGLINE; ?></p>
    </footer>
</body>
</html>