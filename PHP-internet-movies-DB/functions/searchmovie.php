<?php

function searchmovie($pdo, $term)
{
    try {
        $query = "
            SELECT id, title, director, actors, price, genre, image
            FROM movies
            WHERE title LIKE :term1
               OR director LIKE :term2
               OR actors LIKE :term3
               OR genre LIKE :term4
               OR price LIKE :term5
        ";

        $stmt = $pdo->prepare($query);
        $searchValue = "%" . $term . "%";

        $stmt->execute([
            "term1" => $searchValue,
            "term2" => $searchValue,
            "term3" => $searchValue,
            "term4" => $searchValue,
            "term5" => $searchValue,
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        echo $e->getMessage();
        return [];
    }
}
?>