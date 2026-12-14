<?php require __DIR__ . '/partials/header.php'; ?>

<main class="vehicle-page">
    <a href="/index.php#car-results">← Back to fleet</a>
    <?php if ($vehicle): ?>
        <?php
        $name = htmlspecialchars($vehicle['name'], ENT_QUOTES, 'UTF-8');
        $seats = (int) $vehicle['seats'];
        $rate = (float) $vehicle['price_per_day'];
        $description = trim($vehicle['description'] ?? '');
        ?>
        <article class="vehicle-detail">
            <header>
                <p><?= htmlspecialchars($vehicle['type'], ENT_QUOTES, 'UTF-8') ?> · <?= $seats ?> seats</p>
                <h1><?= $name ?></h1>
            </header>
            <figure>
                <img src="/images/<?= rawurlencode($vehicle['name']) ?>.png" alt="<?= $name ?>">
            </figure>
            <?php if ($description !== ''): ?>
                <p class="vehicle-description"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <section id="booking">
                <h2>Rental details</h2>
                <div class="vehicle-rate">
                    <p><strong>R<?= number_format($rate, 2) ?></strong> per day<br>
                        <?= (int) $vehicle['available_cars'] ?> available</p>
                    <?php require __DIR__ . '/partials/booking-form.php'; ?>
                </div>
            </section>
        </article>
    <?php else: ?>
        <h1>Vehicle not found</h1>
    <?php endif; ?>

<?php require __DIR__ . '/partials/footer.php';
