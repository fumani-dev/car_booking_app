<?php
$navigationTitle = $title;
require __DIR__ . '/partials/header.php';
?>
<main>
    <h1 class="welcome-message">Returns</h1>

    <div class="returns-switch" role="tablist" aria-label="Return records">
        <button id="awaiting-tab" type="button" role="tab" aria-selected="true" aria-controls="awaiting-panel" data-returns-tab="awaiting-panel">Awaiting return</button>
        <button id="log-tab" type="button" role="tab" aria-selected="false" aria-controls="log-panel" data-returns-tab="log-panel" tabindex="-1">Return log</button>
    </div>

    <section id="awaiting-panel" class="returns-panel" role="tabpanel" aria-labelledby="awaiting-tab">
    <?php if (!$openReturns): ?>
        <p>No approved cars are awaiting return.</p>
    <?php else: ?>
        <section class="orders">
            <table>
                <tr><th>Booking</th><th>Customer</th><th>Car</th><th>Return date</th><th>Action</th></tr>
                <?php foreach ($openReturns as $booking): ?>
                    <tr>
                        <td><?= (int) $booking['id'] ?></td>
                        <td><?= htmlspecialchars($booking['customer_name'], ENT_QUOTES, 'UTF-8') ?><?php if (!empty($booking['user_id'])): ?><small class="customer-identifier">#<?= (int) $booking['user_id'] ?> · <?= htmlspecialchars($booking['customer_email'] ?? '', ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></td>
                        <td><?= htmlspecialchars($booking['car_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($booking['return_date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="action">
                            <form method="post" action="/admin/booking_action.php">
                                <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                                <button type="submit" name="action" value="mark_returned">Mark returned</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
    <?php endif; ?>
    </section>

    <section id="log-panel" class="returns-panel" role="tabpanel" aria-labelledby="log-tab" hidden>
    <?php if (!$returnLog): ?>
        <p>No cars have been returned yet.</p>
    <?php else: ?>
        <section class="orders">
            <table>
                <tr><th>Booking</th><th>Customer</th><th>Car</th><th>Return date</th><th>Returned at</th></tr>
                <?php foreach ($returnLog as $booking): ?>
                    <tr>
                        <td><?= (int) $booking['id'] ?></td>
                        <td><?= htmlspecialchars($booking['customer_name'], ENT_QUOTES, 'UTF-8') ?><?php if (!empty($booking['user_id'])): ?><small class="customer-identifier">#<?= (int) $booking['user_id'] ?> · <?= htmlspecialchars($booking['customer_email'] ?? '', ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></td>
                        <td><?= htmlspecialchars($booking['car_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($booking['return_date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($booking['returned_at'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
    <?php endif; ?>
    </section>
</main>
<script src="/js/returns.js" defer></script>
<?php require __DIR__ . '/partials/footer.php'; ?>
