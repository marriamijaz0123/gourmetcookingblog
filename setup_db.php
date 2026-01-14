<?php

require_once __DIR__ . '/app/Config/Database.php';

use App\Config\Database;

$db = (new Database())->connect();

$queries = [
    "CREATE TABLE IF NOT EXISTS categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT UNIQUE NOT NULL,
        slug TEXT UNIQUE NOT NULL
    )",
    "CREATE TABLE IF NOT EXISTS posts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        category_id INTEGER,
        title TEXT NOT NULL,
        slug TEXT UNIQUE NOT NULL,
        content TEXT NOT NULL,
        image TEXT,
        status TEXT DEFAULT 'published',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (category_id) REFERENCES categories(id)
    )",
    "CREATE TABLE IF NOT EXISTS post_images (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        post_id INTEGER NOT NULL,
        image_path TEXT NOT NULL,
        display_order INTEGER DEFAULT 0,
        FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
    )",
    "CREATE TABLE IF NOT EXISTS comments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        post_id INTEGER NOT NULL,
        user_id INTEGER NOT NULL,
        content TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )",
    // Insert default admin user (password: admin123)
    "INSERT OR IGNORE INTO users (username, email, password, role) VALUES (
        'admin', 
        'admin@example.com', 
        '" . password_hash('admin123', PASSWORD_BCRYPT) . "', 
        'admin'
    )"
];

// Migrations for existing tables
try {
    $db->exec("ALTER TABLE posts ADD COLUMN category_id INTEGER REFERENCES categories(id)");
    echo "Added category_id to posts table.\n";
} catch (PDOException $e) {
    // Column already exists or other error
}

foreach ($queries as $query) {
    try {
        $db->exec($query);
        echo "Executed: " . substr($query, 0, 50) . "...\n";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}


// Seed Categories
$categories = [
    ['Breakfast', 'breakfast'],
    ['Lunch', 'lunch'],
    ['Dinner', 'dinner'],
    ['Dessert', 'dessert'],
    ['Healthy', 'healthy']
];

$catStmt = $db->prepare("INSERT OR IGNORE INTO categories (name, slug) VALUES (?, ?)");
foreach ($categories as $cat) {
    $catStmt->execute($cat);
}

// Update existing posts to have a default category if they don't have one
$db->exec("UPDATE posts SET category_id = (SELECT id FROM categories WHERE slug = 'breakfast' LIMIT 1) WHERE category_id IS NULL");


echo "Database setup complete.\n";
