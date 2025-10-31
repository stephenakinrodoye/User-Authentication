Simple Registration & Login System (PHP + MySQL)

This package contains:

✅ A minimal registration + login flow using PHP 8+ and MySQL (PDO + prepared statements, password hashing)

✅ Step‑by‑step SDLC documentation of how the solution was developed

✅ Full source code for db.sql, config.php, register.php, login.php, welcome.php, and logout.php

✅ Setup & testing instructions

1) SDLC Documentation (What we did & why)
1.1 Planning

Goal: Build a simple, secure registration & login module for a web app.

Scope:

Users can register with a unique username and password.

Users can log in with those credentials.

On success, show a welcome page; provide logout.

Keep it simple, but secure by default (hashing + prepared statements).

Assumptions/Constraints:

PHP 8+ available; MySQL 5.7+/MariaDB.

No external frameworks; plain PHP + PDO.

Minimal UI; focus on correctness & clarity.

1.2 Requirements Analysis

Functional Requirements

A user can create an account with a unique username and password.

Passwords are securely hashed using password_hash().

A user can log in using username + password. On success, a session is created.

A logged‑in user sees a welcome message and can log out.

Non‑Functional Requirements

Security: No plaintext passwords; use prepared statements to prevent SQL injection.

Usability: Clear error messages, simple forms.

Maintainability: Clean file separation (config.php, pages for register/login/etc.).

1.3 System Design

Architecture: Classic server‑rendered PHP pages backed by MySQL.

Data Model (ERD):

users(id PK, username UNIQUE, password_hash, created_at)

Security Design:

Hash passwords with password_hash(PASSWORD_DEFAULT).

Verify with password_verify().

Use PDO prepared statements for all DB I/O.

Use PHP sessions for auth state; protect the welcome page.

1.4 Implementation Strategy

Create database + users table via db.sql.

Implement config.php for PDO connection (UTF‑8, exceptions).

Build register.php (GET: form, POST: validate + insert user).

Build login.php (GET: form, POST: verify + start session, redirect).

Build welcome.php (guarded by session; shows username + logout link).

Build logout.php (destroy session; redirect to login).

1.5 Testing

Unit-ish/manual: Try registering a new user; re‑register same username (should fail); login with wrong pw (fail) & correct pw (success); logout and ensure session is cleared; direct access to welcome.php without login should redirect to login.php.

Edge Cases: Empty fields, short usernames, long usernames, special characters.

1.6 Deployment

Import db.sql to MySQL.

Configure DB credentials in config.php.

Serve via Apache/Nginx or PHP built‑in server: php -S localhost:8000.

1.7 Maintenance

Add CSRF tokens, email verification, password reset, account lockout after N failures, HTTPS enforcement when moving beyond “simple”.

2) Setup Instructions

Create DB & Table

In phpMyAdmin or MySQL CLI, run the SQL in db.sql (below).

Configure DB Credentials

Edit config.php and set DB_HOST, DB_NAME, DB_USER, DB_PASS.

Run Locally

php -S localhost:8000

Then open http://localhost:8000/register.php or http://localhost:8000/login.php.