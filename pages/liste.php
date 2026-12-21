<?php
require __DIR__ . "/../config/function.php";

$recherche = trim($_GET['recherche'] ?? '');
$tri       = $_GET['tri'] ?? 'recent';
$statut    = $_GET['statut'] ?? 'tous';

$Employer = getEmployes($recherche, $tri, $statut);

$nbrEmployer  = countEmployes();
$nbrActif     = countEmployesParStatut('Actif');
$nbrDemission = countEmployesParStatut('Démissionné');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des employés</title>
    <link rel="stylesheet" href="../Assets/css/sytle.css">
</head>
<body>
    <?php include __DIR__ . "/../includes/header.php"; ?>
    <main class="liste-page">
    <div class="container">

        <div class="liste-titre">
            <div>
                <h1>Liste des employés</h1>
                <p>Consultez et gérez les employés de votre entreprise.</p>
            </div>
            <a href="add_liste.php" class="btn">+ Ajouter un employé</a>
        </div>

        <section class="liste-stats">
            <div class="stat-card">
                <p>👥 Total des employés</p>
                <h2><?= htmlspecialchars((string) $nbrEmployer) ?></h2>
            </div>
            <div class="stat-card">
                <p>🟢 Employés actifs</p>
                <h2><?= htmlspecialchars((string) $nbrActif) ?></h2>
            </div>
            <div class="stat-card">
                <p>🔴 Démissions</p>
                <h2><?= htmlspecialchars((string) $nbrDemission) ?></h2>
            </div>
        </section>

        <section class="liste-outils">
            <form method="GET" action="">
                <input
                    type="search"
                    name="recherche"
                    placeholder="Rechercher un nom, prénom, poste..."
                    value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>"
                >

                <select name="tri">
                    <option value="recent" <?= $tri === 'recent' ? 'selected' : '' ?>>Embauches récentes</option>
                    <option value="ancien" <?= $tri === 'ancien' ? 'selected' : '' ?>>Anciens embauchés</option>
                    <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>Ordre alphabétique</option>
                </select>

                <select name="statut">
                    <option value="tous" <?= $statut === 'tous' ? 'selected' : '' ?>>Tous les statuts</option>
                    <option value="Actif" <?= $statut === 'Actif' ? 'selected' : '' ?>>Actif</option>
                    <option value="Démissionné" <?= $statut === 'Démissionné' ? 'selected' : '' ?>>Démissionné</option>
                </select>

                <button type="submit" class="btn">Rechercher</button>
                <a href="liste.php" class="btn" style="background:#766D82;">Réinitialiser</a>
            </form>
        </section>

        <p class="resultat-info">
            <?= count($Employer) ?> / <?= $nbrEmployer ?>
        </p>

        <section class="tableau-liste">
            <table>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Employé</th>
                        <th>Poste</th>
                        <th>Téléphone</th>
                        <th>Salaire</th>
                        <th>Date d'embauche</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($Employer)): ?>
                        <?php foreach ($Employer as $employer): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $employer['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div class="nom-employe">
                                        <?= htmlspecialchars($employer['nom'] . ' ' . $employer['prenom'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                    <div class="email-employe">
                                        <?= htmlspecialchars($employer['email'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($employer['poste'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($employer['telephone'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($employer['salaire'], ENT_QUOTES, 'UTF-8') ?> FCFA</td>
                                <td>
                                    <?= !empty($employer['date_embauche']) ? htmlspecialchars(date('d/m/Y', strtotime($employer['date_embauche'])), ENT_QUOTES, 'UTF-8') : '-' ?>
                                </td>
                                <td>
                                        <span class="statut statut-actif"><?= htmlspecialchars($employer['statu'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="detail_liste.php?id=<?= urlencode((string) $employer['id']) ?>">Détails</a>
                                        <a href="update_liste.php?id=<?= urlencode((string) $employer['id']) ?>">Modifier</a>
                                        <a class="supprimer" href="delete.php?id=<?= urlencode((string) $employer['id']) ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet employé ?')">Supprimer</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="aucun-resultat">Aucun employé trouvé.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

    </div>
</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
</body>
</html>
