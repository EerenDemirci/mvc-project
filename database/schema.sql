-- ============================================================
--  MVC Blog System — database schema and seed data
--  Import:  mysql -u root < database/schema.sql
-- ============================================================

DROP DATABASE IF EXISTS mvc_blog_system;
CREATE DATABASE mvc_blog_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mvc_blog_system;

-- ---------- Users ----------
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50) UNIQUE NOT NULL,
    email         VARCHAR(100) UNIQUE NOT NULL,
    password      VARCHAR(255) NOT NULL,
    role          ENUM('user', 'admin') DEFAULT 'user',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------- Categories ----------
CREATE TABLE categories (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    slug          VARCHAR(100) UNIQUE NOT NULL
);

-- ---------- Posts ----------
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

-- ---------- Comments ----------
CREATE TABLE comments (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    post_id       INT NOT NULL,
    user_id       INT NOT NULL,
    content       TEXT NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ============================================================
--  Seed data
--  Default passwords:  admin -> admin123   |   john -> user123
-- ============================================================

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@blog.test', '$2y$12$SRcf7gMvJtnLywqo5yNJV.LjjMqDO3XTxM2gYAae3nDJSVSzW5Mde', 'admin'),
('john',  'john@blog.test',  '$2y$12$0CKJxOvAX8K5.0N7hLTnMOe6YoJ0FzXf0GK7D7g9UEbpsFRy3WWVm', 'user');

INSERT INTO categories (name, slug) VALUES
('Technology', 'technology'),
('Travel',     'travel'),
('Food',       'food'),
('Lifestyle',  'lifestyle');

-- Published posts (13 -> demonstrates pagination at 10/page) + 2 drafts.
INSERT INTO posts (title, slug, content, excerpt, category_id, user_id, status) VALUES
('Getting Started with PHP MVC', 'getting-started-with-php-mvc',
 'The Model-View-Controller pattern separates your application into three layers. Models talk to the database, Views render HTML, and Controllers tie everything together. In this post we build a small router and a front controller from scratch using nothing but pure PHP.',
 'A gentle introduction to building an MVC application in pure PHP.', 1, 1, 'published'),

('Why Prepared Statements Matter', 'why-prepared-statements-matter',
 'SQL injection remains one of the most common web vulnerabilities. Prepared statements separate SQL code from data, so user input can never change the meaning of a query. Always bind your parameters and never concatenate user input into SQL.',
 'Prepared statements are your first line of defence against SQL injection.', 1, 1, 'published'),

('Understanding the Bootstrap Grid', 'understanding-the-bootstrap-grid',
 'Bootstrap 5 ships with a powerful 12-column responsive grid. Rows wrap columns, and breakpoints let you change the layout per screen size. Combine cards, the navbar, and utility classes to create a clean, responsive interface fast.',
 'Master the responsive 12-column grid that powers Bootstrap layouts.', 1, 1, 'published'),

('A Weekend in Krakow', 'a-weekend-in-krakow',
 'Krakow blends medieval history with a vibrant modern cafe culture. Start at the Main Square, wander into the Cloth Hall, and end the day with pierogi and a walk along the Vistula river. Two days is just enough to fall in love with the city.',
 'Two days exploring the squares, food, and history of Krakow.', 2, 2, 'published'),

('Packing Light for Long Trips', 'packing-light-for-long-trips',
 'The secret to packing light is choosing versatile clothing and rolling instead of folding. A single carry-on can cover a two-week trip if you plan around layers and do laundry once. Your back will thank you at every train station.',
 'Travel for weeks out of a single carry-on with these simple rules.', 2, 2, 'published'),

('The Perfect Weeknight Pasta', 'the-perfect-weeknight-pasta',
 'Good pasta needs only a handful of ingredients: salt, olive oil, garlic, and time. Reserve a cup of starchy pasta water and emulsify it with the sauce off the heat. The result is a silky, restaurant-quality plate in under twenty minutes.',
 'A fast, foolproof pasta you can cook on any busy weeknight.', 3, 2, 'published'),

('Baking Sourdough at Home', 'baking-sourdough-at-home',
 'Sourdough is a patient craft. Feed your starter until it doubles, mix a high-hydration dough, and let time develop the flavour. The crackle of a fresh crust coming out of the oven is one of cooking''s great rewards.',
 'Everything a beginner needs to bake their first sourdough loaf.', 3, 1, 'published'),

('Morning Routines That Actually Stick', 'morning-routines-that-actually-stick',
 'Most morning routines fail because they are too ambitious. Start with one small habit, attach it to something you already do, and grow from there. Consistency beats intensity every single time.',
 'Build a morning routine you will keep, one tiny habit at a time.', 4, 2, 'published'),

('Decluttering Your Digital Life', 'decluttering-your-digital-life',
 'A cluttered desktop is a cluttered mind. Archive old files, unsubscribe ruthlessly, and turn off notifications you never read. A clean digital space makes focused work feel effortless.',
 'Practical steps to tidy up your files, inbox, and notifications.', 4, 1, 'published'),

('Composer and Autoloading Explained', 'composer-and-autoloading-explained',
 'Composer manages PHP dependencies and generates a PSR-4 autoloader so you never write require statements by hand. Even without third-party packages, Composer is worth it for autoloading and running tools like PHPUnit.',
 'How Composer autoloading frees you from manual require statements.', 1, 1, 'published'),

('Sessions, Cookies, and Security', 'sessions-cookies-and-security',
 'Sessions keep users logged in across requests. Regenerate the session id on login to prevent fixation, set cookies as HttpOnly, and never store passwords in the session. Small habits add up to a secure application.',
 'Keep user sessions safe with a few essential hardening habits.', 1, 1, 'published'),

('Street Food Around the World', 'street-food-around-the-world',
 'From Bangkok pad thai to Mexican tacos al pastor, street food tells the story of a place. Follow the locals, look for busy stalls, and never be afraid to point at what smells best.',
 'A tour of unforgettable street food and how to find the best stalls.', 3, 2, 'published'),

('Staying Productive While Remote', 'staying-productive-while-remote',
 'Remote work blurs the line between home and office. Set firm start and stop times, build a dedicated workspace, and take real breaks away from the screen. Boundaries are what make remote work sustainable.',
 'Boundaries and rituals that keep remote work from taking over.', 4, 2, 'published'),

-- Drafts (not shown publicly)
('My Unfinished Thoughts on AI', 'my-unfinished-thoughts-on-ai',
 'This is a draft post that is still being written. It should not appear in the public list until it is published by its author.',
 'A work in progress about artificial intelligence.', 1, 1, 'draft'),

('Notes for an Upcoming Trip', 'notes-for-an-upcoming-trip',
 'Just some private notes and an outline for a travel post I plan to publish later. Draft only.',
 'Private planning notes, not yet published.', 2, 2, 'draft');

-- A few comments on the first post.
INSERT INTO comments (post_id, user_id, content) VALUES
(1, 2, 'Great introduction! The router section really made it click for me.'),
(1, 1, 'Thanks John, glad it helped. More on middleware coming soon.'),
(2, 2, 'I always forget to bind parameters. Good reminder.');

-- Set the sample content dates.
UPDATE users    SET created_at = '2026-06-06 09:00:00';
UPDATE posts    SET created_at = '2026-06-06 12:00:00', updated_at = '2026-06-06 12:00:00';
UPDATE comments SET created_at = '2026-06-06 13:00:00';
