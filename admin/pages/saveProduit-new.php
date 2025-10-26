<?php
include 'connexion.php';

// 🔹 Vérifier si c'est une modification (id existe dans l'URL)
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// 🔹 Récupérer et sécuriser les données du formulaire
$nom         = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$categorie   = isset($_POST['categorie']) ? intval($_POST['categorie']) : 0;

// 🔹 Convertir les checkbox en string séparé par des virgules
$type_matiere = isset($_POST['type_matiere']) ? implode(",", $_POST['type_matiere']) : '';
$dimension    = isset($_POST['dimension']) ? implode(",", $_POST['dimension']) : '';
$angle        = isset($_POST['angle']) ? implode(",", $_POST['angle']) : '';
$filetage     = isset($_POST['filetage']) ? implode(",", $_POST['filetage']) : '';
$taille       = isset($_POST['taille']) ? implode(",", $_POST['taille']) : '';

// 🔹 Gérer l’image
$image_url = "./images/articles/default.jpg";
if (!empty($_FILES['imgArticle']['name'])) {
    $uploadDir = './images/articles/';
    $fileName  = time() . "_" . basename($_FILES['imgArticle']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['imgArticle']['tmp_name'], $targetFile)) {
        $image_url = $targetFile;
    }
}

// 🔹 Mise à jour ou insertion
if ($id) {
    // UPDATE produit
    $sql = "UPDATE produits 
            SET nom=?, categorie_id=?, type_matiere=?, dimension=?, angle=?, filetage=?, taille=?, image_url=?
            WHERE id=?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$nom, $categorie, $type_matiere, $dimension, $angle, $filetage, $taille, $image_url, $id]);
} else {
    // INSERT produit
    $sql = "INSERT INTO produits (nom, categorie_id, type_matiere, dimension, angle, filetage, taille, image_url)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$nom, $categorie, $type_matiere, $dimension, $angle, $filetage, $taille, $image_url]);
}

// 🔹 Redirection après sauvegarde
header("Location: ?p=produits&opt=productList&categoryFilter".$categorie);
exit();