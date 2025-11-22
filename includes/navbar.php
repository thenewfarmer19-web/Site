<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="navbar-brand">
            <span class="brand-logo"><?php echo SITE_NAME; ?></span>
            <span class="brand-tagline"><?php echo SITE_TAGLINE; ?></span>
        </a>
        
        <div class="navbar-menu">
            <a href="house_marketplace.php" class="nav-link <?php echo $current_page == 'house_marketplace' ? 'active' : ''; ?>">
                Properties
            </a>
            <a href="car_marketplace.php" class="nav-link <?php echo $current_page == 'car_marketplace' ? 'active' : ''; ?>">
                Vehicles
            </a>
            <a href="business_portal.php" class="nav-link <?php echo $current_page == 'business_portal' ? 'active' : ''; ?>">
                Businesses
            </a>
            <a href="job_center.php" class="nav-link <?php echo $current_page == 'job_center' ? 'active' : ''; ?>">
                Jobs
            </a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="nav-link <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                    Dashboard
                </a>
                <a href="banking.php" class="nav-link <?php echo $current_page == 'banking' ? 'active' : ''; ?>">
                    Bank
                </a>
                <?php if (Helpers::isAdmin()): ?>
                    <a href="admin.php" class="nav-link badge-admin">Admin</a>
                <?php endif; ?>
                <span class="nav-user"><?php echo Helpers::sanitize($_SESSION['discord_name']); ?></span>
                <a href="logout.php" class="btn btn-sm btn-secondary">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-sm btn-primary">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>