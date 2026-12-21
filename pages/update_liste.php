<?php
require __DIR__ . "/../config/function.php";

$erreur = '';
$employerId = $_GET['id'] ?? null;
$employe = obtenirEmployeParId($employerId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $poste = trim($_POST['poste'] ?? '');
    $salaire = trim($_POST['salaire'] ?? '');
    $date_embauche = trim($_POST['date_embauche'] ?? '');
    $statut = trim($_POST['statut'] ?? '');

    if ($nom === '' || $prenom === '' || $email === '' || $telephone === '' || $poste === '' || $salaire === '' || $date_embauche === '' || $statut === '') {
        $erreur = 'Veuillez remplir tous les champs.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse email invalide.';
    } elseif (!preg_match('/^\+?[0-9\s\-]{8,20}$/', $telephone)) {
        $erreur = 'Numéro de téléphone invalide.';
    } elseif (!is_numeric($salaire) || (float)$salaire < 0) {
        $erreur = 'Salaire invalide.';
    } else {
        $resultat = UpdateEmployer($nom, $prenom, $email, $telephone, $poste, $salaire, $date_embauche, $statut);
        if ($resultat) {
            header('Location: liste.php');
            exit;
        } else {
            $erreur = 'Erreur lors de la mise à jour de l\'employé.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Assets/css/sytle.css">
    <link rel="stylesheet" href="../Assets/css/pages-employes.css">
    <title>Modifier un employé</title>
</head>

<body>
    <?php include __DIR__ . "/../includes/header.php"; ?>
    <main class="page-employe">
        <div class="container">

            <div class="page-entete">
                <div>
                    <h1>Modifier un employé</h1>
                    <p>Mettre à jour les informations de l'employé.</p>
                </div><a href="liste.php" class="btn-secondaire">← Retour à la liste</a>
            </div>
            <section class="formulaire-employe">
                <h2>Modifier les informations</h2>
                <form method="POST">
                    <div class="champs-employe">
                        <div class="champ-employe">
                            <label for="nom">Nom</label>
                            <input id="nom" name="nom" type="text" placeholder="Nom de l'employé" value="<?= htmlspecialchars($employe['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="champ-employe">
                            <label for="prenom">Prénom</label>
                            <input id="prenom" name="prenom" type="text" placeholder="Prénom de l'employé" value="<?= htmlspecialchars($employe['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="champ-employe">
                            <label for="email">Adresse email</label>
                            <input id="email" name="email" type="email" placeholder="exemple@email.com" value="<?= htmlspecialchars($employe['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="champ-employe">
                            <label for="telephone">Téléphone</label>
                            <input id="telephone" name="telephone" type="tel" placeholder="+229 ..." value="<?= htmlspecialchars($employe['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="champ-employe">
                            <label for="poste">Poste</label>
                            <input id="poste" name="poste" type="text" placeholder="Poste occupé" value="<?= htmlspecialchars($employe['poste'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="champ-employe">
                            <label for="salaire">Salaire (FCFA)</label>
                            <input id="salaire" name="salaire" type="number" placeholder="Ex : 150000" value="<?= htmlspecialchars($employe['salaire'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="champ-employe">
                            <label for="date_embauche">Date d'embauche</label>
                            <input id="date_embauche" name="date_embauche" type="date" value="<?= htmlspecialchars($employe['date_embauche'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="champ-employe">
                            <label for="statut">Statut</label>
                            <select id="statut" name="statut">
                                <option value="">Choisir un statut</option>
                                <option value="Actif" <?= ($employe['statu'] ?? '') === 'Actif' ? 'selected' : '' ?>>Actif</option>
                                <option value="Démissionné" <?= ($employe['statu'] ?? '') === 'Démissionné' ? 'selected' : '' ?>>Démissionné</option>
                            </select>

                        </div>
                        <?php if (!empty($erreur)): ?>
                            <div class="message-error champ-large">
                                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-actions">
                        <button class="btn" type="submit">Enregistrer les modifications</button>
                        <a href="liste.php" class="btn-secondaire">Annuler</a>
                    </div>
                </form>
            </section>
        </div>
    </main>
    <?php include __DIR__ . "/../includes/footer.php"; ?>
</body>

</html>