<?php

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $storagePath = __DIR__ . '/../storage';
    if (!is_dir($storagePath)) {
        mkdir($storagePath, 0775, true);
    }

    $pdo = new PDO('sqlite:' . $storagePath . '/academy.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    initSchema($pdo);

    return $pdo;
}

function initSchema(PDO $pdo): void
{
    $pdo->exec('CREATE TABLE IF NOT EXISTS courses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        duration TEXT NOT NULL,
        mode TEXT NOT NULL,
        fee TEXT NOT NULL,
        featured INTEGER DEFAULT 0
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS inquiries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        phone TEXT NOT NULL,
        email TEXT,
        message TEXT,
        source TEXT NOT NULL,
        created_at TEXT NOT NULL
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS admissions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        phone TEXT NOT NULL,
        email TEXT,
        course_id INTEGER,
        note TEXT,
        created_at TEXT NOT NULL,
        FOREIGN KEY(course_id) REFERENCES courses(id)
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS media (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        type TEXT NOT NULL,
        title TEXT NOT NULL,
        url TEXT NOT NULL,
        created_at TEXT NOT NULL
    )');

    $count = (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    if ($count === 0) {
        $courses = [
            ['Full Stack Web Development', '6 Months', 'Online + Offline', '₹35,000', 1],
            ['PHP & Laravel Pro', '4 Months', 'Offline', '₹28,000', 1],
            ['React Frontend Mastery', '3 Months', 'Online', '₹22,000', 1],
            ['Flutter App Development', '4 Months', 'Online + Offline', '₹30,000', 1],
            ['UI/UX Design', '3 Months', 'Offline', '₹25,000', 0],
            ['Python for Data Science', '5 Months', 'Online', '₹32,000', 0],
            ['Digital Marketing 360', '3 Months', 'Hybrid', '₹20,000', 0],
            ['Graphic Design Pro', '2.5 Months', 'Offline', '₹18,000', 0],
            ['Video Editing & Motion', '3 Months', 'Offline', '₹21,000', 0],
            ['WordPress Business Sites', '2 Months', 'Online', '₹15,000', 0],
            ['SEO Specialist', '2 Months', 'Online', '₹14,000', 0],
            ['AI Tools for Business', '1.5 Months', 'Online', '₹12,000', 0],
            ['Cyber Security Foundation', '4 Months', 'Offline', '₹29,000', 0],
            ['Cloud & DevOps Basics', '3 Months', 'Online', '₹24,000', 0],
            ['MERN Advanced', '5 Months', 'Hybrid', '₹34,000', 0],
            ['Interview & Placement Bootcamp', '1 Month', 'Offline', '₹8,000', 0],
        ];

        $stmt = $pdo->prepare('INSERT INTO courses (title, duration, mode, fee, featured) VALUES (?, ?, ?, ?, ?)');
        foreach ($courses as $course) {
            $stmt->execute($course);
        }
    }

    $mediaCount = (int) $pdo->query('SELECT COUNT(*) FROM media')->fetchColumn();
    if ($mediaCount === 0) {
        $stmt = $pdo->prepare('INSERT INTO media (type, title, url, created_at) VALUES (?, ?, ?, ?)');
        $now = date('c');
        $seed = [
            ['image', 'Campus Collaboration Zone', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f', $now],
            ['image', 'Live Coding Session', 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4', $now],
            ['video', 'Student Success Highlights', 'https://www.youtube.com/embed/dQw4w9WgXcQ', $now],
        ];

        foreach ($seed as $item) {
            $stmt->execute($item);
        }
    }
}
