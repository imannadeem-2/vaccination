<?php
ob_start();
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');
require_once __DIR__ . '/../includes/header.php';
$stats = [];
foreach (['users' => 'Users', 'children' => 'Children', 'hospitals' => 'Hospitals', 'vaccines' => 'Vaccines', 'bookings' => 'Bookings'] as $t => $label) {
    $stats[$label] = (int) db()->query("SELECT COUNT(*) FROM {$t}")->fetchColumn();
}
$pending = (int) db()->query("SELECT COUNT(*) FROM bookings WHERE status='Pending'")->fetchColumn();
$recent = db()->query("SELECT b.booking_id,b.requested_date,b.requested_time,b.status,c.child_name,v.vaccine_name,h.hospital_name,u.full_name parent_name FROM bookings b JOIN children c ON c.child_id=b.child_id JOIN vaccines v ON v.vaccine_id=b.vaccine_id JOIN hospitals h ON h.hospital_id=b.hospital_id JOIN users u ON u.user_id=b.parent_id ORDER BY b.created_at DESC LIMIT 8")->fetchAll(); ?>
<div class="page-head">
    <h1> Admin Dashboard</h1>
    <nav class="crumbs"><a class="chip" href="children.php">Children</a><a class="chip"
            href="schedule.php">Schedule</a><a class="chip" href="reports.php">Reports</a><a class="chip"
            href="vaccines.php">Vaccines</a><a class="chip" href="hospitals.php">Hospitals</a><a class="chip"
            href="bookings.php">Bookings</a></nav>
</div>
<div class="grid-cards"><?php foreach ($stats as $label => $n): ?>
        <div class="card stat"><span class="stat-num"><?= $n ?></span><span class="stat-label"><?= e($label) ?></span></div>
    <?php endforeach; ?>
</div>
<div class="page-head">
    <h2>Pending requests <span class="badge badge-warn"><?= $pending ?></span></h2><a class="btn btn-sm"
        href="requests.php">Review requests →</a>
</div>
<h2 class="section-title">Recent bookings</h2>
<table class="tbl">
    <thead>
        <tr>
            <th>#</th>
            <th>Parent</th>
            <th>Child</th>
            <th>Vaccine</th>
            <th>Hospital</th>
            <th>Date / Time</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody><?php foreach ($recent as $r): ?>
            <tr>
                <td><?= $r['booking_id'] ?></td>
                <td><?= e($r['parent_name']) ?></td>
                <td><?= e($r['child_name']) ?></td>
                <td><?= e($r['vaccine_name']) ?></td>
                <td><?= e($r['hospital_name']) ?></td>
                <td><?= e($r['requested_date']) ?>     <?= e(substr($r['requested_time'], 0, 5)) ?></td>
                <td><?= badge($r['status']) ?></td>
            </tr><?php endforeach; ?><?php if (!$recent): ?>
            <tr>
                <td colspan="7" class="muted center">No bookings yet.</td>
            </tr><?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>