<?php
require_once __DIR__ . '/../../bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf'] ?? null)) {
    flash('error', 'Invalid request.');
    redirect('/admin/');
}

$id = (int)($_POST['id'] ?? 0);
$project = Project::find($id);

if ($project) {
    // Optionally remove local image
    if (!empty($project['image_url']) && str_starts_with($project['image_url'], UPLOAD_URL)) {
        $local = UPLOAD_DIR . '/' . basename($project['image_url']);
        if (is_file($local)) {
            @unlink($local);
        }
    }
    Project::delete($id);
    flash('success', 'Project deleted.');
} else {
    flash('error', 'Project not found.');
}

redirect('/admin/');
