<?php

        $query = "SELECT * FROM temp WHERE choose=1 LIMIT 1";
        $stmt = $db->query($query);
        $temps = $stmt->fetchAll(PDO::FETCH_ASSOC);
        //$tempId=$temps[0]['idtemp'];
    
        $queryTempDetails = "SELECT * FROM tempdetail WHERE idtemp = :idtemp and choose=1 LIMIT 1";
        $stmtTempDetails = $db->prepare($queryTempDetails);
        $stmtTempDetails->bindParam(':idtemp', $tempId, PDO::PARAM_INT);
        $stmtTempDetails->execute();
        $tempDetails = $stmtTempDetails->fetchAll(PDO::FETCH_ASSOC);
        $IdtempDetails = $tempDetails[0]['idtempdetail'];
        $libelletempDetails = $tempDetails[0]['libelletempdetail'];        

if (isset($_POST['submit']) && !empty($_POST['note'])) {

    // Traiter les notes soumises
    $notes = $_POST['note'];
    $typeEvaluation = $_POST['type_evaluation'];
    $classeId = $_POST['classe'];
    $leconId = $_POST['lecon']; // Leçon choisie

    // Vérifier si leçon et classe sont bien définis
    if (empty($classeId) || empty($leconId)) {
        echo "Veuillez sélectionner une classe et une leçon.";
        exit;
    }

    // Boucler sur chaque note
    foreach ($notes as $inscriptionId => $note) {
        if (!empty($note)) {
            // 1. Vérifier si une note existe déjà pour cet apprenant (id_inscription), type d'évaluation et leçon
            $queryCheck = "SELECT id_note FROM notes WHERE id_inscription = :inscriptionId AND id_lecon = :leconId AND id_type_evaluation = :typeEvaluation AND idtempdetail='$IdtempDetails'";
            $stmtCheck = $db->prepare($queryCheck);
            $stmtCheck->bindParam(':inscriptionId', $inscriptionId, PDO::PARAM_INT);
            $stmtCheck->bindParam(':leconId', $leconId, PDO::PARAM_INT);
            $stmtCheck->bindParam(':typeEvaluation', $typeEvaluation, PDO::PARAM_INT);
            $stmtCheck->execute();
            $existingNote = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            // 2. Si la note existe, on la met à jour
            if ($existingNote) {
                $queryUpdate = "UPDATE notes SET note = :note, date_note = NOW() WHERE id_note = :idNote";
                $stmtUpdate = $db->prepare($queryUpdate);
                $stmtUpdate->bindParam(':note', $note, PDO::PARAM_STR);
                $stmtUpdate->bindParam(':idNote', $existingNote['id_note'], PDO::PARAM_INT);
                $stmtUpdate->execute();
            } else {
                // 3. Si la note n'existe pas, on l'insère
                $queryInsert = "INSERT INTO notes (id_type_evaluation, id_inscription, id_lecon, note, date_note, id_classe, idtempdetail)
                                VALUES (:typeEvaluation, :inscriptionId, :leconId, :note, NOW(), :classeId, :idtd)";
                $stmtInsert = $db->prepare($queryInsert);
                $stmtInsert->bindParam(':typeEvaluation', $typeEvaluation, PDO::PARAM_INT);
                $stmtInsert->bindParam(':inscriptionId', $inscriptionId, PDO::PARAM_INT);
                $stmtInsert->bindParam(':leconId', $leconId, PDO::PARAM_INT);  // ID de la leçon
                $stmtInsert->bindParam(':note', $note, PDO::PARAM_STR);
                $stmtInsert->bindParam(':classeId', $classeId, PDO::PARAM_INT);  // ID de la classe
                $stmtInsert->bindParam(':idtd', $IdtempDetails, PDO::PARAM_INT);  // ID de la periode              
                $stmtInsert->execute();
            }
        }
    }

    // Afficher un message de succès ou de redirection
    echo "Les notes ont été enregistrées avec succès.";
}
?>

<div class="card col-12 col-md-12 mx-auto" style="border:2px solid #0d6efd"  >
    <div class="card-header d-flex bg-primary gap-5" style="justify-content:center;">
        <h2 class="text-white">SECONDAIRE</h2>
        <h2><span class="bg-white text-dark p-2"><?php echo $libelletempDetails; ?></span> </h2>
    </div>
    <div class="card-body">
        <form action="#notesec" method="POST" >

            <!-- Sélection de la classe -->
            <div class="d-flex">
                <div class="form-group col-6">
                    <label for="classe">Choisir la Classe</label>
                    <select id="classe_sec" name="classe" class="form-control">
                        <option value="">Sélectionner la classe</option>
                        <?php
                         // Requête SQL pour récupérer uniquement les classes dont le cycle ne correspond pas à "primaire" ou "maternelle"
                            $query = "
                            SELECT classes.IdClasse, classes.LibelleClasse, niveaux.idcycle 
                            FROM classes
                            JOIN niveaux ON classes.IdNiveau = niveaux.IdNiveau
                            JOIN cycle ON niveaux.idcycle = cycle.idcycle
                            WHERE cycle.cycle NOT LIKE '%primaire%' AND cycle.cycle NOT LIKE '%maternelle%'
                            ORDER BY classes.LibelleClasse
                            ";
                            $result = $db->query($query);
                            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='".$row['IdClasse']."' data-cycle='".$row['idcycle']."'>".$row['LibelleClasse']."</option>";
                            }

                        ?>
                    </select>
                </div>

                <!-- Sélection du type d'évaluation (caché pour le primaire) -->
<div class="form-group col-6" id="evaluation-section">
    <label for="type_evaluation">Type d'Évaluation</label>
    <select id="type_evaluation_sec" name="type_evaluation" class="form-control" required disabled>
        <option value="">Selectionner</option>
        <?php
        // Récupérer les types d'évaluations disponibles pour le secondaire
        $query = "SELECT id_type_evaluation, libelle_type_evaluation, cycles FROM type_evaluation";
        $result = $db->query($query);
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            echo "<option value='".$row['id_type_evaluation']."' data-cycles='".$row['cycles']."'>".$row['libelle_type_evaluation']."</option>";
        }
        ?>
    </select>
</div>


            </div>

            <!-- Sélection de la leçon -->
            <div class="form-group">
                <label for="lecon">Choisir la Leçon</label>
                <select id="lecon_sec" name="lecon" class="form-control" required>
                    <option value="">Sélectionner une leçon</option>
                    <!-- Les options seront mises à jour dynamiquement -->
                </select>
            </div>

            <!-- Liste des inscriptions (élèves) -->
            <div id="inscriptions-list_sec">
                <!-- Les inscriptions seront affichées ici après avoir sélectionné la classe -->
            </div>

            <!-- Bouton d'envoi -->
            <div class="form-group">
                <button type="submit" name="submit" class="btn btn-primary">Enregistrer les Notes</button>
            </div>
        </form>
    </div>
</div>

<script>
// Code JavaScript pour gérer la sélection de classe et mettre à jour la liste des élèves, leçons, et remplir les notes existantes

document.getElementById('classe_sec').addEventListener('change', function() {
    var classeId = this.value;
    var cycleId = this.options[this.selectedIndex].getAttribute('data-cycle');

    console.log("Classe sélectionnée : " + classeId);
    console.log("Cycle de la classe : " + cycleId);

    // Vérifier si une classe a été sélectionnée
    if (classeId != "") {
        // Activer le champ de type d'évaluation
        document.getElementById('type_evaluation_sec').disabled = false;

        // Requête AJAX pour récupérer les inscriptions et les leçons de cette classe
        fetch("modules/ajax/get_inscription_sec.php?classe=" + classeId)
            .then(response => response.json())
            .then(data => {
                console.log("Réponse de l'API reçue :", data); // Vérifier la réponse de l'API

                let inscriptionsList = document.getElementById('inscriptions-list_sec');
                let leconSelect = document.getElementById('lecon_sec');
                let typeEvaluationSelect = document.getElementById('type_evaluation_sec');

                inscriptionsList.innerHTML = ""; // Réinitialiser la liste des inscriptions
                leconSelect.innerHTML = "<option value=''>Sélectionner une leçon</option>"; // Réinitialiser la liste des leçons
                
                // Afficher les apprenants
                data.inscriptions.forEach(function(inscription) {
                    console.log("Ajout de l'apprenant : ", inscription); // Vérifier l'apprenant
                    let noteField = `<div class="form-group">
                                        <label for="note_${inscription.IdInscription}">${inscription.NomApprenant} ${inscription.PrenomApprenant}</label>
                                        <input type="number" step="0.1" name="note[${inscription.IdInscription}]" class="form-control" id="note_${inscription.IdInscription}">
                                      </div>`;
                    inscriptionsList.innerHTML += noteField;
                });

                // Mettre à jour la liste des leçons
                data.lecons.forEach(function(lecon) {
                    console.log("Ajout de la leçon : ", lecon); // Vérifier la leçon
                    let option = `<option value="${lecon.id_lecon}">${lecon.libellecours} (Coef: ${lecon.coef})</option>`;
                    leconSelect.innerHTML += option;
                });

                // Filtrer les types d'évaluation en fonction du cycle de la classe
                let allTypes = typeEvaluationSelect.querySelectorAll('option');
                allTypes.forEach(function(option) {
                    // Récupérer l'attribut 'data-cycles'
                    let cycles = option.getAttribute('data-cycles');
                    
                    // Vérifier si 'data-cycles' existe et n'est pas null
                    if (cycles) {
                        cycles = cycles.split('-'); // Diviser la chaîne en fonction du tiret
                        console.log("Cycles disponibles pour cette évaluation : ", cycles); // Vérifier les cycles de chaque type d'évaluation

                        // Vérifier si le cycle de la classe est dans la liste des cycles de cette évaluation
                        if (!cycles.includes(cycleId)) {
                            console.log("Masquer le type d'évaluation : ", option.textContent); // Si le cycle ne correspond pas, afficher ce message
                            option.style.display = 'none'; // Masquer les options qui ne correspondent pas au cycle
                        } else {
                            console.log("Afficher le type d'évaluation : ", option.textContent); // Si le cycle correspond, afficher ce message
                            option.style.display = 'block'; // Afficher celles qui correspondent
                        }
                    } else {
                        // Si 'data-cycles' n'est pas défini, on peut décider de masquer l'option ou de la laisser visible
                        console.log("Aucun cycle défini pour cette évaluation :", option.textContent);
                        option.style.display = 'none'; // Par défaut, masquer l'option si elle n'a pas de cycles définis
                    }
                });

            })
            .catch(error => {
                console.error("Erreur AJAX :", error); // Si une erreur AJAX se produit
            });
    } else {
        // Désactiver le champ de type d'évaluation si aucune classe n'est sélectionnée
        document.getElementById('type_evaluation_sec').disabled = true;
        document.getElementById('inscriptions-list_sec').innerHTML = "";
        document.getElementById('lecon_sec').innerHTML = "<option value=''>Sélectionner la leçon</option>";
    }
});

// Lorsqu'une leçon ou un type d'évaluation est sélectionné, vérifier si des notes existent
document.getElementById('lecon_sec').addEventListener('change', function() {
    var leconId = this.value;
    var typeEvaluationId = document.getElementById('type_evaluation_sec').value;
    var classeId = document.getElementById('classe_sec').value;

    // Vérifier si tous les champs sont remplis
    if (classeId && typeEvaluationId && leconId) {
        // Requête AJAX pour vérifier si des notes existent déjà pour cette combinaison
        fetch(`modules/ajax/check_existing_notes_sec.php?classe=${classeId}&type_evaluation=${typeEvaluationId}&lecon=${leconId}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Remplir les champs avec les notes existantes
                    data.notes.forEach(function(noteData) {
                        const noteInput = document.getElementById(`note_${noteData.id_inscription}`);
                        if (noteInput) {
                            noteInput.value = noteData.note; // Remplir avec la note existante
                        }
                    });
                } else {
                    console.log("Aucune note existante pour cette combinaison");
                }
            })
            .catch(error => {
                console.error("Erreur de vérification des notes existantes", error);
            });
    }
});

</script>