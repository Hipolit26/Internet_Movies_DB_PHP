<?php
include "../Includes/header.php";
include "../config/database.php";
$genre = $_GET["genre"] ?? "";
$stmt = $pdo->prepare("SELECT * FROM movies WHERE genre = :genre");
$stmt->execute([
    "genre" => $genre
]);
$films = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories</title>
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

        body.page-categories {
            font-family: Arial, sans-serif;
            background: #111;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 40px auto 0 auto;
            padding: 20px;
        }

        h1 {
            margin-bottom: 30px;
            text-align: center;
        }

        .select-box {
            background: #1c1c1c;
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            margin: 0 auto 30px auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        label {
            display: block;
            margin-bottom: 12px;
            font-size: 18px;
        }

        select,
        button {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            font-size: 16px;
            margin-top: 10px;
        }

        button {
            background: #007bff;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .resultat {
            margin-top: 20px;
        }

        .resultat p {
            margin-bottom: 20px;
            font-size: 20px;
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
            color: #bbb;
        }
    </style>
</head>

<body class="page-categories">
    <main>
        <h1>Choisir une catégorie</h1>

        <div class="select-box">
            <form method="GET">
                <label for="categorie">Catégories :</label>
                <select name="genre" id="categorie">
                    <option value="">-- Sélectionner --</option>
                    <option value="dramatique" <?= $genre === "dramatique" ? "selected" : "" ?>>Dramatique</option>
                    <option value="action" <?= $genre === "action" ? "selected" : "" ?>>Action</option>
                    <option value="comedie" <?= $genre === "comedie" ? "selected" : "" ?>>Comédie</option>
                </select>

                <button type="submit">Valider</button>
            </form>
        </div>

        <?php if (!empty($genre)): ?>
            <div class="resultat">
                <p>Catégorie choisie : <strong><?= htmlspecialchars($genre) ?></strong></p>

                <?php if (!empty($films)): ?>
                    <div class="movies-grid">
                        <?php foreach ($films as $film): ?>
                            <div class="movie-card">
                                <img src="<?= htmlspecialchars($film["image"] ?? "https://via.placeholder.com/300x450?text=Pas+d%27image") ?>"
                                    alt="<?= htmlspecialchars($film["title"]) ?>">

                                <div class="movie-content">
                                    <h2><?= htmlspecialchars($film["title"]) ?></h2>
                                    <p><strong>Année :</strong> <?= htmlspecialchars($film["year"] ?? "Non renseignée") ?></p>
                                    <p><strong>Acteurs :</strong> <?= htmlspecialchars($film["actors"] ?? "Non renseignés") ?></p>
                                    <p><strong>Prix :</strong> <?= htmlspecialchars($film["price"] ?? "0") ?> €</p>

                                    <a href="movie_detail.php?id=<?= urlencode($film["id"]) ?>">Voir le film</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="empty">Aucun film trouvé dans cette catégorie.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>


    <?php include "../Includes/footer.php"; ?>
</body>

</html>