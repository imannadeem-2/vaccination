<?php
ob_start();
require_once __DIR__ . '/includes/functions.php';
$message = '';
try {
    $pdo = db();
    $email = 'admin@vaxcare.local';
    $s = $pdo->prepare('SELECT user_id FROM users WHERE email=?');
    $s->execute([$email]);
    if (!$s->fetch()) {
        $s = $pdo->prepare('INSERT INTO users(full_name,email,password,phone,role) VALUES(?,?,?,?,?)');
        $s->execute(['VaxCare Administrator', $email, password_hash('Admin@12345', PASSWORD_DEFAULT), '', 'admin']);
        $message = 'Admin account created.';
    } else {
        $message = 'Admin account already exists; password was not changed.';
    }
    $default = [['BCG', 'Tuberculosis protection'], ['OPV', 'Oral polio vaccine'], ['Hepatitis B', 'Hepatitis B protection'], ['Pentavalent', 'Diphtheria, pertussis, tetanus, hepatitis B and Hib'], ['PCV', 'Pneumococcal protection'], ['Measles', 'Measles protection']];
    foreach ($default as [$n, $d]) {
        $s = $pdo->prepare('INSERT INTO vaccines(vaccine_name,description) SELECT ?,? WHERE NOT EXISTS(SELECT 1 FROM vaccines WHERE vaccine_name=?)');
        $s->execute([$n, $d, $n]);
    }
    $milestones = [['BCG', 'At birth', 0, 1], ['Hepatitis B', 'At birth', 0, 1], ['OPV', 'At birth', 0, 0], ['OPV', '6 weeks', 42, 1], ['Pentavalent', '6 weeks', 42, 1], ['PCV', '6 weeks', 42, 1], ['OPV', '10 weeks', 70, 2], ['Pentavalent', '10 weeks', 70, 2], ['PCV', '10 weeks', 70, 2], ['OPV', '14 weeks', 98, 3], ['Pentavalent', '14 weeks', 98, 3], ['PCV', '14 weeks', 98, 3], ['Measles', '9 months', 274, 1], ['Measles', '15 months', 456, 2]];
    foreach ($milestones as [$vn, $label, $days, $dose]) {
        $s = $pdo->prepare('INSERT INTO vaccine_schedule(vaccine_id,age_label,age_in_days,dose_number) SELECT vaccine_id,?,?,? FROM vaccines WHERE vaccine_name=? AND NOT EXISTS(SELECT 1 FROM vaccine_schedule vs JOIN vaccines vx ON vx.vaccine_id=vs.vaccine_id WHERE vx.vaccine_name=? AND vs.age_in_days=? AND vs.dose_number=?)');
        $s->execute([$label, $days, $dose, $vn, $vn, $days, $dose]);
    }
} catch (Throwable $e) {
    http_response_code(500);
    $message = 'Setup failed: ' . $e->getMessage();
}
?><!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>VaxCare Setup</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <main class="container">
        <div class="auth-card">
            <h1>VaxCare setup</h1>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Admin login:</strong> admin@vaxcare.local</p>
            <p><strong>Temporary password:</strong> Admin@12345</p>
            <p class="muted">Delete seed.php after setup and change the admin password.</p><a class="btn"
                href="auth/login.php">Go to login</a>
        </div>
    </main>
</body>

</html>