<?php
require 'db.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); die('Неверный ID'); }

$stmt = $pdo->prepare("
    SELECT p.*, u.name AS author_name
    FROM publications p
    JOIN users u ON u.id = p.user_id
    WHERE p.id = ?
");
$stmt->execute([$id]);
$pub = $stmt->fetch();

if (!$pub) { http_response_code(404); die('Публикация не найдена'); }

$isAuthor = ($pub['user_id'] == $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pub['title'], ENT_QUOTES, 'UTF-8') ?> | Колледж-Банк</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>📄 Публикация</h2>
            <div style="display: flex; align-items: center;">
                <a href="publications.php">К каталогу</a>
                <a href="logout.php">Выйти</a>
                <button class="theme-toggle" onclick="toggleTheme()" id="theme-btn">🌙</button>
            </div>
        </header>

        <div class="card">
            <h2 style="margin-bottom: 10px;"><?= htmlspecialchars($pub['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            
            <p style="opacity: 0.8; font-style: italic;">
                <?= htmlspecialchars($pub['description'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p style="opacity: 0.6; font-size: 0.85rem;">
                Автор: <?= htmlspecialchars($pub['author_name'], ENT_QUOTES, 'UTF-8') ?>
                | Категория: <?= htmlspecialchars($pub['category'], ENT_QUOTES, 'UTF-8') ?>
                | Тип: <?= htmlspecialchars($pub['type'], ENT_QUOTES, 'UTF-8') ?>
                | <?= htmlspecialchars($pub['created_at'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            
            <p style="margin-top: 20px;">
                <?= nl2br(htmlspecialchars($pub['content'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
            </p>

            <?php if ($isAuthor): ?>
                <div class="mt-20" style="display: flex; gap: 10px;">
                    <a href="edit_publication.php?id=<?= (int)$pub['id'] ?>" style="text-decoration:none; flex:1;">
                        <button type="button">Редактировать</button>
                    </a>
                    <a href="delete_publication.php?id=<?= (int)$pub['id'] ?>" 
                       onclick="return confirm('Вы уверены, что хотите удалить публикацию?');"
                       style="text-decoration:none; flex:1;">
                        <button type="button" class="danger">Удалить</button>
                    </a>
                </div>
            <?php endif; ?>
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
    </script>
</body>
</html>