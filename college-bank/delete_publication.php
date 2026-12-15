<?php
require 'db.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); die('Неверный ID'); }

$stmt = $pdo->prepare("SELECT user_id FROM publications WHERE id = ?");
$stmt->execute([$id]);
$pub = $stmt->fetch();

if (!$pub || $pub['user_id'] != $_SESSION['user_id']) {
    http_response_code(403);
    die('Доступ запрещён: удалять можно только свои публикации.');
}

$del = $pdo->prepare("DELETE FROM publications WHERE id = ? AND user_id = ?");
$del->execute([$id, $_SESSION['user_id']]);

header("Location: publications.php");
exit;
?>