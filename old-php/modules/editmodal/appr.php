<div class="container mt-4">
    <form action="creerApprenant.php" method="POST">
        <!-- Champ caché pour l'ID de l'apprenant -->
        <input type="hidden" name="idappr" value="<?= $appr['Idappr'] ?>">

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <?php if (isset($successMsgUpd)) { ?>
                    <div class="alert alert-success">
                        <strong><?php echo $successMsgUpd; ?> </strong>
                    </div>
                <?php } ?>
            </div>

            <!-- Corps du formulaire -->
            <div class="card-body">
                <div class="row">
                    <!-- Colonne 1 : Nom et Sexe -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="nomApprenant">Saisir le nom</label>
                            <div class="input-group">
                                <span class="input-group-text">Nom</span>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nomApprenant"
                                    name="nomApprenant"
                                    value="<?= $appr['NomApprenant'] ?>"
                                    placeholder="<?= $appr['NomApprenant'] ?>"
                                    aria-describedby="basic-addon3"
                                    style="background-color: #f9f9f9;"
                                />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="sexe">Sexe : <?= $appr['SexeApprenant'] ?></label>
                            <select name="SexeApprenant" id="sexe" class="form-control" style="background-color: #f9f9f9;">
                                <option value="">Choisir</option>
                                <option value="M" <?= $appr['SexeApprenant'] == 'M' ? 'selected' : ''; ?>>Masculin</option>
                                <option value="F" <?= $appr['SexeApprenant'] == 'F' ? 'selected' : ''; ?>>Féminin</option>
                            </select>
                        </div>
                    </div>

                    <!-- Colonne 2 : Prénom, Date de naissance et Classe -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="prenomApprenant">Saisir le prénom</label>
                            <div class="input-group">
                                <span class="input-group-text">Prénom</span>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="prenomApprenant"
                                    name="prenomApprenant"
                                    value="<?= $appr['PrenomApprenant'] ?>"
                                    placeholder="<?= $appr['PrenomApprenant'] ?>"
                                    aria-describedby="basic-addon3"
                                    style="background-color: #f9f9f9;"
                                />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="dateNaisApprenant">Date de naissance</label>
                            <div class="input-group">
                                <input
                                    type="date"
                                    class="form-control"
                                    id="dateNaisApprenant"
                                    name="dateNaisApprenant"
                                    value="<?= $appr['DateNaisApprenant'] ?>"
                                    style="background-color: #f9f9f9;"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                            <label for="ClasseApprenant">Classe : <?= $appr['LibelleClasse'] ?></label>
                            <select name="classeApprenant" id="ClasseApprenant" class="form-control" style="background-color: #f9f9f9;">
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

            <!-- Footer avec les boutons -->
            <div class="card-footer text-center" style="background-color: #f1f1f1; padding: 20px;">
                <div class="d-flex justify-content-center gap-3">
                    <button
                        type="submit"
                        class="btn btn-success"
                        name="saveApprenantUpd"
                        style="width: 200px; background-color: #28a745; border: none; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); transition: background-color 0.3s ease;"
                    >
                        <i class="bi bi-save"></i> Enregistrer ►
                    </button>

                    <button
                        type="button"
                        class="btn btn-danger"
                        data-bs-dismiss="modal"
                        style="width: 200px; background-color: #dc3545; border: none; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); transition: background-color 0.3s ease;"
                    >
                        <i class="bi bi-x-circle"></i> Fermer
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
