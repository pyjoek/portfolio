<?php
require_once __DIR__ . '/../bootstrap.php';

$projects = Project::all();

view('home', [
    'projects' => $projects,
    'pageTitle' => SITE_NAME . ' — ' . SITE_TAGLINE,
]);
