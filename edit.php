<?php
require_once "functions.php";

$id = $_GET["id"] ?? "";
$user = getUsersId($id);

$name = $user["name"];
$age = $user["age"];
$language = $user["language"];

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST["name"] ?? "";
    $age = $_POST["age"] ?? "";
    $language = $_POST["language"] ?? "";

    updateUser($id,$name,$age,$language);
    header("Location: profile.php?id=". $id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование</title>
</head>
<body>
    <h1>Редактировать анкету</h1>
    <form method="POST">
        <input type="text" name="name" placeholder="Введите имя">
        <input type="text" name="age" placeholder="Введите возраст">

        <select name="language">
            <option value="">Любимый язык</option>
            <option value="C#">C#</option>
            <option value="PHP">PHP</option>
            <option value="Python">Python</option>
        </select>
        <button type="submit"> Сохранить</button>
    </form>
    <a href="profile.php?id=<?php echo $id?>">Назад</a>
</body>
</html>