<?php
    session_start();
    require_once('./includes/db.php');
    if(!isset($_SESSION['user_email'])){
        header(header:"location: index.php");
    }
    $email = $_SESSION[user];
    $checkEmail = "SELECT * FROM users WHERE email = :email";
    $result = $connection->prepare($checkEmail);
    $result->execute([':email' => $email]);
    $user = $result->fetch(PDO::FETCH_ASSOC);
?>
