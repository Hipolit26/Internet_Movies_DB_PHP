<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

require "../functions/movies.php";
$films = moviescall($pdo, false);
include "../Includes/header.php";
?>



<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Page Principale</title>
  <style>
    {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      background: #111;
      color: white;
    }

    main {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
    }

    .movies-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }

    .movie-card {
      background: #1c1c1c;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
      transition: transform 0.2s ease;
    }

    .movie-card:hover {
      transform: translateY(-5px);
    }

    .movie-card img {
      width: 100%;
      height: 320px;
      object-fit: cover;
      display: block;
    }

    .movie-content {
      padding: 15px;
    }

    .movie-content h2 {
      font-size: 20px;
      margin-bottom: 10px;
    }

    .movie-content p {
      margin-bottom: 8px;
      color: #ccc;
      font-size: 14px;
    }

    .movie-content a {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 14px;
      background: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 8px;
    }

    .movie-content a:hover {
      background: #0056b3;
    }

    #cate {
      text-decoration: none;
      display: flex;
      justify-content: center;
      transition: transform 0.2s ease;
    }

    #cate h1 {
      color: white;
      margin: 0;
    }

    #cate:hover {
      transform: translateY(-5px);
    }
  </style>
</head>

<body class="page-index">
  <main>
    <a href="categorie.php" id="cate">
      <h1>Trier par catégories</h1>
    </a>
    <h1>Nos films</h1>

    <div class="movies-grid">
      <?php foreach ($films as $film): ?>
        <div class="movie-card">
          <img src="<?= htmlspecialchars($film["image"] ?? "https://via.placeholder.com/300x450?text=Pas+d%27image") ?>"
            alt="<?= htmlspecialchars($film["title"]) ?>">

          <div class="movie-content">
            <h2><?= htmlspecialchars($film["title"]) ?></h2>
            <p><strong>Acteurs :</strong> <?= htmlspecialchars($film["actors"] ?? "Non renseignés") ?></p>
            <p><strong>Prix :</strong> <?= htmlspecialchars($film["price"] ?? "0") ?> €</p>

            <a href="movie_detail.php?id=<?= urlencode($film["id"]) ?>">Voir le film</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>

  <?php include "../Includes/footer.php"; ?>

</body>

</html>