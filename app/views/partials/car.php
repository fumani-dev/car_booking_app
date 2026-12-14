<article class="car">
    <p class="badge"><?= (int) $vehicle['available_cars'] ?> available</p>
    <div class="photo">
        <img src="/images/<?= rawurlencode($vehicle['name']) ?>.png" alt="">
    </div>
    <h3><?= htmlspecialchars($vehicle['name'], ENT_QUOTES, 'UTF-8') ?></h3>
    <div class="details">
        <p><?= (int) $vehicle['seats'] ?> seats</p>
        <p class="price">R<?= htmlspecialchars($vehicle['price_per_day'], ENT_QUOTES, 'UTF-8') ?> <span>per day</span></p>
        <a class="view-car" href="/vehicle.php?id=<?= (int) $vehicle['id'] ?>"
           aria-label="View Car: <?= htmlspecialchars($vehicle['name'], ENT_QUOTES, 'UTF-8') ?>">View Car</a>
    </div>
</article>
