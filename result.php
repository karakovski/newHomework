<?php
session_start();

if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count'] = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Результат</title>
</head>
<body>
    <h1>Результаты счётчика</h1>
    <p>Вы открыли страницу "counter.php" <?php echo $_SESSION['visit_count']; ?> раз(а).</p>
    <p>Спасибо!</p>
</body>
</html>