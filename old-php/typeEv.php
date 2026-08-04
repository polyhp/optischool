<?php
require_once('header.php');
$headerMenu1 = "Paramètres"; 
$headerMenu2 = "Type Evaluation";
require "headerMenu.php"; 


if (isset($_POST['submit_ev'])) {
    $libellecours = $_POST['libelleev'];
    $typecours = $_POST['type'];    
    $cycles = $_POST['cycle'];  // Tableau des cycles sélectionnés

    // Vérification si le type d'évaluation existe déjà
    $query = $db->prepare("SELECT * FROM type_evaluation WHERE libelle_type_evaluation = ?");
    $query->execute([$libellecours]);

    if ($query->rowCount() == 0) {
        // Si le type d'évaluation n'existe pas, on l'ajoute
        $insert = $db->prepare("INSERT INTO type_evaluation (libelle_type_evaluation,type) VALUES (?,?)");
        $insert->execute([$libellecours,$typecours]);

        // Récupérer l'ID du type d'évaluation récemment inséré
        $typeEvalId = $db->lastInsertId();

        // Convertir le tableau des cycles en chaîne séparée par des tirets
        $cyclesString = implode('-', $cycles);

        // Mise à jour du type d'évaluation avec les cycles sélectionnés
        $updateCycles = $db->prepare("UPDATE type_evaluation SET cycles = ? WHERE id_type_evaluation = ?");
        $updateCycles->execute([$cyclesString, $typeEvalId]);

        echo "<script>alert('Le type d\'évaluation a été ajouté avec succès.');</script>";
    } else {
        // Si le type d'évaluation existe déjà, on affiche un message
        echo "<script>alert('Ce type d\'évaluation existe déjà !');</script>";
    }
}




// Traitement de la mise à jour d'un cours
if (isset($_POST['edit_ev'])) {
    $id = $_POST['edit_ev'];
    
    // On récupère les données du type à modifier
    $query = $db->prepare("SELECT * FROM type_evaluation WHERE id_type_evaluation = ?");
    $query->execute([$id]);
    $course = $query->fetch(PDO::FETCH_ASSOC);
    
    if ($course) {
        $newLibelle = $_POST['edit_libelle'];  // Modifier la valeur du libellé
        $update = $db->prepare("UPDATE type_evaluation SET libelle_type_evaluation = ? WHERE id_type_evaluation = ?");
        $update->execute([$newLibelle, $id]);

        echo "<script>alert('Le type d\'évaluation a été mis à jour avec succès.'); window.location.href='';</script>";
    }
}

// Traitement de la suppression d'un cours
if (isset($_POST['delete_course'])) { 
    $id = $_POST['delete_course'];
    $delete = $db->prepare("DELETE FROM type_evaluation WHERE id_type_evaluation = ?");
    $delete->execute([$id]);
}

// Récupération des types d'évaluation pour l'affichage des boutons
$query = $db->query("SELECT * FROM type_evaluation");

$courses = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<style>
    body {
        font-family: Arial, sans-serif;
    }
    .course-form {
        max-width: 500px;
        margin: 20px auto;
        padding: 10px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .course-item {
        background-color: #FFFFEF;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }
    .course-item h5 {
        flex-grow: 1;
        margin: 0;
        font-size: 16px;
    }
    .icon-button {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    .icon-button button {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
    }
    .icon-button i {
        font-size: 18px;
    }
</style>

<div class="card col-12 col-md-11 mx-auto" style="border:2px solid #0d6efd">
    <div class="card-header d-flex bg-primary" style="justify-content:center;">
        <h2 class="text-white">Type d'Evaluations</h2>
    </div>
    <div class="card-body">
        <!-- Formulaire d'ajout de type d'évaluation -->
        <div class="course-form">
            <h4 class="text-center mb-1">Ajouter un Type d'Evaluation</h4>
            <form action="" method="POST">
                <div class="mb-3 d-flex gap-3">
                    <input type="text" placeholder="Libelle" class="form-control" id="libelleev" name="libelleev" required>
                    <select name="type" id="type" class="form-control" required>
                    <option value="">Selectionner type</option>
                      <option value="1">INTERROGATION</option>
                      <option value="2">DEVOIR</option>
                      <option value="0">PRIMAIRE</option>
                    </select>
                </div>

                <!-- Sélection des Cycles (Multiple) -->
                <div class="mb-3">
                    <label for="cycle" class="form-label">Choisir un ou plusieurs Cycles</label>
                    <select id="cycle" name="cycle[]" class="form-control" multiple required>
                        <option value="">Sélectionner un ou plusieurs cycles</option>
                        <?php
                        // Récupérer les cycles disponibles
                        $query = $db->query("SELECT idcycle, cycle FROM cycle ORDER BY cycle");
                        while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='".$row['idcycle']."'>".$row['cycle']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" name="submit_ev" class="btn btn-primary w-100">Enregistrer</button>
            </form>
        </div>

        <!-- Liste des types d'évaluations -->
        <div class="container mt-4">
            <h3 class="text-center mb-4">Liste des Types d'Evaluations</h3>
            <div class="row">
                <?php foreach ($courses as $course): ?>
                    <div class="col-12 col-md-3">
                        <div class="course-item">
                            <!-- Affichage du libellé du type d'évaluation -->
                            <h5 class="text-center"><?php echo htmlspecialchars($course['libelle_type_evaluation']); ?></h5>

                            <!-- Icones pour Modifier et Supprimer -->
                            <div class="icon-button">
                                <!-- Bouton Modifier -->
                                <button type="button" data-bs-toggle="modal" 
                                    data-bs-target="#editModal<?php echo $course['id_type_evaluation']; ?>" 
                                    title="Modifier">
                                    <i class="fas fa-edit text-primary"></i>
                                </button>

                                <!-- Formulaire de suppression -->
                                <form action="" method="POST">
                                    <input type="hidden" name="delete_course" value="<?php echo $course['id_type_evaluation']; ?>">
                                    <button type="submit" title="Supprimer">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal de modification -->
                    <div class="modal fade" id="editModal<?php echo $course['id_type_evaluation']; ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Modifier Type d'Evaluation</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="POST">
                                        <input type="hidden" name="edit_ev" value="<?php echo $course['id_type_evaluation']; ?>">
                                        <div class="mb-3">
                                            <label for="edit-libelle" class="form-label">Libellé</label>
                                            <input type="text" class="form-control" id="edit-libelle" name="edit_libelle" value="<?php echo $course['libelle_type_evaluation']; ?>" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">Modifier</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>
        </div>






// <?php
// // Récupérer la liste des temps avant tout traitement
// $query = "SELECT * FROM temp";
// $stmt = $db->query($query);
// $temps = $stmt->fetchAll(PDO::FETCH_ASSOC);

// // Traitement du formulaire pour la sélection de la période (temp)
// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     // Vérification de la sélection d'un temp
//     if (isset($_POST['temp'])) {
//         $selectedTemp = $_POST['temp'];

//         try {
//             // Démarrer une transaction pour garantir la cohérence des données
//             $db->beginTransaction();

//             // Réinitialiser tous les autres choix de temp à 0
//             $updateQuery = "UPDATE temp SET choose = 0";
//             $db->exec($updateQuery);

//             // Mettre à jour le champ 'choose' pour la période sélectionnée
//             $updateSelectedQuery = "UPDATE temp SET choose = 1 WHERE idtemp = :idtemp";
//             $stmt = $db->prepare($updateSelectedQuery);
//             $stmt->bindParam(':idtemp', $selectedTemp, PDO::PARAM_INT);
//             $stmt->execute();

//             // Valider la transaction
//             $db->commit();

//             echo '<div class="alert alert-success mt-3">Période mise à jour avec succès.</div>';
//         } catch (PDOException $e) {
//             // En cas d'erreur, annuler la transaction
//             $db->rollBack();
//             echo '<div class="alert alert-danger mt-3">Erreur lors de la mise à jour de la période : ' . $e->getMessage() . '</div>';
//         }
//     }

//     // Vérification de la sélection d'un tempdetail
//     foreach ($temps as $row) {
//         $tempId = $row['idtemp'];
//         if (isset($_POST['tempdetail' . $tempId])) {
//             $selectedTempDetail = $_POST['tempdetail' . $tempId];

//             try {
//                 // Démarrer une transaction pour garantir la cohérence des données
//                 $db->beginTransaction();

//                 // Réinitialiser tous les autres choix de tempdetails à 0 pour ce temp
//                 $updateQuery = "UPDATE tempdetail SET choose = 0 WHERE idtemp = :idtemp";
//                 $stmt = $db->prepare($updateQuery);
//                 $stmt->bindParam(':idtemp', $tempId, PDO::PARAM_INT);
//                 $stmt->execute();

//                 // Mettre à jour le champ 'choose' pour le tempdetail sélectionné
//                 $updateSelectedQuery = "UPDATE tempdetail SET choose = 1 WHERE idtempdetail = :idtempdetail";
//                 $stmt = $db->prepare($updateSelectedQuery);
//                 $stmt->bindParam(':idtempdetail', $selectedTempDetail, PDO::PARAM_INT);
//                 $stmt->execute();

//                 // Valider la transaction
//                 $db->commit();

//                 echo '<div class="alert alert-success mt-3">TempDetail mis à jour avec succès.</div>';
//             } catch (PDOException $e) {
//                 // En cas d'erreur, annuler la transaction
//                 $db->rollBack();
//                 echo '<div class="alert alert-danger mt-3">Erreur lors de la mise à jour du TempDetail : ' . $e->getMessage() . '</div>';
//             }
//         }
//     }
// }

// // Affichage de la carte pour définir la période
// echo '
// <div class="card col-12 col-md-11 mx-auto mt-5" style="border:2px solid #0d6efd">
//     <div class="card-header d-flex bg-primary" style="justify-content:center;">
//         <h4 class="text-white">DEFINIR PERIODE</h4>
//     </div>
//     <div class="card-body" id="return">
//         <form method="POST" action="#return">
//             <div class="form-group">
//                 <label for="temps">Choisissez une période :</label><br>';

// // Affichage des périodes (temp)
// foreach ($temps as $row) {
//     $tempId = $row['idtemp'];
//     $tempLibelle = $row['libelletemp'];
//     // Si le champ 'choose' est égal à 1, on coche la période par défaut
//     $checked = $row['choose'] == 1 ? 'checked' : '';
//     echo '<div class="form-check form-check-inline">
//             <input class="form-check-input" type="radio" name="temp" id="temp' . $tempId . '" value="' . $tempId . '" ' . $checked . '>
//             <label class="form-check-label" for="temp' . $tempId . '">
//                 ' . $tempLibelle . '
//             </label>
//         </div>';
// }

// echo '
// <button type="submit" class="btn btn-primary mt-3">Enregistrer</button>
//             </div>
//         </form>
//     </div>
// </div>';

// // Affichage des `tempdetails` pour chaque `temp` avec `choose = 1`
// foreach ($temps as $row) {
//     $tempId = $row['idtemp'];
//     $tempLibelle = $row['libelletemp'];
    
//     // Récupérer les `tempdetails` pour ce `temp`
//     $queryTempDetails = "SELECT * FROM tempdetail WHERE idtemp = :idtemp";
//     $stmtTempDetails = $db->prepare($queryTempDetails);
//     $stmtTempDetails->bindParam(':idtemp', $tempId, PDO::PARAM_INT);
//     $stmtTempDetails->execute();
//     $tempDetails = $stmtTempDetails->fetchAll(PDO::FETCH_ASSOC);

//     if ($row['choose'] == 1) {
//         // Affichage des détails associés à cette `temp`
//         echo '
//         <div class="card col-12 col-md-11 mx-auto mt-5" style="border:2px solid #0d6efd">
//             <div class="card-header d-flex bg-info" style="justify-content:center;" id="return2">
//                 <h4 class="text-white">Periode courante : ' . $tempLibelle . '</h4>
//             </div>
//             <div class="card-body">
//                 <form method="POST" action="#return2">';

//         foreach ($tempDetails as $detail) {
//             $tempDetailId = $detail['idtempdetail'];
//             $tempDetailLibelle = $detail['libelletempdetail'];
//             $checked = $detail['choose'] == 1 ? 'checked' : '';
            
//             // Affichage de chaque tempdetail
//             echo '<div class="form-check form-check-inline">
//                     <input class="form-check-input" type="radio" name="tempdetail' . $tempId . '" id="tempdetail' . $tempDetailId . '" value="' . $tempDetailId . '" ' . $checked . '>
//                     <label class="form-check-label" for="tempdetail' . $tempDetailId . '">
//                         ' . $tempDetailLibelle . '
//                     </label>
//                 </div>
//                 ';
//         }

//         echo '
//         <button type="submit" class="btn btn-primary mt-3">Enregistrer</button>        
//                 </form>
//             </div>
//         </div>';
//     }
// }
// ?>











    </div>
</div>

<?php require_once('footer.php'); ?>
