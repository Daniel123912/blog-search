<?php
require 'db.php';

$query = '';
$results = [];

if (!empty($_GET['q']) && mb_strlen($_GET['q']) >= 3) {
    $query = trim($_GET['q']);
    $stmt = $pdo->prepare("
        SELECT p.title, c.body AS comment_body
        FROM comments c
        JOIN posts p ON c.post_id = p.id
        WHERE c.body LIKE ?
    ");
    $stmt->execute(['%' . $query . '%']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Поиск по комментариям</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }
        header {
            background: linear-gradient(90deg, #4a90e2, #357ab7);
            padding: 20px;
            color: #fff;
            text-align: center;
            font-size: 1.5em;
            letter-spacing: 1px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        main {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
        }
        form {
            position: relative;
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        input[type="text"] {
            width: 800px;
            flex: 1;
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }
        input[type="text"]:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 5px rgba(74,144,226,0.5);
        }
        .suggestions {
            position: absolute;
            top: 42px;
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #ccc;
            border-top: none;
            border-radius: 0 0 8px 8px;
            max-height: 150px;
            overflow-y: auto;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            z-index: 10;
        }
        .suggestions div {
            padding: 8px 12px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .suggestions div:hover {
            background: #f0f0f0;
        }
        button {
            background: #4a90e2;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #357ab7;
        }
        .card {
            background: #fff;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            animation: fadeIn 0.3s ease-in-out;
        }
        .card h3 {
            margin: 0 0 10px;
            color: #333;
        }
        .card p {
            margin: 0;
            color: #555;
        }
        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert.error {
            background: #ffe5e5;
            color: #a94442;
            border: 1px solid #f5c6cb;
        }
        .alert.info {
            background: #e6f0ff;
            color: #004085;
            border: 1px solid #b8daff;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<header>
    Поиск записей по комментариям
</header>
<main>
    <form method="get" autocomplete="off">
        <div style="flex:1; position:relative;">
            <input type="text" id="searchInput" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Введите текст комментария...">
            <div class="suggestions" id="suggestions" style="display:none;"></div>
        </div>
        <button type="submit">Найти</button>
    </form>

    <?php if ($query && mb_strlen($query) < 3): ?>
        <div class="alert error">⚠ Введите минимум 3 символа для поиска</div>
    <?php endif; ?>

    <?php if ($results): ?>
        <?php foreach ($results as $row): ?>
            <div class="card">
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p><?= htmlspecialchars($row['comment_body']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php elseif ($query && mb_strlen($query) >= 3): ?>
        <div class="alert info">ℹ Ничего не найдено</div>
    <?php endif; ?>
</main>

<script>
document.getElementById('searchInput').addEventListener('input', function() {
    let val = this.value.trim();
    let suggestions = document.getElementById('suggestions');

    if (val.length >= 3) {
        fetch('suggestions.php?q=' + encodeURIComponent(val))
            .then(res => res.json())
            .then(data => {
                suggestions.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(item => {
                        let div = document.createElement('div');
                        div.textContent = item.body;
                        div.onclick = () => {
                            document.getElementById('searchInput').value = item.body;
                            suggestions.style.display = 'none';
                        };
                        suggestions.appendChild(div);
                    });
                    suggestions.style.display = 'block';
                } else {
                    suggestions.style.display = 'none';
                }
            });
    } else {
        suggestions.style.display = 'none';
    }
});
</script>
</body>
</html>
