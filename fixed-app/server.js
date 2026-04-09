const express = require("express");
const fs = require("fs");
const path = require("path");
const sqlite3 = require("sqlite3").verbose();

const app = express();
const PORT = 3001;
const DB_PATH = path.join(__dirname, "fixed.db");
const SQL_PATH = path.join(__dirname, "..", "data.sql");

const db = new sqlite3.Database(DB_PATH);

app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(express.static(path.join(__dirname, "public")));

function seedDatabase() {
  const sqlSeed = fs.readFileSync(SQL_PATH, "utf8");
  db.exec(sqlSeed, (err) => {
    if (err) {
      console.error("[FIXED] Failed to load data.sql:", err.message);
      return;
    }
    console.log("[FIXED] Database seeded from data.sql");
  });
}

seedDatabase();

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

app.get("/health", (_req, res) => {
  res.json({ status: "ok", app: "fixed", port: PORT });
});

app.listen(PORT, () => {
  console.log(`Fixed demo app running at http://localhost:${PORT}`);
});
