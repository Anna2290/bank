<?php
require 'db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: index.php");
        exit;
    } else {
        $error = "<div class='alert alert-error auto-hide'>Неверный email или пароль.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход | Колледж-Банк</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 50px;">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0;">Вход</h2>
                <button class="theme-toggle" onclick="toggleTheme()" id="theme-btn" title="Сменить тему" style="margin: 0;">🌙</button>
            </div>
            
            <div id="notification-area">
                <?= $error ?>
            </div>
            
            <form method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Пароль" required>
                <button type="submit" class="mt-20">Войти</button>
            </form>
            
            <p class="text-center mt-20" style="opacity: 0.7;">
                Нет аккаунта? <a href="register.php" style="color: inherit; font-weight: bold;">Зарегистрироваться</a>
            </p>
        </div>
    </div>

    <script>
        // --- Логика темы ---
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

        // --- Автоскрытие уведомлений ---
        document.addEventListener("DOMContentLoaded", function() {
            const alerts = document.querySelectorAll('.auto-hide');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>