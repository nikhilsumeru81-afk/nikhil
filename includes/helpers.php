<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function saveInquiry(PDO $pdo, array $input): void
{
    $stmt = $pdo->prepare('INSERT INTO inquiries (name, phone, email, message, source, created_at) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        trim($input['name'] ?? ''),
        trim($input['phone'] ?? ''),
        trim($input['email'] ?? ''),
        trim($input['message'] ?? ''),
        $input['source'] ?? 'general',
        date('c'),
    ]);
}

function saveAdmission(PDO $pdo, array $input): void
{
    $stmt = $pdo->prepare('INSERT INTO admissions (name, phone, email, course_id, note, created_at) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        trim($input['name'] ?? ''),
        trim($input['phone'] ?? ''),
        trim($input['email'] ?? ''),
        (int) ($input['course_id'] ?? 0),
        trim($input['note'] ?? ''),
        date('c'),
    ]);
}
