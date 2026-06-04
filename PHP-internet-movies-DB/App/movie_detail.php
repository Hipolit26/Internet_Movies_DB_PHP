<?php
session_start();
require "../functions/movies.php";
if (!isset($_SESSION["cart"])) {
  $_SESSION["cart"] = [];
}
$films = moviescall($pdo, true);

$id = $_GET["id"] ?? null;
$filmTrouve = null;

foreach ($films as $film) {
  if ($film["id"] == $id) {
    $filmTrouve = $film;
    break;
  }
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["buy"]) && $filmTrouve) {
  $_SESSION["cart"][] = $filmTrouve["id"];
  header("Location: index.php");
  exit();
}
include "../Includes/header.php";
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Détail</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html,
    body {
      min-height: 100%;
    }

    body.page-detail {
      font-family: Arial, sans-serif;
      background: #111;
      color: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
      max-width: 1000px;
      margin: 40px auto 0 auto;
      padding: 20px;
      width: 100%;
    }

    .movie-detail {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      background: #1c1c1c;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.35);
    }

    .movie-detail img {
      width: 300px;
      max-width: 100%;
      border-radius: 10px;
      object-fit: cover;
    }

    .movie-info {
      flex: 1;
      min-width: 280px;
    }

    .movie-info h1 {
      margin-bottom: 20px;
    }

    .movie-info p {
      margin-bottom: 12px;
      line-height: 1.5;
      color: #ddd;
    }

    .actions {
      display: flex;
      gap: 12px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .back-link,
    .buy-btn {
      padding: 10px 14px;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      font-size: 14px;
      font-weight: bold;
    }

    .back-link {
      background: #007bff;
    }

    .back-link:hover {
      background: #0056b3;
    }

    .buy-btn {
      background: #28a745;
    }

    .buy-btn:hover {
      background: #1e7e34;
    }
  </style>
</head>

<body class="page-detail">

  <main>
    <?php if ($filmTrouve): ?>
      <div class="movie-detail">
        <img
          src="<?= htmlspecialchars($filmTrouve["image"] ?? "https://via.placeholder.com/300x450?text=Pas+d%27image") ?>"
          alt="<?= htmlspecialchars($filmTrouve["title"]) ?>">

        <div class="movie-info">
          <h1><?= htmlspecialchars($filmTrouve["title"]) ?></h1>
          <p><strong>Acteurs :</strong> <?= htmlspecialchars($filmTrouve["actors"] ?? "Non renseignés") ?></p>
          <p><strong>Prix :</strong> <?= htmlspecialchars($filmTrouve["price"] ?? "0") ?> €</p>
          <p><strong>Synopsis :</strong> <?= htmlspecialchars($filmTrouve["sinopsis"] ?? "Aucun synopsis disponible") ?>
          </p>
          <div class="actions">
            <form method="POST">
              <button type="submit" name="buy" class="buy-btn">Acheter</button>
            </form>
            <a href="index.php" class="back-link">Retour</a>
          </div>
        </div>
      <?php else: ?>
        <p>Film introuvable.</p>
        <a href="index.php" class="back-link">Retour</a>
      <?php endif; ?>
  </main>
  <?php include "../Includes/footer.php"; ?>
</body>

</html>