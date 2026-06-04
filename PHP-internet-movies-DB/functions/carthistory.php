<?php

require "../config/database.php";


function keephistory($pdo) {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_SESSION["cart"])) {
        $user_id = $_SESSION["user_id"];
        $cart = $_SESSION["cart"];

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO purchased (userid, movieid) VALUES (?,?)");
            foreach ($cart as $movieid) {
                $stmt->execute([$user_id, $movieid]);
            }

            $pdo->commit();

            $_SESSION["cart"] = [];
            header("Location: cart.php");
            exit;
        }
        catch (Exception $e) {
            $pdo -> rollBack();
            die("Erreur lors de l'achat: " . $e->getMessage());
        }
    }
}
?>