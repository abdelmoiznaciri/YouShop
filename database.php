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

    $categoriesSelectQuery = "SELECT * FROM categories";
    $selectionTableCategories = $connection->prepare($categoriesSelectQuery);
    $selectionTableCategories->execute();
    $categories = $selectionTableCategories->fetchAll(PDO::FETCH_ASSOC);

    $tagsSelectQuery = "SELECT * FROM tags";
    $selectionTableTags = $connection->prepare($tagsSelectQuery);
    $selectionTableTags->execute();
    $tags = $selectionTableTags->fetchAll(PDO::FETCH_ASSOC);

    $produitsSelectQuery = "SELECT produits.*, categories.nom AS categorie_name, GROUP_CONCAT(DISTINCT tags.nom SEPARATOR ', ') AS tags FROM produits INNER JOIN categories ON produits.categories_id = categories.id LEFT JOIN produitstags ON produits.id = produitstags.produits_id LEFT JOIN tags ON produitstags.tags_id = tags.id GROUP BY produits.id";
    $selectionTableProduits = $connection->prepare($produitsSelectQuery);
    $selectionTableProduits->execute();
    $produits = $selectionTableProduits->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $e) {
    echo "Connection failed".$e->getMessage();
}
