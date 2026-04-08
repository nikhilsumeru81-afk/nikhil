<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$pdo = db();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'inquiry') {
            saveInquiry($pdo, $_POST);
            $success = 'તમારી ઇન્ક્વાયરી સફળતાપૂર્વક સબમિટ થઈ ગઈ છે!';
        } elseif ($action === 'admission') {
            saveAdmission($pdo, $_POST);
            $success = 'એડમિશન રિક્વેસ્ટ સફળતાપૂર્વક સબમિટ થઈ ગઈ છે!';
        }
    } catch (Throwable $throwable) {
        $error = 'કૈંક ટેકનિકલ સમસ્યા છે. કૃપા કરીને ફરી પ્રયાસ કરો.';
    }
}

$courses = $pdo->query('SELECT * FROM courses ORDER BY id ASC')->fetchAll();
$featured = $pdo->query('SELECT * FROM courses WHERE featured = 1 ORDER BY id ASC LIMIT 4')->fetchAll();
$gallery = $pdo->query('SELECT * FROM media ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sumeru Digital Academy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f7ff;
            --surface: #ffffff;
            --primary: #4f36d6;
            --secondary: #ff4f7b;
            --accent: #ffb21d;
            --text: #1f2140;
            --muted: #68708f;
            --border: #e3e8ff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top right, #fff0f7 0%, var(--bg) 42%, #edf3ff 100%);
            color: var(--text);
        }
        .container { width: min(1180px, 92%); margin: 0 auto; }
        .hero {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 2rem;
            align-items: center;
            padding: 2.5rem 0 1.5rem;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .brand img { width: 62px; border-radius: 14px; box-shadow: 0 8px 28px #ff4f7b44; }
        h1 { font-size: clamp(1.7rem, 4vw, 3.2rem); margin: 0.8rem 0; }
        .subtitle { color: var(--muted); line-height: 1.8; }
        .hero-card {
            background: linear-gradient(140deg, #fff, #f3f6ff);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.3rem;
            box-shadow: 0 20px 45px #5547bf20;
        }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: .8rem; margin-top: 1.5rem; }
        .stat {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            text-align: center;
            padding: .9rem;
        }
        .stat b { font-size: 1.4rem; display: block; color: var(--primary); }
        .section { padding: 2rem 0; }
        h2 { margin: 0 0 1rem; font-size: 1.7rem; }
        .grid4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1rem;
            box-shadow: 0 8px 20px #322d7d12;
        }
        .course { border-top: 4px solid var(--accent); }
        .course h3 { margin-top: 0; font-size: 1.06rem; }
        .badge {
            display: inline-flex;
            background: #ede8ff;
            color: var(--primary);
            font-size: .8rem;
            border-radius: 999px;
            padding: .2rem .7rem;
            margin-bottom: .7rem;
        }
        form { display: grid; gap: .7rem; }
        input, select, textarea {
            width: 100%;
            padding: .8rem .85rem;
            border-radius: 10px;
            border: 1px solid #d8deff;
            font: inherit;
            background: #fff;
        }
        button {
            border: none;
            background: linear-gradient(92deg, var(--primary), var(--secondary));
            color: #fff;
            padding: .8rem 1rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .notice { padding: .8rem 1rem; border-radius: 12px; margin-bottom: 1rem; }
        .ok { background: #d9ffe8; color: #0b8042; }
        .bad { background: #ffe5ea; color: #a41945; }
        .media-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .media-grid img, iframe { width: 100%; border-radius: 12px; min-height: 220px; border: 0; }
        footer { text-align: center; padding: 2rem 0 3rem; color: var(--muted); }

        @media (max-width: 960px) {
            .hero, .grid2 { grid-template-columns: 1fr; }
            .grid4 { grid-template-columns: repeat(2, 1fr); }
            .media-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 620px) {
            .grid4 { grid-template-columns: 1fr; }
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<header class="container hero">
    <div>
        <div class="brand">
            <img src="https://i.ibb.co/8msVL8f/sumeru-logo.png" alt="Sumeru Logo">
            <strong>Sumeru Digital Academy</strong>
        </div>
        <h1>Premium Digital Skills Academy – Bright, Modern, Result-Oriented</h1>
        <p class="subtitle">16 industry-ready courses, admission & inquiry system, project service contact, developer hiring request, and powerful admin panel with complete data control.</p>

        <div class="stats">
            <div class="stat"><b>16</b>Courses</div>
            <div class="stat"><b>1000+</b>Students</div>
            <div class="stat"><b>24/7</b>Support</div>
        </div>
    </div>

    <div class="hero-card">
        <h3 style="margin-top:0">Why Sumeru?</h3>
        <ul>
            <li>Light premium design (no dark background)</li>
            <li>Live inquiry and admission form</li>
            <li>Project/App/Web contact module</li>
            <li>Developer hiring request support</li>
            <li>Images + videos showcase</li>
        </ul>
        <a href="/admin/index.php" style="text-decoration:none"><button>Open Admin Panel</button></a>
    </div>
</header>

<main class="container">
    <?php if ($success): ?>
        <div class="notice ok"><?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="notice bad"><?= e($error) ?></div>
    <?php endif; ?>

    <section class="section">
        <h2>Featured Courses</h2>
        <div class="grid4">
            <?php foreach ($featured as $course): ?>
                <article class="card course">
                    <span class="badge">Popular</span>
                    <h3><?= e($course['title']) ?></h3>
                    <p><?= e($course['duration']) ?> | <?= e($course['mode']) ?></p>
                    <strong><?= e($course['fee']) ?></strong>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <h2>All 16 Courses</h2>
        <div class="grid4">
            <?php foreach ($courses as $course): ?>
                <article class="card">
                    <h3><?= e($course['title']) ?></h3>
                    <p><?= e($course['duration']) ?> | <?= e($course['mode']) ?></p>
                    <strong><?= e($course['fee']) ?></strong>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section grid2">
        <article class="card">
            <h2>Inquiry / Project / Hiring Contact</h2>
            <form method="post">
                <input type="hidden" name="action" value="inquiry">
                <input type="text" name="name" placeholder="તમારું નામ" required>
                <input type="text" name="phone" placeholder="મોબાઇલ નંબર" required>
                <input type="email" name="email" placeholder="ઇમેઇલ">
                <select name="source" required>
                    <option value="course">Course Inquiry</option>
                    <option value="project">Project / App / Website Work</option>
                    <option value="hiring">Developer Hiring Request</option>
                </select>
                <textarea name="message" rows="4" placeholder="તમારો મેસેજ"></textarea>
                <button type="submit">Submit Inquiry</button>
            </form>
        </article>

        <article class="card">
            <h2>Admission Form</h2>
            <form method="post">
                <input type="hidden" name="action" value="admission">
                <input type="text" name="name" placeholder="સ્ટુડન્ટ નામ" required>
                <input type="text" name="phone" placeholder="મોબાઇલ નંબર" required>
                <input type="email" name="email" placeholder="ઇમેઇલ">
                <select name="course_id" required>
                    <option value="">કોર્સ પસંદ કરો</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= (int) $course['id'] ?>"><?= e($course['title']) ?></option>
                    <?php endforeach; ?>
                </select>
                <textarea name="note" rows="3" placeholder="વધુ માહિતી"></textarea>
                <button type="submit">Apply for Admission</button>
            </form>
        </article>
    </section>

    <section class="section">
        <h2>Academy Gallery & Videos</h2>
        <div class="media-grid">
            <?php foreach ($gallery as $item): ?>
                <?php if ($item['type'] === 'video'): ?>
                    <iframe src="<?= e($item['url']) ?>" allowfullscreen title="<?= e($item['title']) ?>"></iframe>
                <?php else: ?>
                    <img src="<?= e($item['url']) ?>" alt="<?= e($item['title']) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer>
    © <?= date('Y') ?> Sumeru Digital Academy · Made with Premium UI Experience
</footer>
</body>
</html>
