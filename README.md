# JIA Digital – PHP Portfolio (Shared Hosting Ready)

Converted from the original Lovable / TanStack + Supabase app into a **self-contained PHP application** that works on basic HTML/PHP shared hosting plans.

## Features

- Interactive rotating project showcase (same orbit UI)
- Admin panel to add / edit / delete projects
- Image upload (local) or external image URLs
- **Offline / self-hosted** – no Supabase, no external backend services
- SQLite by default (zero database setup) or MySQL
- Works on cheap shared hosting (PHP 8.0+ recommended)

## Quick Start (Local)

1. Point your web server (or `php -S`) to the `public/` folder:

```bash
cd jia-digital-php
php -S localhost:8000 -t public
```

2. Open http://localhost:8000

3. Admin: http://localhost:8000/admin/  
   Default login: **admin** / **change-this-password**

## Deploy to Shared Hosting (HTML/PHP plan)

### Option A – Document root = `public/` (recommended)

1. Upload **everything** inside `jia-digital-php/` to your hosting.
2. In cPanel / hosting panel, set the website document root to the `public` folder.
3. Make sure `storage/` and `public/uploads/` are writable (chmod 755 or 775).

### Option B – Upload whole folder into `public_html`

1. Upload the entire `jia-digital-php` folder into `public_html`.
2. The root `.htaccess` will route requests into `public/`.
3. Visit `yoursite.com/jia-digital-php/` (or rename the folder).

### Config

Edit `config/config.php`:

```php
// Change admin password!
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'your-strong-password');

// Contact email shown on the site
define('CONTACT_EMAIL', 'hello@yourdomain.com');

// If the site is in a subfolder:
define('BASE_URL', '/jia-digital-php');   // or '' if in root
```

### Using MySQL instead of SQLite

```php
define('DB_DRIVER', 'mysql');
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database');
define('DB_USER', 'your_user');
define('DB_PASS', 'your_password');
```

Create an empty MySQL database in cPanel first. Tables are created automatically.

## Security Notes

- Change the default admin password immediately.
- Prefer MySQL + HTTPS on production.
- The admin area is protected by a simple session login. For higher security you can later add password hashing or 2FA.

## File Structure

```
jia-digital-php/
├── config/config.php      ← edit this
├── app/                   ← PHP logic
├── views/                 ← templates
├── storage/               ← SQLite database (auto-created)
├── public/                ← web root
│   ├── index.php
│   ├── admin/
│   ├── css/
│   ├── js/
│   └── uploads/           ← project images
└── README.md
```

## Original vs This Version

| Original              | This PHP version          |
|-----------------------|---------------------------|
| React + TanStack      | Plain PHP + vanilla JS    |
| Supabase (cloud)      | Local SQLite / MySQL      |
| Needs Node / Bun      | PHP only                  |
| Hard on shared hosts  | Made for shared hosts     |

Enjoy your offline-capable JIA Digital portfolio!
