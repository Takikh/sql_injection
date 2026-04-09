# AI PPT Generator Prompt (Detailed)

Use the following prompt exactly in your AI presentation generator.

---

## Prompt To Paste

Create a professional, modern, and visually clear presentation titled:
"SQL Injection Demonstration: Attack and Defense in a Node.js + SQLite Lab"

Audience:
- University instructor and classmates in an intermediate cyber security course.
- Audience knows basic web and database concepts but not deep secure coding internals.

Primary objective:
- Explain SQL Injection clearly.
- Show live vulnerable vs fixed behavior.
- Demonstrate exact code-level remediation.
- End with practical security lessons developers can apply.

Time target:
- 8 to 10 minutes total presentation time.
- Build slides with low text density and clear speaking flow.

Design requirements:
- Academic and clean style.
- White or light background with high contrast text.
- No distracting animations.
- Use one accent color for highlights (orange or blue).
- Use code blocks with syntax highlighting where possible.
- Include simple icons for attack, database, shield, and checklist.
- Consistent typography and spacing across all slides.

Deck structure:
- Build exactly 11 slides.
- Add speaker notes for each slide (short script cues).

Slide-by-slide requirements:

Slide 1: Title
- Title: SQL Injection Demonstration: Attack and Defense
- Subtitle: Vulnerable vs Fixed Implementation in Node.js + SQLite
- Footer: student name, course, date
- Speaker note: 15-20 second opening

Slide 2: Project Goal and Scope
- Explain this is an educational localhost demo only.
- State scope: vulnerable app, fixed app, shared data.sql seed file.
- Mention ethical use and authorization.
- Speaker note: 30 seconds

Slide 3: Lab Architecture
- Diagram flow: Browser -> Express API -> SQLite DB.
- Show two apps:
  - Vulnerable app on localhost:3000
  - Fixed app on localhost:3001
- Mention one-command launcher: npm run start:both
- Speaker note: 45 seconds

Slide 4: Shared Data Source (data.sql)
- Explain both apps load the same seed data from data.sql.
- Mention sample fields: username, password, email, ssn, role.
- Explain why same data ensures fair comparison.
- Speaker note: 40 seconds

Slide 5: Vulnerable Code Pattern
- Show the vulnerable login query snippet using string concatenation:
  SELECT ... WHERE username = '${username}' AND password = '${password}'
- Explain that untrusted input is merged into SQL syntax.
- Highlight danger zone in code visually.
- Speaker note: 60 seconds

Slide 6: Attack Demonstration (Login Theft)
- Payload: ' OR '1'='1' --
- Explain resulting query logic and comment behavior.
- Show outcome: login success without real password and multiple rows returned (stolenData).
- Include a small table screenshot mock showing leaked rows.
- Speaker note: 70 seconds

Slide 7: Attack Demonstration (Search Dump)
- Payload: ' OR '1'='1
- Show vulnerable /search returns all rows.
- Mention exposure of sensitive demo fields (password, ssn).
- Speaker note: 50 seconds

Slide 8: Impact Analysis
- Confidentiality impact: data leakage.
- Integrity risk: potential unauthorized modification.
- Availability risk: possible query abuse.
- Add one short real-world consequence example.
- Speaker note: 45 seconds

Slide 9: Fixed Code Pattern
- Show parameterized query snippet:
  SELECT ... WHERE username = ? AND password = ?
  with params array [username, password]
- Explain code/data separation.
- Speaker note: 60 seconds

Slide 10: Vulnerable vs Fixed Results Table
- Comparison table with rows:
  - Normal login
  - SQLi login payload
  - SQLi search payload
  - Data exposure
- Vulnerable: attack works.
- Fixed: attack blocked.
- Speaker note: 45 seconds

Slide 11: Conclusion and Recommendations
- Key takeaway: never build SQL with string concatenation.
- Defenses:
  - Parameterized queries
  - Least privilege DB users
  - Input validation
  - Security testing in CI
- End with Q and A.
- Speaker note: 30-40 seconds

Required code snippets to include as formatted blocks:
1) Vulnerable login query example.
2) Fixed login query example with placeholders and params.
3) Optional one-line command: npm run start:both

Required visual assets to generate in slides:
- One architecture diagram.
- One vulnerable-vs-fixed comparison table.
- One mini attack flow diagram (input -> query -> DB response).

Tone and language:
- Clear, simple English.
- Short bullet points, max 5 bullets per slide.
- Avoid long paragraphs.

Output format requirements:
- Generate editable PPT slides.
- Add speaker notes under each slide.
- Keep each slide presentation-ready with no placeholders.

Quality checklist before final output:
- Slide count is exactly 11.
- Payloads are written exactly:
  - ' OR '1'='1' --
  - ' OR '1'='1
- Ports are correct:
  - 3000 vulnerable
  - 3001 fixed
- Remediation clearly shows parameterized queries.
- Final slide includes practical secure coding actions.

---

## Optional Customization Inputs

Replace these before generating final deck:
- Student Name: [YOUR NAME]
- University: [UNIVERSITY NAME]
- Instructor: [INSTRUCTOR NAME]
- Date: [DATE]
- Course: [COURSE NAME]

---

## Fast One-Line Version (if tool needs short prompt)

Create an 11-slide, academic-style PPT for a university cybersecurity project titled "SQL Injection Demonstration: Attack and Defense" showing vulnerable Node.js + SQLite app (localhost:3000), fixed app with parameterized queries (localhost:3001), shared data.sql seeding, payload demos (' OR '1'='1' -- and ' OR '1'='1), impact analysis, side-by-side results table, code snippets, architecture diagram, and speaker notes for an 8-10 minute presentation.
