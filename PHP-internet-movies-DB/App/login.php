<?php
session_start();
include "../config/database.php";


if (isset($_SESSION["user_id"])) {
  header("Location: index.php");
  exit();
}


$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = $_POST["email"] ?? "";
  $password = $_POST["password"] ?? "";

  if (!empty($email) && !empty($password)) {
    $sql = "SELECT * FROM users WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      "email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
      if (password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_email"] = $user["email"];
        header("Location: index.php");
        exit();
      } else {
        $message = "Mot de passe incorrect";
      }
    } else {
      $message = "Email introuvable";
    }
  } else {
    $message = "Veuillez remplir tous les champs";
  }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion</title>

  <style>
    {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body.page-login {
      font-family: Arial, sans-serif;
      background: #1c1c1c;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px;
    }

    .login-box {
      width: 100%;
      max-width: 400px;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #222;
    }

    .login-box form {
      display: flex;
      flex-direction: column;
    }

    .login-box label {
      margin-bottom: 6px;
      font-weight: bold;
      color: #333;
    }

    .login-box input {
      padding: 12px;
      margin-bottom: 18px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }

    .login-box input:focus {
      outline: none;
      border-color: #007bff;
    }

    .login-box button {
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #007bff;
      color: white;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-box button:hover {
      background: #0056b3;
    }

    .message {
      margin-top: 15px;
      text-align: center;
      color: red;
      font-size: 14px;
    }

    #img {
      height: 22vh;
      max-height: 100px;
      width: auto;
      display: block;
    }

    .btn-register {
      display: flex;
      justify-content: center;
      padding-top: 2em;
    }
  </style>
</head>
<header>
  <img src="../image_html/logo.png" alt="logo du site" id="img">
  <?php include "../Includes/header.php"; ?>
</header>

<body class="page-login">

  <main>
    <div class="login-box">
      <h2>Connexion</h2>

      <form method="POST">
        <label for="email">Email :</label>
        <input type="email" name="email" id="email" placeholder="Entrez votre email">

        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" placeholder="Entrez votre mot de passe">

        <button type="submit">Se connecter</button>
        <a href="register.php" class="btn-register">S'inscrire</a>
      </form>

      <div class="message">
        <?php echo $message; ?>
      </div>
    </div>
  </main>
  <?php include "../Includes/footer.php"; ?>
</body>

</html>