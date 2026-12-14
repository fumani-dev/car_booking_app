<?php require __DIR__ . '/partials/header.php'; ?>

<header class="hero_section">
    <h1>Car hire in Nelspruit</h1>
    <p>Explore the fleet and try booking a car. This is a fictional rental service.</p>
</header>

<main>
<h2 class="fleet-title">Browse the fleet</h2>

<form method="get" action="index.php#car-results">
    <div class="filter-search-bar">
        <div class="field-container">
            <label for="car-type">Car type</label>
            <select id="car-type" name="type">
                <option value="">All types</option>
                <?php foreach ($vehicleTypes as $type): ?>
                <option value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"
                    <?= $selectedType === $type ? 'selected' : '' ?>>
                    <?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field-container">
            <label for="passengers">Seats</label>
            <select id="passengers" name="seats">
                <option value="">Any number of seats</option>
                <?php foreach ($passengerOptions as $seats): ?>
                <option value="<?= (int) $seats ?>" <?= $selectedSeats === (string) $seats ? 'selected' : '' ?>>
                    <?= (int) $seats ?> seats
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field-container">
            <input type="submit" id="search" value="Apply filters">
        </div>
    </div>
</form>

<div id="car-results">
    <?php if (empty($vehiclesByType)): ?>
    <p role="status">No cars match those filters. Try different options.</p>
    <?php endif; ?>

    <?php foreach ($vehiclesByType as $type => $cars): ?>
    <section class="category">
        <div class="section-heading">
            <h2><?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= count($cars) ?> <?= count($cars) === 1 ? 'vehicle' : 'vehicles' ?></p>
        </div>

        <div class="cars">
            <?php foreach ($cars as $vehicle): ?>
            <?php require __DIR__ . '/partials/car.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
