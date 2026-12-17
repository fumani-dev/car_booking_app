<?php
$navigationTitle = $title;
require __DIR__ . '/partials/header.php';
?>
<main>
    <h1 class="welcome-message"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
    <?php if (!empty($showStatusSummary)): ?>
        <section class="status-summary" aria-label="Booking status summary">
            <?php foreach ($statusSummary as $item): ?>
                <article class="summary-card">
                    <p><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></p>
                    <strong><?= (int) $item['count'] ?></strong>
                    <small><?= htmlspecialchars($item['note'], ENT_QUOTES, 'UTF-8') ?></small>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
    <?php if (!count($bookings)): ?>
        <p><?= $emptyMessage ?></p>
    <?php else: ?>
        <?php if (!empty($showActions)): ?><h2>Pending bookings</h2><?php endif; ?>
        <section class="orders">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Car</th>
                    <?php if ($showCustomer): ?><th>Customer</th><?php endif; ?>
                    <th>Booked At</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <?php if ($showActions): ?><th>Action</th><?php endif; ?>
                </tr>
                <?php foreach ($bookings as $booking): ?>
                    <?php
                    $statusKey = $booking['status'] === 'auto decline'
                        ? 'declined'
                        : strtolower(str_replace(' ', '-', $booking['status']));
                    $statusLabel = $booking['status'] === 'auto decline' ? 'Declined' : ucfirst($booking['status']);
                    ?>
                    <tr>
                        <td><?= (int) $booking['id'] ?></td>
                        <td><?= htmlspecialchars($booking['car_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <?php if ($showCustomer): ?>
                            <td>
                                <?= htmlspecialchars($booking['customer_name'], ENT_QUOTES, 'UTF-8') ?>
                                <?php if (!empty($booking['user_id'])): ?>
                                    <small class="customer-identifier">#<?= (int) $booking['user_id'] ?> · <?= htmlspecialchars($booking['customer_email'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>
                                <?php else: ?>
                                    <small class="customer-identifier">Legacy booking</small>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                        <td><?= htmlspecialchars($booking['booked_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($booking['return_date'] ?? 'Not set', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="status-label status-<?= htmlspecialchars($statusKey, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <?php if ($showActions): ?>
                            <td class="action">
                                <form method="post" action="/admin/booking_action.php">
                                    <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                                    <button type="submit" name="action" value="approve">Approve</button>
                                    <button type="submit" name="action" value="decline">Decline</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
    <?php endif; ?>
<?php require __DIR__ . '/partials/footer.php';
