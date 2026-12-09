<?php
ob_start();
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
 $stmt=db()->prepare('SELECT * FROM users WHERE email = ?'); $stmt->execute([$email]); $user=$stmt->fetch();
 if ($user && password_verify($pass,$user['password'])) {
  session_regenerate_id(true); $_SESSION['user_id']=$user['user_id']; $_SESSION['role']=$user['role']; $_SESSION['full_name']=$user['full_name']; flash('Welcome back, '.$user['full_name'].'!');
  $dest=['admin'=>'/admin/dashboard.php','parent'=>'/parent/dashboard.php','hospital'=>'/hospital/dashboard.php'][$user['role']] ?? '/index.php'; redirect($dest);
 }
 flash('Invalid email or password.','error');
}
require_once __DIR__ . '/../includes/header.php'; ?>
<div class="auth-card"><h2> Login</h2><form method="post">
    <?= csrf_field() ?><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn" type="submit">Login</button></form><p class="muted">New here? <a href="<?= BASE_URL ?>/auth/register.php">Parent signup</a> · <a href="<?= BASE_URL ?>/auth/register_hospital.php">Hospital signup</a></p></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
