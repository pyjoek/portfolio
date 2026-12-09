<?php
/** @var array $projects */
/** @var string $pageTitle */
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="Explore JIA Digital projects in an interactive rotating showcase.">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="Explore JIA Digital projects in an interactive rotating showcase.">
    <meta property="og:type" content="website">
    <link rel="icon" href="<?= BASE_URL ?>/favicon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
<div class="page">
    <div class="glow"></div>

    <header class="header">
        <a href="<?= BASE_URL ?>/" class="logo" aria-label="<?= e(SITE_NAME) ?>">
            <span class="logo-mark">JIA</span>
            <span class="logo-text">Digital</span>
        </a>
        <a href="mailto:<?= e(CONTACT_EMAIL) ?>" class="btn-contact">Contact</a>
    </header>

    <main class="main">
        <aside class="intro">
            <h1 class="display">Selected<br>Work</h1>
            <p class="lede">Interactive showcase of brand, web and digital projects.</p>
            <div class="controls">
                <button type="button" id="toggle-spin" class="btn-icon" aria-label="Pause rotation">
                    <svg id="icon-pause" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                    <svg id="icon-play" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                </button>
            </div>
        </aside>

        <section class="stage" id="stage" aria-label="Project showcase">
            <div class="rings" id="rings"></div>
            <article class="focus" id="focus" hidden>
                <div class="focus-image" id="focus-image"></div>
                <div class="focus-body">
                    <h2 id="focus-title"></h2>
                    <p class="meta" id="focus-meta"></p>
                    <div class="tags" id="focus-tags"></div>
                    <p class="desc" id="focus-desc"></p>
                    <a id="focus-link" class="btn-link" target="_blank" rel="noreferrer" hidden>
                        View project
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                    </a>
                </div>
            </article>
        </section>
    </main>

    <footer class="footer">
        <span>© <?= e(SITE_NAME) ?> · joelinaction.tech</span>
        <a href="<?= BASE_URL ?>/admin/">Admin</a>
    </footer>
</div>

<script>
window.JIA_PROJECTS = <?= json_encode(array_map(function ($p) {
    return [
        'id' => (string)$p['id'],
        'title' => $p['title'],
        'category' => $p['category'],
        'year' => $p['year'],
        'description' => $p['description'],
        'tags' => $p['tags'] ?? [],
        'image_url' => $p['image_url'],
        'link' => $p['link'],
    ];
}, $projects), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= BASE_URL ?>/js/orbit.js"></script>
</body>
</html>
