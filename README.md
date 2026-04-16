# SQL Injection Demo (PHP + SQLite)

This lab contains two versions of the same application:

- Vulnerable app on port 3000.
- Fixed app on port 3001.

Both use the same dataset from `data.sql` so your comparison is fair.

Use only in your local authorized educational environment.

## 1) What You Will Present

You will show:

1. Normal login works in both apps.
2. SQL injection payload works on vulnerable app.
3. The exact same payload fails on fixed app.
4. Why it happens in code.
5. How to migrate vulnerable code to fixed code.

## 2) Quick Setup

Requirements:

- Linux + PHP 8+.
- SQLite extension for PHP.

Check:

```bash
php -v
php -m | grep -i sqlite
```

If missing:

```bash
sudo apt update
sudo apt install -y php-cli php-sqlite3
```

## 3) Run The Apps (Step By Step)

Open terminal 1 in project root:

```bash
php -S localhost:3000 -t vulnerable-app/public
```

Open terminal 2 in project root:

```bash
php -S localhost:3001 -t fixed-app/public
```

Open in browser:

- http://localhost:3000
- http://localhost:3001

Optional health checks:

```bash
curl "http://localhost:3000/api.php?action=health"
curl "http://localhost:3001/api.php?action=health"
```

Stop servers with `Ctrl + C` in each terminal.

## 4) Practical Presentation Scenario (8-10 Minutes)

### Step A: Introduce The Lab (30 sec)

- Explain both apps are PHP + SQLite.
- Explain both use the same `data.sql` records.
- Explain app on 3000 is intentionally vulnerable, 3001 is fixed.

### Step B: Normal Behavior (1 min)

On vulnerable app:

1. Login with `admin` and `password123`.
2. Show it succeeds.

On fixed app:

1. Same credentials.
2. Show it also succeeds.

Message to audience: normal functionality is the same.

### Step C: Attack Vulnerable App (2 min)

Login payload:

- Username: `' OR '1'='1' --`
- Password: `anything`

Expected result:

- Login bypass succeeds.
- Multiple rows are returned (leaked users).

Search payload:

- Search value: `' OR '1'='1`

Expected result:

- All rows are dumped.
- Sensitive demo fields are exposed (password, ssn).

### Step D: Try Same Attack On Fixed App (2 min)

Use the exact same payloads.

Expected result:

- Login bypass fails (`Invalid credentials`).
- Search payload does not dump all rows.

Message to audience: same input, different backend handling.

### Step E: Explain Code Differences (2-3 min)

Vulnerable style:

```php
$query = "SELECT ... WHERE username = '$username' AND password = '$password'";
```

Fixed style:

```php
$query = 'SELECT ... WHERE username = ? AND password = ?';
$stmt = $db->prepare($query);
$stmt->bindValue(1, $username, SQLITE3_TEXT);
$stmt->bindValue(2, $password, SQLITE3_TEXT);
```

### Step F: Conclusion (30 sec)

- Never build SQL with direct string concatenation.
- Always use prepared statements.
- Keep least-privilege and testing in your secure coding process.

## 5) Vulnerable App vs Fixed App

1. Query construction:
- Vulnerable: raw string concatenation.
- Fixed: prepared statements with placeholders.

2. User input handling:
- Vulnerable: input changes SQL structure.
- Fixed: input stays data only.

3. SQLi payload result:
- Vulnerable: bypass and data leakage.
- Fixed: blocked.

4. Security posture:
- Vulnerable: confidentiality/integrity risk.
- Fixed: baseline mitigation for SQL injection.

## 6) How To Convert Vulnerable To Fixed

In `vulnerable-app/public/api.php`, update these points to become fixed:

1. Replace concatenated SQL with parameterized SQL.
2. Replace `$db->query($query)` with `$db->prepare($query)`.
3. Bind each user value using `$stmt->bindValue(...)`.
4. Execute statement with `$stmt->execute()`.
5. Return query template + params (optional, for teaching/debugging).

For search endpoint, do the same conversion.

Minimum code changes pattern:

```php
// before
$query = "... WHERE username = '$username'";
$result = $db->query($query);

// after
$query = '... WHERE username = ?';
$stmt = $db->prepare($query);
$stmt->bindValue(1, $username, SQLITE3_TEXT);
$result = $stmt->execute();
```

## 7) Demo Files To Show In Class

- `data.sql`
- `vulnerable-app/public/index.php`
- `vulnerable-app/public/api.php`
- `fixed-app/public/index.php`
- `fixed-app/public/api.php`

## 8) Notes

- Data is fake and for education.
- Keep this lab local only.
