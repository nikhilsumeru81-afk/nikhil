<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$pdo = db();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_course') {
        $stmt = $pdo->prepare('INSERT INTO courses (title, duration, mode, fee, featured) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            trim($_POST['title'] ?? ''),
            trim($_POST['duration'] ?? ''),
            trim($_POST['mode'] ?? ''),
            trim($_POST['fee'] ?? ''),
            isset($_POST['featured']) ? 1 : 0,
        ]);
        $message = 'Course added.';
    } elseif ($action === 'add_media') {
        $stmt = $pdo->prepare('INSERT INTO media (type, title, url, created_at) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $_POST['type'] ?? 'image',
            trim($_POST['title'] ?? ''),
            trim($_POST['url'] ?? ''),
            date('c'),
        ]);
        $message = 'Media added.';
    } elseif ($action === 'delete_inquiry') {
        $stmt = $pdo->prepare('DELETE FROM inquiries WHERE id = ?');
        $stmt->execute([(int) ($_POST['id'] ?? 0)]);
        $message = 'Inquiry deleted.';
    } elseif ($action === 'delete_admission') {
        $stmt = $pdo->prepare('DELETE FROM admissions WHERE id = ?');
        $stmt->execute([(int) ($_POST['id'] ?? 0)]);
        $message = 'Admission deleted.';
    }
}

$courses = $pdo->query('SELECT * FROM courses ORDER BY id DESC')->fetchAll();
$inquiries = $pdo->query('SELECT * FROM inquiries ORDER BY id DESC')->fetchAll();
$admissions = $pdo->query('SELECT admissions.*, courses.title as course_title FROM admissions LEFT JOIN courses ON courses.id = admissions.course_id ORDER BY admissions.id DESC')->fetchAll();
$media = $pdo->query('SELECT * FROM media ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sumeru Digital Academy</title>
    <style>
        :root {
            --bg: #f5f7ff;
            --surface: #ffffff;
            --line: #e5e9ff;
            --primary: #4a32d8;
            --text: #212548;
        }
        body { margin:0; font-family: Inter, Arial, sans-serif; background: var(--bg); color: var(--text); }
        .wrap { width: min(1200px, 94%); margin: 1.2rem auto 2.5rem; }
        .top { display:flex; justify-content:space-between; align-items:center; margin-bottom: 1rem; }
        .chip { background:#ebe7ff; color: var(--primary); padding:.3rem .7rem; border-radius:999px; font-size:.8rem; }
        .grid { display:grid; grid-template-columns: repeat(2,1fr); gap:1rem; }
        .panel { background:var(--surface); border:1px solid var(--line); border-radius:14px; padding:1rem; overflow:auto; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:.55rem .45rem; border-bottom:1px solid var(--line); text-align:left; font-size:.9rem; vertical-align: top; }
        input, select, textarea, button { width:100%; padding:.6rem; margin-bottom:.5rem; border:1px solid #d8ddfa; border-radius:10px; }
        button { background: var(--primary); color:#fff; border:none; cursor:pointer; font-weight:600; }
        .danger { background:#e1395f; }
        .mini { width:auto; padding:.4rem .6rem; }
        @media (max-width: 900px){ .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <h1 style="margin:0">Sumeru Admin Dashboard</h1>
        <a href="/public/index.php" class="chip">Go to Website</a>
    </div>

    <?php if ($message): ?>
        <p style="background:#dfffea; border:1px solid #9ee6be; padding:.7rem; border-radius:10px;"><?= e($message) ?></p>
    <?php endif; ?>

    <section class="grid">
        <article class="panel">
            <h2>Add New Course</h2>
            <form method="post">
                <input type="hidden" name="action" value="add_course">
                <input type="text" name="title" placeholder="Course title" required>
                <input type="text" name="duration" placeholder="Duration" required>
                <input type="text" name="mode" placeholder="Mode" required>
                <input type="text" name="fee" placeholder="Fee" required>
                <label><input type="checkbox" name="featured" style="width:auto"> Mark as featured</label>
                <button type="submit">Save Course</button>
            </form>
        </article>

        <article class="panel">
            <h2>Add Media (Image/Video)</h2>
            <form method="post">
                <input type="hidden" name="action" value="add_media">
                <select name="type">
                    <option value="image">Image URL</option>
                    <option value="video">Video Embed URL</option>
                </select>
                <input type="text" name="title" placeholder="Title" required>
                <input type="text" name="url" placeholder="https://..." required>
                <button type="submit">Save Media</button>
            </form>
        </article>
    </section>

    <section class="grid" style="margin-top:1rem;">
        <article class="panel">
            <h2>Inquiries (<?= count($inquiries) ?>)</h2>
            <table>
                <thead><tr><th>Name</th><th>Phone</th><th>Type</th><th>Message</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($inquiries as $row): ?>
                    <tr>
                        <td><?= e($row['name']) ?></td>
                        <td><?= e($row['phone']) ?></td>
                        <td><?= e($row['source']) ?></td>
                        <td><?= e($row['message']) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="action" value="delete_inquiry">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button class="mini danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </article>

        <article class="panel">
            <h2>Admissions (<?= count($admissions) ?>)</h2>
            <table>
                <thead><tr><th>Name</th><th>Phone</th><th>Course</th><th>Note</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($admissions as $row): ?>
                    <tr>
                        <td><?= e($row['name']) ?></td>
                        <td><?= e($row['phone']) ?></td>
                        <td><?= e((string) $row['course_title']) ?></td>
                        <td><?= e($row['note']) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="action" value="delete_admission">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button class="mini danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </article>
    </section>

    <section class="panel" style="margin-top:1rem;">
        <h2>Courses (<?= count($courses) ?>) and Media (<?= count($media) ?>)</h2>
        <p>You can manage all content from here. Courses and media instantly reflect on website.</p>
    </section>
</div>
</body>
</html>
