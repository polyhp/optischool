<?php $scol=$db->query("SELECT DISTINCT Code,FRAIS_INSCRIPTION,FRAIS_SCOLARITE FROM scolarite,niveaux WHERE scolarite.NIVEAU_ID=niveaux.IdNiveau"); ?>

                <div class="" style="min-height:300px">
                  <div class="card-header">
                    <div class="card-title text-primary alert alert-success d-flex" style="text-align:center; border:1px dashed black; justify-content:space-between">SCOLARITE</div>
                  </div>
                    <div class="table-responsive">
                      <!-- Projects table -->
                      <table class="table">
                        <thead class="thead-light">
                          <tr>
                            <th scope="col">Niveaux</th>
                            <th scope="col">Fr Inscription</th>
                            <th scope="col">Fr Scolarité</th>
                          </tr>
                        </thead>
                        <?php while($scol_=$scol->fetch()){ ?>
                        <tbody>
                          <tr>
                            <th scope="row"><?= $scol_['Code'] ?></th>
                            <td scope="row"><?= $scol_['FRAIS_INSCRIPTION'] ?></td>
                            <td scope="row"><?= $scol_['FRAIS_SCOLARITE'] ?></td>
                            <td><button class="btn btn-primary">.</button></td>
                            <td><button class="btn btn-danger">.</button></td>
                          </tr>
                        </tbody>
                        <?php } ?>
                      </table>
                    
              
