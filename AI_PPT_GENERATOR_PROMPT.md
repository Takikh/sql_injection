# AI PPT Generator Prompt (Detailed)

Use this prompt in your presentation generator.

---

## Prompt To Paste

Create a professional and clear presentation titled:
"SQL Injection Demonstration: Attack and Defense in a PHP + SQLite Lab"

Context:
- This is for a university cybersecurity class presentation.
- Audience understands basic web and database concepts.
- Keep explanations simple and practical (not too theoretical).

Main goal:
- Explain SQL injection in plain language.
- Show vulnerable behavior vs fixed behavior.
- Show the exact code-level fix.
- End with practical secure coding takeaways.

Timing:
- Target 8 to 10 minutes total.
- Keep slides low-text and easy to present.

Visual style:
- Academic, clean, and modern.
- Light background with strong contrast.
- Minimal animations.
- One accent color only (blue or orange).
- Use code blocks with syntax highlighting.
- Add simple icons for attack, database, shield, and checklist.

Deck requirements:
- Exactly 11 slides.
- Add short speaker notes to each slide.

Real screenshot requirement (important):
- Use my real screenshots
- Do not replace with stock or AI-generated fake screenshots.
- Keep the original file names exactly as they are.

Available screenshot files:
- how sql injection works.png
- the credintials to test.png
- login in vulnerable with ok .png
- login with wrong .png
- login injection vunerable.png
- login injection fixed.png
- normal search.png
- injected search vulnerable.png
- injected search fixed.png

Slide-by-slide plan:

Slide 1: Title
- Title: SQL Injection Demonstration: Attack and Defense
- Subtitle: Vulnerable vs Fixed Implementation in PHP + SQLite
- Footer: student name, course, date
- Speaker note: short 15-20 second opening

Slide 2: Project Goal and Scope
- Mention this is an educational localhost demo only.
- Scope: vulnerable app, fixed app, shared data.sql seed file.
- Include ethics note (authorized testing only).
- Add screenshot: the credintials to test.png
- Speaker note: around 30 seconds

Slide 3: Lab Architecture
- Diagram flow: Browser -> PHP App -> SQLite DB.
- Show two apps:
  - Vulnerable app on localhost:3000
  - Fixed app on localhost:3001
- Mention one-command launcher: php -S localhost:3000 -t vulnerable-app/public
  (and equivalent command for fixed app on 3001)
- Add screenshot: how sql injection works.png (small visual support next to architecture diagram)
- Speaker note: around 45 seconds

Slide 4: Shared Data Source (data.sql)
- Explain both apps use the same seed data from data.sql.
- Mention fields: username, password, email, ssn, role.
- Explain this keeps the comparison fair.
- Speaker note: around 40 seconds

Slide 5: Vulnerable Code Pattern
- Show vulnerable PHP login query built with string concatenation:
  SELECT ... WHERE username = '$username' AND password = '$password'
- Explain user input is directly mixed into SQL.
- Visually highlight the risky part.
- Speaker note: around 60 seconds

Slide 6: Attack Demo (Login Bypass)
- Payload: ' OR '1'='1' --
- Explain how it changes query logic and comments out the rest.
- Show outcome: login succeeds without a valid password and extra rows can appear.
- Add a small mock table of leaked rows.
- Add screenshot: login injection vunerable.png
- Speaker note: around 70 seconds

Slide 7: Attack Demo (Search Dump)
- Payload: ' OR '1'='1
- Show vulnerable search endpoint returns all rows.
- Mention exposure of sensitive demo fields (password, ssn).
- Add screenshot: injected search vulnerable.png
- Speaker note: around 50 seconds

Slide 8: Impact Analysis
- Confidentiality: data leakage.
- Integrity: unauthorized changes are possible.
- Availability: abuse can affect performance or service.
- Add one short real-world consequence.
- Speaker note: around 45 seconds

Slide 9: Fixed Code Pattern
- Show parameterized PHP query (prepared statement):
  SELECT ... WHERE username = ? AND password = ?
- Show parameters are bound separately.
- Explain this keeps code and data separate.
- Add screenshot: login injection fixed.png
- Speaker note: around 60 seconds

Slide 10: Vulnerable vs Fixed Results
- Add a comparison table with:
  - Normal login
  - SQLi login payload
  - SQLi search payload
  - Data exposure
- Vulnerable: attacks work.
- Fixed: attacks fail.
- Add two screenshots side by side:
  - injected search vulnerable.png
  - injected search fixed.png
- Optionally add:
  - login in vulnerable with ok .png
  - login with wrong .png
  - normal search.png
- Speaker note: around 45 seconds

Slide 11: Conclusion and Recommendations
- Key message: never build SQL queries with direct string concatenation.
- Defenses:
  - Prepared statements / parameterized queries
  - Least-privilege database access
  - Input validation
  - Security testing in CI/CD
- End with Q&A.
- Speaker note: 30-40 seconds

Required code snippets:
1) Vulnerable login query (concatenation).
2) Fixed login query (prepared statement with placeholders).
3) Optional command snippet for local launch:
   php -S localhost:3000 -t vulnerable-app/public

Required visuals:
- One architecture diagram.
- One vulnerable-vs-fixed comparison table.
- One mini attack flow diagram (input -> query -> DB response).
- Use at least 5 of the provided real screenshots from the screenshots folder.
- Prioritize screenshots that prove vulnerable vs fixed behavior.

Language and tone:
- Clear and simple English.
- Max 5 bullets per slide.
- Avoid long paragraphs.

Output requirements:
- Editable PPT.
- Speaker notes included for every slide.
- Slides fully presentation-ready (no placeholders).
- Keep image quality high and do not crop out key evidence text in screenshots.

Final checklist:
- Exactly 11 slides.
- Payloads written exactly as:
  - ' OR '1'='1' --
  - ' OR '1'='1
- Ports are correct:
  - 3000 vulnerable
  - 3001 fixed
- Remediation explicitly shows prepared statements.
- Final slide includes concrete secure coding actions.
- Screenshot filenames are kept exactly as provided.

---

## Optional Customization Inputs

Replace before final generation:
- Student Name: [YOUR NAME]
- University: [UNIVERSITY NAME]
- Instructor: [INSTRUCTOR NAME]
- Date: [DATE]
- Course: [COURSE NAME]

---

## Fast One-Line Version (if tool needs short prompt)

Create an 11-slide academic PPT for a university cybersecurity project titled "SQL Injection Demonstration: Attack and Defense" using a PHP + SQLite localhost lab with a vulnerable app (port 3000), a fixed app using prepared statements (port 3001), shared data.sql seed data, payload demos (' OR '1'='1' -- and ' OR '1'='1), impact analysis, code snippets, architecture diagram, vulnerable-vs-fixed comparison table, and speaker notes for an 8-10 minute presentation.
