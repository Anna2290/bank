<?php
require 'db.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); die('Неверный ID'); }

$stmt = $pdo->prepare("SELECT * FROM publications WHERE id = ?");
$stmt->execute([$id]);
$pub = $stmt->fetch();

if (!$pub || $pub['user_id'] != $_SESSION['user_id']) {
    http_response_code(403);
    die('Доступ запрещён: редактировать можно только свои публикации.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = trim($_POST['category'] ?? 'general');
    $type = trim($_POST['type'] ?? 'news');

    if ($title === '' || $description === '') {
        $error = "<div class='alert alert-error auto-hide'>Заполните заголовок и описание!</div>";
    } else {
        $upd = $pdo->prepare("UPDATE publications SET title = ?, description = ?, content = ?, category = ?, type = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND user_id = ?");
        $upd->execute([$title, $description, $content, $category, $type, $id, $_SESSION['user_id']]);
        header("Location: publication.php?id=$id");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать | Колледж-Банк</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <header>
            <h2>✏️ Редактировать</h2>
            <div style="display: flex; align-items: center;">
                <a href="publication.php?id=<?= $id ?>">Назад</a>
                <button class="theme-toggle" onclick="toggleTheme()" id="theme-btn">🌙</button>
            </div>
        </header>

        <div id="notification-area"><?= $error ?></div>

        <div class="card">
            <form method="POST">
                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Заголовок:</label>
                <input type="text" name="title" required value="<?= htmlspecialchars($_POST['title'] ?? $pub['title'], ENT_QUOTES, 'UTF-8') ?>">

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Описание (description):</label>
                <input type="text" name="description" required value="<?= htmlspecialchars($_POST['description'] ?? $pub['description'], ENT_QUOTES, 'UTF-8') ?>">

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Текст (content):</label>
                <textarea name="content" rows="4" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box; font-family:inherit; font-size:1rem;"><?= htmlspecialchars($_POST['content'] ?? $pub['content'], ENT_QUOTES, 'UTF-8') ?></textarea>

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Категория:</label>
                <select name="category" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px; background:#fff;">
                    <?php foreach (['general' => 'Общее', 'credit' => 'Кредиты', 'deposit' => 'Вклады', 'news' => 'Новости'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= ($pub['category'] ?? 'general') === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Тип:</label>
                <select name="type" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px; background:#fff;">
                    <?php foreach (['news' => 'Новость', 'offer' => 'Предложение', 'question' => 'Вопрос'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= ($pub['type'] ?? 'news') === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="mt-20">Сохранить изменения</button>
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