# SQL Injection Demonstration Project Report

Prepared for: University Cyber Security Course  
Student: [Your Name]  
Date: April 16, 2026

---

## 1. Abstract and Scope

This report presents a practical SQL Injection lab implemented with PHP and SQLite. Two localhost applications are used:

1. Vulnerable application on port 3000.
2. Fixed application on port 3001.

Both applications use the same seed dataset from data.sql. The only meaningful difference is backend query construction.

Objectives:

1. Demonstrate SQL injection on an intentionally vulnerable implementation.
2. Show a secure remediation using prepared statements.
3. Compare outcomes with identical payloads.
4. Provide exact migration steps from vulnerable code to fixed code.

All demonstrations were performed in an authorized local educational environment with synthetic data.

---

## 2. Technical Context

Stack used in final implementation:

1. Backend: PHP 8.3 CLI server.
2. Database: SQLite.
3. Frontend: server-rendered PHP pages (index.php forms).
4. Data source: shared root data.sql.

This design makes cause and effect clear: the vulnerability depends on SQL handling, not on framework complexity.

---

## 3. Architecture and Files

### Runtime Architecture

1. Browser sends form input.
2. PHP endpoint handles requests.
3. SQLite executes query.
4. Response is rendered and shown in UI.

### App Endpoints

Each app exposes these routes through api.php:

1. GET api.php?action=health
2. POST api.php?action=login
3. GET api.php?action=search&username=...

### Key Files

1. [data.sql](data.sql)
2. [vulnerable-app/public/index.php](vulnerable-app/public/index.php)
3. [vulnerable-app/public/api.php](vulnerable-app/public/api.php)
4. [fixed-app/public/index.php](fixed-app/public/index.php)
5. [fixed-app/public/api.php](fixed-app/public/api.php)
6. [README.md](README.md)
7. [PRESENTATION_SCENARIO.md](PRESENTATION_SCENARIO.md)

---

## 4. Vulnerable Pattern Analysis

The vulnerable backend concatenates raw user input directly into SQL strings.

Vulnerable login style:

```php
$query = "SELECT id, username, password, email, ssn, role FROM users WHERE username = '$username' AND password = '$password'";
$result = $db->query($query);
```

Vulnerable search style:

```php
$query = "SELECT id, username, password, email, ssn, role FROM users WHERE username = '$username'";
$result = $db->query($query);
```

Why this fails:

1. SQL syntax and user input are merged.
2. Payloads can alter boolean logic.
3. SQL comment syntax can neutralize intended constraints.

Example login payload:

1. Username: ' OR '1'='1' --
2. Password: anything

Resulting SQL logic becomes always true and bypasses password checks.

---

## 5. Attack Demonstration Evidence

### Payloads Used

1. Login bypass payload: ' OR '1'='1' --
2. Search dump payload: ' OR '1'='1

### Observed Vulnerable Behavior

1. Normal login works with valid credentials.
2. SQLi login bypass returns success and leaks multiple rows.
3. SQLi search returns all rows including sensitive demo fields.

Validated example from local run:

1. Vulnerable login response returned success true.
2. Returned count was 6 rows from seeded data.
3. Query string showed injected condition: username = '' OR '1'='1' --

### CIA Impact

1. Confidentiality: broken due to unauthorized data exposure.
2. Integrity: at risk in broader query contexts.
3. Availability: at risk from abusive or heavy queries.

---

## 6. Fixed Pattern and Why It Works

The fixed backend uses prepared statements and bind values.

Fixed login style:

```php
$query = 'SELECT id, username, email, role FROM users WHERE username = ? AND password = ?';
$stmt = $db->prepare($query);
$stmt->bindValue(1, $username, SQLITE3_TEXT);
$stmt->bindValue(2, $password, SQLITE3_TEXT);
$result = $stmt->execute();
```

Fixed search style:

```php
$query = 'SELECT id, username, password, email, ssn, role FROM users WHERE username = ?';
$stmt = $db->prepare($query);
$stmt->bindValue(1, $username, SQLITE3_TEXT);
$result = $stmt->execute();
```

Why this works:

1. Query template is fixed SQL syntax.
2. User input is bound as data only.
3. Payload text is not parsed as executable SQL logic.

Observed fixed behavior with same login payload:

1. Response returns success false.
2. Message is Invalid credentials.

---

## 7. Exact Migration: Vulnerable to Fixed

To convert the vulnerable app into the fixed design, apply these code changes in [vulnerable-app/public/api.php](vulnerable-app/public/api.php):

1. Replace string-concatenated queries with placeholder queries.
2. Replace direct query execution with prepare + bindValue + execute.
3. Keep request and response flow equivalent for fair comparison.
4. Keep health and endpoint structure unchanged.

Minimal migration pattern:

```php
// Before
$query = "SELECT ... WHERE username = '$username'";
$result = $db->query($query);

// After
$query = 'SELECT ... WHERE username = ?';
$stmt = $db->prepare($query);
$stmt->bindValue(1, $username, SQLITE3_TEXT);
$result = $stmt->execute();
```

Optional hardening while migrating:

1. Reduce selected columns (do not expose password or ssn in normal flows).
2. Use hashed passwords instead of plaintext.
3. Add input validation and rate limiting.

---

## 8. Verification Plan

### Functional Checks

1. Valid login succeeds.
2. Invalid login fails.
3. Normal search returns expected rows.

### Security Checks

1. Login payload ' OR '1'='1' -- must fail on fixed app.
2. Search payload ' OR '1'='1 must not dump all rows on fixed app.

### Health Checks

1. curl "http://localhost:3000/api.php?action=health"
2. curl "http://localhost:3001/api.php?action=health"

### Demonstration Run Commands

1. php -S localhost:3000 -t vulnerable-app/public
2. php -S localhost:3001 -t fixed-app/public

---

## 9. Practical Presentation Flow

1. Start both apps and show both ports.
2. Show normal login on both apps.
3. Run SQLi payload on vulnerable app login and search.
4. Show leaked rows and explain why query is compromised.
5. Run same payloads on fixed app.
6. Show fixed behavior blocks injection.
7. Explain exact code difference: concatenation versus prepared statements.
8. End with secure coding recommendations.

---

## 10. Conclusion

This project demonstrates a full defensive learning cycle:

1. Insecure pattern identification.
2. Exploit reproduction with clear payloads.
3. Business impact interpretation.
4. Concrete remediation using prepared statements.
5. Verification that identical payloads are blocked after fix.

Final engineering takeaway:

Never construct SQL from untrusted input strings. Use prepared statements for every database operation that consumes external input.
