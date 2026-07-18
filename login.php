<?php
    session_start();
    require_once 'includes/db.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);
        $checkEmail = "SELECT * FROM users WHERE email = :email";
        $result = $connection->prepare($checkEmail);
        $result->execute([':email' => $email]);
        $user = $result->fetch(PDO::FETCH_ASSOC);

        if($user){
            if (password_verify($password, $user['userPassword'])){
                echo 'login success';
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                header('Location: index.php');
            }else{
                echo "<script>
                    alert('wrong password');
                    window.location.href = 'login.html';
                    </script>";
            }
        }else{
            echo "<script>
                alert('User does not exist');
                window.location.href = 'register.html';
                </script>";
        };
    };
?>