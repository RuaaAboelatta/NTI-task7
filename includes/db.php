<?php
    $host = 'localhost';
    $db_name = 'mystore';
    $username ='root';
    $password = '';
    try{
        $connection = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch(PDOException $e){
        echo'error';
    };
?>