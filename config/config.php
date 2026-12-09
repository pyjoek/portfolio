<?php
/**
 * JIA Digital – Configuration
 * Change these values for your hosting environment.
 */

// Database: 'sqlite' (easiest, zero setup) or 'mysql'
define('DB_DRIVER', 'sqlite');

// SQLite (default – works offline, no MySQL needed)
define('DB_SQLITE_PATH', __DIR__ . '/../storage/database.sqlite');

// MySQL (use this on most shared hosts)
define('DB_HOST', 'localhost');
define('DB_NAME', 'jia_digital');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_CHARSET', 'utf8mb4');

// Admin login (change these!)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'change-this-password'); // plain text for simplicity – change after first login

// Site
define('SITE_NAME', 'JIA Digital');
define('SITE_TAGLINE', 'Selected Work');
define('CONTACT_EMAIL', 'hello@joelinaction.tech');
define('BASE_URL', ''); // leave empty if in root, or set e.g. '/jia-digital'

// Uploads
define('UPLOAD_DIR', __DIR__ . '/../public/uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');
define('MAX_UPLOAD_MB', 5);

// Session
define('SESSION_NAME', 'jia_admin');

// Timezone
date_default_timezone_set('Africa/Dar_es_Salaam');
