const express = require("express");
const fs = require("fs");
const path = require("path");
const sqlite3 = require("sqlite3").verbose();

const app = express();
const PORT = 3000;
const DB_PATH = path.join(__dirname, "vulnerable.db");
const SQL_PATH = path.join(__dirname, "..", "data.sql");

const db = new sqlite3.Database(DB_PATH);

app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(express.static(path.join(__dirname, "public")));

function seedDatabase() {
  const sqlSeed = fs.readFileSync(SQL_PATH, "utf8");
  db.exec(sqlSeed, (err) => {
    if (err) {
      console.error("[VULNERABLE] Failed to load data.sql:", err.message);
      return;
    }
    console.log("[VULNERABLE] Database seeded from data.sql");
  });
}

seedDatabase();

app.post("/login", (req, res) => {
  const username = req.body.username || "";
  const password = req.body.password || "";

  // Intentionally vulnerable query for educational demonstration only.
  const query = `SELECT id, username, password, email, ssn, role FROM users WHERE username = '${username}' AND password = '${password}'`;

  console.log("[VULNERABLE LOGIN QUERY]", query);

  db.all(query, (err, rows) => {
    if (err) {
      return res.status(500).json({ success: false, message: "Database error", query, error: err.message });
    }

    if (rows.length > 0) {
      return res.json({
        success: true,
        message: rows.length > 1 ? "Login bypassed and data stolen from data.sql" : "Login successful",
        query,
        count: rows.length,
        user: rows[0],
        stolenData: rows
      });
    }

    return res.json({ success: false, message: "Invalid credentials", query, count: 0, stolenData: [] });
  });
});

app.get("/search", (req, res) => {
  const username = req.query.username || "";

  // Intentionally vulnerable query for educational demonstration only.
  const query = `SELECT id, username, password, email, ssn, role FROM users WHERE username = '${username}'`;

  console.log("[VULNERABLE SEARCH QUERY]", query);

  db.all(query, (err, rows) => {
    if (err) {
      return res.status(500).json({ success: false, message: "Database error", query, error: err.message });
    }

    return res.json({ success: true, message: "Query executed", query, count: rows.length, users: rows });
  });
});

app.get("/health", (_req, res) => {
  res.json({ status: "ok", app: "vulnerable", port: PORT });
});

app.listen(PORT, () => {
  console.log(`Vulnerable demo app running at http://localhost:${PORT}`);
});
