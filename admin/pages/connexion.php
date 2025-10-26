<?php
// try {

    // $bdd = new PDO('mysql:host=127.0.0.1;dbname=lansa2622325', 'lansa2622325', '6gso6xnsa4');

// } catch (Exception $e) {

//     die("Erreur lors de la connexion à la base de donnée " . $e->getMessage());

// }
// try{
//     $bdd = new PDO('mysql:host=localhost;dbname=lansa2622325', 'root', '');
// }catch (Exception $e){
//     die("Erreur lors de la connexion à la base de donnée " . $e->getMessage());
// }

try {
    $bdd = new PDO('mysql:host=localhost;dbname=digitasen', 'root', '');
} catch (Exception $e) {
    die("Erreur lors de la connexion à la base de donnée " . $e->getMessage());
}