<?php
require 'db.php';
requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = trim($_POST['category'] ?? 'general');
    $type = trim($_POST['type'] ?? 'news');

    if ($title === '' || $description === '') {
        $error = "<div class='alert alert-error auto-hide'>Заполните заголовок и описание!</div>";
    } elseif (strlen($title) > 255) {
        $error = "<div class='alert alert-error auto-hide'>Заголовок слишком длинный (макс. 255).</div>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO publications (user_id, title, description, content, category, type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $description, $content, $category, $type]);
        header("Location: publications.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая публикация | Колледж-Банк</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <header>
            <h2>✍️ Новая публикация</h2>
            <div style="display: flex; align-items: center;">
                <a href="publications.php">К каталогу</a>
                <button class="theme-toggle" onclick="toggleTheme()" id="theme-btn" title="Сменить тему">🌙</button>
            </div>
        </header>

        <div id="notification-area"><?= $error ?></div>

        <div class="card">
            <form method="POST">
                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Заголовок:</label>
                <input type="text" name="title" required value="<?= htmlspecialchars($_POST['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Описание (description):</label>
                <input type="text" name="description" required value="<?= htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Текст (content):</label>
                <textarea name="content" rows="4" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box; font-family:inherit; font-size:1rem;"><?= htmlspecialchars($_POST['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Категория:</label>
                <select name="category" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px; background:#fff;">
                    <option value="general">Общее</option>
                    <option value="credit">Кредиты</option>
                    <option value="deposit">Вклады</option>
                    <option value="news">Новости</option>
                </select>

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Тип:</label>
                <select name="type" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px; background:#fff;">
                    <option value="news">Новость</option>
                    <option value="offer">Предложение</option>
                    <option value="question">Вопрос</option>
                </select>

                <button type="submit" class="mt-20">Опубликовать</button>
            </form>
        </div>
    </div>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-theme');
            document.getElementById('theme-btn').innerText = '☀️';
        }
        function toggleTheme() {
            document.body.classList.toggle('dark-theme');
            if (document.body.classList.contains('dark-theme')) {
                localStorage.setItem('theme', 'dark');
                document.getElementById('theme-btn').innerText = '☀️';
            } else {
                localStorage.setItem('theme', 'light');
                document.getElementById('theme-btn').innerText = '🌙';
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.auto-hide').forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    setTimeout(function() { alert.remove(); }, 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>