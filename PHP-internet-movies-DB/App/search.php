<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
include "../Includes/header.php";
require "../functions/searchmovie.php";
require "../functions/movies.php";

$search = $_GET["search"] ?? "";

if (!empty($search)) {
    $movies = searchmovie($pdo, $search);
} else {
    $movies = moviescall($pdo, false);
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche</title>
    <style>
        * {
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
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .search-form input {
            width: 100%;
            max-width: 400px;
            padding: 12px;
            border: 1px solid #444;
            border-radius: 8px;
            font-size: 14px;
        }

        .search-form button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #007bff;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .search-form button:hover {
            background: #0056b3;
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

        .empty {
            text-align: center;
            margin-top: 20px;
            color: #bbb;
        }
    </style>
</head>

<body class="page-search">
    <main>
        <h1>Rechercher un film</h1>

        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Rechercher par titre ou acteur"
                value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Rechercher</button>
        </form>

        <?php if (!empty($movies)): ?>
            <div class="movies-grid">
                <?php foreach ($movies as $movie): ?>
                    <div class="movie-card">
                        <img src="<?= htmlspecialchars($movie["image"] ?? "") ?>"
                            alt="<?= htmlspecialchars($movie["title"]) ?>">

                        <div class="movie-content">
                            <h2><?= htmlspecialchars($movie["title"]) ?></h2>
                            <p><strong>Réalisateur :</strong> <?= htmlspecialchars($movie["director"] ?? "Non renseigné") ?></p>
                            <p><strong>Acteurs :</strong> <?= htmlspecialchars($movie["actors"] ?? "Non renseignés") ?></p>
                            <p><strong>Genre :</strong> <?= htmlspecialchars($movie["genre"] ?? "Non renseigné") ?></p>
                            <p><strong>Prix :</strong> <?= htmlspecialchars($movie["price"] ?? "0") ?> €</p>

                            <a href="movie_detail.php?id=<?= urlencode($movie["id"]) ?>">Voir le film</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty">Aucun film trouvé.</p>
        <?php endif; ?>
    </main>

    <?php include "../Includes/footer.php"; ?>
</body>

</html>