<?php
ob_start();
require_once __DIR__ . '/../includes/functions.php';
$_SESSION=[]; session_destroy(); redirect('/index.php');
