<?php

require_once "functions.php";
$users = GetUsers();

$id = $_GET["id"] ?? "";

$selectedUser = null;

foreach($users as $user){
    if($user["id"]==$id){
        $selectedUser = $user;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль пользователя</title>
</head>
<body>
    <?php if ($selectedUser===null): ?>
        <p>Анкета не найдена</p>
    <?php else: ?>
         <div>
            <p>Имя: <?php echo $selectedUser["name"];?></p>
            <p>Возраст: <?php echo $selectedUser["age"];?></p>
            <p>Любимый язык: <?php echo $selectedUser["language"];?></p>
            
        </div>
    <?php endif; ?>
    <a href="index.php"> Назад </a>
</body>
</html>