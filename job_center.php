<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';
session_start();

$jobs = $db->getAll('jobs');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Center - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>Job Center</h1>
                <p class="text-muted">Find employment opportunities</p>
            </div>
        </div>
        
        <div class="marketplace-grid">
            <?php if (empty($jobs)): ?>
                <div class="empty-state">
                    <p>No jobs available yet. Check back later!</p>
                </div>
            <?php else: ?>
                <?php foreach ($jobs as $job): ?>
                    <div class="listing-card">
                        <div class="listing-image">
                            <?php if (!empty($job['image'])): ?>
                                <img src="<?php echo $job['image']; ?>" alt="">
                            <?php else: ?>
                                <div class="placeholder-image">&#128188;</div>
                            <?php endif; ?>
                        </div>
                        <div class="listing-body">
                            <h3 class="listing-title"><?php echo Helpers::sanitize($job['name']); ?></h3>
                            <p><?php echo Helpers::sanitize($job['description']); ?></p>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="job_apply.php?id=<?php echo $job['id']; ?>" class="btn btn-sm">Apply</a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-sm">Login to Apply</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>