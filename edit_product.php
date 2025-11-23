<?php
include 'config.php';
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM produits WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if(isset($_POST['submit'])){
    $nom = $_POST['nom'];
    $desc = $_POST['description'];
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];
    mysqli_query($conn, "UPDATE produits SET nom='$nom', description='$desc', prix='$prix', stock='$stock' WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modifier Produit</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: auto;
            background-color: #ffc107;
            border: none;
            color: #fff;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #e0a800;
        }
        a {
            text-decoration: none;
            color: #007bff;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Modifier Produit</h1>
    <form method="post">
        Nom: <input type="text" name="nom" value="<?= $row['nom'] ?>" required>
        Description: <textarea name="description"><?= $row['description'] ?></textarea>
        Prix (TND): <input type="number" step="0.01" name="prix" value="<?= $row['prix'] ?>" required>
        Stock: <input type="number" name="stock" value="<?= $row['stock'] ?>" required>
        <input type="submit" name="submit" value="Modifier">
    </form>
    <a href="index.php">Retour</a>
</div>
</body>
</html>
