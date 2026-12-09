<?php
ob_start();
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');
require_once __DIR__ . '/../includes/header.php';
$id = (int) ($_GET['id'] ?? 0);
$row = ['hospital_name' => '', 'address' => '', 'location' => '', 'full_name' => '', 'email' => '', 'phone' => ''];
if ($id) {
    $stmt = db()->prepare('SELECT h.*,u.full_name,u.email,u.phone FROM hospitals h JOIN users u ON u.user_id=h.user_id WHERE h.hospital_id=?');
    $stmt->execute([$id]);
    $row = $stmt->fetch() ?: $row;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = db();
    if ($id) {
        $pdo->prepare('UPDATE hospitals SET hospital_name=?,address=?,location=? WHERE hospital_id=?')->execute([$_POST['hospital_name'], $_POST['address'], $_POST['location'], $id]);
        $pdo->prepare('UPDATE users SET full_name=?,phone=? WHERE user_id=?')->execute([$_POST['full_name'], $_POST['phone'], $row['user_id']]);
        flash('Hospital updated.');
    } else {
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO users (full_name,email,password,phone,role) VALUES (?,?,?,?, "hospital")')->execute([$_POST['full_name'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['phone']]);
        $pdo->prepare('INSERT INTO hospitals (user_id,hospital_name,address,location) VALUES (?,?,?,?)')->execute([$pdo->lastInsertId(), $_POST['hospital_name'], $_POST['address'], $_POST['location']]);
        $pdo->commit();
        flash('Hospital added.');
    }
    redirect('/admin/hospitals.php');
} ?>
<div class="auth-card">
    <h2><?= $id ? ' Edit Hospital' : ' Add Hospital' ?></h2>
    <form method="post">
        <?= csrf_field() ?><label>Hospital Name<input name="hospital_name" value="<?= e($row['hospital_name']) ?>"
                required></label><label>Address<input name="address" value="<?= e($row['address']) ?>"
                required></label><label>Location<input name="location" value="<?= e($row['location']) ?>"
                required></label><label>Contact Person<input name="full_name" value="<?= e($row['full_name']) ?>"
                required></label><label>Phone<input name="phone" value="<?= e($row['phone']) ?>"
                required></label><?php if (!$id): ?><label>Login Email<input type="email" name="email"
                    required></label><label>Login Password<input type="password" name="password" minlength="6"
                    required></label><?php endif; ?><button class="btn"> Save</button><a class="btn btn-ghost"
            href="hospitals.php">Cancel</a>
    </form>
</div><?php require_once __DIR__ . '/../includes/footer.php'; ?>