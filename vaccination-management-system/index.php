<?php
ob_start();
require_once __DIR__ . '/includes/header.php';
$hospitals = (int) db()->query('SELECT COUNT(*) FROM hospitals')->fetchColumn();
$vaccines = (int) db()->query('SELECT COUNT(*) FROM vaccines')->fetchColumn();
$children = (int) db()->query('SELECT COUNT(*) FROM children')->fetchColumn();
?>
<section class="hero">
    <h1>A healthier start<br><span class="grad">for every child.</span></h1>
    <p>Book vaccinations, track schedules and never miss a dose — A simpler way for families and healthcare teams to
        manage childhood vaccinations.</p>
    <div class="hero-actions"><a class="btn" href="<?= BASE_URL ?>/auth/register.php">Register as Parent</a><a
            class="btn btn-outline" href="<?= BASE_URL ?>/auth/register_hospital.php">Register your Hospital</a><a
            class="btn btn-outline" href="<?= BASE_URL ?>/auth/login.php">Admin / Staff sign in</a></div>
</section>
<section class="stats-row">
    <div class="stat-card"><span class="stat-num"><?= $hospitals ?></span>Hospitals</div>
    <div class="stat-card"><span class="stat-num"><?= $vaccines ?></span>Vaccines</div>
    <div class="stat-card"><span class="stat-num"><?= $children ?></span>Children Protected</div>
</section>
<section class="features">
    <div class="feature">
        <div class="f-icon"></div>
        <h3>Smart Schedules</h3>
        <p>Automatic age-based vaccine reminders on your dashboard.</p>
    </div>
    <div class="feature">
        <div class="f-icon"></div>
        <h3>Find Hospitals</h3>
        <p>Search hospitals and check vaccine availability.</p>
    </div>
    <div class="feature">
        <div class="f-icon"></div>
        <h3>Digitized Records</h3>
        <p>Vaccination reports generated and stored securely.</p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>