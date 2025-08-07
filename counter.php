<?php
session_start(); // Новая сессия

// Инициализируем счётчик
if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count'] = 0;
}

// Добавляем к счётчику текущее посещение страницы
$_SESSION['visit_count']++;

// Проверяем деление на 3
if ($_SESSION['visit_count'] % 3 === 0) {
    header('Location: result.php'); // при соблюдении условия - перенаправление
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Счётчик</title>
</head>
<body>
    <h1>Счётчик</h1>
    <p>Здравствуйте! Вы открыли эту страницу <?php echo $_SESSION['visit_count']; ?> раз(а).</p>
    <p>При третьем открытии страницы мы перенаправим вас на страницу с результатами.</p>
</body>
</html>