<?php 
require "./connexion.php";

// Récupérer l'entreprise
$query = $bdd->prepare("SELECT * FROM entreprises WHERE id = 1");
$query->execute();
$entreprise = $query->fetch(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = $_POST['identifiant'] ?? '';
    $pwd         = $_POST['pwd'] ?? '';
    $tel         = $_POST['tel'] ?? '';
    $email       = $_POST['email'] ?? '';
    $adresse     = $_POST['adresse'] ?? '';
    $ville       = $_POST['ville'] ?? '';
    $cp          = $_POST['cp'] ?? '';
    $pays        = $_POST['pays'] ?? '';
    $activite    = $_POST['activite'] ?? '';
    $rsl         = $_POST['rsl'] ?? '';

    // ⚠️ Hash du mot de passe si non vide
    if (!empty($pwd)) {
        $pwd_hash = password_hash($pwd, PASSWORD_DEFAULT);
    } else {
        $pwd_hash = $entreprise['mot_de_passe']; // garder l'ancien
    }

    $update = $bdd->prepare("UPDATE entreprises SET 
        identifiant = :identifiant,
        mot_de_passe = :mot_de_passe,
        telephone = :tel,
        email = :email,
        adresse = :adresse,
        ville = :ville,
        code_postal = :cp,
        pays = :pays,
        activite_principale = :activite,
        raison_sociale = :rsl
        WHERE id = 1");

    $update->execute([
        ':identifiant' => $identifiant,
        ':mot_de_passe' => $pwd_hash,
        ':tel' => $tel,
        ':email' => $email,
        ':adresse' => $adresse,
        ':ville' => $ville,
        ':cp' => $cp,
        ':pays' => $pays,
        ':activite' => $activite,
        ':rsl' => $rsl
    ]);

    // Recharger les infos mises à jour
    $query->execute();
    $entreprise = $query->fetch(PDO::FETCH_ASSOC);

    echo "<div class='alerte'> ✅ Informations mises à jour avec succès<a class='fermer'><i class='fa-solid fa-xmark'></i></a></div>";

}
?>

<section id="profil">
  <div class="profil">
    <div class="row">
      <div class="col-12">
        <h1>Informations générales</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <form action="" method="post">
          <div class="row">
            <div class="input-group">
              <div class="form-group">
                  <label for="pseudo">Identifiant</label>
                  <input type="text" name="identifiant" id="pseudo" class="form-control" 
                         value="<?= htmlspecialchars($entreprise['identifiant']) ?>">
              </div>
              <div class="form-group">
                  <label for="password">Mot de passe</label>
                  <input type="password" name="pwd" id="password" class="form-control" value="<?= htmlspecialchars($entreprise['mot_de_passe']) ?>">
              </div>
            </div>
            <div class="input-group">
              <div class="form-group">
                <label for="tel">Téléphone</label>
                <input type="tel" name="tel" id="tel" class="form-control" 
                       value="<?= htmlspecialchars($entreprise['telephone']) ?>">
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="<?= htmlspecialchars($entreprise['email']) ?>">
              </div>
            </div>
            <div class="input-group">
              <div class="form-group">
                <label for="adresse">Adresse</label>
                <input type="text" name="adresse" id="adresse" class="form-control" 
                       value="<?= htmlspecialchars($entreprise['adresse']) ?>">
              </div>
              <div class="form-group">
                <label for="ville">Ville</label>
                <input type="text" name="ville" id="ville" class="form-control" 
                       value="<?= htmlspecialchars($entreprise['ville']) ?>">
              </div>
            </div>
            <div class="input-group">
              <div class="form-group">
                <label for="cp">Code postal</label>
                <input type="text" name="cp" id="cp" class="form-control" 
                       value="<?= htmlspecialchars($entreprise['code_postal']) ?>">
              </div>
              <div class="form-group">
                <label for="pays">Pays</label>
                <input type="text" name="pays" id="pays" class="form-control" 
                       value="<?= htmlspecialchars($entreprise['pays']) ?>">
              </div>
            </div>
            <div class="input-group">
              <div class="form-group">
                <label for="activite">Activité principale</label>
                <input type="text" name="activite" id="activite" class="form-control" 
                       value="<?= htmlspecialchars($entreprise['activite_principale']) ?>">
              </div>
              <div class="form-group">
                <label for="rsl">Raison sociale</label>
                <input type="text" name="rsl" id="rsl" class="form-control" 
                       value="<?= htmlspecialchars($entreprise['raison_sociale']) ?>">
              </div>
            </div>
          </div>
          <button type="submit" class="btn">Enregistrer</button>
        </form>
      </div>
    </div>
  </div>
</section>
