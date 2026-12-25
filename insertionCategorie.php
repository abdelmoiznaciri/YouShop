<?php
session_start();
include("database.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST["nom"]);
    $description = trim($_POST["description"]);

    if (!empty($nom) && !empty($description)) {
        $categorieInsertionQuery = "INSERT INTO categories (nom, description) VALUES (?,?)";
        $categorieInsertion = $connection->prepare($categorieInsertionQuery);
        $categorieInsertion->execute(["$nom", "$description"]);
        
        $_SESSION['flash_message'] ='success';
    }
    if (empty($nom) || empty($description)) {
        $_SESSION['flash_message'] ='error';
    }

    header("Location:  index.php");
    exit;
}

