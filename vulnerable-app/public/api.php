<?php

declare(strict_types=1);

header('Content-Type: application/json');

$dbPath = __DIR__ . '/../vulnerable.db';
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
        'app' => 'vulnerable',
        'port' => 3000,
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

    // Intentionally vulnerable query for SQL injection demonstration.
    $query = "SELECT id, username, password, email, ssn, role FROM users WHERE username = '$username' AND password = '$password'";
    $result = $db->query($query);

    if ($result === false) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error',
            'query' => $query,
            'error' => $db->lastErrorMsg(),
        ]);
        return;
    }

    $rows = fetchAllRows($result);

    if (count($rows) > 0) {
        echo json_encode([
            'success' => true,
            'message' => count($rows) > 1 ? 'Login bypassed and data stolen from data.sql' : 'Login successful',
            'query' => $query,
            'count' => count($rows),
            'user' => $rows[0],
            'stolenData' => $rows,
        ]);
        return;
    }

    echo json_encode([
        'success' => false,
        'message' => 'Invalid credentials',
        'query' => $query,
        'count' => 0,
        'stolenData' => [],
    ]);
}

function handleSearch(SQLite3 $db): void
{
    $username = (string)($_GET['username'] ?? '');

    // Intentionally vulnerable query for SQL injection demonstration.
    $query = "SELECT id, username, password, email, ssn, role FROM users WHERE username = '$username'";
    $result = $db->query($query);

    if ($result === false) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error',
            'query' => $query,
            'error' => $db->lastErrorMsg(),
        ]);
        return;
    }

    $rows = fetchAllRows($result);

    echo json_encode([
        'success' => true,
        'message' => 'Query executed',
        'query' => $query,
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
