<?php
ob_start();
require_once __DIR__.'/../includes/functions.php'; $parent=require_login('parent');
$id=(int)($_GET['id']??0); $row=['child_name'=>'','gender'=>'','date_of_birth'=>''];
if($id){$s=db()->prepare('SELECT * FROM children WHERE child_id=? AND parent_id=?');$s->execute([$id,$parent['user_id']]);$row=$s->fetch()?:null;if(!$row){flash('Child not found.','error');redirect('/parent/children.php');}}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $name=trim($_POST['child_name']??'');$gender=$_POST['gender']??'';$dob=$_POST['date_of_birth']??'';
 if($name===''||!in_array($gender,['Male','Female','Other'],true)||!valid_date($dob)||$dob>date('Y-m-d')){flash('Please enter valid child details.','error');}
 else if($id){$s=db()->prepare('UPDATE children SET child_name=?,gender=?,date_of_birth=? WHERE child_id=? AND parent_id=?');$s->execute([$name,$gender,$dob,$id,$parent['user_id']]);flash('Child details updated.');redirect('/parent/children.php');}
 else{$s=db()->prepare('INSERT INTO children(parent_id,child_name,gender,date_of_birth) VALUES(?,?,?,?)');$s->execute([$parent['user_id'],$name,$gender,$dob]);flash('Child added successfully.');redirect('/parent/children.php');}
 $row=['child_name'=>$name,'gender'=>$gender,'date_of_birth'=>$dob];
}
require_once __DIR__.'/../includes/header.php'; ?>
<div class="page-head"><h1><?= $id?' Edit Child':' Add Child' ?></h1><a class="btn btn-sm" href="children.php">← My Children</a></div>
<div class="auth-card"><form method="post"><?= csrf_field() ?><label>Child Name<input name="child_name" value="<?=e($row['child_name'])?>" required maxlength="100"></label><label>Gender<select name="gender" required><option value="">Choose gender</option><?php foreach(['Male','Female','Other'] as $g):?><option value="<?=$g?>" <?=$row['gender']===$g?'selected':''?>><?=$g?></option><?php endforeach;?></select></label><label>Date of Birth<input type="date" name="date_of_birth" max="<?=date('Y-m-d')?>" value="<?=e($row['date_of_birth'])?>" required></label><button class="btn">Save Child</button></form></div>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
