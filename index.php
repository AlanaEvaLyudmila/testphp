<?php

require_once "functions.php";

$name = "";
$age = "";
$language ="";



if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = $_POST["name"] ?? "";
    $age = $_POST["age"] ?? "";
    $language = $_POST["language"] ?? "";

    saveUsers($name,$age,$language);
    $name = "";
    $age = "";
    $language ="";

}

$users = GetUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Приветствие</h1>
    <form method="POST">
        <input type="text" name="name" placeholder="Введите имя">
        <input type="text" name="age" placeholder="Введите возраст">

        <select name="language">
            <option value="">Любимый язык</option>
            <option value="C#">C#</option>
            <option value="PHP">PHP</option>
            <option value="Python">Python</option>
        </select>
        <button type="submit">Отправить</button>

    </form>

    <h2>Сохраненные анкеты</h2>
    <?php foreach ($users as $user): ?>
        <div>
            <p>Имя: <?php echo $user["name"];?></p>
            <p>Возраст: <?php echo $user["age"];?></p>
            <p>Любимый язык: <?php echo $user["language"];?></p>
            <a href="profile.php?id=<?php echo $user["id"]?>"> Подробнее </a>
            <a href="edit.php?id=<?php echo $user["id"]?>"> Редактировать</a>
            <a href="delete.php?id=<?php echo $user["id"]?>"> Удалить</a>
        </div>
    <?php endforeach; ?>
</body>
</html>