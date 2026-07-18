<?php
    session_start();
    require_once'includes/db.php';
    $user = null;
    if(isset($_SESSION['user_email'])){
        $email = $_SESSION['user_email'];
        $checkEmail = "SELECT * FROM users WHERE email = :email";
        $result = $connection->prepare($checkEmail);
        $result->execute([':email' => $email]);
        $user = $result->fetch(PDO::FETCH_ASSOC);
    };
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        background-color: #e5dacfb3;
      }
      div {
        text-align: center;
      }
      a {
        padding: 10px;
        margin: 10px;
        border: 1px solid black;
        text-decoration: none;
      }
      main {
        text-align: center;
        padding-top: 10%;
      }
    </style>
  </head>
  <body>
    <header>
      <div>
        <h2><?php echo isset($user) ? 'Welcome ' . htmlspecialchars($user['email']) : 'Hello'; ?></h2>
      </div>
      <div>
            <?php if(isset($user)): ?>
                <a href="logout.php">Log out</a>
            <?php else: ?>
                <a href="login.html">Login</a>
                <a href="register.html">Register</a>
            <?php endif; ?>
        </div>
    </header>
    <main>
      <img src="./img/welcome.png" alt="welcome" />
      <h2>WELCOME TO MY WEBSITE!</h2>
    </main>
  </body>
</html>

