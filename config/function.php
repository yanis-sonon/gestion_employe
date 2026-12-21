<?php
/**
 * @return PDO
 */
function obtenirConnexion() {
    static $pdo = null;
    if ($pdo === null) {
        require __DIR__ . '/database.php';
    }
    return $pdo;
}

function demarrer_session() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

function AddUser($name, $firstName, $email, $phone, $post, $salary, $date_of_hire){
    try {
        $pdo = obtenirConnexion();
        $stmt = $pdo->prepare('INSERT INTO gestion(nom, prenom, email, telephone, poste, salaire, date_embauche) 
        VALUES (:nom, :prenom, :email, :telephone, :poste, :salaire, :date_embauche)');
        return $stmt->execute([
            'nom'=>$name,
            'prenom'=>$firstName,
            'email'=>$email,
            'telephone'=>$phone,
            'poste'=>$post,
            'salaire'=>$salary,
            'date_embauche'=>$date_of_hire
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function ShowEmployer(){
    $pdo = obtenirConnexion();
    $stmt = $pdo->prepare('SELECT * FROM gestion ORDER BY nom ASC');
    $stmt->execute();
    $taches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $taches;
}

function ShowEmployerDesc(){
    $pdo = obtenirConnexion();
    $stmt = $pdo->prepare('SELECT * FROM gestion ORDER BY date_embauche DESC limit 10');
    $stmt->execute();
    $taches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $taches;
}

function UpdateEmployer($name, $firstName, $email, $phone, $post, $salary, $date_of_hire, $statut){
    try{
        $pdo = obtenirConnexion();
        $stmt = $pdo->prepare('UPDATE gestion SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone, poste = :poste, salaire = :salaire, date_embauche = :date_embauche, statu = :statut WHERE id = :id');
        return $stmt->execute([
            'nom'=>$name,
            'prenom'=>$firstName,
            'email'=>$email,
            'telephone'=>$phone,
            'poste'=>$post,
            'salaire'=>$salary,
            'date_embauche'=>$date_of_hire,
            'statut'=>$statut,
            'id'=>$_GET['id']
        ]);
    }catch (PDOException $e) {
        return false;
    }
}

function DeleteEmployer($id){
    try{
        $pdo = obtenirConnexion();
        $stmt = $pdo->prepare('DELETE FROM gestion WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }catch(PDOException $e){
        return false;
    }
}

function obtenirEmployeParId($id) {
    try {
        $pdo = obtenirConnexion();
        $stmt = $pdo->prepare("SELECT * FROM gestion WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log($e->getMessage());
        return false;
    }
}

function ShowNumEmployer(){
    $pdo = obtenirConnexion();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM gestion");
    return $stmt->execute();
}

function getEmployes($recherche, $tri, $statut) {
    $pdo = obtenirConnexion();
    $ordre = "date_embauche DESC";
    if ($tri === 'ancien') {
        $ordre = "date_embauche ASC";
    } elseif ($tri === 'nom') {
        $ordre = "nom ASC";
    }

    $mot = "%" . $recherche . "%";
    if ($statut === 'tous') {
        $stmt = $pdo->prepare("
            SELECT * FROM gestion
            WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR telephone LIKE ? OR poste LIKE ?
            ORDER BY $ordre
        ");
        $stmt->execute([$mot, $mot, $mot, $mot, $mot]);
    } 
    else {
        $stmt = $pdo->prepare("
            SELECT * FROM gestion
            WHERE statu = ?
              AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR telephone LIKE ? OR poste LIKE ?)
            ORDER BY $ordre
        ");
        $stmt->execute([$statut, $mot, $mot, $mot, $mot, $mot]);
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function countEmployes() {
    $pdo = obtenirConnexion();
    $stmt = $pdo->query("SELECT COUNT(*) FROM gestion");
    return (int) $stmt->fetchColumn();
}

function countEmployesParStatut($statut) {
    $pdo = obtenirConnexion();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM gestion WHERE statu = ?");
    $stmt->execute([$statut]);
    return (int) $stmt->fetchColumn();
}
