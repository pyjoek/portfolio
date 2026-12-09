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
<div class="admin-main" style="max-width:400px;padding-top:4rem">
    <div class="card">
        <h1 style="font-family:var(--display);font-size:1.75rem;margin-bottom:1.5rem">Admin sign in</h1>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus autocomplete="username">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn" style="width:100%">Sign in</button>
        </form>
        <p style="margin-top:1.25rem;text-align:center">
            <a href="<?= BASE_URL ?>/" style="color:var(--muted);font-size:0.85rem">← Back to site</a>
        </p>
    </div>
</div>
</body>
</html>
