<?php

require_once "../config/database.php";

function moviescall($pdo, $withsinop = false) {
    try {
        $columns = "title, director, actors, price, genre, image, id";

        if($withsinop) {
            $columns .= ", sinopsis";
        }

        $query = "SELECT $columns FROM movies";
        $stmt = $pdo->query($query);
        return  $stmt->fetchAll();
    }

    catch (PDOException $e) {
        error_log("Erreur SQL :" . $e->getMessage());
        die("Erreur lors de la récupération des films.");
    }
}
?>