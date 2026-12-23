<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "YouShop";

try {
    $connection = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $selectionTableCategories = $connection -> query("SELECT * FROM categories");
    $categories = $selectionTableCategories -> fetchAll(PDO::FETCH_ASSOC);
    
    $selectionTableTags = $connection -> query("SELECT * FROM tags");
    $tags = $selectionTableTags -> fetchAll(PDO::FETCH_ASSOC);
    
    // $selectionTableProduits = $connection -> query("SELECT produits.*, categories.nom AS categorie_name FROM produits INNER JOIN categories ON produits.categorie_id = categories.id;");
    $selectionTableProduits = $connection -> query("SELECT produits.* , categories.nom AS categorie_name FROM produits INNER JOIN categories ON produits.categories_id = categories.id");
    $produits = $selectionTableProduits -> fetchAll(PDO::FETCH_ASSOC);

    foreach($produits as $produit){
        echo "nom : " .  $produit["nom"] . ' - '. $produit["categorie_name"] .'<br>';
    }
    
    echo "<br>successful";


} catch (PDOException $e) {
    echo "Connection failed";
}
