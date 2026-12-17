<!DOCTYPE html>
<html lang="en">

<?php
$styleVersion = filemtime($_SERVER['DOCUMENT_ROOT'] . '/css/style.css') ?: time();
$navigationVersion = filemtime($_SERVER['DOCUMENT_ROOT'] . '/css/navigation.css') ?: time();
$dashboardVersion = filemtime($_SERVER['DOCUMENT_ROOT'] . '/css/dashboard.css') ?: time();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Page', ENT_QUOTES, 'UTF-8') ?> | OpenRoad SA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css?v=<?= $styleVersion ?>">
    <link rel="stylesheet" href="/css/navigation.css?v=<?= $navigationVersion ?>">
    <?php if (isset($navigationTitle)): ?>
        <link rel="stylesheet" href="/css/dashboard.css?v=<?= $dashboardVersion ?>">
    <?php endif; ?>
    <script src="/js/navigation.js" defer></script>
</head>

<body>

<?php require __DIR__ . '/navigation.php'; ?>
