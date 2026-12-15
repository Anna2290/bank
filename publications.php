<?php
require 'db.php';
requireLogin();

// --- Поиск (title и description) ---
$search = trim($_GET['search'] ?? '');

// --- Фильтры (type и category) ---
$type = trim($_GET['type'] ?? '');
$category = trim($_GET['category'] ?? '');

// --- Сортировка (белый список) ---
$sort = $_GET['sort'] ?? 'created_at';
$order = strtoupper($_GET['order'] ?? 'DESC');

$allowedSort = ['created_at', 'title'];
$allowedOrder = ['ASC', 'DESC'];

if (!in_array($sort, $allowedSort, true)) $sort = 'created_at';
if (!in_array($order, $allowedOrder, true)) $order = 'DESC';

// --- WHERE с AND ---
$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(p.title LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($type !== '') {
    $where[] = "p.type = ?";
    $params[] = $type;
}
if ($category !== '') {
    $where[] = "p.category = ?";
    $params[] = $category;
}

$sql = "SELECT p.*, u.name AS author_name
        FROM publications p
        JOIN users u ON u.id = p.user_id";

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY p.$sort $order";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$publications = $stmt->fetchAll();

// --- Списки для select ---
$categories = $pdo->query("SELECT DISTINCT category FROM publications WHERE category != ''")->fetchAll(PDO::FETCH_COLUMN);
$types = $pdo->query("SELECT DISTINCT type FROM publications WHERE type != ''")->fetchAll(PDO::FETCH_COLUMN);

// --- Хелпер сортировки ---
function sortLink($column, $label) {
    $currentSort = $_GET['sort'] ?? 'created_at';
    $currentOrder = strtoupper($_GET['order'] ?? 'DESC');
    $newOrder = ($currentSort === $column && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
    $params = $_GET;
    $params['sort'] = $column;
    $params['order'] = $newOrder;
    $arrow = ($currentSort === $column) ? ($currentOrder === 'ASC' ? ' ▲' : ' ▼') : '';
    return '<a href="?' . http_build_query($params) . '" style="color:inherit;text-decoration:none;">' . htmlspecialchars($label) . $arrow . '</a>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Публикации | Колледж-Банк</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>📰 Публикации</h2>
            <div style="display: flex; align-items: center;">
                <a href="create_publication.php">+ Создать</a>
                <a href="index.php">На главную</a>
                <a href="profile.php">Личный кабинет</a>
                <a href="logout.php">Выйти</a>
                <button class="theme-toggle" onclick="toggleTheme()" id="theme-btn">🌙</button>
            </div>
        </header>

        <div class="card">
            <form method="GET" style="display:flex; flex-wrap:wrap; gap:10px; align-items:end;">
                <div style="flex:1; min-width:150px;">
                    <label style="font-size:0.8rem; opacity:0.7;">Поиск (title/description):</label>
                    <input type="text" name="search" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Введите слово...">
                </div>
                <div style="min-width:120px;">
                    <label style="font-size:0.8rem; opacity:0.7;">Категория:</label>
                    <select name="category" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
                        <option value="">Все</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $cat === $category ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="min-width:120px;">
                    <label style="font-size:0.8rem; opacity:0.7;">Тип:</label>
                    <select name="type" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
                        <option value="">Все</option>
                        <?php foreach ($types as $t): ?>
                            <option value="<?= htmlspecialchars($t) ?>" <?= $t === $type ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="min-width:140px;">
                    <label style="font-size:0.8rem; opacity:0.7;">Сортировка:</label>
                    <select name="sort" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
                        <option value="created_at" <?= $sort === 'created_at' ? 'selected' : '' ?>>По дате</option>
                        <option value="title" <?= $sort === 'title' ? 'selected' : '' ?>>По заголовку</option>
                    </select>
                    <select name="order" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; margin-top:5px;">
                        <option value="DESC" <?= $order === 'DESC' ? 'selected' : '' ?>>Убыв.</option>
                        <option value="ASC" <?= $order === 'ASC' ? 'selected' : '' ?>>Возр.</option>
                    </select>
                </div>
                <div style="display:flex; gap:5px; width:100%;">
                    <button type="submit" style="flex:1;">Найти</button>
                    <a href="publications.php" style="text-decoration:none; flex:1;">
                        <button type="button" style="width:100%; background:#888;">Сброс</button>
                    </a>
                </div>
            </form>
        </div>

        <p style="font-size:0.85rem; opacity:0.7;">
            Сортировать: <?= sortLink('created_at', 'по дате') ?> | <?= sortLink('title', 'по заголовку') ?>
        </p>

        <?php if (empty($publications)): ?>
            <div class="card text-center">
                <p style="opacity: 0.7;">Публикаций не найдено.</p>
            </div>
        <?php else: ?>
            <?php foreach ($publications as $pub): ?>
                <div class="card">
                    <h3 style="margin-bottom: 8px;">
                        <a href="publication.php?id=<?= (int)$pub['id'] ?>" style="color: inherit; text-decoration: none;">
                            <?= htmlspecialchars($pub['title'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </h3>
                    <p style="opacity: 0.8; font-size: 0.9rem; margin: 5px 0;">
                        <?= htmlspecialchars($pub['description'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                    <p style="opacity: 0.6; font-size: 0.85rem; margin: 0;">
                        Автор: <?= htmlspecialchars($pub['author_name'], ENT_QUOTES, 'UTF-8') ?>
                        | Категория: <?= htmlspecialchars($pub['category'], ENT_QUOTES, 'UTF-8') ?>
                        | Тип: <?= htmlspecialchars($pub['type'], ENT_QUOTES, 'UTF-8') ?>
                        | <?= htmlspecialchars($pub['created_at'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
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