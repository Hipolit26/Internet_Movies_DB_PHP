<?php
session_start();

if (isset($_GET["id"])) {
  $id_to_remove = (int) $_GET["id"];
  if (($key = array_search($id_to_remove, $_SESSION["cart"])) !== false) {
    unset($_SESSION["cart"][$key]);
    $_SESSION["cart"] = array_values($_SESSION["cart"]);
  }
  header("Location: cart.php");
  exit();
}
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

require("../config/database.php");
require("../functions/carthistory.php");

if (!isset($_SESSION["cart"])) {
  $_SESSION["cart"] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_SESSION["cart"])) {
  keephistory($pdo);
  $_SESSION["cart"] = [];
  exit();
}

$items = [];
$total = 0;

if (!empty($_SESSION["cart"])) {
  $ids = implode(",", array_map("intval", $_SESSION["cart"]));
  $stmt = $pdo->query("SELECT id, title, price FROM movies WHERE id IN ($ids)");
  $items = $stmt->fetchAll();

  foreach ($items as $item) {
    $total += $item["price"];
  }
}

include("../Includes/header.php");
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Mon Panier - MovieDB</title>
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

    body.page-cart {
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

    .cart-container {
      background: #1c1c1c;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.35);
    }

    .cart-container h1 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 38px;
    }

    .cart-table {
      width: 100%;
      border-collapse: collapse;
      overflow: hidden;
      border-radius: 10px;
      background: #2a2a2a;
    }

    .cart-table th,
    .cart-table td {
      padding: 16px;
      text-align: left;
      border-bottom: 1px solid #444;
    }

    .cart-table th {
      background: #333;
      color: white;
    }

    .cart-table tr:last-child td {
      border-bottom: none;
    }

    .cart-table td {
      color: #ddd;
    }

    .btn-remove {
      display: inline-block;
      padding: 10px 14px;
      background: #dc3545;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-remove:hover {
      background: #b02a37;
    }

    .cart-summary {
      margin-top: 25px;
      text-align: right;
    }

    .cart-summary p {
      font-size: 22px;
      margin-bottom: 20px;
    }

    .btn-buy {
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      background: #007bff;
      color: white;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-buy:hover {
      background: #0056b3;
    }

    @media (max-width: 768px) {
      .cart-container h1 {
        font-size: 30px;
      }

      .cart-table th,
      .cart-table td {
        padding: 12px;
        font-size: 14px;
      }

      .cart-summary {
        text-align: center;
      }
    }
  </style>
</head>

<body class="page-cart">
  <main>
    <div class="cart-container">
      <h1>Votre Panier</h1>
      <table class="cart-table">
        <thead>
          <tr>
            <th>Film</th>
            <th>Prix</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($items)): ?>
            <tr>
              <td colspan="3" style="text-align:center;">Votre panier est vide</td>
            </tr>
          <?php else: ?>
            <?php foreach ($items as $item): ?>
              <tr>
                <td><?= htmlspecialchars($item["title"]) ?></td>
                <td><?= number_format($item["price"], 2) ?> €</td>
                <td>
                  <a href="cart.php?id=<?= $item["id"] ?>" class="btn-remove">Supprimer</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <div class="cart-summary">
        <p>Total : <strong><?= number_format($total, 2) ?> €</strong></p>
        <?php if (!empty($items)): ?>
          <form method="POST">
            <button type="submit" class="btn-buy">Confirmer l'achat</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <?php include "../Includes/footer.php"; ?>
</body>

</html>