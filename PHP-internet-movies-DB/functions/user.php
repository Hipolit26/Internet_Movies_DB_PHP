<?php
session_start();
require_once "..\config\database.php";

function cleandata($data) {
    $data = trim($data);
    $data = stripslashes($data);
        return $data;
    }


    function createuser($pdo, $name, $email, $password, $confirm_password, &$erreurs){

        if (empty($name)) {
            http_response_code(400);
            $erreurs []= "Veuillez renseigner un nom et/ou un prénom.";
        }
            elseif (strlen($name) < 2 ) {
                http_response_code(400);
                $erreurs []= "Le nom et/ou le prénom doit faire au moins 2 caractères";
            }

        if (empty($email)){
            http_response_code(400);
            $erreurs []=  "Merci de renseigner un email";
        }
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                $erreurs [] = "Email invalide";
            }

        if (empty($password)) {
            http_response_code(400);
            $erreurs [] = "Le mot de passe est obligatoire";
        }
            elseif (strlen($password) < 5) {
                http_response_code(400);
                $erreurs [] = "Le mot de passe qoit comporter au moins 5 caractères";
            }


        if ($password !== $confirm_password) {
            http_response_code(400);
            $erreurs [] = "Les mots de passe ne correspondent pas";
        }

        $result = null;

        if (empty($erreurs)) {
            $request = $pdo->prepare("SELECT id FROM users WHERE email = ? ");
            $request->execute([$email]);
            $result = $request->fetch(PDO::FETCH_ASSOC);
        }

            if ($result) {
                http_response_code(400);
                $erreurs [] = "Cette email est déjà utilisé";
            }

        if (empty($erreurs)) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $request = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?,?,?)");
            $request->execute([$name, $email, $password_hash]);
            return $pdo->lastInsertId();
        }
        return false;
    }

$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = filter_var(cleandata($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $name = cleandata($_POST["name"]);

    $user_id = createuser($pdo, $name, $email, $password, $confirm_password, $erreurs);

    if ($user_id){

        $_SESSION["user_id"] = $user_id;
        $_SESSION["user_name"] = $name;
        $_SESSION["user_email"] = $email;

        session_regenerate_id(true);

        header("Location: index.php");
        exit;
    }
    else {
        print_r($erreurs);
    }
};
?>