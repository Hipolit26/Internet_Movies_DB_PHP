<?php
$db_host = "localhost";
$db_name = "projet_php";
$db_user = "root";
$db_pwd = "";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    ];

try {
    $pdo = new PDO (
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pwd,
        $options

    );
}

    catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            "error" => "database connection failed",
            "message" => $e->getMessage()]);
        exit;
}
?>