

      <div>
                 <form action="modules/save/traitementAbandon.php" method="POST">
                    <div class="form-group">
                        <label for="apprenant">Sélectionner un apprenant :</label>
                        <select id="apprenant" name="apprenant" class="form-control" required>
                            <option value="">-- Sélectionner un apprenant --</option>
                            <?php foreach ($apprenantsDefault as $appr) { ?>
                                <option value="<?= $appr['IdInscription'] ?>">
                                    <?= $appr['NomApprenant'] . ' ' . $appr['PrenomApprenant'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-danger">Signaler Abandon</button>
                    </div>
                </form>
        </div>
             



