<?php 
require __DIR__ . "/config/function.php";
include "./includes/header.php";

$Employer = ShowEmployerDesc();

$nbrEmployer = (int) ceil (ShowNumEmployer());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer vos Employés</title>
    <link rel="stylesheet" href="/Assets/css/sytle.css">
</head>
<body>
    <main>
        <section class="hero">
            <div class="container">
                <div class="present">
                    <p style="font-size: 25px;"><strong>Bienvenue sur notre site</strong></p>
                    <h1>GESTION des EMPLOYES !</h1>
                    <p>Une solution simple et efficace pour gérer les informations de vos employés.</p>
                    <button class="btn" onclick="window.location.href='./pages/add_liste.php'">Ajouter un employé</button>
                </div>
                <div class="img" >
                    <img src="/Assets/images/banniere-equipe.jpg" alt="fond">
                </div>
            </div>
        </section>
        <section class="stat">
            <div class="container">
                <!-- Satistique 1 -->
                 <div class="cards">
                    <div class="icon">
                        <p>👨‍💼</p>
                    </div>
                    <div class="info">
                        <h1><?= htmlspecialchars ($nbrEmployer) ?></h1>
                        <p>Employé enrégistrés</p>
                    </div>
                 </div>
                <!-- Satistique 2 -->
                 <div class="cards">
                    <div class="icon">
                        <p>🏢</p>
                    </div>
                    <div class="info">
                        <h1>12</h1>
                        <p>Départements</p>
                    </div>
                 </div>
                <!-- Satistique 3 -->
                 <div class="cards">
                    <div class="icon">
                        <p>🅰️</p>
                    </div>
                    <div class="info">
                        <h1>3</h1>
                        <p>Années d'existence</p>
                    </div>
                 </div>
            </div>
        </section>

        <!-- Tableau employer -->
    <section class="table">
        <div class="container">
            <table border="1">
                <thead>
                    <tr class="entete">
                        <th colspan="7">👨‍💼 Derniers employés enrégistrer</th>
                    </tr>
                    <tr>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Poste</th>
                        <th>Email</th>
                        <th>Telephone</th>
                        <th>Salaire</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($Employer)): ?>
                    <?php foreach ($Employer as $employer) {
                        echo "<tr>";
                        echo "<td>".htmlspecialchars($employer['nom'], ENT_QUOTES, 'UTF-8')."</td>";
                        echo "<td>".htmlspecialchars($employer['prenom'], ENT_QUOTES, 'UTF-8')."</td>";
                        echo "<td>".htmlspecialchars($employer['poste'], ENT_QUOTES, 'UTF-8')."</td>";
                        echo "<td>".htmlspecialchars($employer['email'], ENT_QUOTES, 'UTF-8')."</td>";
                        echo "<td>".htmlspecialchars($employer['telephone'], ENT_QUOTES, 'UTF-8')."</td>";
                        echo "<td>".htmlspecialchars($employer['salaire'], ENT_QUOTES, 'UTF-8')." FCFA</td>";
                        echo "<td><a href='pages/detail_liste.php?id=".urlencode((string) $employer['id'])."' class='lien-voir'>Voir</a>    </td>";
                        echo "</tr>";
                    }?><?php else: ?>
                    <tr>
                        <td colspan="7">👨‍💼 Aucun employer enregistrer.</th>
                    </tr>
                    <?php endif; ?>
                    <!-- <tr>
                        <td>SOGDOSSI</td>
                        <td>Jean Paul</td>
                        <td>DEV web</td>
                        <td>jeanpaul@gmail.com</td>
                        <td>+229 0190507580</td>
                        <td>200000 FCFA</td>
                    </tr> -->
                </tbody>
            </table>
        </div>
    </section>

    <!-- infomations -->
        <section class="information">
            <div class="container">
                <!-- 1 -->
         <div class="cards">
                <div class="info">
                    <h3><span class="icon">❕</span>À propos</h3>
                    <p>Notre entreprise est engagée à offrir un cadre de travail agréable et performant.</p>
                    <button class="btn">En savoir plus ➡️</button>
                </div>
         </div>
        <!-- 2 -->
         <div class="cards" onclick="">
                <div class="info">
                    <h3><span class="icon">💾</span> Contactez-nous</h3>
                    <p>Une question ? Un besoin d'assistance ?<br> Ecrivez-nous maitenant.</p>
                    <button class="btn">Nous Contacter ➡️</button>
                </div>
         </div>
        <!-- 3 -->
         <div class="cards" onclick="">
                <div class="info">
                    <h3><span class="icon">🗽</span>Notre Objectif</h3>
                    <p>Gérer efficacement vos employés pour une meilleure productivité.</p>
                </div>
         </div>
            </div>
        </section>
    </main>

<?php 
include "./includes/footer.php"   
?>
    
</body>
</html>