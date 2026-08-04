<?php
// Initialisation des variables
$classeId = isset($_POST['classe']) ? $_POST['classe'] : '';

// Récupérer la liste des classes pour le menu déroulant
$queryClasses = "SELECT IdClasse, LibelleClasse FROM classes ORDER BY LibelleClasse";
$resultClasses = $db->query($queryClasses);

// Récupérer les apprenants et leurs notes pour la classe sélectionnée
$inscriptions = [];
$notes = [];
$typesEvaluationPrimaire = [];
$typesEvaluationSecondaire = [];
$primaryStudents = []; // Pour stocker les apprenants du primaire
$secondaryStudents = []; // Pour stocker les apprenants du secondaire

if (!empty($classeId)) {
    // 1. Récupérer l'IdNiveau de la classe sélectionnée
    $queryNiveau = "
        SELECT IdNiveau
        FROM classes
        WHERE IdClasse = :classeId
    ";
    $stmt = $db->prepare($queryNiveau);
    $stmt->bindParam(':classeId', $classeId, PDO::PARAM_INT);
    $stmt->execute();
    $niveau = $stmt->fetch(PDO::FETCH_ASSOC);
    $idNiveau = $niveau['IdNiveau'] ?? null;

    if ($idNiveau) {
        // 2. Récupérer les types d'évaluation pour le secondaire
        $query_ = "
            SELECT classes.LibelleClasse, niveaux.idcycle, cycle
            FROM classes
            JOIN niveaux ON classes.IdNiveau = niveaux.IdNiveau
            JOIN cycle ON niveaux.idcycle = cycle.idcycle
            WHERE cycle.cycle NOT LIKE '%primaire%' OR cycle.cycle NOT LIKE '%maternelle%'
            AND classes.IdClasse = '$classeId' LIMIT 1
        ";
        $result = $db->query($query_);
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            if ($row) {
                $queryTypesEvaluation = "
                    SELECT t.id_type_evaluation, t.libelle_type_evaluation
                    FROM type_evaluation t
                    JOIN niveaux n ON t.cycles LIKE CONCAT('%', n.idcycle, '%')
                    WHERE n.IdNiveau = :idNiveau AND (t.type = 1 OR t.type = 2)
                ";
                $stmtTypes = $db->prepare($queryTypesEvaluation);
                $stmtTypes->bindParam(':idNiveau', $idNiveau, PDO::PARAM_INT);
                $stmtTypes->execute();
                $typesEvaluationSecondaire = $stmtTypes->fetchAll(PDO::FETCH_ASSOC);
            }
        }

        // 3. Récupérer les types d'évaluation pour le primaire
        $query = "
            SELECT classes.LibelleClasse, niveaux.idcycle, cycle
            FROM classes
            JOIN niveaux ON classes.IdNiveau = niveaux.IdNiveau
            JOIN cycle ON niveaux.idcycle = cycle.idcycle
            WHERE cycle.cycle LIKE '%primaire%' OR cycle.cycle LIKE '%maternelle%'
            AND classes.IdClasse = '$classeId' LIMIT 1
        ";
        $result = $db->query($query);
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            if ($row) {
                $queryTypesEvaluation = "
                    SELECT t.id_type_evaluation, t.libelle_type_evaluation
                    FROM type_evaluation t
                    JOIN niveaux n ON t.cycles LIKE CONCAT('%', n.idcycle, '%')
                    WHERE n.IdNiveau = :idNiveau AND type = 0
                ";
                $stmtTypes = $db->prepare($queryTypesEvaluation);
                $stmtTypes->bindParam(':idNiveau', $idNiveau, PDO::PARAM_INT);
                $stmtTypes->execute();
                $typesEvaluationPrimaire = $stmtTypes->fetchAll(PDO::FETCH_ASSOC);
            }
        }
    }

    // 4. Récupérer les inscriptions pour cette classe
    $queryInscriptions = "
        SELECT i.IdInscription, a.NomApprenant, a.PrenomApprenant
        FROM inscription i
        JOIN apprenants a ON i.IdApprenant = a.IdApprenant
        WHERE i.IdClasse = :classeId AND i.AnneeScolaire = '$idY'
    ";
    $stmtInscriptions = $db->prepare($queryInscriptions);
    $stmtInscriptions->bindParam(':classeId', $classeId, PDO::PARAM_INT);
    $stmtInscriptions->execute();
    $inscriptions = $stmtInscriptions->fetchAll(PDO::FETCH_ASSOC);

    // 5. Récupérer les notes des apprenants pour chaque type d'évaluation
    foreach ($inscriptions as $inscription) {
        $queryNotes = "
        SELECT n.id_note, n.id_type_evaluation, n.note, n.date_note, n.idtempdetail, l.id_lecon, c.libellecours as libelle
        FROM notes n
        JOIN lecon l ON n.id_lecon = l.id_lecon
        JOIN cours c ON l.idcours = c.idcours
        WHERE n.id_inscription = :inscriptionId
        ";
        $stmtNotes = $db->prepare($queryNotes);
        $stmtNotes->bindParam(':inscriptionId', $inscription['IdInscription'], PDO::PARAM_INT);
        $stmtNotes->execute();
        $notes[$inscription['IdInscription']] = $stmtNotes->fetchAll(PDO::FETCH_ASSOC);

        // Vérification de l'appartenance au primaire (idtempdetail = 0)
        $isPrimary = false;
        foreach ($notes[$inscription['IdInscription']] as $note) {
            if ($note['idtempdetail'] == 0) {
                $primaryStudents[] = $inscription;
                $isPrimary = true;
                break;
            }
        }
        if (!$isPrimary) {
            $secondaryStudents[] = $inscription;
        }
    }
}
?>

<style>
/* Style général du tableau */
.custom-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.custom-table th,
.custom-table td {
    padding: 12px;
    text-align: center;
    border: 1px solid #ddd;
}

.custom-table thead {
    background-color: #007bff;
    color: white;
}

.custom-table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

.custom-table tbody tr:nth-child(odd) {
    background-color: #ffffff;
}

.custom-table .spacing {
    height: 20px;
}

.custom-table .student-name {
    font-weight: bold;
    font-size: 18px;
    background-color: #e9ecef;
}

.custom-table .lesson-row td,
.custom-table .general-average td {
    padding: 10px;
}

.custom-table .bold {
    font-weight: bold;
}

.custom-table .final-average {
    font-size: 1.2em;
    background-color: #d4edda;
    color: #155724;
}

.custom-table .student-spacing {
    padding-top: 30px; /* Ajout d'un espace après chaque élève */
}
</style>

<div class="container">
    <h4 class="text-center">Consulter les Notes des Apprenants</h4>

    <!-- Formulaire pour sélectionner la classe -->
    <form method="POST" action="" class="d-flex justify-content-center w-100">
        <div class="d-flex align-items-center gap-3 w-50">
            <div class="form-group mb-0 w-100">
                <select id="classe" name="classe" class="form-control w-100">
                    <option value="">Choisir une classe</option>
                    <?php while ($row = $resultClasses->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?= $row['IdClasse'] ?>" <?= $row['IdClasse'] == $classeId ? 'selected' : '' ?> >
                            <?= htmlspecialchars($row['LibelleClasse']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-50">Voir les Notes</button>
        </div>
    </form>
    <center>
    <a href="modules/gen_bulletin.php?classe_id=" target="_blank" class="btn btn-success">Télécharger Tout les bulletins</a>                
    </center>

    <?php if (!empty($classeId)): ?>
    <!-- Tableau personnalisé -->
    <table class="custom-table mt-3">
        <thead>
            <tr>
                <th class="header-cell">Leçon / Evaluation</th>
                <?php 
                // Déterminer les types d'évaluation à afficher
                $typesEvaluation = !empty($primaryStudents) ? $typesEvaluationPrimaire : $typesEvaluationSecondaire;
                foreach ($typesEvaluation as $typeEval): ?>
                    <th class="header-cell"><?= htmlspecialchars($typeEval['libelle_type_evaluation']) ?></th>
                <?php endforeach; ?>
                <th class="header-cell">Moyenne</th>
            </tr>
        </thead>
        <tbody>




















        
          <!-- Affichage des étudiants du primaire -->
<?php foreach ($primaryStudents as $inscription): ?>
    <tr class="student-row">
        <td colspan="<?= count($typesEvaluation) + 2 ?>" class="student-name">
            <?= htmlspecialchars($inscription['NomApprenant']) ?> <?= htmlspecialchars($inscription['PrenomApprenant']) ?>
        </td>
    </tr>

    <?php
    // Initialisation de variables pour la moyenne générale de l'étudiant
    $totalMoyenneGenerale = 0;
    $totalLeconCount = 0;

    // Récupérer les leçons associées à l'étudiant
    $lessons = [];
    foreach ($notes[$inscription['IdInscription']] as $note) {
        $lessons[$note['id_lecon']] = $note['libelle'];
    }

    // Affichage des leçons pour l'étudiant
    foreach ($lessons as $lessonId => $lessonName): ?>
        <tr class="lesson-row">
            <td><?= htmlspecialchars($lessonName) ?></td>
            
            <?php
            $sum = 0;
            $count = 0;
            $allNotesAvailable = true;

            // Calcul de la moyenne pour chaque leçon, en prenant en compte les différents types d'évaluation
            foreach ($typesEvaluation as $typeEval):
                $notesForLessonAndEval = array_filter($notes[$inscription['IdInscription']], function($note) use ($lessonId, $typeEval) {
                    return $note['id_lecon'] == $lessonId && $note['id_type_evaluation'] == $typeEval['id_type_evaluation'];
                });

                // Si des notes existent pour cette leçon et ce type d'évaluation
                if (count($notesForLessonAndEval) > 0) {
                    $evalSum = 0;
                    $evalCount = 0;
                    foreach ($notesForLessonAndEval as $note) {
                        $evalSum += $note['note'];
                        $evalCount++;
                    }
                    $average = $evalSum / $evalCount;
                    echo "<td>" . number_format($average, 2) . "</td>";
                    $sum += $average;
                    $count++;
                } else {
                    echo "<td>Aucune note</td>";
                    $allNotesAvailable = false;
                }
            endforeach;

            // Calcul de la moyenne pour la leçon
            $averageForLesson = ($count > 0) ? number_format($sum / $count, 2) : 'Incomplète';
            echo "<td>" . $averageForLesson . "</td>";

            // Si toutes les notes sont disponibles, on inclut la leçon dans la moyenne générale
            if ($allNotesAvailable && $count > 0) {
                $totalMoyenneGenerale += $sum / $count;
                $totalLeconCount++;
            }
            ?>
        </tr>
    <?php endforeach; ?>

    <!-- Moyenne générale -->
    <tr class="general-average">
        <td colspan="<?= count($typesEvaluation) - 2 ?>" class="bold">MOYENNE GENERALE</td>
        <td colspan="2"></td>
        <td class="final-average">
            <?php
            // Calcul de la moyenne générale de l'étudiant
            $averageGeneral = ($totalLeconCount > 0) ? number_format($totalMoyenneGenerale / $totalLeconCount, 2) : 'Incomplète';
            echo $averageGeneral;
            ?>
        </td>
    </tr>
<?php endforeach; ?>


 b n    

















 <?php foreach ($secondaryStudents as $inscription): ?>
    <tr class="student-row student-spacing">
        <td colspan="<?= count($typesEvaluation) + 2 ?>" class="student-name">
            <?= htmlspecialchars($inscription['NomApprenant']) ?> <?= htmlspecialchars($inscription['PrenomApprenant']) ?>
        </td>
    </tr>

    <?php
    // Initialisation des variables pour la moyenne générale
    $totalMoyenneGenerale = 0;
    $totalLeconCount = 0;
    
    // Récupérer les leçons pour l'étudiant
    $lessons = [];
    foreach ($notes[$inscription['IdInscription']] as $note) {
        $lessons[$note['id_lecon']] = $note['libelle']; 
    }

    // Affichage des leçons
    foreach ($lessons as $lessonId => $lessonName): ?>
        <tr class="lesson-row">
            <td><?= htmlspecialchars($lessonName) ?></td>

            <?php
            $sumInterrogations = 0;
            $countInterrogations = 0;
            $sumDevoirs = 0;
            $countDevoirs = 0;
            $allNotesAvailable = true;


            // Parcours de chaque type d'évaluation (Interrogations et Devoirs)
            foreach ($typesEvaluation as $typeEval):
                // Filtrer les notes pour cette leçon et ce type d'évaluation
                $notesForLessonAndEval = array_filter($notes[$inscription['IdInscription']], function($note) use ($lessonId, $typeEval) {
                    return $note['id_lecon'] == $lessonId && $note['id_type_evaluation'] == $typeEval['id_type_evaluation'];
                });

                if (count($notesForLessonAndEval) > 0) {
                    $evalSum = 0;
                    $evalCount = 0;
                    foreach ($notesForLessonAndEval as $note) {
                        $evalSum += $note['note'];
                        $evalCount++;
                    }

                    // Modifier la logique ici pour correspondre aux types d'évaluation (si l'ID est 4, c'est une interrogation)
                    if ($typeEval['id_type_evaluation'] == 4) {  // ID pour INTERROGATION
                        $sumInterrogations += $evalSum;
                        $countInterrogations += $evalCount;
                    }
                    elseif ($typeEval['id_type_evaluation'] == 2 || $typeEval['id_type_evaluation'] == 5) { // ID pour DEVOIR
                        $sumDevoirs += $evalSum;
                        $countDevoirs += $evalCount;
                    }

                    // Affichage de la moyenne pour chaque type d'évaluation
                    echo "<td>" . number_format($evalSum / $evalCount, 2) . "</td>";
                } else {
                    echo "<td>Aucune note</td>";
                    $allNotesAvailable = false;
                }
            endforeach;

    
            // Calcul de la moyenne pour cette leçon
            $averageForLesson = 'Incomplète';
            if ($countInterrogations > 0) {
                // Calcul de la moyenne des interrogations
                $moyenneInterrogations = $sumInterrogations / $countInterrogations;
            } else {
                $moyenneInterrogations = 0; // Pas de notes d'interrogation
            }

            if ($countDevoirs > 0) {
                // Calcul de la moyenne des devoirs
                $moyenneDevoirs = $sumDevoirs / $countDevoirs;
            } else {
                $moyenneDevoirs = 0; // Pas de notes de devoir
            }

            // Calcul de la moyenne finale en appliquant la formule
            if ($countInterrogations > 0 || $countDevoirs > 0) {
                $averageForLesson = ($moyenneInterrogations + $moyenneDevoirs) / (1 + $countDevoirs);
                $averageForLesson = number_format($averageForLesson, 2);
            }

            echo "<td>" . $averageForLesson . "</td>";

            // Si toutes les notes sont disponibles, on ajoute cette leçon à la moyenne générale
            if ($countInterrogations > 0 || $countDevoirs > 0) {
                $totalMoyenneGenerale += $averageForLesson;
                $totalLeconCount++;
            }
            ?>
        </tr>
    <?php endforeach; ?>

    <!-- Moyenne générale -->
    <tr class="general-average">
        <td colspan="<?= count($typesEvaluation)+1 ?>" class="bold">MOYENNE GENERALE</td>
        <td class="final-average">
            <?php
            // Calcul de la moyenne générale
            $averageGeneral = ($totalLeconCount > 0) ? number_format($totalMoyenneGenerale / $totalLeconCount, 2) : 'Incomplète';
            echo $averageGeneral;
            ?>
        </td>
    </tr>
<?php endforeach; ?>


        </tbody>
    </table>
    <div class="text-center mt-4">
          <a href="modules/gen_bulletin.php?classe_id=<?= $classeId ?>" target="_blank" class="btn btn-success">Télécharger le bulletin PDF</a>
        </div>
    <?php endif; ?>
</div>
