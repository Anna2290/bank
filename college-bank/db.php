<?php
// db.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/college_bank.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Таблица пользователей
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL,
        bio TEXT DEFAULT '',
        skills TEXT DEFAULT '',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    try { $pdo->exec("ALTER TABLE users ADD COLUMN bio TEXT DEFAULT ''"); } catch (Exception $e) {}
    try { $pdo->exec("ALTER TABLE users ADD COLUMN skills TEXT DEFAULT ''"); } catch (Exception $e) {}

    // Таблица публикаций (расширенная)
    $pdo->exec("CREATE TABLE IF NOT EXISTS publications (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        description TEXT DEFAULT '',
        content TEXT DEFAULT '',
        category TEXT DEFAULT 'general',
        type TEXT DEFAULT 'news',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Добавляем новые колонки, если таблица была создана старой версией
    try { $pdo->exec("ALTER TABLE publications ADD COLUMN description TEXT DEFAULT ''"); } catch (Exception $e) {}
    try { $pdo->exec("ALTER TABLE publications ADD COLUMN category TEXT DEFAULT 'general'"); } catch (Exception $e) {}
    try { $pdo->exec("ALTER TABLE publications ADD COLUMN type TEXT DEFAULT 'news'"); } catch (Exception $e) {}
    try { $pdo->exec("ALTER TABLE publications ADD COLUMN content TEXT DEFAULT ''"); } catch (Exception $e) {}

} catch (PDOException $e) {
    die("Ошибка БД: " . $e->getMessage());
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
?>