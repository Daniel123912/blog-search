<?php
require 'db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (mb_strlen($q) >= 3) {
    $stmt = $pdo->prepare("SELECT body FROM comments WHERE body LIKE ? LIMIT 5");
    $stmt->execute(['%' . $q . '%']);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([]);
}
