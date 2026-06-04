<?php
require_once "../config/database.php";
require_once "carthistory.php";

function userstory($pdo, $userid) {
    $query =    "SELECT m.title, m.price
                FROM purchased p
                JOIN movies m ON p.movieid = m.id
                WHERE p.userid = ?";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$userid]);
    return $stmt->fetchAll();
}

function logout() {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

function resetpwd($pdo) {

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset( $_POST["new_password"])) {

        if(!isset($_SESSION["user_id"])) {
            die("Erreur, vous devez être connecté.");
        }

        $oldpwd = $_POST["old_password"];
        $newpwd = $_POST["new_password"];
        $userid = $_SESSION["user_id"];

        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$userid]);
        $user = $stmt->fetch();

        if ($user && password_verify($oldpwd, $user["password"])) {
            if(strlen($newpwd) < 5){
                die("Le mot de passe doit faire au moins 5 caractères");
            }

            try{
                $hashedpwd = password_hash($newpwd, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id=?");
                $stmt->execute([$hashedpwd, $userid]);
                header("Location: profil.php?success=pwdupdated");
                exit;
            }
            catch(PDOException $e) {
                error_log($e->getMessage());
                header("Location: profil.php?error=db_error");
                exit;
            }
        }
        else {
            header("Location: profil.php?error=wrong_old_pwd");
            exit;
        }
    }
}
?>
