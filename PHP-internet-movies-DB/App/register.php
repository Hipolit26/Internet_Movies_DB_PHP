<?php require "../functions/user.php" ?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Inscription</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body.page-register {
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
      padding: 40px 20px;
    }

    .register-box {
      width: 100%;
      max-width: 420px;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    }

    .register-box h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #222;
    }

    .register-box form {
      display: flex;
      flex-direction: column;
    }

    .register-box input {
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }

    .register-box input:focus {
      outline: none;
      border-color: #007bff;
    }

    .register-box button {
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #007bff;
      color: white;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
    }

    .register-box button:hover {
      background: #0056b3;
    }

    .errors {
      color: red;
      border: 1px solid red;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 8px;
      background: #ffeaea;
    }

    .errors ul {
      padding-left: 20px;
    }
    .btn-login {
      display: flex;
      justify-content: center;
      padding-top: 2em;
    }
  </style>
</head>

<body class="page-register">
  <?php include "../Includes/header.php"; ?>

  <main>
    <div class="register-box">
      <h2>Inscription</h2>
      <?php if (!empty($erreurs)): ?>
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 10px;">
          <ul>
            <?php foreach ($erreurs as $erreur): ?>
              <li><?= htmlspecialchars($erreur) ?></li> <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="POST">
        <input type="text" name="name" placeholder="Nom" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>"><br>
        <input type="email" name="email" placeholder="Email"
          value="<?= isset($email) ? htmlspecialchars($email) : '' ?>"><br>
        <input type="password" name="password" placeholder="Mot de passe"><br>
        <input type="password" name="confirm_password" placeholder="Confirmer"><br>
        <button type="submit">S'inscrire</button>
        <a href="login.php" class="btn-login">Se connecter</a>
      </form>

  </main>
  <?php include "../Includes/footer.php"; ?>
</body>

</html>