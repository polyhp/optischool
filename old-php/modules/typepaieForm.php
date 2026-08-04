<?php
require_once "bd.php";

// Initialisation du tableau pour stocker les montants existants
$montantsExistants = [];

try {
    // Récupérer les niveaux
    $stmtNiveau = $db->query("SELECT IdNiveau, Code FROM niveaux");
    $niveaux = $stmtNiveau->fetchAll(PDO::FETCH_ASSOC);
    
    // Sélectionner les types de paiement existants
    $stmt = $db->query("SELECT IdTypePaiement, LibelleTypePaiement FROM typepaiement");
    $typesPaiement = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt_ = $db->query("SELECT IdTypePaiement, LibelleTypePaiement FROM typepaiement WHERE LibelleTypePaiement NOT IN ('Inscription', 'Scolarité')");
    $typesPaiement_ = $stmt_->fetchAll(PDO::FETCH_ASSOC);

    // Précharger les montants existants
    foreach ($niveaux as $niveau) {
        foreach ($typesPaiement as $type) {
            $stmtMontant = $db->prepare("SELECT Montant FROM typepaievalue WHERE IdNiveau = :IdNiveau AND IdTypePaiement = :IdTypePaiement");
            $stmtMontant->execute([
                ':IdNiveau' => $niveau['IdNiveau'],
                ':IdTypePaiement' => $type['IdTypePaiement']
            ]);
            $montant = $stmtMontant->fetchColumn();
            $montantsExistants[$niveau['IdNiveau']][$type['IdTypePaiement']] = $montant ?: 0; // 0 si pas de montant
        }
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Erreur de connexion : " . $e->getMessage() . "</div>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Traitement des actions POST
        if (isset($_POST['ajouter'])) {
            // Ajouter un type de paiement
            $libelle = trim($_POST['libelle']);
            if (!empty($libelle)) {
                $stmt = $db->prepare("INSERT IGNORE INTO typepaiement (LibelleTypePaiement) VALUES (:libelle)");
                $stmt->bindParam(':libelle', $libelle, PDO::PARAM_STR);
                $stmt->execute();
                echo "<div class='alert alert-success'>Ajouté avec succès.</div>";
            } else {
                echo "<div class='alert alert-danger'>Veuillez entrer un libellé valide.</div>";
            }
        } elseif (isset($_POST['modifier'])) {
            // Modifier un type de paiement
            $id = (int)$_POST['id'];
            $libelle = trim($_POST['libelle']);
            if (!empty($libelle) && $id > 0) {
                $stmt = $db->prepare("UPDATE typepaiement SET LibelleTypePaiement = :libelle WHERE IdTypePaiement = :id");
                $stmt->bindParam(':libelle', $libelle, PDO::PARAM_STR);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();
                echo "<div class='alert alert-success'>Type de paiement modifié avec succès.</div>";
            } else {
                echo "<div class='alert alert-danger'>Erreur dans les données fournies.</div>";
            }
        } elseif (isset($_POST['montant'])) {
            // Enregistrer les montants des paiements
            $db->beginTransaction();
            foreach ($niveaux as $niveau) {
                foreach ($typesPaiement as $type) {
                    $montant = isset($_POST['montant'][$niveau['IdNiveau']][$type['IdTypePaiement']]) 
                        ? (float)$_POST['montant'][$niveau['IdNiveau']][$type['IdTypePaiement']] 
                        : 0;
                    if ($montant > 0) {
                        $stmtCheck = $db->prepare("SELECT COUNT(*) FROM typepaiement WHERE IdNiveau = :IdNiveau AND IdTypePaiement = :IdTypePaiement");
                        $stmtCheck->execute([
                            ':IdNiveau' => $niveau['IdNiveau'],
                            ':IdTypePaiement' => $type['IdTypePaiement']
                        ]);
                        $exists = $stmtCheck->fetchColumn();
                        if ($exists > 0) {
                            // Mise à jour du montant
                            $stmtUpdate = $db->prepare("UPDATE typepaiement SET Montant = :Montant WHERE IdNiveau = :IdNiveau AND IdTypePaiement = :IdTypePaiement");
                            $stmtUpdate->execute([
                                ':IdNiveau' => $niveau['IdNiveau'],
                                ':IdTypePaiement' => $type['IdTypePaiement'],
                                ':Montant' => $montant,
                            ]);
                        } else {
                            // Insertion du montant
                            $stmtInsert = $db->prepare("INSERT INTO typepaievalue (IdNiveau, IdTypePaiement, Montant) VALUES (:IdNiveau, :IdTypePaiement, :Montant)");
                            $stmtInsert->execute([
                                ':IdNiveau' => $niveau['IdNiveau'],
                                ':IdTypePaiement' => $type['IdTypePaiement'],
                                ':Montant' => $montant,
                            ]);
                        }
                    }
                }
            }
            $db->commit();
            echo "<div class='alert alert-success'>Montants enregistrés avec succès.</div>";
        }
    } catch (PDOException $e) {
        $db->rollBack();
        echo "<div class='alert alert-danger'>Erreur lors de l'enregistrement : " . $e->getMessage() . "</div>";
    }
}
?>

<!-- HTML de la page -->

<div class="col-12">
    <!-- Card pour la gestion des types de paiement -->
    <div class="card" style="border: 2px solid #0d6efd">
        <div class="card-header d-flex bg-primary" style="justify-content: center;">
            <h5 class="text-white">Gestion des Types de Paiement</h5>
        </div>
        <div class="card-body">
            <div class="container">

                <!-- Bouton d'ajout du type de paiement -->
                <center><button class="btn btn-primary mb-3" id="addTypeBtn">
                    <i class="fas fa-plus"></i> Ajouter Type de Paiement
                </button></center>

                <!-- Formulaire pour ajouter un type de paiement -->
                <center>
                    <div class="form-container p-3 border rounded" id="formContainer" style="width:80%;background-color:#FFFFEF">
                        <form id="paymentForm" method="POST">
                            <div class="mb-3">
                                <label for="libelle" class="form-label text-center text-light">Libellé</label>
                                <input type="text" class="form-control" id="libelle" name="libelle" required>
                            </div>
                            <button type="submit" name="ajouter" class="btn btn-light">Ajouter</button>
                        </form>
                    </div>
                </center>

                <!-- Liste des types de paiement ajoutés -->
                <div id="typePaiementList" class="mb-5">
                    <?php if (!empty($typesPaiement)): ?>
                    <center>
                        <table class="table table-bordered table-striped w-50">
                            <thead>
                                <tr>
                                    <th>Libellé</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($typesPaiement as $row): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['LibelleTypePaiement']); ?></td>
                                        <td>
                                            <button class="btn btn-primary btn-sm editBtn" data-id="<?php echo $row['IdTypePaiement']; ?>" data-libelle="<?php echo $row['LibelleTypePaiement']; ?>">Modifier</button>
                                            <button class="btn btn-danger btn-sm deleteBtn" data-id="<?php echo $row['IdTypePaiement']; ?>" disabled>Supprimer</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </center>
                    <?php else: ?>
                        <div>Aucun type de paiement ajouté.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour la modification -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Modifier Type de Paiement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm" method="POST">
                        <input type="hidden" id="editId" name="id">
                        <div class="mb-3">
                            <label for="editLibelle" class="form-label">Libellé</label>
                            <input type="text" class="form-control" id="editLibelle" name="libelle" required>
                        </div>
                        <button type="submit" name="modifier" class="btn btn-primary">Modifier</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Card pour la gestion des montants -->
    <div class="card" style="border: 2px solid #0d6efd">
        <div class="card-header d-flex bg-primary" style="justify-content: center;">
            <h5 class="text-white">Montant des Paiements Secondaires</h5>
        </div>
        <div class="card-body">
            <div class="container mt-5">
                <form method="POST">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Classe</th>
                                <?php foreach ($typesPaiement_ as $type): ?>
                                    <th><?php echo htmlspecialchars($type['LibelleTypePaiement']); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($niveaux as $niveau): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($niveau['Code']); ?></td>
                                    <?php foreach ($typesPaiement_ as $type): ?>
                                        <td>
                                            <input type="number" name="montant[<?php echo $niveau['IdNiveau']; ?>][<?php echo $type['IdTypePaiement']; ?>]" class="form-control" step="0.01" placeholder="Montant" value="<?php echo htmlspecialchars($montantsExistants[$niveau['IdNiveau']][$type['IdTypePaiement']]); ?>">
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary" name="montantt">Enregistrer</button>          
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script JS pour gérer l'affichage du formulaire et des modals -->
<script>
    document.getElementById('addTypeBtn').addEventListener('click', function () {
        document.getElementById('formContainer').classList.toggle('show-form');
    });

    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('editId').value = this.getAttribute('data-id');
            document.getElementById('editLibelle').value = this.getAttribute('data-libelle');
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        });
    });

    document.querySelectorAll('.deleteBtn').forEach(button => {
        button.addEventListener('click', function () {
            var id = this.getAttribute('data-id');
            if (confirm('Êtes-vous sûr de vouloir supprimer ce type de paiement ?')) {
                window.location.href = 'modules/delete_typepaiement.php?id=' + id;
            }
        });
    });
</script>
