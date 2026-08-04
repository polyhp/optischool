<?php  
require_once "../../bd.php";  
$idY= $_SESSION['currentY_ID_SETTINGS'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données POST
    $date = $_POST['date'];
    $classe_id = $_POST['classe_id'];
    $apprenants = $_POST['apprenants'];

    // Vérifier l'heure actuelle pour déterminer si c'est matin ou soir
    $currentHour = (int)date('H');
    $isMorning = $currentHour < 12; // Considérer comme matin si l'heure est avant midi

    // Vérifier si un enregistrement existe déjà pour cette date et cette classe
    $stmt = $db->prepare("SELECT inscription.IdClasse, date FROM presences,inscription WHERE 
    presences.id_inscription = inscription.IdInscription AND date = :date AND inscription.IdClasse = :classe_id AND inscription.AnneeScolaire='$idY'");
    $stmt->execute(['date' => $date, 'classe_id' => $classe_id]);
    $existingRecord = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si un enregistrement existe, vérifier son ancienneté
    if ($existingRecord) {
        $recordDate = new DateTime($existingRecord['date']);
        $currentDate = new DateTime();

        // Vérifie la différence entre les dates
        $interval = $currentDate->diff($recordDate);
        
        if ($interval->days > 1) {
            echo json_encode(['success' => false, 'message' => "Vous ne pouvez plus modifier les enregistrements pour cette date, car il a été enregistré il y a plus d'un jour."]);
            exit; // Sortir du script si la condition est remplie
        }
    }

    // Préparer la requête d'insertion avec mise à jour en cas de duplicata
    $stmt = $db->prepare("
        INSERT INTO presences (id_inscription, date, matin, soir, motif_matin, motif_soir) 
        VALUES (?, ?, ?, ?, ?, ?) 
        ON DUPLICATE KEY UPDATE 
            matin = VALUES(matin), 
            soir = VALUES(soir), 
            motif_matin = VALUES(motif_matin), 
            motif_soir = VALUES(motif_soir)
    ");

    // Parcourir les apprenants
    foreach ($apprenants as $id_inscription => $data) {
        $matin = ($data['presence_matin'] === 'true') ? 1 : 0;
        $soir = ($data['presence_soir'] === 'true') ? 1 : 0;
        $motif_matin = $data['motif_matin'];
        $motif_soir = $data['motif_soir'];

        if ($isMorning) {
            // Enregistrement uniquement pour le matin
            $stmt->execute([$id_inscription, $date, $matin, null, $motif_matin, null]);
        } else {
            // Enregistrement pour le matin et le soir
            $stmt->execute([$id_inscription, $date, $matin, $soir, $motif_matin, $motif_soir]);
        }
    }

    // Répondre avec succès
    echo json_encode(['success' => true]);
} else {
    // Si la méthode n'est pas POST, répondre avec une erreur
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
