<?php

session_start();

$pdo = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("CREATE TABLE IF NOT EXISTS notes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    body TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

function generateCsrfToken() {
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    return $token;
}

function validateCsrfToken($inputToken) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $inputToken);
}

function csrfField() {
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}

$editNote = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM notes WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $editNote = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Ошибка CSRF: недействительный токен. Запрос отклонён.');
    }
    $stmt = $pdo->prepare('UPDATE notes SET title = ?, body = ? WHERE id = ?');
    $stmt->execute([$_POST['title'], $_POST['body'], $_POST['update_id']]);
    header('Location: zametki.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title']) && !isset($_POST['update_id'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Ошибка CSRF: недействительный токен. Запрос отклонён.');
    }
    $stmt = $pdo->prepare('INSERT INTO notes (title, body) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['body'] ?? '']);
    header('Location: zametki.php');
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM notes WHERE id = ?');
    $stmt->execute([$_GET['delete']]);
    header('Location: zametki.php');
    exit;
}

$notes = $pdo->query('SELECT * FROM notes ORDER BY created_at DESC')->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Заметки</title>
    <style>
        body { 
            font-family: monospace; 
            max-width: 700px; 
            margin: 30px auto; 
            padding: 0 20px; 
        }
        h1, h2, h3, p {
            text-align: left;
        }
        input, textarea { 
            width: 100%; 
            margin: 5px 0 15px; 
            padding: 5px; 
            box-sizing: border-box; 
            font-family: monospace;
        }
        button, .cancel, .edit, .delete { 
            font-family: monospace; 
            font-size: 14px; 
        }
        .note { 
            border: 1px solid #ccc; 
            padding: 10px; 
            margin: 15px 0; 
            text-align: left;
        }
        .note small { 
            color: #666; 
        }
        pre { 
            background: #f9f9f9; 
            padding: 10px; 
            overflow-x: auto; 
            font-size: 12px;
            border: 1px solid #eee;
            text-align: left;
        }
        hr { margin: 20px 0; }
        label {
            font-weight: bold;
        }
        .count {
            font-size: 14px;
            color: #666;
        }
        .csrf-info {
            font-weight: bold;
            margin: 20px 0;
            padding: 5px 0;
            text-align: left;
        }
    </style>
</head>
<body>

<h1>Заметки</h1>

<div class="csrf-info">
    CSRF-защита активна (токен в каждой форме)
</div>

<form method="POST">
    <?= csrfField() ?>
    
    <?php if ($editNote): ?>
        <input type="hidden" name="update_id" value="<?= $editNote['id'] ?>">
        <h3>Редактирование</h3>
        <label>Заголовок:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($editNote['title']) ?>" required>
        <label>Текст:</label>
        <textarea name="body" rows="4"><?= htmlspecialchars($editNote['body']) ?></textarea>
        <button type="submit">Сохранить</button>
        <a href="zametki.php" class="cancel">Отмена</a>
    <?php else: ?>
        <h3>Новая заметка</h3>
        <label>Заголовок:</label>
        <input type="text" name="title" placeholder="Заголовок" required>
        <label>Текст:</label>
        <textarea name="body" rows="4" placeholder="Текст заметки"></textarea>
        <button type="submit">Создать</button>
    <?php endif; ?>
</form>

<hr>

<h2>Список заметок <span class="count">(всего: <?= count($notes) ?>)</span></h2>

<?php if (empty($notes)): ?>
    <p>Нет заметок. Создайте первую.</p>
<?php else: ?>
    <?php foreach ($notes as $note): ?>
        <div class="note">
            <div style="float: right">
                <a href="zametki.php?edit=<?= $note['id'] ?>">[ред]</a>
                <a href="zametki.php?delete=<?= $note['id'] ?>" onclick="return confirm('Удалить заметку?')">[уд]</a>
            </div>
            <h3><?= htmlspecialchars($note['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($note['body'])) ?></p>
            <small>Создано: <?= $note['created_at'] ?></small>
            <div style="clear: both"></div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<hr>

<h2>Примеры PDO запросов</h2>
<pre>
// Получить все заметки
$all = $pdo->query('SELECT * FROM notes')->fetchAll();

// Получить последние 5 заметок
$last5 = $pdo->query('SELECT * FROM notes ORDER BY id DESC LIMIT 5')->fetchAll();

// Получить заметку по ID
$stmt = $pdo->prepare('SELECT * FROM notes WHERE id = ?');
$stmt->execute([$id]);
$one = $stmt->fetch();

// Поиск по заголовку
$stmt = $pdo->prepare('SELECT * FROM notes WHERE title LIKE ?');
$stmt->execute(['%' . $search . '%']);
$results = $stmt->fetchAll();

// Количество заметок
$count = $pdo->query('SELECT COUNT(*) FROM notes')->fetchColumn();

// Добавить заметку
$stmt = $pdo->prepare('INSERT INTO notes (title, body) VALUES (?, ?)');
$stmt->execute([$title, $body]);

// Обновить заметку
$stmt = $pdo->prepare('UPDATE notes SET title = ?, body = ? WHERE id = ?');
$stmt->execute([$title, $body, $id]);

// Удалить заметку
$stmt = $pdo->prepare('DELETE FROM notes WHERE id = ?');
$stmt->execute([$id]);
</pre>

</body>
</html>