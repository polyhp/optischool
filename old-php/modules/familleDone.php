<?php $famis=$db->query("SELECT NomApprenant,PrenomApprenant,NomParent,PrenomParent FROM famille,apprenants,parents WHERE famille.IdApprenant=apprenants.IdApprenant && famille.IdParent=parents.IdParent ORDER BY NomParent ASC");  ?>

                <div class="card">
                  <div class="card-header">
                    <div class="card-title">LISTES DES FAMILLES</div>
                  </div>
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <!-- Projects table -->
                      <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                          <tr>
                            <th scope="col">PARENTS</th>
                            <th scope="col">ENFANTS</th>
                            <th scope="col">Modifier</th>
                            <th scope="col">Supprimer</th>
                          </tr>
                        </thead>
                        <?php foreach($famis as $fami){ ?>
                        <tbody>
                          <tr>
                            <th scope="row"><?= $fami['NomParent'].' '.$fami['PrenomParent'] ?></th>
                            <td><?= $fami['NomApprenant'].' '.$fami['PrenomApprenant'] ?></td>
                            <td><button class="btn btn-primary glyphicon glyphicon-search"></button></td>
                            <td><button class="btn btn-danger glyphicon glyphicon-search"></button></td>
                          </tr>
                        </tbody>
                        <?php } ?>
                      </table>
                    </div>
                  </div>
                </div>
