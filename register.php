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
            echo "<script>
                alert('User already exists');
                window.location.href = 'login.html';
                </script>";
            exit(); 
        }else{
            $hashed_pass = password_hash($password , PASSWORD_BCRYPT);
            $sql = "INSERT INTO users (email, userPassword) VALUES (:email, :userPassword)";
            $statement = $connection->prepare($sql);

            if($statement->execute([
                ':email' => $email,
                ':userPassword' => $hashed_pass
            ])){
                echo "<script>
                    alert('Account created successfully! Please login.');
                    window.location.href = 'login.html';
                    </script>";
                exit();
            }else{
                echo "<script>
                    alert('Error creating account. Please try again.');
                    window.location.href = 'register.html';
                    </script>";
                exit();
            }
        };
    }else{
        header("Location: register.html");
        exit();
    };
?>