# SQL Injection University Demo

This project contains two local web apps for a classroom demonstration:

- `vulnerable-app` (port `3000`): intentionally vulnerable to SQL injection.
- `fixed-app` (port `3001`): protected with parameterized queries.

Both apps load the same seed database from `data.sql`.

Use only in an authorized local lab environment.

## 1) Install

If dependencies are not installed yet:

```bash
npm install
```

## 2) Run Both Apps With One Command (Recommended For Live Demo)

```bash
npm run start:both
```

Open both pages:

- `http://localhost:3000` (vulnerable)
- `http://localhost:3001` (fixed)

## 3) Run The Vulnerable App

```bash
npm run start:vulnerable
```

Open: `http://localhost:3000`

### Vulnerable test cases

1. Normal login:
- username: `admin`
- password: `password123`

2. SQLi login bypass:
- username: `' OR '1'='1' --`
- password: `anything`

Expected login result: unauthorized success with multiple returned rows (stolen data from `data.sql`).

3. SQLi data theft in search:
- search value: `' OR '1'='1`

Expected result: returns all user records (including password and SSN fields in demo data).

## 4) Run The Fixed App

```bash
npm run start:fixed
```

Open: `http://localhost:3001`

### Fixed test cases (same payloads)

1. Login payload should fail:
- username: `' OR '1'='1' --`
- password: `anything`

2. Search payload should not dump all rows:
- search value: `' OR '1'='1`

Expected result: payload is treated as plain text, not SQL code.

## 5) Live Presentation Flow (5-10 minutes)

1. Show vulnerable app normal login works.
2. Enter SQLi payload in vulnerable login and show stolen rows from `data.sql`.
3. Enter SQLi payload in vulnerable search and show all records exposed.
4. Show the SQL query printed by the vulnerable app.
5. Switch to fixed app and repeat the same payloads.
6. Show fixed app blocks bypass and does not leak all records.
7. Explain root cause and fix:
- root cause: SQL built with string concatenation.
- fix: prepared statements / parameterized queries.

## 6) Shared Data File

The root `data.sql` file contains all demo records used by both applications.

- `vulnerable-app/server.js` reads and executes `data.sql` at startup.
- `fixed-app/server.js` reads and executes `data.sql` at startup.

## 7) Files You Will Explain In Slides

- `data.sql`
- `vulnerable-app/server.js`
- `fixed-app/server.js`
- `vulnerable-app/public/index.html`
- `fixed-app/public/index.html`

## 8) Notes

- Demo database is recreated from `data.sql` each time you start each app.
- Data is fake and for education only.

## 9) Project Structure

```text
.
|-- data.sql
|-- vulnerable-app/
|   |-- server.js
|   `-- public/index.html
|-- fixed-app/
|   |-- server.js
|   `-- public/index.html
|-- AI_PPT_GENERATOR_PROMPT.md
|-- SQL_Injection_Project_Report.md
|-- SQL_Injection_Project_Report.tex
`-- package.json
```

## 10) Command Summary

```bash
npm install
npm run start:both
```

Or run individually:

```bash
npm run start:vulnerable
npm run start:fixed
```
