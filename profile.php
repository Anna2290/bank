<?php
require 'db.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$message = '';

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $skills = trim($_POST['skills'] ?? '');

    if (empty($name)) {
        $message = "<div class='alert alert-error auto-hide'>Имя не может быть пустым!</div>";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, bio = ?, skills = ? WHERE id = ?");
        if ($stmt->execute([$name, $bio, $skills, $user_id])) {
            $_SESSION['user_name'] = $name;
            $message = "<div class='alert alert-success auto-hide'>Профиль успешно обновлен!</div>";
        } else {
            $message = "<div class='alert alert-error auto-hide'>Ошибка при обновлении.</div>";
        }
    }
}

// Получаем СВЕЖИЕ данные из БД (после сохранения или при загрузке)
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль | Колледж-Банк</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>👤 Личный кабинет</h2>
            <div style="display: flex; align-items: center;">
                <a href="index.php">На главную</a>
                <a href="logout.php">Выйти</a>
                <button class="theme-toggle" onclick="toggleTheme()" id="theme-btn" title="Сменить тему">🌙</button>
            </div>
        </header>

        <div id="notification-area">
            <?= $message ?>
        </div>

        <div class="card">
            <h3>Ваш профиль</h3>
            <p class="mt-20"><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? '') ?></p>
            <p><strong>Имя:</strong> <?= htmlspecialchars($user['name'] ?? '') ?></p>
            <p><strong>О себе:</strong> <?= htmlspecialchars($user['bio'] ?: 'Не заполнено') ?></p>
            <p><strong>Навыки:</strong> <?= htmlspecialchars($user['skills'] ?: 'Не заполнено') ?></p>
        </div>

        <div class="card">
            <h3>Редактировать профиль</h3>
            <form method="POST" class="mt-20">
                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Имя:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">О себе (Bio):</label>
                <input type="text" name="bio" value="<?= htmlspecialchars($user['bio'] ?? '') ?>" placeholder="Пара слов о себе">

                <label style="display: block; margin-bottom: 5px; opacity: 0.7;">Навыки (Skills):</label>
                <input type="text" name="skills" value="<?= htmlspecialchars($user['skills'] ?? '') ?>" placeholder="Например: PHP, SQL, HTML">

                <button type="submit">Сохранить изменения</button>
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
            const alerts = document.querySelectorAll('.auto-hide');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    setTimeout(function() { alert.remove(); }, 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>