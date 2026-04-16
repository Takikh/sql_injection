<?php

declare(strict_types=1);

$dbPath = __DIR__ . '/../fixed.db';
$sqlPath = __DIR__ . '/../../data.sql';
$db = new SQLite3($dbPath);
seedDatabase($db, $sqlPath);

$loginResult = null;
$searchResult = null;
$loginQuery = 'SELECT id, username, email, role FROM users WHERE username = ? AND password = ?';
$searchQuery = 'SELECT id, username, password, email, ssn, role FROM users WHERE username = ?';
$loginRows = [];
$searchRows = [];

$loginUsername = $_POST['login_username'] ?? 'admin';
$loginPassword = $_POST['login_password'] ?? 'password123';
$searchUsername = $_GET['search_username'] ?? 'nora';

if (isset($_POST['login_submit'])) {
    $username = (string)$loginUsername;
    $password = (string)$loginPassword;

    $stmt = $db->prepare($loginQuery);
    if ($stmt === false) {
        $loginResult = [
            'success' => false,
            'message' => 'Database error: ' . $db->lastErrorMsg(),
        ];
    } else {
        $stmt->bindValue(1, $username, SQLITE3_TEXT);
        $stmt->bindValue(2, $password, SQLITE3_TEXT);
        $result = $stmt->execute();

        if ($result === false) {
            $loginResult = [
                'success' => false,
                'message' => 'Database error: ' . $db->lastErrorMsg(),
            ];
        } else {
            $loginRows = fetchAllRows($result);
            $count = count($loginRows);
            $loginResult = [
                'success' => $count > 0,
                'message' => $count > 0 ? 'Login successful' : 'Invalid credentials',
                'params' => [$username, $password],
            ];
        }
    }
}

if (isset($_GET['search_submit'])) {
    $username = (string)$searchUsername;

    $stmt = $db->prepare($searchQuery);
    if ($stmt === false) {
        $searchResult = [
            'success' => false,
            'message' => 'Database error: ' . $db->lastErrorMsg(),
            'count' => 0,
            'params' => [$username],
        ];
    } else {
        $stmt->bindValue(1, $username, SQLITE3_TEXT);
        $result = $stmt->execute();

        if ($result === false) {
            $searchResult = [
                'success' => false,
                'message' => 'Database error: ' . $db->lastErrorMsg(),
                'count' => 0,
                'params' => [$username],
            ];
        } else {
            $searchRows = fetchAllRows($result);
            $searchResult = [
                'success' => true,
                'message' => 'Query executed',
                'count' => count($searchRows),
                'params' => [$username],
            ];
        }
    }
}

function seedDatabase(SQLite3 $db, string $sqlPath): void
{
    $seeded = $db->querySingle("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
    if ($seeded) {
        return;
    }

    $sql = file_get_contents($sqlPath);
    if ($sql === false) {
        throw new RuntimeException('Unable to read data.sql');
    }

    if (!$db->exec($sql)) {
        throw new RuntimeException('Unable to seed DB: ' . $db->lastErrorMsg());
    }
}

function fetchAllRows(SQLite3Result $result): array
{
    $rows = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $rows[] = $row;
    }

    return $rows;
}

function renderTable(array $rows): string
{
    if (count($rows) === 0) {
        return '<p class="muted">No rows.</p>';
    }

    $headers = array_keys($rows[0]);
    $html = '<table><thead><tr>';
    foreach ($headers as $header) {
        $html .= '<th>' . htmlspecialchars((string)$header, ENT_QUOTES, 'UTF-8') . '</th>';
    }
    $html .= '</tr></thead><tbody>';

    foreach ($rows as $row) {
        $html .= '<tr>';
        foreach ($headers as $header) {
            $value = (string)($row[$header] ?? '');
            $html .= '<td>' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</td>';
        }
        $html .= '</tr>';
    }

    $html .= '</tbody></table>';
    return $html;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fixed SQL Injection Demo (PHP)</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background: #0f172a; color: #e2e8f0; }
    .wrap { max-width: 1100px; margin: 0 auto; padding: 20px; }
    .card { background: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 16px; margin-bottom: 16px; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media (max-width: 900px) { .grid { grid-template-columns: 1fr; } }
    input { width: 100%; box-sizing: border-box; margin: 6px 0 10px; padding: 8px; border-radius: 6px; border: 1px solid #475569; background: #0b1220; color: #e2e8f0; }
    button { background: #fbbf24; color: #111827; border: 0; border-radius: 6px; padding: 8px 10px; cursor: pointer; font-weight: 700; }
    .danger { color: #f87171; font-weight: 700; }
    .ok { color: #86efac; font-weight: 700; }
    .muted { color: #94a3b8; }
    code, pre { display: block; background: #020617; color: #86efac; padding: 10px; border-radius: 6px; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
    th, td { text-align: left; border-bottom: 1px solid #334155; padding: 6px; }
    a { color: #93c5fd; }
  </style>
</head>
<body>
  <main class="wrap">
    <section class="card">
      <h1>Fixed SQL Injection project security  (PHP + SQLite)</h1>
      <p>This app uses prepared statements for login and search.</p>
      <p class="ok">Expected: SQLi payloads are treated as plain input, not SQL instructions.</p>
    </section>

    <section class="grid">
      <article class="card">
        <h2>1) Login Test</h2>
        <p> normal login: </p>
        <p class="danger">Try injection payload: <strong>' OR '1'='1' --</strong></p>

        <form method="post">
          <label>Username</label>
          <input name="login_username" value="<?php echo htmlspecialchars((string)$loginUsername, ENT_QUOTES, 'UTF-8'); ?>">

          <label>Password</label>
          <input name="login_password" value="<?php echo htmlspecialchars((string)$loginPassword, ENT_QUOTES, 'UTF-8'); ?>">

          <button type="submit" name="login_submit" value="1">Run Login Query</button>
        </form>

        <?php if ($loginResult !== null): ?>
          <p>
            <?php if ($loginResult['success']): ?>
              <span class="ok">SUCCESS</span>
            <?php else: ?>
              <span class="danger">BLOCKED</span>
            <?php endif; ?>
            - <?php echo htmlspecialchars((string)$loginResult['message'], ENT_QUOTES, 'UTF-8'); ?>
          </p>
          <pre><?php echo htmlspecialchars($loginQuery, ENT_QUOTES, 'UTF-8'); ?>
params: <?php echo htmlspecialchars(json_encode($loginResult['params'] ?? []), ENT_QUOTES, 'UTF-8'); ?></pre>
          <?php echo renderTable($loginRows); ?>
        <?php endif; ?>
      </article>

      <article class="card">
        <h2>2) Search Test</h2>
        <p>Try normal search: <strong>nora</strong></p>
        <p class="danger">Try SQLi payload: <strong>' OR '1'='1</strong></p>

        <form method="get">
          <label>Username to search</label>
          <input name="search_username" value="<?php echo htmlspecialchars((string)$searchUsername, ENT_QUOTES, 'UTF-8'); ?>">
          <button type="submit" name="search_submit" value="1">Run Search Query</button>
        </form>

        <?php if ($searchResult !== null): ?>
          <p><span class="ok">Rows: <?php echo (int)$searchResult['count']; ?></span> - <?php echo htmlspecialchars((string)$searchResult['message'], ENT_QUOTES, 'UTF-8'); ?></p>
          <pre><?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>
params: <?php echo htmlspecialchars(json_encode($searchResult['params'] ?? []), ENT_QUOTES, 'UTF-8'); ?></pre>
          <?php echo renderTable($searchRows); ?>
        <?php endif; ?>
      </article>
    </section>

    <section class="card">
      <p class="muted">Health endpoint: <a href="api.php?action=health">api.php?action=health</a></p>
    </section>
  </main>
</body>
</html>
