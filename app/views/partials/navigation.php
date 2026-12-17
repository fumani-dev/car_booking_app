<nav class="site-navbar" aria-label="Main navigation">
    <div class="logo">
        <a href="/index.php">OpenRoad <span>SA</span></a>
        <?php if (isset($navigationTitle)): ?>
            <span class="navigation-title">| <?= htmlspecialchars($navigationTitle, ENT_QUOTES, 'UTF-8') ?></span>
        <?php endif; ?>
    </div>

    <div class="site-navigation">
        <button class="site-navigation-toggle" type="button" aria-expanded="false" aria-controls="site-navigation-links">Menu</button>
        <div id="site-navigation-links" class="site-navigation-links">
            <a href="/index.php">Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/status.php">My bookings</a>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="/admin/dashboard.php">Dashboard</a>
                    <a href="/admin/analytics.php">Analytics</a>
                    <a href="/admin/summary.php">Booking records</a>
                    <a href="/admin/returns.php">Returns</a>
                <?php endif; ?>
                <a class="site-navigation-signout" href="/signout.php">Sign out</a>
            <?php else: ?>
                <a href="/login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
