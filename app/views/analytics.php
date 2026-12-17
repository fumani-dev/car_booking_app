<?php
$navigationTitle = $title;
require __DIR__ . '/partials/header.php';
?>
<main class="analytics-page">
    <h1 class="welcome-message">Analytics</h1>
    <p class="analytics-intro">A quick view of booking activity across the demo fleet.</p>

    <section class="status-summary" aria-label="Booking totals by status">
        <?php foreach ([
            ['All bookings', $totalBookings],
            ['Pending', $statusCounts['pending']],
            ['Approved', $statusCounts['approved']],
            ['Declined', $statusCounts['declined'] + $statusCounts['auto decline']],
            ['Returned', $statusCounts['returned']],
        ] as [$label, $count]): ?>
            <article class="summary-card">
                <p><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></p>
                <strong><?= (int) $count ?></strong>
            </article>
        <?php endforeach; ?>
    </section>

    <div class="analytics-grid">
        <section class="analytics-panel">
            <h2>Bookings in the last 30 days</h2>
            <?php if (!$dailyBookings): ?>
                <p>No bookings in this period.</p>
            <?php else: ?>
                <div class="daily-bookings">
                    <?php foreach ($dailyBookings as $day): ?>
                        <div class="daily-booking-row">
                            <time datetime="<?= htmlspecialchars($day['day'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars(date('M j', strtotime($day['day'])), ENT_QUOTES, 'UTF-8') ?>
                            </time>
                            <div class="analytics-bar-track"><span style="--bar-width: <?= min(100, (int) $day['total'] * 10) ?>%"></span></div>
                            <strong><?= (int) $day['total'] ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="analytics-panel">
            <h2>Bookings by car</h2>
            <div class="popular-cars">
                <?php foreach ($popularCars as $car): ?>
                    <div class="popular-car-row">
                        <span><?= htmlspecialchars($car['name'], ENT_QUOTES, 'UTF-8') ?></span>
                        <div class="analytics-bar-track"><span style="--bar-width: <?= round((int) $car['total'] / $maxCarBookings * 100) ?>%"></span></div>
                        <strong><?= (int) $car['total'] ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
