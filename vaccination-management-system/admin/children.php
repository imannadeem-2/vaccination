<?php
ob_start();
require_once __DIR__ . '/../includes/functions.php'; require_login('admin'); require_once __DIR__ . '/../includes/header.php';
$children=db()->query('SELECT c.*, u.full_name AS parent_name, u.phone FROM children c JOIN users u ON u.user_id=c.parent_id ORDER BY c.created_at DESC')->fetchAll(); ?>
<div class="page-head"><h1> All Child Details</h1><a class="btn btn-sm" href="dashboard.php">← Dashboard</a></div><table class="tbl"><thead><tr><th>#</th><th>Child</th><th>Gender</th><th>Date of Birth</th><th>Age</th><th>Parent</th><th>Phone</th></tr></thead><tbody>
<?php foreach($children as $i=>$ch): $age=(new DateTime($ch['date_of_birth']))->diff(new DateTime('today')); ?><tr><td><?= $i+1 ?></td><td><?= e($ch['child_name']) ?></td><td><?= e($ch['gender']) ?></td><td><?= e($ch['date_of_birth']) ?></td><td><?= $age->y ?>y <?= $age->m ?>m</td><td><?= e($ch['parent_name']) ?></td><td><?= e($ch['phone']) ?></td></tr><?php endforeach; if(!$children): ?><tr><td colspan="7" class="muted center">No children registered yet.</td></tr><?php endif; ?></tbody></table><?php require_once __DIR__ . '/../includes/footer.php'; ?>
