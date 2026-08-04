<?php $apprs=$db->query("SELECT NomApprenant, PrenomApprenant, LibelleClasse FROM inscription, apprenants, classes 
where inscription.IdApprenant= apprenants.IdApprenant AND inscription.IdClasse=classes.IdClasse LIMIT 10
 "); ?>

                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Liste des Inscriptions</div>
                  </div>
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <!-- Projects table -->
                      <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                          <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Prenom</th>
                            <th scope="col">Classe</th>
                            <th scope="col">Modifier</th>
                            <th scope="col">Supprimer</th>
                          </tr>
                        </thead>
                        <?php foreach($apprs as $appr): ?>
                        <tbody>
                          <tr>
                            <th scope="row"><?= $appr['NomApprenant'] ?></th>
                            <th><?= $appr['PrenomApprenant'] ?></th>
                            <td><?= $appr['LibelleClasse'] ?></td>
                            <td><button class="btn btn-primary">.</button></td>
                            <td><button class="btn btn-danger">.</button></td>
                          </tr>
                        </tbody>
                        <?php endforeach ?>
                      </table>
                    </div>
                  </div>
                </div>
