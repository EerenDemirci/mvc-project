# Personal Blog System — Pure PHP MVC

A complete, professional **Personal Blog System** built with **pure PHP** (no frameworks) following the **Model–View–Controller (MVC)** architectural pattern, with a responsive **Bootstrap 5** frontend.

This project targets the full **5.0** requirement set: it includes everything from the 3.0 and 4.0 tiers plus search, pagination, user profiles, CSRF protection, and PHPUnit unit tests.

---

## Table of Contents

- [Features](#features)
- [Screenshots](#screenshots)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Requirements](#requirements)
- [Installation](#installation)
- [Database Creation Script](#database-creation-script)
- [Default Login Credentials](#default-login-credentials)
- [Running the Application](#running-the-application)
- [Running the Tests](#running-the-tests)
- [Security](#security)
- [Configuration](#configuration)

---

## Features

### Core (3.0)
- ✅ Full **MVC** structure — Models, Controllers, Views with a layout system
- ✅ **User registration & login** with `password_hash()` / `password_verify()`
- ✅ **CRUD for Posts** (create, read, update, delete)
- ✅ **CRUD for Categories**
- ✅ Public list of **published posts** + single **post detail** page
- ✅ **Comments** system (logged-in users can comment)
- ✅ **Bootstrap 5** responsive design
- ✅ Clean **routing** (`routes/routes.php`)
- ✅ Protection against **SQL Injection** (PDO prepared statements) and **XSS** (output escaping)
- ✅ Clean code organization + this README

### Advanced (4.0)
- ✅ **User roles**: `user` and `admin`
- ✅ **Admin panel** (dashboard, posts, categories, users) — admin only
- ✅ Post **status**: `draft` / `published` (drafts are private; authors can preview)
- ✅ **Authorization** — only the author or an admin can edit/delete a post
- ✅ **Flash messages** (success / error)
- ✅ **Middleware** protection — `requireLogin()` and `requireAdmin()`
- ✅ **Validation** on every form
- ✅ Consistent UI with Bootstrap components (navbar, cards, dropdowns, tables, alerts)

### Excellent (5.0)
- ✅ **Search** by title, content, or author
- ✅ **Pagination** on the main post list (10 posts per page)
- ✅ **User profile** page (view own posts, change password)
- ✅ **CSRF protection** on all state-changing forms
- ✅ Responsive design with good UX
- ✅ **PHPUnit** unit tests for model methods (8 tests, 28 assertions)
- ✅ Detailed README with screenshots and installation steps

---

## Screenshots

| Home (posts, search, categories) | Post detail + comments |
| --- | --- |
| ![Home](docs/screenshots/home.png) | ![Post detail](docs/screenshots/post-detail.png) |

| Admin dashboard | Manage posts (admin) |
| --- | --- |
| ![Admin dashboard](docs/screenshots/admin-dashboard.png) | ![Admin posts](docs/screenshots/admin-posts.png) |

| Create / edit post | User profile |
| --- | --- |
| ![Create post](docs/screenshots/create-post.png) | ![Profile](docs/screenshots/profile.png) |

| Login | Register |
| --- | --- |
| ![Login](docs/screenshots/login.png) | ![Register](docs/screenshots/register.png) |

---

## Tech Stack

- **PHP 8.0+** (pure, no framework) — built and tested on PHP 8.5
- **MySQL** with **PDO** (prepared statements)
- **Bootstrap 5.3** + Bootstrap Icons (via CDN)
- **PHPUnit 10** for unit testing
- **Composer** for autoloading (PSR-4) and dev tooling

---

## Project Structure

```
.
├── app/
│   ├── Controllers/        # Request handling & logic
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── PostController.php
│   │   ├── CommentController.php
│   │   ├── CategoryController.php
│   │   ├── ProfileController.php
│   │   └── AdminController.php
│   ├── Core/               # The mini-framework
│   │   ├── Router.php      # URL routing
│   │   ├── Controller.php  # Base controller + view rendering
│   │   ├── Model.php       # Base model (PDO)
│   │   ├── Database.php    # PDO connection
│   │   ├── Auth.php        # Session auth state
│   │   ├── Middleware.php  # requireLogin() / requireAdmin()
│   │   ├── Session.php     # Sessions, flash messages, old input
│   │   ├── Csrf.php        # CSRF token generation/verification
│   │   ├── Validator.php   # Form validation
│   │   └── helpers.php     # Global helpers (url, e, csrf_field, ...)
│   ├── Models/             # User, Post, Category, Comment
│   └── Views/              # Layouts, partials, and page templates
│       ├── layouts/        # main, auth, admin
│       ├── partials/       # navbar, flash, pagination
│       ├── posts/  auth/  profile/  admin/  errors/
├── config/
│   └── config.php          # Database & app configuration
├── database/
│   └── schema.sql          # DB creation script + seed data
├── public/                 # Web root (document root)
│   ├── index.php           # Front controller (single entry point)
│   ├── router.php          # Dev-server router
│   └── assets/css/style.css
├── routes/
│   └── routes.php          # All route definitions
├── tests/                  # PHPUnit tests
│   ├── bootstrap.php
│   ├── DatabaseTestCase.php
│   ├── UserModelTest.php
│   └── PostModelTest.php
├── composer.json
├── phpunit.xml
└── README.md
```

---

## Requirements

- PHP **8.0** or newer with the `pdo_mysql` extension
- **MySQL** 5.7+ / 8+ (or compatible, e.g. MariaDB)
- **Composer** (for autoloading and running the tests)

---

## Installation

```bash
# 1. Clone / copy the project, then move into it
cd mvc-blog-system

# 2. Install dependencies (Composer autoloader + PHPUnit)
composer install

# 3. Create the database and load the seed data
mysql -u root -p < database/schema.sql

# 4. Configure the database connection (see config/config.php)
#    Defaults: host 127.0.0.1, user 'root', empty password, db 'mvc_blog_system'.
#    Adjust DB_USER / DB_PASS / DB_PORT to match your MySQL setup,
#    or override them with environment variables (DB_USER, DB_PASS, ...).

# 5. Start the application (PHP built-in server)
php -S localhost:8000 -t public public/router.php

# 6. Open http://localhost:8000 in your browser
```

> **Tip:** `composer serve` is a shortcut for step 5, and `composer test` runs the unit tests.

### Using XAMPP / MAMP / Apache instead

Point your virtual host's document root at the `public/` directory. The
front controller (`public/index.php`) handles every request. Make sure
`mod_rewrite` is enabled if you are not using the PHP built-in server, or
keep clean URLs by routing all requests to `index.php`.

---

## Database Creation Script

The full script lives in [`database/schema.sql`](database/schema.sql) and is
reproduced here. It creates the database, all four tables, and seed data.

```sql
CREATE DATABASE mvc_blog_system;
USE mvc_blog_system;

-- Users
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50) UNIQUE NOT NULL,
    email         VARCHAR(100) UNIQUE NOT NULL,
    password      VARCHAR(255) NOT NULL,
    role          ENUM('user', 'admin') DEFAULT 'user',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories
CREATE TABLE categories (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    slug          VARCHAR(100) UNIQUE NOT NULL
);

-- Posts
CREATE TABLE posts (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    title         VARCHAR(255) NOT NULL,
    slug          VARCHAR(255) UNIQUE NOT NULL,
    content       TEXT NOT NULL,
    excerpt       TEXT,
    category_id   INT,
    user_id       INT NOT NULL,
    status        ENUM('draft', 'published') DEFAULT 'draft',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Comments
CREATE TABLE comments (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    post_id       INT NOT NULL,
    user_id       INT NOT NULL,
    content       TEXT NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

The seed data adds two users, four categories, 13 published posts (enough to
demonstrate pagination), two drafts, and a few comments.

---

## Default Login Credentials

| Role  | Username | Password   |
| ----- | -------- | ---------- |
| Admin | `admin`  | `admin123` |
| User  | `john`   | `user123`  |

> Passwords are stored only as bcrypt hashes; the plaintext values above are
> just the seeded defaults for testing.

---

## Running the Application

```bash
php -S localhost:8000 -t public public/router.php
```

Then visit:

- `http://localhost:8000/` — public blog (posts, search, categories, pagination)
- `http://localhost:8000/login` — log in
- `http://localhost:8000/register` — create an account
- `http://localhost:8000/admin` — admin panel (admin login required)

---

## Running the Tests

```bash
composer test
# or
./vendor/bin/phpunit --testdox
```

The suite runs against an **in-memory SQLite** database, so it needs **no
MySQL server**. It covers the core model query logic:

```
User Model
 ✔ Create hashes password and persists user
 ✔ Verify password accepts correct and rejects wrong
 ✔ Find by login matches username or email
 ✔ Username and email existence checks

Post Model
 ✔ Published paginated returns only published posts
 ✔ Pagination limits results per page
 ✔ Search filters by title content or author
 ✔ Find by slug respects published only flag

OK (8 tests, 28 assertions)
```

---

## Security

- **SQL Injection** — every query uses **PDO prepared statements** with bound
  parameters; no user input is ever concatenated into SQL.
- **XSS** — all dynamic output is escaped with `htmlspecialchars()` via the
  `e()` helper.
- **CSRF** — every state-changing form includes a per-session token
  (`csrf_field()`), verified on the server before the action runs.
- **Password hashing** — `password_hash()` (bcrypt) on registration,
  `password_verify()` on login. The hash is never stored in the session.
- **Authorization** — `requireLogin()` and `requireAdmin()` middleware guard
  protected routes; posts/comments can only be modified by their owner or an admin.

---

## Configuration

All settings live in [`config/config.php`](config/config.php) and can be
overridden with environment variables:

| Constant         | Env var      | Default            |
| ---------------- | ------------ | ------------------ |
| `DB_HOST`        | `DB_HOST`    | `127.0.0.1`        |
| `DB_PORT`        | `DB_PORT`    | `3307`             |
| `DB_NAME`        | `DB_NAME`    | `mvc_blog_system`  |
| `DB_USER`        | `DB_USER`    | `root`             |
| `DB_PASS`        | `DB_PASS`    | *(empty)*          |
| `POSTS_PER_PAGE` | —            | `10`               |
| `BASE_URL`       | `BASE_URL`   | *(empty)*          |

> If your MySQL runs on the standard port, set `DB_PORT` to `3306`.

---

## License

MIT — provided for educational purposes.
