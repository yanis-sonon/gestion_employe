<?php
require_once __DIR__ . '/../config/function.php';

$employerId = $_GET['id'] ?? null;

if (!$employerId) {
    header('Location: liste.php');
    exit;
}

$employe = obtenirEmployeParId($employerId);

if (!$employe) {
    header('Location: liste.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    DeleteEmployer($employerId);
    header('Location: liste.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Assets/css/sytle.css">
    <link rel="stylesheet" href="../Assets/css/pages-employes.css">
    <title>Supprimer un employé</title>
</head>

<body>
    <?php include __DIR__ . "/../includes/header.php"; ?>
    <main class="page-employe">
        <div class="container">

            <section class="confirmation-employe">
                <div class="icone">⚠️</div>
                <h1>Supprimer cet employé ?</h1>
                <p>Vous êtes sur le point de supprimer définitivement <strong><?= htmlspecialchars($employe['nom'] ?? '', ENT_QUOTES, 'UTF-8') . ' ' . htmlspecialchars($employe['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong> de la liste des employés. Cette action ne pourra pas être annulée.</p>
                <form method="POST" class="form-actions" style="justify-content:center">
                    <button type="submit" class="btn" style="background:var(--erreur)">Oui, supprimer</button>
                    <a href="liste.php" class="btn-secondaire">Annuler</a>
                </form>
            </section>
        </div>
    </main>
    <?php include __DIR__ . "/../includes/footer.php"; ?>
</body>

</html>
