<?php
require_once __DIR__ . '/../../bootstrap.php';

if (is_logged_in()) {
    redirect('/admin/');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($user === ADMIN_USERNAME && $pass === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        redirect('/admin/');
    }
    $error = 'Invalid username or password.';
}

view('admin/login', [
    'error' => $error,
    'pageTitle' => 'Admin Sign In — ' . SITE_NAME,
]);
