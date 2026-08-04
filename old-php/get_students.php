<?php
require_once "bd.php";

if (isset($_GET['classe'])) {
    $classe = $_GET['classe'];
    $date_jour = $_GET['dateP']; // Date du jour
    $idY= $_SESSION['currentY_ID_SETTINGS'];    
    // Vérifier s'il existe des enregistrements pour la classe et la date du jour
    $checkStmt = $db->prepare("
        SELECT COUNT(*) AS count 
        FROM presences 
        WHERE date = :date_jour AND id_inscription IN (
            SELECT IdApprenant 
            FROM inscription 
            WHERE IdClasse = :classe AND
            inscription.AnneeScolaire= :an
        )
    "); 
    $checkStmt->execute(['date_jour' => $date_jour, 'classe' => $classe, 'an'=>$idY]);
    $presenceExists = $checkStmt->fetchColumn() > 0;

    // Requête pour récupérer les étudiants de la classe avec leur présence pour la date du jour
    $stmt = $db->prepare("
        SELECT 
            apprenants.IdApprenant AS Idappr,
            NomApprenant,
            PrenomApprenant,
            p.matin_present,
            p.soir_present
        FROM 
            inscription
        JOIN 
            apprenants ON inscription.IdApprenant = apprenants.IdApprenant
        LEFT JOIN 
            presences p ON inscription.IdApprenant = p.id_inscription AND p.date = :date_jour
        WHERE 
            inscription.IdClasse = :classe AND inscription.AnneeScolaire= :an
        ORDER BY 
            NomApprenant ASC
    ");

    $stmt->execute(['date_jour' => $date_jour, 'classe' => $classe, 'an'=>$idY]);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Générer la liste des étudiants avec les checkboxes
    if ($students) {
        echo '<table class="table table-bordered table-thead">';
        echo '<thead><tr><th>Étudiant</th><th>Présent matin</th><th>Présent soir</th></tr></thead>';
        echo '<tbody>';
        foreach ($students as $student) {
            echo '<tr>';
            // Champ caché pour inclure l'ID de chaque étudiant
            echo '<input type="hidden" name="etudiant_id[]" value="' . htmlspecialchars($student['Idappr']) . '">';
            echo '<td>' . htmlspecialchars($student['NomApprenant']) . ' ' . htmlspecialchars($student['PrenomApprenant']) . '</td>';
            
            // Case à cocher pour la présence le matin
            $checked_matin = $presenceExists ? ($student['matin_present'] == 1 ? 'checked' : '') : 'checked';
            echo '<td><input type="checkbox" name="present_matin[' . htmlspecialchars($student['Idappr']) . ']" class="presenceCheckbox" ' . $checked_matin . ' onclick="checkAbsence(this, \'matin\')"></td>';
            
            // Case à cocher pour la présence le soir
            $checked_soir = $presenceExists ? ($student['soir_present'] == 1 ? 'checked' : '') : 'checked';
            echo '<td><input type="checkbox" name="present_soir[' . htmlspecialchars($student['Idappr']) . ']" class="presenceCheckbox" ' . $checked_soir . ' onclick="checkAbsence(this, \'soir\')"></td>';
            
            echo '</tr>';
        }
        echo '</tbody></table>';
    } else {
        echo '<p>Aucun étudiant trouvé pour cette classe.</p>';
    }
}
?>

<script>
function checkAbsence(checkbox, time) {
    if (!checkbox.checked) {
        $('#motifModal').modal('show');
        // Stocker la case à cocher actuelle et le moment (matin/soir) pour l'utiliser lors de l'enregistrement du motif
        window.currentCheckbox = checkbox;
        window.currentTime = time;
    }
}
</script>
