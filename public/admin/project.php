<?php
require_once __DIR__ . '/../../bootstrap.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$project = $id ? Project::find($id) : null;
$isEdit = (bool)$project;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? null)) {
        $error = 'Invalid security token. Please try again.';
    } else {
        try {
            $tags = parse_tags($_POST['tags'] ?? '');
            $imageUrl = $project['image_url'] ?? null;

            if (!empty($_FILES['image']['name'])) {
                $uploaded = handle_upload($_FILES['image']);
                if ($uploaded) {
                    $imageUrl = $uploaded;
                }
            } elseif (!empty($_POST['image_url_external'])) {
                $imageUrl = trim($_POST['image_url_external']);
            }

            $data = [
                'title' => trim($_POST['title'] ?? ''),
                'category' => trim($_POST['category'] ?? ''),
                'year' => ($_POST['year'] ?? '') !== '' ? (int)$_POST['year'] : null,
                'description' => trim($_POST['description'] ?? ''),
                'tags' => $tags,
                'image_url' => $imageUrl,
                'link' => trim($_POST['link'] ?? '') ?: null,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ];

            if ($data['title'] === '') {
                throw new RuntimeException('Title is required.');
            }

            if ($isEdit) {
                Project::update($id, $data);
                flash('success', 'Project updated.');
            } else {
                Project::create($data);
                flash('success', 'Project created.');
            }
            redirect('/admin/');
        } catch (Throwable $e) {
            $error = $e->getMessage();
            $project = array_merge($project ?? [], [
                'title' => $_POST['title'] ?? '',
                'category' => $_POST['category'] ?? '',
                'year' => $_POST['year'] ?? '',
                'description' => $_POST['description'] ?? '',
                'tags' => parse_tags($_POST['tags'] ?? ''),
                'link' => $_POST['link'] ?? '',
                'sort_order' => $_POST['sort_order'] ?? 0,
                'image_url' => $imageUrl ?? ($project['image_url'] ?? null),
            ]);
        }
    }
}

view('admin/project-form', [
    'project' => $project,
    'isEdit' => $isEdit,
    'error' => $error,
    'pageTitle' => ($isEdit ? 'Edit' : 'New') . ' Project — ' . SITE_NAME,
]);
