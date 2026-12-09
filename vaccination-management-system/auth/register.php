<?php
ob_start();
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $name=trim($_POST['full_name']); $email=trim($_POST['email']); $phone=trim($_POST['phone']); $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
 try { $stmt=db()->prepare('INSERT INTO users (full_name,email,password,phone,role) VALUES (?,?,?,?, "parent")'); $stmt->execute([$name,$email,$pass,$phone]); flash('Account created! Please log in.'); redirect('/auth/login.php'); }
 catch (PDOException $e) { flash('That email is already registered.','error'); }
}
require_once __DIR__ . '/../includes/header.php'; ?>
<div class="auth-card"><h2> Parent Registration</h2><form method="post">
    <?= csrf_field() ?><label>Full Name<input name="full_name" required></label><label>Email<input type="email" name="email" required></label><label>Phone<input name="phone" required></label><label>Password<input type="password" name="password" minlength="6" required></label><button class="btn" type="submit">Create Account</button></form></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
