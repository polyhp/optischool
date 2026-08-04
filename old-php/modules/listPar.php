<?php $apprs=$db->query("SELECT * FROM parents LIMIT 5"); ?>

                <div class="card">
                  <div class="card-header">
                    <div class="card-title">05 DERNIERS ENREGISTRES</div>
                  </div>
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <!-- Projects table -->
                      <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                          <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Prenom</th>
                            <th scope="col">Voir</th>
                            <th scope="col">Modifier</th>
                            <th scope="col">Supprimer</th>
                          </tr>
                        </thead>
                        <?php foreach($apprs as $appr){ ?>
                        <tbody>
                          <tr>
                            <th scope="row"><?= $appr['NomParent'] ?></th>
                            <th><?= $appr['PrenomParent'] ?></th>
                            <td>◘</td>
                            <td><button class="btn btn-primary">.</button></td>
                            <td><button class="btn btn-danger">.</button></td>
                          </tr>
                        </tbody>
                        <?php } ?>
                      </table>
                    </div>
                  </div>
                </div>
