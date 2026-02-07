<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db_connect.php';

function respond(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

function ensureContributionsTable(mysqli $conn): void
{
    $sql = "CREATE TABLE IF NOT EXISTS community_contributions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type ENUM('stories','photos','recipes','events') NOT NULL,
        name VARCHAR(150) NOT NULL,
        title VARCHAR(255) NOT NULL,
        content LONGTEXT NULL,
        description LONGTEXT NULL,
        location VARCHAR(255) NULL,
        image_url LONGTEXT NULL,
        ingredients LONGTEXT NULL,
        instructions LONGTEXT NULL,
        time_info VARCHAR(100) NULL,
        servings VARCHAR(100) NULL,
        event_date VARCHAR(50) NULL,
        event_time VARCHAR(50) NULL,
        event_link VARCHAR(255) NULL,
        date_text VARCHAR(50) NULL,
        date_posted VARCHAR(50) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    if (!$conn->query($sql)) {
        respond(['error' => 'Unable to ensure contribution storage', 'details' => $conn->error], 500);
    }
}

function sanitize(?string $value): string
{
    return trim($value ?? '');
}

function normalizeEntry(string $type, array $entry): array
{
    $safe = fn(string $key) => sanitize($entry[$key] ?? '');
    $defaultDate = $entry['date'] ?? date('d/m/Y');

    $base = [
        'type' => $type,
        'name' => $safe('name'),
        'title' => $safe('title'),
        'content' => null,
        'description' => null,
        'location' => null,
        'image_url' => null,
        'ingredients' => null,
        'instructions' => null,
        'time_info' => null,
        'servings' => null,
        'event_date' => null,
        'event_time' => null,
        'event_link' => null,
        'date_text' => sanitize($defaultDate),
        'date_posted' => null,
    ];

    switch ($type) {
        case 'stories':
            $base['content'] = $safe('content');
            $base['location'] = $safe('location');
            break;
        case 'photos':
            $base['description'] = $safe('description');
            $base['image_url'] = $entry['imageUrl'] ?? $entry['image_url'] ?? '';
            $base['location'] = $safe('location');
            break;
        case 'recipes':
            $base['description'] = $safe('description');
            $base['ingredients'] = $entry['ingredients'] ?? '';
            $base['instructions'] = $entry['instructions'] ?? '';
            $base['time_info'] = $safe('time');
            $base['servings'] = $safe('servings');
            break;
        case 'events':
            $base['description'] = $safe('description');
            $base['location'] = $safe('location');
            $base['event_date'] = $safe('date');
            $base['event_time'] = $safe('time');
            $base['event_link'] = $safe('link');
            $base['date_posted'] = $safe('date_posted') ?: date('d/m/Y');
            break;
        default:
            respond(['error' => 'Unsupported contribution type'], 400);
    }

    if ($base['name'] === '' || $base['title'] === '') {
        respond(['error' => 'Missing required fields'], 422);
    }

    return $base;
}

function mapRow(array $row): array
{
    switch ($row['type']) {
        case 'stories':
            return [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'title' => $row['title'],
                'content' => $row['content'] ?? '',
                'location' => $row['location'] ?? '',
                'date' => $row['date_text'] ?? $row['created_at'],
            ];
        case 'photos':
            return [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'title' => $row['title'],
                'description' => $row['description'] ?? '',
                'location' => $row['location'] ?? '',
                'imageUrl' => $row['image_url'] ?? '',
                'date' => $row['date_text'] ?? $row['created_at'],
            ];
        case 'recipes':
            return [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'title' => $row['title'],
                'description' => $row['description'] ?? '',
                'ingredients' => $row['ingredients'] ?? '',
                'instructions' => $row['instructions'] ?? '',
                'time' => $row['time_info'] ?? '',
                'servings' => $row['servings'] ?? '',
                'date' => $row['date_text'] ?? $row['created_at'],
            ];
        case 'events':
            return [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'title' => $row['title'],
                'description' => $row['description'] ?? '',
                'location' => $row['location'] ?? '',
                'date' => $row['event_date'] ?? '',
                'time' => $row['event_time'] ?? '',
                'link' => $row['event_link'] ?? '',
                'date_posted' => $row['date_posted'] ?? ($row['date_text'] ?? $row['created_at']),
            ];
    }

    return [];
}

ensureContributionsTable($conn);
maybeMigrateLegacyData($conn);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query('SELECT * FROM community_contributions ORDER BY created_at DESC');
    if (!$result) {
        respond(['error' => 'Failed to fetch contributions', 'details' => $conn->error], 500);
    }

    $payload = [
        'stories' => [],
        'photos' => [],
        'recipes' => [],
        'events' => []
    ];

    while ($row = $result->fetch_assoc()) {
        $payload[$row['type']][] = mapRow($row);
    }

    respond($payload);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if (!isset($_SESSION['user_id'])) {
        respond(['error' => 'Authentication required'], 401);
    }

    $body = json_decode(file_get_contents('php://input'), true);
    if (!is_array($body)) {
        respond(['error' => 'Invalid payload'], 400);
    }

    $id = isset($body['id']) ? (int)$body['id'] : 0;
    $type = $body['type'] ?? '';

    if ($id <= 0 || !in_array($type, ['stories', 'photos', 'recipes', 'events'], true)) {
        respond(['error' => 'Invalid contribution identifier'], 400);
    }

    $stmt = $conn->prepare('DELETE FROM community_contributions WHERE id = ? AND type = ? LIMIT 1');
    if (!$stmt) {
        respond(['error' => 'Failed to prepare delete statement', 'details' => $conn->error], 500);
    }

    $stmt->bind_param('is', $id, $type);
    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        respond(['error' => 'Failed to delete contribution', 'details' => $error], 500);
    }

    $deleted = $stmt->affected_rows;
    $stmt->close();

    if ($deleted === 0) {
        respond(['error' => 'Contribution not found'], 404);
    }

    respond(['status' => 'ok']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['error' => 'Method not allowed'], 405);
}

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) {
    respond(['error' => 'Invalid payload'], 400);
}

$type = $body['type'] ?? '';
$entry = $body['entry'] ?? null;
if (!in_array($type, ['stories', 'photos', 'recipes', 'events'], true) || !is_array($entry)) {
    respond(['error' => 'Invalid contribution format'], 400);
}

$normalized = normalizeEntry($type, $entry);
$entryResponse = insertNormalizedEntry($conn, $normalized);
respond(['status' => 'ok', 'entry' => $entryResponse], 201);

function insertNormalizedEntry(mysqli $conn, array $normalized): array
{
    $stmt = $conn->prepare('INSERT INTO community_contributions (
        type, name, title, content, description, location, image_url, ingredients,
        instructions, time_info, servings, event_date, event_time, event_link,
        date_text, date_posted
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');

    if (!$stmt) {
        respond(['error' => 'Failed to prepare insert', 'details' => $conn->error], 500);
    }

    $stmt->bind_param(
        'ssssssssssssssss',
        $normalized['type'],
        $normalized['name'],
        $normalized['title'],
        $normalized['content'],
        $normalized['description'],
        $normalized['location'],
        $normalized['image_url'],
        $normalized['ingredients'],
        $normalized['instructions'],
        $normalized['time_info'],
        $normalized['servings'],
        $normalized['event_date'],
        $normalized['event_time'],
        $normalized['event_link'],
        $normalized['date_text'],
        $normalized['date_posted']
    );

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        respond(['error' => 'Failed to save contribution', 'details' => $error], 500);
    }

    $insertedId = $stmt->insert_id;
    $stmt->close();

    $fresh = $conn->query('SELECT * FROM community_contributions WHERE id = ' . (int)$insertedId . ' LIMIT 1');
    if (!$fresh) {
        respond(['error' => 'Contribution saved but could not be retrieved'], 500);
    }

    $row = $fresh->fetch_assoc();
    return mapRow($row);
}

function maybeMigrateLegacyData(mysqli $conn): void
{
    $countRes = $conn->query('SELECT COUNT(*) as total FROM community_contributions');
    if (!$countRes) {
        return;
    }

    $countRow = $countRes->fetch_assoc();
    $countRes->close();

    if ((int)($countRow['total'] ?? 0) > 0) {
        return;
    }

    $legacyPath = __DIR__ . '/community_data.json';
    if (!file_exists($legacyPath)) {
        return;
    }

    $raw = file_get_contents($legacyPath);
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return;
    }

    $types = ['stories', 'photos', 'recipes', 'events'];
    foreach ($types as $type) {
        if (!isset($decoded[$type]) || !is_array($decoded[$type])) {
            continue;
        }

        foreach ($decoded[$type] as $entry) {
            if (!is_array($entry)) {
                continue;
            }

            $normalized = normalizeEntry($type, $entry);
            insertNormalizedEntry($conn, $normalized);
        }
    }
}
