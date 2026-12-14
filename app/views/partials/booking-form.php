<?php if ($bookingResult === 'success'): ?>
    <p role="status">Your request is pending approval. <a href="/status.php">Check booking status</a></p>
<?php elseif ((int) $vehicle['available_cars'] < 1 || $bookingResult === 'unavailable'): ?>
    <p role="status">This car is currently unavailable. <a href="/index.php#car-results">Browse other cars</a></p>
<?php else: ?>
    <?php if ($bookingResult === 'error'): ?>
        <p role="alert">We couldn’t submit your request. Please try again.</p>
    <?php elseif ($bookingResult === 'login_required'): ?>
        <p role="alert">Please <a href="/login.php">log in</a> before booking.</p>
    <?php endif; ?>
    <form class="booking-form" method="post" action="/vehicle.php?id=<?= (int) $vehicle['id'] ?>#booking">
        <button type="submit">Book Now</button>
    </form>
<?php endif; ?>
