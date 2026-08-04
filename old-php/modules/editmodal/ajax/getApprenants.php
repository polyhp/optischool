<?php  
require '../../bd.php';  

$date = $_POST['date'];  
$classeId = $_POST['classeId'];  
$idY= $_SESSION['currentY_ID_SETTINGS'];

// Vérifier si on est le matin (avant 12h)  
$isMorning = (date('H') < 12);  

// Vérifier la présence existante  
$query = "SELECT a.IdApprenant, a.NomApprenant, a.PrenomApprenant, i.IdInscription as IdInsc,   
                 p.motif_matin, p.matin AS presence_matin,   
                 p.motif_soir, p.soir AS presence_soir  
          FROM inscription i  
          LEFT JOIN presences p ON i.IdInscription = p.id_inscription AND p.date = :date  
          LEFT JOIN apprenants a ON i.IdApprenant = a.IdApprenant  
          WHERE i.IdClasse = :classeId AND i.AnneeScolaire= '$idY'";  

$stmt = $db->prepare($query);  
$stmt->execute(['date' => $date, 'classeId' => $classeId]);  
$apprenants = $stmt->fetchAll(PDO::FETCH_ASSOC);  

$output = '<div class="table-responsive">';  
$output .= '<table class="table table-bordered table-striped ">';  
$output .= '<thead>';  
$output .= '<tr>';  
$output .= '<th>Nom</th>';  
$output .= '<th>Prénom</th>';  
$output .= '<th>Matin</th>';  

if (!$isMorning) {  
    $output .= '<th>Soir</th>';  
}  

$output .= '</tr>';  
$output .= '</thead>';  
$output .= '<tbody>';  

if (empty($apprenants)) {  
    // Si aucun apprenant n'est trouvé, récupérer tous les apprenants de la classe  
    $query = "SELECT a.IdApprenant, a.NomApprenant, a.PrenomApprenant, i.IdInscription as IdInsc FROM inscription i   
              LEFT JOIN apprenants a ON i.IdApprenant = a.IdApprenant   
              WHERE i.IdClasse = :classeId AND i.AnneeScolaire= '$idY'";  
    $stmt = $db->prepare($query);  
    $stmt->execute(['classeId' => $classeId]);  
    $apprenants = $stmt->fetchAll(PDO::FETCH_ASSOC);  

    foreach ($apprenants as $apprenant) {  
        $output .= '<tr>';  
        $output .= '<td>' . htmlspecialchars($apprenant['NomApprenant']) . '</td>';  
        $output .= '<td>' . htmlspecialchars($apprenant['PrenomApprenant']) . '</td>';  
        $output .= '<td><input type="checkbox" class="presence-matin" data-id="' . $apprenant['IdInsc'] . '" checked> <input type="text" class="motif-matin" data-id="' . $apprenant['IdInsc'] . '" value="" disabled></td>';  

        if (!$isMorning) {  
            $output .= '<td><input type="checkbox" class="presence-soir" data-id="' . $apprenant['IdInsc'] . '" checked> <input type="text" class="motif-soir" data-id="' . $apprenant['IdInsc'] . '" value="" disabled></td>';  
        }  

        $output .= '</tr>';  
    }  
} else {  
    // Traitez les apprenants déjà récupérés  
    foreach ($apprenants as $apprenant) {  
        $presenceMatin = isset($apprenant['presence_matin']) ? $apprenant['presence_matin'] : 1;  
        $motifMatin = isset($apprenant['motif_matin']) ? $apprenant['motif_matin'] : '';  
        
        $checkedMatin = $presenceMatin == 1 ? 'checked' : '';  
        $motifMatinDisabled = $presenceMatin == 1 ? 'disabled' : 'enabled'; // Inversé pour désactiver quand présent
        

        if (!$isMorning) {  
            $presenceSoir = isset($apprenant['presence_soir']) ? $apprenant['presence_soir'] : 1;  
            $motifSoir = isset($apprenant['motif_soir']) ? $apprenant['motif_soir'] : '';  

            $checkedSoir = $presenceSoir == 1 ? 'checked' : '';  
            $motifSoirDisabled = $presenceSoir == 1 ? 'disabled' : 'enabled';  

            $output .= '<tr>';  
            $output .= '<td>' . htmlspecialchars($apprenant['NomApprenant']) . '</td>';  
            $output .= '<td>' . htmlspecialchars($apprenant['PrenomApprenant']) . '</td>';  
            $output .= '<td><input type="checkbox" class="presence-matin" data-id="' . $apprenant['IdInsc'] . '" ' . $checkedMatin . '> <input type="text" class="motif-matin" data-id="' . $apprenant['IdInsc'] . '" value="' . htmlspecialchars($motifMatin) . '" ' . $motifMatinDisabled . '></td>';  

            $output .= '<td><input type="checkbox" class="presence-soir" data-id="' . $apprenant['IdInsc'] . '" ' . $checkedSoir . '> <input type="text" class="motif-soir" data-id="' . $apprenant['IdInsc'] . '" value="' . htmlspecialchars($motifSoir) . '" ' . $motifSoirDisabled . '></td>';  

            $output .= '</tr>';  
        } else {  
            $output .= '<tr>';  
            $output .= '<td>' . htmlspecialchars($apprenant['NomApprenant']) . '</td>';  
            $output .= '<td>' . htmlspecialchars($apprenant['PrenomApprenant']) . '</td>';  
            $output .= '<td><input type="checkbox" class="presence-matin" data-id="' . $apprenant['IdInsc'] . '" ' . $checkedMatin . '> <input type="text" class="motif-matin" data-id="' . $apprenant['IdInsc'] . '" value="' . htmlspecialchars($motifMatin) . '" ' . $motifMatinDisabled . '></td>';  

            $output .= '</tr>';  
        }  
    }  
}  

$output .= '</tbody>';  
$output .= '</table>';  
$output .= '</div>';  

echo $output;  
?>
