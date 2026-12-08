# 📚 ExaRead — Digital Academic Library

A PHP + MySQL web app where students can browse a book catalog, request books,
share study notes (with peer voting) and download previous-year exam papers.
Administrators manage everything from a separate admin panel.

> TYBCA Group Project #308 — college project.

## ✨ Features

**Students**
- Register / log in (passwords hashed with bcrypt)
- Browse books with search + category filter, send borrow requests
- Dashboard with request status and reputation points
- Upload study notes (reviewed by admin), download approved notes, upvote / downvote
- Exam Corner: previous-year papers, notes and model answers

**Admin panel** (`/admin_panel`)
- Dashboard statistics
- Add / edit / delete books (cover image + PDF)
- Manage categories, borrow requests, student documents, exam materials and users

## 🏗️ Tech Stack

PHP 8 (mysqli + PDO) · MySQL / MariaDB · Bootstrap 5 · Font Awesome · Apache (XAMPP / WAMP)

## 🚀 Setup

1. **Copy** this folder to your web root (e.g. `C:\xampp\htdocs\ExaRead`).
2. **Create the database:** open phpMyAdmin → *Import* → choose `database/elibrary_db.sql`.
3. **Configure:** copy `includes/config.sample.php` to `includes/config.php`
   and set your DB user/password and the admin passwords.
4. **Create the admin accounts:** open `http://localhost/ExaRead/seed_admins.php` once,
   then **delete `seed_admins.php`**.
5. Open `http://localhost/ExaRead/`.

Admin usernames are fixed to `pratik`, `tirth` and `vivak`; their passwords are whatever you
set in `ADMIN_SEED_PASSWORDS`. Normal registration always creates a *student* account and
cannot use the reserved admin usernames.

> The repo does not include any books, papers or uploaded files. Add your own
> through the admin panel; they are stored in `uploads/` (ignored by Git).

## 🗄️ Database (8 tables)

`users`, `books`, `borrowed_books`, `categories`, `documents`, `download_logs`,
`peer_reviews`, `exam_materials` — related with foreign keys (`ON DELETE CASCADE`).

## 📁 Structure

```
ExaRead/
├── index.php, books.php, dashboard.php, my_books.php, documents.php,
│   upload_document.php, exam_corner.php, about.php, login.php, register.php, logout.php
├── includes/            # db.php (connection + helpers), header.php, footer.php, config.sample.php
├── admin_panel/         # admin pages + includes/ (admin header/footer)
├── uploads/             # user uploads (git-ignored)
├── database/            # elibrary_db.sql
└── docs/screenshots/
```

## 🔒 Security notes

- Prepared statements for all user input, `htmlspecialchars` on output
- Role is decided server-side; only 3 reserved usernames can be admin
- Uploads are renamed and limited by extension; PHP execution is blocked in `uploads/`
- Not production-hardened: no CSRF tokens yet, upload MIME check is extension-based

## 📸 Screenshots

| Home | Login | Register |
|---|---|---|
| ![Home](docs/screenshots/index.png) | ![Login](docs/screenshots/login.png) | ![Register](docs/screenshots/registration.png) |

## 📄 License

Educational project. Add a LICENSE file of your choice before publishing.
