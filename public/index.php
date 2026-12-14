<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$mysqli = database();
$title = 'Car hire in Nelspruit';
$selectedType = trim($_GET['type'] ?? '');
$selectedSeats = trim($_GET['seats'] ?? '');
$vehicles = $mysqli->query("SELECT id, name, type, seats, available_cars, price_per_day FROM cars ORDER BY type, name");
$vehiclesByType = [];
$vehicleTypes = [];
$passengerOptions = [];
while ($vehicle = $vehicles->fetch_assoc()) {
    $vehicleTypes[$vehicle['type']] = $vehicle['type'];

    $passengerOptions[$vehicle['seats']] = $vehicle['seats'];

    $matchesType = $selectedType === '' || $vehicle['type'] === $selectedType;
    $matchesSeats = $selectedSeats === '' || (int) $vehicle['seats'] === (int) $selectedSeats;
    if ($matchesType && $matchesSeats) {
        $vehiclesByType[$vehicle['type']][] = $vehicle;
    }
}
sort($vehicleTypes);
sort($passengerOptions, SORT_NUMERIC);

require dirname(__DIR__) . '/app/views/index.php';
