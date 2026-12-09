<?php
ob_start();
require_once __DIR__.'/../includes/functions.php';$parent=require_login('parent');
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['full_name']??'');$phone=trim($_POST['phone']??'');$email=trim($_POST['email']??'');if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)){flash('Please enter a valid name and email.','error');}else{try{$s=db()->prepare('UPDATE users SET full_name=?,email=?,phone=? WHERE user_id=?');$s->execute([$name,$email,$phone,$parent['user_id']]);flash('Profile updated.');redirect('/parent/profile.php');}catch(PDOException $e){flash('That email address is already in use.','error');}}$parent['full_name']=$name;$parent['email']=$email;$parent['phone']=$phone;}
require_once __DIR__.'/../includes/header.php';?>
<div class="page-head"><h1> My Profile</h1><a class="btn btn-sm" href="dashboard.php">← Dashboard</a></div><div class="auth-card"><form method="post"><?=csrf_field()?> <label>Full name<input name="full_name" value="<?=e($parent['full_name'])?>" required></label><label>Email<input type="email" name="email" value="<?=e($parent['email'])?>" required></label><label>Phone<input name="phone" value="<?=e($parent['phone']??'')?>"></label><button class="btn">Save Profile</button></form></div>
<?php require_once __DIR__.'/../includes/footer.php';?>
