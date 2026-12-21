<?php
require __DIR__ . "/../config/function.php";

$employerId = $_GET['id'] ?? null;
$employe = obtenirEmployeParId($employerId);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Assets/css/sytle.css">
    <link rel="stylesheet" href="../Assets/css/pages-employes.css">
    <title>Détails de l'employé</title>
</head>

<body>
    <?php include __DIR__ . "/../includes/header.php"; ?>
    <main class="page-employe">
        <div class="container">

            <div class="page-entete">
                <div>
                    <h1>Détails de l'employé</h1>
                    <p>Consulter les informations de l'employé.</p>
                </div><a href="liste.php" class="btn-secondaire">← Retour à la liste</a>
            </div>
            <section class="detail-employe">
                <h2>Informations personnelles et professionnelles</h2>
                <div class="detail-grille">
                    <div class="detail-ligne">
                        <p>Nom</p><strong><?= htmlspecialchars($employe['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                    <div class="detail-ligne">
                        <p>Prénom</p><strong><?= htmlspecialchars($employe['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                    <div class="detail-ligne">
                        <p>Email</p><strong><?= htmlspecialchars($employe['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                    <div class="detail-ligne">
                        <p>Téléphone</p><strong><?= htmlspecialchars($employe['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                    <div class="detail-ligne">
                        <p>Poste</p><strong><?= htmlspecialchars($employe['poste'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                    <div class="detail-ligne">
                        <p>Salaire</p><strong><?= htmlspecialchars($employe['salaire'] ?? '', ENT_QUOTES, 'UTF-8') ?> FCFA</strong>
                    </div>
                    <div class="detail-ligne">
                        <p>Date d'embauche</p><strong><?= !empty($employe['date_embauche']) ? htmlspecialchars(date('d/m/Y', strtotime($employe['date_embauche'])), ENT_QUOTES, 'UTF-8') : '-' ?></strong>
                    </div>
                    <div class="detail-ligne">
                        <p>Statut</p><strong><?= htmlspecialchars($employe['statu'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                </div>
                <div class="detail-actions">
                    <a href="update_liste.php?id=<?= urlencode((string) $employe['id']) ?>" class="btn">Modifier les informations</a>
                    <a href="liste.php" class="btn-secondaire">Fermer</a>
                </div>
            </section>
        </div>
    </main>
    <?php include __DIR__ . "/../includes/footer.php"; ?>
</body>

</html>