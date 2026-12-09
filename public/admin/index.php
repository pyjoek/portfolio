<?php
require_once __DIR__ . '/../../bootstrap.php';
require_login();

$projects = Project::all();
$success = flash('success');
$error = flash('error');

view('admin/dashboard', [
    'projects' => $projects,
    'success' => $success,
    'error' => $error,
    'pageTitle' => 'Admin — ' . SITE_NAME,
]);
