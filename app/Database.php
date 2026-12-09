<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function connect(): PDO
    {
        if (self::$pdo) {
            return self::$pdo;
        }

        if (DB_DRIVER === 'sqlite') {
            $dir = dirname(DB_SQLITE_PATH);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            self::$pdo = new PDO('sqlite:' . DB_SQLITE_PATH, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_NAME,
                DB_CHARSET
            );
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        self::migrate();
        return self::$pdo;
    }

    private static function migrate(): void
    {
        $pdo = self::$pdo;

        if (DB_DRIVER === 'sqlite') {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS projects (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT NOT NULL,
                    category TEXT NOT NULL DEFAULT '',
                    year INTEGER,
                    description TEXT,
                    tags TEXT DEFAULT '[]',
                    image_url TEXT,
                    link TEXT,
                    sort_order INTEGER DEFAULT 0,
                    created_at TEXT DEFAULT (datetime('now')),
                    updated_at TEXT DEFAULT (datetime('now'))
                )
            ");
        } else {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS projects (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(255) NOT NULL,
                    category VARCHAR(100) NOT NULL DEFAULT '',
                    year SMALLINT UNSIGNED,
                    description TEXT,
                    tags JSON,
                    image_url VARCHAR(500),
                    link VARCHAR(500),
                    sort_order INT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }

        // Seed demo projects if empty
        $count = (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
        if ($count === 0) {
            self::seed();
        }
    }

    private static function seed(): void
    {
        $projects = [
            ['Kai', 'Brand Identity', 2025, 'A calm wellness brand with a complete identity and packaging system.', '["Branding","Packaging"]', 'https://images.unsplash.com/photo-1600857062241-98e5dba7f214?w=800', null, 1],
            ['Pulse', 'Mobile App', 2024, 'A fitness tracking app that turns daily progress into motivation.', '["Web","UI/UX"]', 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=800', null, 2],
            ['Lumen', 'Website', 2024, 'An immersive website for a modern architecture studio.', '["Web","3D"]', 'https://images.unsplash.com/photo-1487958449943-2429e8be8625?w=800', null, 3],
            ['Terra', 'Platform', 2023, 'Data dashboard for an environmental tech company.', '["Web","Dashboard"]', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800', null, 4],
            ['Chromatic', 'Creative', 2023, 'Bold visual campaign with 3D and motion.', '["3D","Motion"]', 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=800', null, 5],
            ['Silva', 'Branding', 2024, 'Nature-inspired brand system for an outdoor label.', '["Branding"]', 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800', null, 6],
            ['Orbit', 'E-commerce', 2025, 'A fast online store with a seamless checkout.', '["Web","Shop"]', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800', null, 7],
            ['Nova', 'Motion', 2025, 'Animated product launch film.', '["Motion"]', 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=800', null, 8],
        ];

        $stmt = self::$pdo->prepare(
            'INSERT INTO projects (title, category, year, description, tags, image_url, link, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        foreach ($projects as $p) {
            $stmt->execute($p);
        }
    }
}
