<?php
require_once "functions.php";

$id = $_GET["id"] ?? "";
$user = getUsersId($id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль пользователя</title>
</head>
<body>
    <?php if ($user === false): ?>
        <p>Анкета не найдена</p>
    <?php else: ?>
         <div>
            <p>Имя: <?php echo $user["name"];?></p>
            <p>Возраст: <?php echo $user["age"];?></p>
            <p>Любимый язык: <?php echo $user["language"];?></p>
            
        </div>
    <?php endif; ?>
    <a href="index.php"> Назад </a>
</body>
</html>