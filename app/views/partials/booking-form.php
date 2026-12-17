<?php if ($bookingResult === 'success'): ?>
    <p role="status">Your request is pending approval. <a href="/status.php">Check booking status</a></p>
<?php elseif ((int) $vehicle['available_cars'] < 1 || $bookingResult === 'unavailable'): ?>
    <p role="status">This car is currently unavailable. <a href="/index.php#car-results">Browse other cars</a></p>
<?php elseif ($bookingResult === 'approved'): ?>
    <p role="status">You have an active approved application. <a href="/status.php">Check your bookings</a></p>
<?php elseif ($bookingResult === 'duplicate'): ?>
    <p role="status">You already have a booking request for this car. <a href="/status.php">Check your bookings</a></p>
<?php elseif ($bookingResult === 'invalid_date'): ?>
    <p role="alert">Choose a valid return date today or later.</p>
<?php else: ?>
    <?php if ($bookingResult === 'error'): ?>
        <p role="alert">We couldn’t submit your request. Please try again.</p>
    <?php elseif ($bookingResult === 'login_required'): ?>
        <p role="alert">Please <a href="/login.php">log in</a> before booking.</p>
    <?php endif; ?>
    <form class="booking-form" method="post" action="/vehicle.php?id=<?= (int) $vehicle['id'] ?>#booking">
        <label for="return-date">Requested return date</label>
        <input id="return-date" name="return_date" type="date" min="<?= date('Y-m-d') ?>" required>
        <button type="submit">Book Now</button>
    </form>
<?php endif; ?>
