<?php
$navigationTitle = $title;
require __DIR__ . '/partials/header.php';
?>
<main>
    <h1 class="welcome-message"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
    <?php if (!count($bookings)): ?>
        <p><?= $emptyMessage ?></p>
    <?php else: ?>
        <section class="orders">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Car</th>
                    <?php if ($showCustomer): ?><th>Customer</th><?php endif; ?>
                    <th>Booked At</th>
                    <th>Status</th>
                    <?php if ($showActions): ?><th>Action</th><?php endif; ?>
                </tr>
                <?php foreach ($bookings as $booking): ?>
                    <?php $status = htmlspecialchars($booking['status'], ENT_QUOTES, 'UTF-8'); ?>
                    <tr>
                        <td><?= (int) $booking['id'] ?></td>
                        <td><?= htmlspecialchars($booking['car_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <?php if ($showCustomer): ?>
                            <td><?= htmlspecialchars($booking['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <?php endif; ?>
                        <td><?= htmlspecialchars($booking['booked_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="status-label status-<?= $status ?>"><?= $status ?></span></td>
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
