<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Page', ENT_QUOTES, 'UTF-8') ?> | OpenRoad SA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/navigation.css">
    <?php if (isset($navigationTitle)): ?>
        <link rel="stylesheet" href="/css/dashboard.css">
    <?php endif; ?>
    <script src="/js/navigation.js" defer></script>
</head>

<body>

<?php require __DIR__ . '/navigation.php'; ?>
