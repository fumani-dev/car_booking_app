<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
requireAdmin();

function returnAfterAction(string $action): never
{
    $destination = $action === 'mark_returned' ? '/admin/returns.php' : '/admin/dashboard.php';
    header('Location: ' . $destination);
    exit;
}

$bookingId = filter_var($_POST['booking_id'] ?? null, FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $bookingId < 1
    || !in_array($action, ['approve', 'decline', 'mark_returned'], true)) {
    returnAfterAction($action);
}

$mysqli = database();

try {
    $mysqli->begin_transaction();

    $bookingQuery = $mysqli->prepare(
        'SELECT car_id, user_id, status FROM bookings WHERE id = ? FOR UPDATE'
    );
    $bookingQuery->bind_param('i', $bookingId);
    $bookingQuery->execute();
    $booking = $bookingQuery->get_result()->fetch_assoc();
    $bookingQuery->close();

    $expectedStatus = $action === 'mark_returned' ? 'approved' : 'pending';
    if (!$booking || $booking['status'] !== $expectedStatus) {
        $mysqli->rollback();
        returnAfterAction($action);
    }

    if ($action === 'approve') {
        $inventory = $mysqli->prepare(
            'UPDATE cars SET available_cars = available_cars - 1 WHERE id = ? AND available_cars > 0'
        );
        $inventory->bind_param('i', $booking['car_id']);
        $inventory->execute();
        if ($inventory->affected_rows !== 1) {
            $mysqli->rollback();
            returnAfterAction($action);
        }

        if ($booking['user_id'] !== null) {
            $declineOtherBookings = $mysqli->prepare(
                "UPDATE bookings SET status = 'auto decline'
                 WHERE id <> ? AND user_id = ? AND status = 'pending'"
            );
            $declineOtherBookings->bind_param('ii', $bookingId, $booking['user_id']);
            $declineOtherBookings->execute();
            $declineOtherBookings->close();
        }
    }

    if ($action === 'mark_returned') {
        $update = $mysqli->prepare(
            "UPDATE bookings SET status = 'returned', returned_at = NOW() WHERE id = ? AND status = 'approved'"
        );
        $update->bind_param('i', $bookingId);
        $update->execute();
        $inventory = $mysqli->prepare(
            'UPDATE cars SET available_cars = LEAST(total_cars, available_cars + 1) WHERE id = ?'
        );
        $inventory->bind_param('i', $booking['car_id']);
        $inventory->execute();
    } else {
        $status = $action === 'approve' ? 'approved' : 'declined';
        $update = $mysqli->prepare('UPDATE bookings SET status = ? WHERE id = ?');
        $update->bind_param('si', $status, $bookingId);
        $update->execute();
    }
    $mysqli->commit();
} catch (Throwable $exception) {
    $mysqli->rollback();
    error_log('Booking status update failed: ' . $exception->getMessage());
}

returnAfterAction($action);
