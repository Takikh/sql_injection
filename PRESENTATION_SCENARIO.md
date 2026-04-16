# Practical Presentation Scenario

This file is your live script for class demo.

## 1) Start

1. Open terminal 1:

```bash
cd /home/mobilis/Bureau/sql_injection
php -S localhost:3000 -t vulnerable-app/public
```

2. Open terminal 2:

```bash
cd /home/mobilis/Bureau/sql_injection
php -S localhost:3001 -t fixed-app/public
```

3. Open browser tabs:

- http://localhost:3000
- http://localhost:3001

## 2) Demo Script

1. Show normal login on vulnerable app (`admin` / `password123`).
2. Show normal login on fixed app (same credentials).
3. Go back to vulnerable app and run login SQLi:
- username: `' OR '1'='1' --`
- password: `anything`
4. Explain that login bypassed and multiple rows leaked.
5. On vulnerable app search, use:
- `' OR '1'='1`
6. Explain that all rows are dumped.
7. Go to fixed app and repeat the exact same payloads.
8. Show attacks fail because prepared statements keep input as data.

## 3) What To Say (Short)

- Vulnerable app builds SQL by concatenating user input.
- Fixed app uses placeholders and bind values.
- Same payload works on vulnerable, fails on fixed.
- Root cause is unsafe query building.

## 4) Vulnerable -> Fixed Checklist

1. Replace raw SQL concatenation with placeholders.
2. Use `$db->prepare(...)`.
3. Use `$stmt->bindValue(...)` for every input.
4. Use `$stmt->execute()`.
5. Keep response behavior same for fair comparison.

## 5) End

1. Summarize: never trust user input in SQL strings.
2. Recommend prepared statements for all DB queries.
3. Stop both servers with `Ctrl + C` in each terminal.
