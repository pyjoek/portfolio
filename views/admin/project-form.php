<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body class="admin-body">
<header class="admin-header">
    <a href="<?= BASE_URL ?>/admin/"><span class="logo-mark">JIA</span> Digital</a>
    <a href="<?= BASE_URL ?>/admin/" class="btn btn-ghost" style="padding:0.4rem 0.9rem;font-size:0.85rem">← Back</a>
</header>

<main class="admin-main" style="max-width:560px">
    <h1 style="font-family:var(--display);font-size:1.75rem;margin-bottom:1.5rem">
        <?= $isEdit ? 'Edit project' : 'New project' ?>
    </h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" required value="<?= e($project['title'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" placeholder="e.g. Brand Identity, Website" value="<?= e($project['category'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="year">Year</label>
                <input type="number" id="year" name="year" min="2000" max="2100" value="<?= e($project['year'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3"><?= e($project['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="tags">Tags (comma separated)</label>
                <input type="text" id="tags" name="tags" placeholder="Branding, Web, UI/UX"
                       value="<?= e(isset($project['tags']) ? implode(', ', (array)$project['tags']) : '') ?>">
            </div>

            <div class="form-group">
                <label for="link">Project link (optional)</label>
                <input type="url" id="link" name="link" placeholder="https://..." value="<?= e($project['link'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="sort_order">Sort order (lower = first)</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= (int)($project['sort_order'] ?? 0) ?>">
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                <?php if (!empty($project['image_url'])): ?>
                    <div style="margin-bottom:0.5rem">
                        <img src="<?= e($project['image_url']) ?>" alt="" style="max-width:120px;border-radius:0.5rem;border:1px solid var(--border)">
                    </div>
                <?php endif; ?>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                <p style="font-size:0.8rem;color:var(--muted);margin-top:0.35rem">Or paste an external image URL:</p>
                <input type="url" name="image_url_external" placeholder="https://..." style="margin-top:0.35rem"
                       value="<?= (!empty($project['image_url']) && !str_starts_with($project['image_url'], UPLOAD_URL)) ? e($project['image_url']) : '' ?>">
            </div>

            <div class="actions" style="margin-top:1.5rem">
                <button type="submit" class="btn"><?= $isEdit ? 'Save changes' : 'Create project' ?></button>
                <a href="<?= BASE_URL ?>/admin/" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
