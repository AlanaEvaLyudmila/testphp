<?php
$dbFile = "database.db";

function getDB(){
    global $dbFile;
    
    $db = new PDO("sqlite:" . $dbFile);

    $db ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db -> exec("
        CREATE TABLE IF NOT EXISTS users(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        age INTEGER NOT NULL,
        language TEXT NOT NULL
    )
    ");
    return $db;
}

function getUsers(){
    $db = getDB();
    
    $result = $db->query("SELECT * FROM users ORDER BY id DESC");
    
    return $result->fetchAll(PDO::FETCH_ASSOC);
}

function getUsersId($id){
    $db = getDB();
    $stmt = $db-> prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute(
        ["id" => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function saveUsers($name, $age, $language){
    $db = getDB();
    $stmt = $db->prepare("
    INSERT INTO users(name, age,language)
    VALUES(:name, :age, :language)
    ");
    $stmt->execute([
        "name"=>$name,
        "age"=>$age,
        "language"=>$language
    ]);
}

function updateUser($id, $name, $age, $language){
    $db = getDB();
    $stmt = $db->prepare("
    UPDATE users
    SET name = :name,
        age = :age,
        language = :language
    WHERE id = :id
    ");
    $stmt->execute([
        "id"=>$id,
        "name"=>$name,
        "age"=>$age,
        "language"=>$language
    ]);
}

function deleteUser($id){
    $db = getDb();
    $stmt = $db->prepare("DELETE FROM users WHERE id =:id");
    $stmt->execute([
        "id"=>$id
    ]);
}