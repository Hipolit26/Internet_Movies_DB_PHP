<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
include "../Includes/header.php";
include "../functions/profilaction.php";
$userid = $_SESSION["user_id"];

$username = $_SESSION['user_email'] ?? 'Utilisateur';


if (isset($_POST["logout"])) {
    logout();
}
if (isset($_POST["userstory"])) {
    $achats = userstory($pdo, $userid);
}
if (isset($_POST["reset_pwd"])) {
    resetpwd($pdo);
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body.page-profil {
            font-family: Arial, sans-serif;
            background: #111;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            max-width: 900px;
            width: 100%;
            margin: 40px auto 0 auto;
            padding: 20px;
        }

        .profil-box {
            background: #1c1c1c;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.35);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        h3 {
            text-align: center;
            margin-bottom: 30px;
        }

        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .actions form {
            margin: 0;
        }

        button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #007bff;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        .logout-btn {
            background: #dc3545;
        }

        .logout-btn:hover {
            background: #b02a37;
        }

        .achats-box {
            margin-top: 20px;
            background: #2a2a2a;
            border-radius: 10px;
            padding: 20px;
        }

        .achats-box h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .achats-box ul {
            list-style: none;
        }

        .achats-box li {
            padding: 12px 15px;
            border-bottom: 1px solid #444;
            color: #ddd;
        }

        .achats-box li:last-child {
            border-bottom: none;
        }

        .empty-message {
            text-align: center;
            margin-top: 20px;
            color: #bbb;
        }

        .reset-box {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .reset-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 100%;
            max-width: 350px;
        }

        .reset-form input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #444;
            background: #fbfafa;
            color: black;
        }
    </style>
</head>

<body class="page-profil">
    <main>
        <div class="profil-box">
            <h1>Mon profil</h1>
            <h3><?php print_r($username) ?></h3>
            <div class="actions">
                <form method="POST">
                    <button type="submit" name="logout" class="logout-btn">Déconnexion</button>
                </form>

                <form method="POST">
                    <button type="submit" name="userstory">Mes achats</button>
                </form>
            </div>
            <div class="reset-box">
                <h3>Modifier mon mot de passe</h3>
                <?php if (isset($_GET["error"]) && $_GET["error"] === "wrong_old_pwd"): ?>
                    <p style="color: #dc3545; font-size: 13px;">L'ancien mot de passe est incorect</p>
                <?php endif; ?>
                <?php if (isset($_GET["success"]) && $_GET["success"] === "pwdupdated"): ?>
                    <p style="color: #28a745; font-size: 14px; margin-bottom: 10px;">Votre mot de passe a été mis à jour
                        avec succès !</p>
                <?php endif; ?>
                <form method="POST" class="reset-form">
                    <input type="password" name="old_password" placeholder="Ancien mot de passe" required>
                    <input type="password" name="new_password" placeholder="Nouveau mot de passe" required>
                    <button type="submit" name="reset_pwd">Mettre à jour</button>
                </form>
            </div>


            <?php if (!empty($achats)): ?>
                <div class="achats-box">
                    <h2>Mes achats</h2>
                    <ul>
                        <?php foreach ($achats as $achat): ?>
                            <li>
                                <?= htmlspecialchars($achat["title"]) ?> - <?= htmlspecialchars($achat["price"]) ?> €
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php elseif (isset($_POST["userstory"])): ?>
                <p class="empty-message">Aucun achat trouvé.</p>
            <?php endif; ?>
        </div>
    </main>
    <?php include "../Includes/footer.php"; ?>
</body>

</html>