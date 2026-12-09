<?php
ob_start();
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');
if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    $s = db()->prepare("SELECT hv.availability FROM hospital_vaccines hv WHERE hv.id=?");
    $s->execute([$id]);
    $v = $s->fetchColumn();
    if ($v !== false) {
        db()->prepare('UPDATE hospital_vaccines SET availability=? WHERE id=?')->execute([$v === 'Available' ? 'Unavailable' : 'Available', $id]);
        flash('Vaccine availability updated.');
    }
    redirect('/admin/hospitals.php');
}
require_once __DIR__ . '/../includes/header.php';
$rows = db()->query('SELECT h.*,u.full_name,u.email,u.phone,(SELECT COUNT(*) FROM hospital_vaccines hv WHERE hv.hospital_id=h.hospital_id AND hv.availability="Available") available_count FROM hospitals h JOIN users u ON u.user_id=h.user_id ORDER BY h.hospital_name')->fetchAll(); ?>
<div class="page-head">
    <h1> Hospitals</h1><a class="btn btn-sm" href="hospital_form.php"> Add Hospital</a>
</div>
<table class="tbl">
    <thead>
        <tr>
            <th>Hospital</th>
            <th>Contact</th>
            <th>Email / Phone</th>
            <th>Address</th>
            <th>Available vaccines</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody><?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['hospital_name']) ?></td>
                <td><?= e($r['full_name']) ?></td>
                <td><?= e($r['email']) ?><br><?= e($r['phone']) ?></td>
                <td><?= e($r['address']) ?>, <?= e($r['location']) ?></td>
                <td><?= $r['available_count'] ?></td>
                <td><a class="btn btn-xs" href="hospital_form.php?id=<?= $r['hospital_id'] ?>">Edit</a></td>
            </tr><?php endforeach; ?><?php if (!$rows): ?>
            <tr>
                <td colspan="6" class="muted center">No hospitals registered.</td>
            </tr><?php endif; ?>
    </tbody>
</table>
<h2 class="section-title">Hospital vaccine availability</h2>
<table class="tbl">
    <thead>
        <tr>
            <th>Hospital</th>
            <th>Vaccine</th>
            <th>Availability</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php $av = db()->query('SELECT hv.id,h.hospital_name,v.vaccine_name,hv.availability FROM hospital_vaccines hv JOIN hospitals h ON h.hospital_id=hv.hospital_id JOIN vaccines v ON v.vaccine_id=hv.vaccine_id ORDER BY h.hospital_name,v.vaccine_name')->fetchAll();
        foreach ($av as $a): ?>
            <tr>
                <td><?= e($a['hospital_name']) ?></td>
                <td><?= e($a['vaccine_name']) ?></td>
                <td><?= badge($a['availability']) ?></td>
                <td><a class="btn btn-xs" href="?toggle=<?= $a['id'] ?>">Toggle</a></td>
            </tr><?php endforeach; ?><?php if (!$av): ?>
            <tr>
                <td colspan="4" class="muted center">No hospital stock records. Hospitals can add them from their dashboard.
                </td>
            </tr><?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>