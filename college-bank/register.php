<?php
require 'db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = "<div class='alert alert-error auto-hide'>Заполните все поля!</div>";
    } elseif (strlen($password) < 6) {
        $error = "<div class='alert alert-error auto-hide'>Пароль должен быть не менее 6 символов.</div>";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "<div class='alert alert-error auto-hide'>Этот Email уже занят.</div>";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $hash])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $name;
                header("Location: index.php");
                exit;
            } else {
                $error = "<div class='alert alert-error auto-hide'>Ошибка регистрации.</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация | Колледж-Банк</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 50px;">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0;">Регистрация</h2>
                <button class="theme-toggle" onclick="toggleTheme()" id="theme-btn" title="Сменить тему" style="margin: 0;">🌙</button>
            </div>
            
            <div id="notification-area">
                <?= $error ?>
            </div>
            
            <form method="POST">
                <input type="text" name="name" placeholder="ФИО" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Пароль (мин. 6 симв.)" required>
                <button type="submit" class="mt-20">Создать аккаунт</button>
            </form>
            
            <p class="text-center mt-20" style="opacity: 0.7;">
                Уже есть аккаунт? <a href="login.php" style="color: inherit; font-weight: bold;">Войти</a>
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