<footer class="footer">
    <div class="footer-container">
        <p>&copy; 2025 <?php echo SITE_NAME; ?> &bull; <?php echo SITE_TAGLINE; ?></p>
        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="house_marketplace.php">Properties</a>
            <a href="car_marketplace.php">Vehicles</a>
            <a href="job_center.php">Jobs</a>
            <?php if (Helpers::isAdmin()): ?>
                <a href="admin.php">Admin Panel</a>
            <?php endif; ?>
        </div>
    </div>
</footer>