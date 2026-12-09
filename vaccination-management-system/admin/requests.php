<?php
ob_start();
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');
require_once __DIR__ . '/../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $status = $action === 'approve' ? 'Approved' : 'Rejected';
    $stmt = db()->prepare('UPDATE bookings SET status=? WHERE booking_id=?');
    $stmt->execute([$status, (int) $_POST['booking_id']]);
    flash('Request ' . ($action === 'approve' ? 'approved' : 'rejected') . '.');
    redirect('/admin/requests.php');
}
$rows = db()->query("SELECT b.*,c.child_name,v.vaccine_name,h.hospital_name,u.full_name AS parent_name FROM bookings b JOIN children c ON c.child_id=b.child_id JOIN vaccines v ON v.vaccine_id=b.vaccine_id JOIN hospitals h ON h.hospital_id=b.hospital_id JOIN users u ON u.user_id=b.parent_id ORDER BY b.status='Pending' DESC,b.created_at DESC")->fetchAll(); ?>
<div class="page-head">
    <h1> Parent Requests</h1><a class="btn btn-sm" href="dashboard.php">← Dashboard</a>
</div>
<table class="tbl">
    <thead>
        <tr>
            <th>Parent</th>
            <th>Child</th>
            <th>Vaccine</th>
            <th>Hospital</th>
            <th>Requested Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody><?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['parent_name']) ?></td>
                <td><?= e($r['child_name']) ?></td>
                <td><?= e($r['vaccine_name']) ?></td>
                <td><?= e($r['hospital_name']) ?></td>
                <td><?= e($r['requested_date']) ?></td>
                <td><?= e($r['requested_time']) ?></td>
                <td><?= badge($r['status']) ?></td>
                <td><?php if ($r['status'] === 'Pending'): ?>
                        <form method="post" class="row-actions">
                            <?= csrf_field() ?><input type="hidden" name="booking_id"
                                value="<?= (int) $r['booking_id'] ?>"><button name="action" value="approve"
                                class="btn btn-xs btn-ok"> Approve</button><button name="action" value="reject"
                                class="btn btn-xs btn-bad"> Reject</button>
                        </form><?php else: ?><span class="muted">—</span><?php endif; ?>
                </td>
            </tr><?php endforeach;
    if (!$rows): ?>
            <tr>
                <td colspan="8" class="muted center">No requests yet.</td>
            </tr><?php endif; ?>
    </tbody>
</table><?php require_once __DIR__ . '/../includes/footer.php'; ?>