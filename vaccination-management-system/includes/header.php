<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
$u = current_user();
$f = get_flash();
$roleLinks = [
    'admin' => [['Overview', '/admin/dashboard.php'], ['Requests', '/admin/requests.php'], ['Bookings', '/admin/bookings.php'], ['Hospitals', '/admin/hospitals.php'], ['Vaccines', '/admin/vaccines.php'], ['Schedule', '/admin/schedule.php'], ['Children', '/admin/children.php'], ['Reports', '/admin/reports.php']],
    'parent' => [['Overview', '/parent/dashboard.php'], ['My children', '/parent/children.php'], ['Find a hospital', '/parent/book.php'], ['My requests', '/parent/requests.php'], ['Vaccination dates', '/parent/dates.php'], ['Reports', '/parent/reports.php'], ['Profile', '/parent/profile.php']],
    'hospital' => [['Overview', '/hospital/dashboard.php'], ['Appointments', '/hospital/appointments.php']]
];
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#f6f8fb">
    <title><?= e(APP_NAME) ?> | Child vaccination care</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body>
    <header class="topbar"><a class="brand" href="<?= BASE_URL ?>/index.php"><span
                class="brand-mark">V</span><span>VaxCare<small>VACCINATION PORTAL</small></span></a>
        <nav class="main-nav">
            <?php if (!$u): ?><a href="<?= BASE_URL ?>/index.php">Home</a><a href="<?= BASE_URL ?>/auth/login.php">Sign
                    in</a><a class="button button-primary button-small" href="<?= BASE_URL ?>/auth/register.php">Create
                    account</a>
            <?php else: ?><span class="welcome">Signed in as
                    <strong><?= e($u['full_name']) ?></strong></span><?php foreach ($roleLinks[$u['role']] ?? [] as [$label, $path]): ?><a
                        href="<?= BASE_URL . $path ?>"><?= e($label) ?></a><?php endforeach; ?><a
                    class="button button-light button-small" href="<?= BASE_URL ?>/auth/logout.php">Sign out</a><?php endif; ?>
        </nav>
    </header>
    <?php if ($f): ?>
        <div class="flash flash-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div><?php endif; ?>
    <main class="container">