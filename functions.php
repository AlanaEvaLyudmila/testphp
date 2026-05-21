<?php

function GetUsers(){
    $file = "data.json";
    if(!file_exists($file)){
        file_put_contents($file,"[]");
    }

    $json = file_get_contents($file);
    return json_decode($json,true);
}

function saveUsers(){
    $file = "data.json";
    $newJson = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($file,$newJson);
}