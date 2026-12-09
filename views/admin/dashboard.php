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
    <a href="<?= BASE_URL ?>/"><span class="logo-mark">JIA</span> Digital</a>
    <div class="actions">
        <a href="<?= BASE_URL ?>/" class="btn btn-ghost" style="padding:0.4rem 0.9rem;font-size:0.85rem">View site</a>
        <a href="<?= BASE_URL ?>/admin/logout.php" class="btn btn-ghost" style="padding:0.4rem 0.9rem;font-size:0.85rem">Sign out</a>
    </div>
</header>

<main class="admin-main">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
        <h1 style="font-family:var(--display);font-size:1.75rem">Projects</h1>
        <a href="<?= BASE_URL ?>/admin/project.php" class="btn">+ New project</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if (empty($projects)): ?>
        <div class="card empty-state">
            <p>No projects yet.</p>
            <a href="<?= BASE_URL ?>/admin/project.php" class="btn" style="margin-top:1rem">Add your first project</a>
        </div>
    <?php else: ?>
        <div class="card" style="overflow-x:auto">
            <table class="table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Order</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($projects as $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['image_url'])): ?>
                                <img class="thumb" src="<?= e($p['image_url']) ?>" alt="">
                            <?php else: ?>
                                <div class="thumb" style="display:grid;place-items:center;background:#1a1a1e;color:var(--muted);font-family:var(--display)"><?= e(mb_substr($p['title'], 0, 1)) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= e($p['title']) ?></strong></td>
                        <td><?= e($p['category']) ?></td>
                        <td><?= e($p['year'] ?? '—') ?></td>
                        <td><?= (int)$p['sort_order'] ?></td>
                        <td>
                            <div class="actions">
                                <a href="<?= BASE_URL ?>/admin/project.php?id=<?= (int)$p['id'] ?>" class="btn btn-ghost" style="padding:0.3rem 0.7rem;font-size:0.8rem">Edit</a>
                                <form method="post" action="<?= BASE_URL ?>/admin/delete.php" style="display:inline" onsubmit="return confirm('Delete this project?')">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" class="btn btn-danger" style="padding:0.3rem 0.7rem;font-size:0.8rem">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
