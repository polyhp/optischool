<?php
// Compter le nombre d'apprenants
$apprenantsCountQuery = "SELECT COUNT(*) AS total FROM apprenants";
$stmt = $db->query($apprenantsCountQuery);
$apprenantsCount = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Compter le nombre d'inscriptions
$inscriptionsCountQuery = "SELECT COUNT(*) AS total FROM inscription where inscription.AnneeScolaire= '$idY'";
$stmt = $db->query($inscriptionsCountQuery);
$inscriptionsCount = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

















?>

<div class="row">
  <div class="col-md-9">
    <form action="creerApprenant.php" method="POST">
      <!-- ******************** FORMULAIRE DE CREATION D'UN APPRENANT ************** -->
      <div class="card col-12 col-md-10" style="border:2px solid #0d6efd">
        <div class="card-header d-flex bg-primary" style="justify-content:center; letter-spacing:3px;">
          <span class="card-title text-white">NOUVEL APPRENANT</span>
        
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <div class="input-group mb-3">
                  <span class="input-group-text bg-primary text-white">Nom</span>
                  <input type="text" class="form-control" id="successInput" name="nomApprenant" value="<?php echo isset($_POST['nomApprenant']) ? htmlspecialchars($_POST['nomApprenant']) : ''; ?>" required aria-describedby="basic-addon3" />
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <div class="input-group mb-3">
                  <span class="input-group-text bg-primary text-white">Prénom</span>
                  <input type="text" class="form-control" id="successInput" name="prenomApprenant" value="<?php echo isset($_POST['prenomApprenant']) ? htmlspecialchars($_POST['prenomApprenant']) : ''; ?>" required aria-describedby="basic-addon3" />
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <div class="input-group mb-3">
                  <span class="input-group-text bg-primary text-white">Classe</span>
                  <select name="classeApprenant" id="classe" class="form-control" required>
                    <option value="">Choisir</option>
                    <?php
                    $cls = $db->query("SELECT * FROM classes");
                    while ($cl = $cls->fetch()) {
                      $selected = (isset($_POST['classeApprenant']) && $_POST['classeApprenant'] == $cl['IdClasse']) ? 'selected' : '';
                    ?>
                      <option value="<?= $cl['IdClasse'] ?>" <?= $selected ?>><?= $cl['LibelleClasse'] ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <div class="input-group">
                <span class="input-group-text bg-primary text-white">Sexe </span>
                  <div class="form-check">
                  <label class="form-check-label" for="sexeMasculin">MASCU</label>
                    <input type="radio" class="form-check-input" id="sexeMasculin" name="sexeApprenant" value="M" <?= (isset($_POST['sexeApprenant']) && $_POST['sexeApprenant'] == 'M') ? 'checked' : ''; ?>>
                  </div>
                  <div class="form-check">
                  <label class="form-check-label" for="sexeFeminin">FEMIN</label>
                    <input type="radio" class="form-check-input" id="sexeFeminin" name="sexeApprenant" value="F" <?= (isset($_POST['sexeApprenant']) && $_POST['sexeApprenant'] == 'F') ? 'checked' : ''; ?>>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col">
              <div class="form-group">
                <div class="input-group mb-3">
                  <span class="input-group-text bg-primary text-white">Date de Naissance</span>
                  <input type="date" class="form-control" id="successInput" name="dateNaisApprenant" value="<?php echo isset($_POST['dateNaisApprenant']) ? htmlspecialchars($_POST['dateNaisApprenant']) : ''; ?>" aria-describedby="basic-addon3" />
                </div>
              </div>
            </div>
          </div>

          <div class="card-action text-end" id="table-apprenants">
            <button type="submit" class="btn btn-primary" style="width:150px;" name="saveApprenant">Enregistrer</button>
          </div>
        </div>
      </div>
    </form>
  </div>

<div class="col-md-3 d-flex flex-column justify-content-center align-items-center">
    <div class="stat-card mb-4 text-center">
        <div class="stat-number"><?php echo $apprenantsCount; ?></div>
        <div class="stat-label">Apprenants</div>
    </div>
    <div class="stat-card mb-4 text-center">
        <div class="stat-number"><?php echo $inscriptionsCount; ?></div>
        <div class="stat-label">Inscriptions</div>
    </div>
</div>

<style>
.stat-card {
    border: 2px solid #007bff;
    border-radius: 12px;
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
    width: 85%;
    padding: 1.5rem 1rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0, 123, 255, 0.25);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #007bff, #00c9ff);
}

.stat-number {
    font-size: 4.5rem;
    font-weight: 700;
    color: #0056b3;
    line-height: 1;
    margin-bottom: 0.5rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.stat-label {
    font-size: 1.1rem;
    color: #495057;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 0.5rem;
    opacity: 0.9;
}
</style>

<?php include "modules/listAppr.php"; ?>
