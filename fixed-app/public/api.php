<?php

declare(strict_types=1);

header('Content-Type: application/json');

$dbPath = __DIR__ . '/../fixed.db';
$sqlPath = __DIR__ . '/../../data.sql';

try {
    $db = new SQLite3($dbPath);
    seedDatabase($db, $sqlPath);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database bootstrap error',
        'error' => $e->getMessage(),
    ]);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    handleLogin($db);
    exit;
}

if ($action === 'search' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    handleSearch($db);
    exit;
}

if ($action === 'health') {
    echo json_encode([
        'status' => 'ok',
        'app' => 'fixed',
        'port' => 3001,
    ]);
    exit;
}

http_response_code(404);
echo json_encode([
    'success' => false,
    'message' => 'Unknown route',
]);

function seedDatabase(SQLite3 $db, string $sqlPath): void
{
    $sql = file_get_contents($sqlPath);
    if ($sql === false) {
        throw new RuntimeException('Unable to read data.sql');
    }

    if (!$db->exec($sql)) {
        throw new RuntimeException('Unable to seed DB: ' . $db->lastErrorMsg());
    }
}

function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function handleLogin(SQLite3 $db): void
{
    $input = readJsonBody();
    $username = (string)($input['username'] ?? '');
    $password = (string)($input['password'] ?? '');

    $query = 'SELECT id, username, email, role FROM users WHERE username = ? AND password = ?';
    $stmt = $db->prepare($query);

    if ($stmt === false) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error',
            'queryTemplate' => $query,
            'params' => [$username, $password],
            'error' => $db->lastErrorMsg(),
        ]);
        return;
    }

    $stmt->bindValue(1, $username, SQLITE3_TEXT);
    $stmt->bindValue(2, $password, SQLITE3_TEXT);
    $result = $stmt->execute();

    if ($result === false) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error',
            'queryTemplate' => $query,
            'params' => [$username, $password],
            'error' => $db->lastErrorMsg(),
        ]);
        return;
    }

    $rows = fetchAllRows($result);

    if (count($rows) > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'queryTemplate' => $query,
            'params' => [$username, $password],
            'user' => $rows[0],
        ]);
        return;
    }

    echo json_encode([
        'success' => false,
        'message' => 'Invalid credentials',
        'queryTemplate' => $query,
        'params' => [$username, $password],
    ]);
}

function handleSearch(SQLite3 $db): void
{
    $username = (string)($_GET['username'] ?? '');

    $query = 'SELECT id, username, password, email, ssn, role FROM users WHERE username = ?';
    $stmt = $db->prepare($query);

    if ($stmt === false) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error',
            'queryTemplate' => $query,
            'params' => [$username],
            'error' => $db->lastErrorMsg(),
        ]);
        return;
    }

    $stmt->bindValue(1, $username, SQLITE3_TEXT);
    $result = $stmt->execute();

    if ($result === false) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error',
            'queryTemplate' => $query,
            'params' => [$username],
            'error' => $db->lastErrorMsg(),
        ]);
        return;
    }

    $rows = fetchAllRows($result);

    echo json_encode([
        'success' => true,
        'message' => 'Query executed',
        'queryTemplate' => $query,
        'params' => [$username],
        'count' => count($rows),
        'users' => $rows,
    ]);
}

function fetchAllRows(SQLite3Result $result): array
{
    $rows = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $rows[] = $row;
    }

    return $rows;
}
