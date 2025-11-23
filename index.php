<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM produits");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gestion de Produits</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .product {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .product h2 {
            margin-top: 0;
            color: #007bff;
        }
        .product p {
            margin: 5px 0;
        }
        a, button {
            text-decoration: none;
            color: #fff;
            background-color: #007bff;
            padding: 8px 15px;
            border-radius: 5px;
            margin-right: 5px;
            display: inline-block;
            transition: background 0.3s;
        }
        a:hover, button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Gestion de Produits</h1>
    <a href="add_product.php">Ajouter un produit</a>

    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <div class="product">
        <h2><?= $row['nom'] ?></h2>
        <p><?= $row['description'] ?></p>
        <p>Prix: <?= $row['prix'] ?> TND</p>
        <p>Stock: <?= $row['stock'] ?></p>
        <a href="edit_product.php?id=<?= $row['id'] ?>">Modifier</a>
        <a href="delete_product.php?id=<?= $row['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?')">Supprimer</a>
    </div>
    <?php endwhile; ?>
</div>
</body>
</html>
