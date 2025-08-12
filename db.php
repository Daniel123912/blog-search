<?php
$pdo = new PDO("mysql:host=localhost;dbname=demotest;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// Проверка наличия данных
$postCount = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$commentCount = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();

if ($postCount == 0 || $commentCount == 0) {
    // Получаем данные с API
    $posts = json_decode(file_get_contents("https://jsonplaceholder.typicode.com/posts"), true);
    $comments = json_decode(file_get_contents("https://jsonplaceholder.typicode.com/comments"), true);

    $pdo->beginTransaction();

    // Загружаем посты
    $stmtPost = $pdo->prepare("INSERT IGNORE INTO posts (id, user_id, title, body) VALUES (?, ?, ?, ?)");
    foreach ($posts as $post) {
        $stmtPost->execute([$post['id'], $post['userId'], $post['title'], $post['body']]);
    }

    // Загружаем комментарии
    $stmtComment = $pdo->prepare("INSERT IGNORE INTO comments (id, post_id, name, email, body) VALUES (?, ?, ?, ?, ?)");
    foreach ($comments as $comment) {
        $stmtComment->execute([$comment['id'], $comment['postId'], $comment['name'], $comment['email'], $comment['body']]);
    }

    $pdo->commit();

    echo "<div style='background:#eaf7ea;padding:10px;border:1px solid #b5e0b5;border-radius:5px;margin-bottom:10px;'>
    Данные загружены автоматически: " . count($posts) . " записей и " . count($comments) . " комментариев.
    </div>";
}
