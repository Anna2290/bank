<?php
require 'db.php';
requireLogin();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная | Колледж-Банк</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>💰 Колледж-Банк</h2>
            <div style="display: flex; align-items: center;">
                <a href="publications.php">Публикации</a>
                <a href="profile.php">Личный кабинет</a>
                <a href="logout.php">Выйти</a>
                <button class="theme-toggle" onclick="toggleTheme()" id="theme-btn" title="Сменить тему">🌙</button>
            </div>
        </header>

        <div class="card text-center">
            <h2>Добро пожаловать, <?= htmlspecialchars($user['name'] ?? 'Гость') ?>!</h2>
            <p class="mt-20" style="opacity: 0.7;">Вы успешно авторизованы в системе.</p>
            
            <div class="mt-20">
                <a href="profile.php" style="text-decoration: none;">
                    <button type="button">Перейти в личный кабинет</button>
                </a>
            </div>

            <div class="mt-20">
                <a href="publications.php" style="text-decoration: none;">
                    <button type="button">Открыть публикации</button>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Логика темы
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