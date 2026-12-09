<?php
ob_start();
require_once __DIR__ . '/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
function e(?string $str): string { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): void { header('Location: ' . BASE_URL . $path); exit; }
function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $stmt = db()->prepare('SELECT * FROM users WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]); $u = $stmt->fetch(); return $u ?: null;
}
function require_login(?string $role = null): array {
    $u = current_user(); if (!$u) redirect('/auth/login.php');
    if ($role && $u['role'] !== $role) redirect('/index.php'); return $u;
}
function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'] = ['msg'=>$msg,'type'=>$type]; }
function get_flash(): ?array { if (empty($_SESSION['flash'])) return null; $f=$_SESSION['flash']; unset($_SESSION['flash']); return $f; }
function badge(string $status): string {
    $map=['Pending'=>'badge-warn','Approved'=>'badge-ok','Rejected'=>'badge-bad','Vaccinated'=>'badge-ok','Not Vaccinated'=>'badge-bad','Available'=>'badge-ok','Unavailable'=>'badge-bad'];
    return "<span class='badge ".($map[$status]??'badge-muted')."'>".e($status)."</span>";
}
function csrf_token(): string { if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void { if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf_token']??'', $_POST['csrf_token']??'')) { http_response_code(419); exit('Invalid or expired form token. Please go back and try again.'); } }
function valid_date(string $date): bool { $d=DateTime::createFromFormat('Y-m-d',$date); return $d && $d->format('Y-m-d')===$date; }
function hospital_for_user(int $userId): ?array { $s=db()->prepare('SELECT * FROM hospitals WHERE user_id=?'); $s->execute([$userId]); return $s->fetch()?:null; }
