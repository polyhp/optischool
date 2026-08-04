<?php
// Inclure la connexion à la base de données
include_once '../../bd.php';  // Connexion à la base de données

// Récupérer les ID des années scolaires depuis l'URL
$currentYearID = $_GET['currentYear'];
$previousYearID = $_GET['previousYear'];

// Récupérer les inscriptions de l'année précédente
$query = "
    SELECT i.IdInscription, i.IdClasse, i.Statut, i.IdApprenant, i.Etat
    FROM inscription i
    WHERE i.AnneeScolaire = ?
";
$stmt = $db->prepare($query);
$stmt->execute([$previousYearID]);
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparer l'insertion de nouvelles lignes pour l'année scolaire courante
foreach ($inscriptions as $inscription) {
    // Vérifier si l'apprenant est déjà inscrit pour l'année scolaire courante
    $queryCheck = "
        SELECT 1 FROM inscription 
        WHERE IdApprenant = ? AND AnneeScolaire = ?
    ";
    $stmtCheck = $db->prepare($queryCheck);
    $stmtCheck->execute([$inscription['IdApprenant'], $currentYearID]);
    $existingInscription = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    // Si l'apprenant est déjà inscrit, on passe à l'apprenant suivant
    if ($existingInscription) {
        continue;  // Apprenant déjà réinscrit, passer à l'itération suivante
    }

    // Récupérer le niveau de l'apprenant via sa classe
    $queryClasse = "SELECT c.IdNiveau FROM classes c WHERE c.IdClasse = ?";
    $stmtClasse = $db->prepare($queryClasse);
    $stmtClasse->execute([$inscription['IdClasse']]);
    $classe = $stmtClasse->fetch(PDO::FETCH_ASSOC);

    // Si on ne trouve pas le niveau, on continue à l'itération suivante
    if (!$classe) continue;

    // Récupérer le montant de l'inscription pour le niveau de l'apprenant
    $queryScolarite = "SELECT FRAIS_INSCRIPTION FROM scolarite WHERE ANNEE_SCOLAIRE_ID = ? AND NIVEAU_ID = ?";
    $stmtScolarite = $db->prepare($queryScolarite);
    $stmtScolarite->execute([$previousYearID, $classe['IdNiveau']]);
    $scolarite = $stmtScolarite->fetch(PDO::FETCH_ASSOC);

    // Si le montant d'inscription n'a pas été trouvé pour le niveau, on passe à l'apprenant suivant
    if (!$scolarite) continue;

    // Calculer la somme des paiements d'inscription effectués par cet apprenant l'année précédente
    $queryPaiements = "
        SELECT SUM(p.MontantPaye) AS totalPaye
        FROM paiement p
        WHERE p.IdInscription = ? AND p.IdTypePaiement = 1 AND p.EstAnnule = 0
    ";
    $stmtPaiements = $db->prepare($queryPaiements);
    $stmtPaiements->execute([$inscription['IdInscription']]);
    $paiement = $stmtPaiements->fetch(PDO::FETCH_ASSOC);

    // Déterminer le statut de l'apprenant pour l'année courante
    if ($paiement['totalPaye'] >= $scolarite['FRAIS_INSCRIPTION'] || $inscription['Statut'] == 'ancien') {
        // Si l'apprenant a payé toute l'inscription ou a déjà un statut ancien, son statut devient ancien
        $statut = 'ancien';
    } else {
        // Sinon, son statut est nouveau
        $statut = 'nouveau';
    }

    // Insérer une nouvelle ligne pour l'année scolaire courante
    $query = "
        INSERT INTO inscription (IdApprenant, IdClasse, AnneeScolaire, Statut, Etat)
        VALUES (?, ?, ?, ?, ?)
    ";
    $stmt = $db->prepare($query);
    $stmt->execute([$inscription['IdApprenant'], $inscription['IdClasse'], $currentYearID, $statut, $inscription['Etat']]);

    // Vous pouvez également insérer les paiements associés si nécessaire
    // Exemple d'ajout de paiement pour la nouvelle inscription (commenté ici car pas demandé)
    /*
    $query = "INSERT INTO paiement (IdInscription, MontantPaye, EstAnnule, IdTypePaiement, AnneeScolaire)
              VALUES (LAST_INSERT_ID(), ?, 0, 1, ?)";
    $stmt = $db->prepare($query);
    $stmt->execute([$paiement['totalPaye'], $currentYearID]);
    */
}

echo "Réactualisation effectuée avec succès.";
?>
