<?php
require_once "functions.php";

$id = $_GET["id"] ?? "";

if($id!==""){
    deleteUser($id);
}
header("Location:index.php");
exit;
?>