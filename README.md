# Personal Blog System (PHP MVC)

A personal blog system written in pure PHP using the MVC pattern (no framework).
The frontend uses Bootstrap 5. Users can register, log in, write posts, comment,
and there is an admin panel for managing posts, categories and users.

## Features

- MVC structure (Models, Controllers, Views with a layout system)
- User registration and login (passwords are hashed)
- User roles: normal user and admin
- Create, read, update and delete posts
- Posts can be a draft or published
- Categories (admin can add, edit, delete)
- Comments on posts (only logged-in users)
- Search posts by title, content or author
- Pagination on the post list (10 posts per page)
- User profile page (own posts + change password)
- Admin panel (dashboard, posts, categories, users)
- Only the author or an admin can edit/delete a post
- Flash messages and form validation
- Security: prepared statements (SQL injection), output escaping (XSS), CSRF tokens
- A few PHPUnit tests for the models

## Requirements

- PHP 8.0 or newer (with the pdo_mysql extension)
- MySQL
- Composer (only needed to run the tests)

## Installation

1. Create the database and load the sample data:

   ```
   mysql -u root -p < database/schema.sql
   ```

2. Open `config/config.php` and set your database user/password if needed.
   By default it uses host 127.0.0.1, user `root`, empty password, port 3306,
   and database `mvc_blog_system`.

3. (Optional, for the tests) install dependencies:

   ```
   composer install
   ```

4. Start the app with the built-in PHP server:

   ```
   php -S localhost:8000 -t public public/router.php
   ```

5. Open http://localhost:8000 in your browser.

## Default login

- Admin: username `admin`, password `admin123`
- User: username `john`, password `user123`

(The database script `database/schema.sql` contains the full table creation
script and the sample data.)

## Running the tests

```
composer install
vendor/bin/phpunit
```

The tests use an in-memory SQLite database, so MySQL is not required to run them.

## Project structure

```
app/
  Controllers/   request handling
  Core/          router, base model, base controller, helpers, etc.
  Models/        User, Post, Category, Comment
  Views/         layouts, partials and pages
config/          configuration
database/        schema.sql (database + sample data)
public/          index.php (entry point) and assets
routes/          routes.php
tests/           PHPUnit tests
```

## Screenshots

Home page:

![Home](docs/screenshots/home.png)

Post detail with comments:

![Post detail](docs/screenshots/post-detail.png)

Admin dashboard:

![Admin](docs/screenshots/admin-dashboard.png)

Write a new post:

![Create post](docs/screenshots/create-post.png)

Login page:

![Login](docs/screenshots/login.png)
