# SQL Injection Demonstration Project Report

Prepared for: University Cyber Security Course  
Student: [Your Name]  
Date: April 9, 2026

---

## Page 1 - Abstract and Project Scope

### Abstract
This report documents a complete educational SQL Injection project that demonstrates how insecure SQL query construction leads to authentication bypass and data exposure, and how secure coding practices eliminate those risks. The project uses two locally hosted Node.js web applications connected to SQLite databases.

The first application is intentionally vulnerable. It constructs SQL statements by concatenating raw user input into the query string. The second application is fixed. It uses parameterized queries, separating user data from SQL logic.

The demonstration proves two outcomes:
1. In the vulnerable application, SQL Injection payloads bypass login checks and return sensitive user records.
2. In the fixed application, the same payloads are treated as plain text and do not alter SQL behavior.

### Scope
The report includes:
1. Project architecture and implementation details.
2. Technical explanation of SQL Injection in this project context.
3. Step-by-step attack walkthrough.
4. Security impact analysis.
5. Exact code changes required to transform the vulnerable site into the fixed one.
6. Verification and testing process.
7. Hardening recommendations beyond the current fix.

### Ethical and Legal Note
All tests described in this report are performed only in a local, authorized educational environment with synthetic data. The techniques are presented for defensive learning, secure coding, and vulnerability prevention.

---

## Page 2 - Problem Background and Technical Context

### Why SQL Injection Matters
SQL Injection remains one of the most important web application security risks because it targets the boundary where user input meets database commands. If that boundary is not controlled, an attacker can manipulate SQL conditions and force unintended database behavior.

In practical systems, SQL Injection can lead to:
1. Authentication bypass.
2. Unauthorized data access.
3. Data modification or deletion.
4. Privilege escalation.
5. Service disruption.

### Learning Objective
The educational goal is not only to show an exploit but to understand software design choices that create the vulnerability. Students must be able to answer the following:
1. What coding pattern created the security failure?
2. Why did the payload work at the database parser level?
3. What implementation changes block the same payload?
4. How can a team validate the fix and prevent regression?

### Project Constraints
The project is intentionally simple to keep cause and effect clear:
1. Backend: Node.js with Express.
2. Database: SQLite.
3. Frontend: basic HTML/CSS/JavaScript.
4. Localhost-only execution.
5. Reproducible seed data on startup.

This design choice helps isolate SQL query handling as the primary variable.

---

## Page 3 - System Architecture and File Structure

### Architecture Overview
The project contains two independent applications:
1. Vulnerable application on port 3000.
2. Fixed application on port 3001.

Both applications expose similar endpoints:
1. POST /login
2. GET /search
3. GET /health

Both applications initialize a local SQLite database by executing a shared root seed file named `data.sql`. The major difference is query construction in /login and /search handlers.

### Relevant Files
1. [data.sql](data.sql)
2. [vulnerable-app/server.js](vulnerable-app/server.js)
3. [vulnerable-app/public/index.html](vulnerable-app/public/index.html)
4. [fixed-app/server.js](fixed-app/server.js)
5. [fixed-app/public/index.html](fixed-app/public/index.html)
6. [README.md](README.md)
7. [package.json](package.json)

### Runtime Commands
1. npm run start:vulnerable
2. npm run start:fixed
3. npm run start:both

The third command launches both applications at once for demonstration speed.

---

## Page 4 - Vulnerability Analysis of the Existing Insecure Site

### Insecure Pattern
The vulnerable backend uses dynamic SQL string concatenation. In [vulnerable-app/server.js](vulnerable-app/server.js), the login handler builds SQL like this:

```js
const query = `SELECT id, username, password, email, ssn, role FROM users WHERE username = '${username}' AND password = '${password}'`;
```

The search handler similarly builds SQL from raw input:

```js
const query = `SELECT id, username, password, email, ssn, role FROM users WHERE username = '${username}'`;
```

### Why This Is Vulnerable
The SQL engine receives a single string. If user input contains quote characters, comments, or SQL operators, that input can terminate string literals and append SQL logic.

Example payload in username:

```text
' OR '1'='1' --
```

If inserted into login query, the resulting SQL becomes:

```sql
SELECT id, username, password, email, ssn, role FROM users
WHERE username = '' OR '1'='1' --' AND password = 'anything'
```

Everything after -- is treated as a comment in SQL syntax. Password validation is neutralized.

### Data Exposure Vector
For search, payload:

```text
' OR '1'='1
```

leads to a condition that always evaluates to true. The server returns all rows, including sensitive fields selected in the query.

---

## Page 5 - Attack Demonstration and Evidence

### Demonstration Steps
The attack workflow is as follows:
1. Start vulnerable app.
2. Perform normal login with valid credentials.
3. Submit SQL Injection payload in username field.
4. Observe successful unauthorized login.
5. Submit SQL Injection payload in search field.
6. Observe full dataset return.

### Reproducible Payloads
1. Login bypass + theft payload: ' OR '1'='1' --
2. Search dump payload: ' OR '1'='1

### Observed Behavior in the Vulnerable Site
1. Normal login: success true with correct credentials.
2. Bypass login: success true even with wrong password.
3. Login endpoint can return multiple rows (stolenData) from `data.sql` when SQLi payload is used.
4. Search injection: count returns all seeded users.
5. Response includes fields that should not be broadly exposed in real systems.

### Security Impact in CIA Model
1. Confidentiality: broken, because unauthorized users can read restricted records.
2. Integrity: at risk, because injection techniques can be extended to updates/deletes in less constrained systems.
3. Availability: potentially at risk if attacker runs expensive or destructive queries.

### Educational Value
This case is strong for teaching because one small coding pattern change directly produces major security consequences.

---

## Page 6 - Secure Design Principles Applied in the Fixed Site

### Core Fix: Parameterized Queries
The fixed backend replaces string concatenation with placeholders and separate parameter arrays.

Login secure pattern in [fixed-app/server.js](fixed-app/server.js):

```js
const query = "SELECT id, username, email, role FROM users WHERE username = ? AND password = ?";
const params = [username, password];
db.all(query, params, ...);
```

Search secure pattern:

```js
const query = "SELECT id, username, password, email, ssn, role FROM users WHERE username = ?";
const params = [username];
db.all(query, params, ...);
```

### Why It Works
The SQL statement structure is compiled with placeholders. User input is bound as data values, not parsed as SQL syntax. Even if the input contains apostrophes or SQL operators, it remains plain text.

### Practical Result
Running the same payloads on the fixed app:
1. Login bypass fails.
2. Search payload returns zero rows unless a username literally matches that string.
3. Logs show query template and params separately.

This demonstrates proper separation between code and data.

---

## Page 7 - Exact Code Changes to Convert Vulnerable Site into Fixed Site

This section answers the requirement: what to change in code so the vulnerable site becomes exactly like the fixed implementation behavior.

### File 1: Backend Query Construction
Target file: [vulnerable-app/server.js](vulnerable-app/server.js)

#### Change A - /login handler query
Replace:

```js
const query = `SELECT id, username, password, email, ssn, role FROM users WHERE username = '${username}' AND password = '${password}'`;
console.log("[VULNERABLE LOGIN QUERY]", query);
db.all(query, (err, rows) => {
```

With:

```js
const query = "SELECT id, username, email, role FROM users WHERE username = ? AND password = ?";
const params = [username, password];
console.log("[FIXED LOGIN QUERY]", query, params);
db.all(query, params, (err, rows) => {
```

#### Change B - /login JSON response format
Replace vulnerable response keys that expose dynamic query string:

```js
{ ..., query, ... }
```

With fixed response keys:

```js
{ ..., queryTemplate: query, params, ... }
```

Apply this to success, failure, and error responses in /login.

#### Change C - /search handler query
Replace:

```js
const query = `SELECT id, username, password, email, ssn, role FROM users WHERE username = '${username}'`;
console.log("[VULNERABLE SEARCH QUERY]", query);
db.all(query, (err, rows) => {
```

With:

```js
const query = "SELECT id, username, password, email, ssn, role FROM users WHERE username = ?";
const params = [username];
console.log("[FIXED SEARCH QUERY]", query, params);
db.all(query, params, (err, rows) => {
```

#### Change D - /search JSON response format
Replace:

```js
{ success: true, message: "Query executed", query, count: rows.length, users: rows }
```

With:

```js
{ success: true, message: "Query executed", queryTemplate: query, params, count: rows.length, users: rows }
```

Apply same key shift in error responses.

### File 2: Optional Identity Updates for Exact Visual Parity
If you want vulnerable app output to be exactly like fixed app output style:
1. Update log labels from VULNERABLE to FIXED strings.
2. Update health response app name from vulnerable to fixed.
3. Optionally align port conventions depending on demo design.

Note: Keeping port 3000 and app label vulnerable is useful for side-by-side demonstration. Security parity does not require changing identity labels.

---

## Page 8 - Frontend Alignment Changes (If Required for Exact Matching)

If your requirement is strict visual and behavior equivalence with the fixed site, align frontend behavior too.

Target file: [vulnerable-app/public/index.html](vulnerable-app/public/index.html)

### Change E - Query display field
Current vulnerable UI expects server key named query.

Fixed UI expects:
1. queryTemplate
2. params

For login output, replace logic:

```js
loginQuery.textContent = data.query || "No query returned.";
```

with:

```js
loginQuery.textContent = `${data.queryTemplate || "No query"}\nparams: ${JSON.stringify(data.params || [])}`;
```

For search output, replace logic:

```js
searchQuery.textContent = data.query || "No query returned.";
```

with:

```js
searchQuery.textContent = `${data.queryTemplate || "No query"}\nparams: ${JSON.stringify(data.params || [])}`;
```

### Change F - Status labels
To mirror fixed UI wording, update result states to BLOCKED for rejected injection attempts and SAFE-style colors.

### Simplest Exact Frontend Method
For strict parity, copy [fixed-app/public/index.html](fixed-app/public/index.html) over the vulnerable UI file and adjust title text only if desired.

---

## Page 9 - Verification Plan After Code Migration

After applying changes, validate behavior with repeatable tests.

### Functional Tests
1. Normal login should succeed.
2. Invalid login should fail.
3. Search with valid username should return expected single record.

### Security Regression Tests
1. Login payload ' OR '1'='1' -- should fail.
2. Search payload ' OR '1'='1 should not return all rows.
3. API responses should show queryTemplate and params, not raw injected SQL string.

### API Validation Examples
Use local commands in PowerShell:

```powershell
$body = @{ username = "' OR '1'='1' --"; password = "x" } | ConvertTo-Json -Compress
Invoke-RestMethod -Uri "http://localhost:3000/login" -Method Post -ContentType "application/json" -Body $body
Invoke-RestMethod -Uri "http://localhost:3000/search?username=%27%20OR%20%271%27%3D%271" -Method Get
```

Expected post-fix results:
1. Login bypass attempt returns success false.
2. Search injection returns count 0.

### Acceptance Criteria
Migration is complete when:
1. Vulnerable endpoint logic no longer uses string interpolation with user input.
2. All database calls with external input use placeholders and params arrays.
3. Same payloads produce safe outcomes in both applications.

---

## Page 10 - Conclusion, Hardening Roadmap, and Final Notes

### Conclusion
This project demonstrates a complete vulnerability lifecycle:
1. A real insecure coding pattern.
2. Exploitation with reproducible payloads.
3. Observable business impact.
4. Targeted remediation with parameterized queries.
5. Verification that the fix works.

The key engineering lesson is clear: SQL Injection is primarily a software construction failure, not an unavoidable database risk. Secure query APIs make the safe path explicit and testable.

### Additional Hardening Recommendations
Beyond matching the current fixed site, production-grade systems should add:
1. Password hashing with bcrypt or Argon2 instead of plaintext storage.
2. Principle of least privilege for database users.
3. Input validation and output minimization.
4. Structured security logging and alerting.
5. Automated tests for known injection payloads.
6. Secrets management and environment-based configuration.
7. Rate limiting and account lockout controls for authentication routes.

### Suggested Future Work
1. Add unit and integration tests for /login and /search security cases.
2. Add a third version using an ORM or query builder.
3. Extend report with blind SQL Injection examples in controlled simulation.
4. Build CI checks to prevent reintroduction of unsafe query patterns.

### Final Deliverable Statement
The project now contains:
1. A vulnerable educational implementation.
2. A fixed implementation using prepared statements.
3. A one-command dual-launch script for live presentation.
4. A complete migration map explaining exactly what to change in code.

This satisfies demonstration, analysis, and remediation objectives for an intermediate-level university cybersecurity assignment.

---

## Appendix A - Secure Backend Replacement Template for the Vulnerable Site

Use this as direct replacement logic in [vulnerable-app/server.js](vulnerable-app/server.js) to make it behave like the fixed secure model while preserving port 3000:

```js
app.post("/login", (req, res) => {
  const username = req.body.username || "";
  const password = req.body.password || "";

  const query = "SELECT id, username, email, role FROM users WHERE username = ? AND password = ?";
  const params = [username, password];

  console.log("[FIXED LOGIN QUERY]", query, params);

  db.all(query, params, (err, rows) => {
    if (err) {
      return res
        .status(500)
        .json({ success: false, message: "Database error", queryTemplate: query, params, error: err.message });
    }

    if (rows.length > 0) {
      return res.json({ success: true, message: "Login successful", queryTemplate: query, params, user: rows[0] });
    }

    return res.json({ success: false, message: "Invalid credentials", queryTemplate: query, params });
  });
});

app.get("/search", (req, res) => {
  const username = req.query.username || "";

  const query = "SELECT id, username, password, email, ssn, role FROM users WHERE username = ?";
  const params = [username];

  console.log("[FIXED SEARCH QUERY]", query, params);

  db.all(query, params, (err, rows) => {
    if (err) {
      return res
        .status(500)
        .json({ success: false, message: "Database error", queryTemplate: query, params, error: err.message });
    }

    return res.json({ success: true, message: "Query executed", queryTemplate: query, params, count: rows.length, users: rows });
  });
});
```

## Appendix B - Presentation-Ready Summary Paragraph

The vulnerable site failed because it merged user input and SQL syntax into one query string. Attackers exploited that flaw using crafted input to bypass authentication and enumerate private records. The fix separated query structure from user values using parameterized statements. After remediation, identical payloads were treated as literal strings and no longer changed SQL behavior. This confirms that secure query APIs are an effective and necessary baseline defense against SQL Injection.
