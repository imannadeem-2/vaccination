<?php
ob_start();
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $name=trim($_POST['full_name']); $email=trim($_POST['email']); $phone=trim($_POST['phone']); $pass=password_hash($_POST['password'],PASSWORD_DEFAULT); $hname=trim($_POST['hospital_name']); $address=trim($_POST['address']); $loc=trim($_POST['location']); $pdo=db();
 try { $pdo->beginTransaction(); $stmt=$pdo->prepare('INSERT INTO users (full_name,email,password,phone,role) VALUES (?,?,?,?, "hospital")'); $stmt->execute([$name,$email,$pass,$phone]); $uid=$pdo->lastInsertId(); $stmt=$pdo->prepare('INSERT INTO hospitals (user_id,hospital_name,address,location) VALUES (?,?,?,?)'); $stmt->execute([$uid,$hname,$address,$loc]); $pdo->commit(); flash('Hospital registered! Please log in.'); redirect('/auth/login.php'); }
 catch (PDOException $e) { if ($pdo->inTransaction()) $pdo->rollBack(); flash('Registration failed — email may already be in use.','error'); }
}
require_once __DIR__ . '/../includes/header.php'; ?>
<div class="auth-card"><h2> Hospital Registration</h2><form method="post">
    <?= csrf_field() ?><label>Contact Person<input name="full_name" required></label><label>Email<input type="email" name="email" required></label><label>Phone<input name="phone" required></label><label>Password<input type="password" name="password" minlength="6" required></label><hr class="soft"><label>Hospital Name<input name="hospital_name" required></label><label>Address<input name="address" required></label><label>Location / City<input name="location" required></label><button class="btn" type="submit">Register Hospital</button></form></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
