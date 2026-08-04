<?php
      $apprenants=$db->query("SELECT * FROM apprenants");
      $classes=$db->query("SELECT * FROM classes");
?>
          
           <form action="inscrire.php" method="POST">  <!--  ********************FORMULAIRE DE CREATION D'UN APPRENANT**************   -->
                <div class="card">
                  <div class="card-header d-flex" style="justify-content:space-between">
                    <div class="card-title">INSCRIPTION D'APPRENANT</div>
                    <?php if(isset($successMsg)){ ?><div class="alert alert-success"><strong><?php if(isset($successMsg)){echo $successMsg;} ?> </strong></div><?php } ?>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      
                        <div class="form-group">
                        <span class="input-group-text" id="basic-addon3"
                              >Apprenant</span
                            >
                          <select name="appr" id="sexe" class="form-control" required>
                            <option value="">-- Choisir --</option>
                            <?php while($apprenant=$apprenants->fetch()){ ?>
                             <option value="<?= $apprenant['IdApprenant'] ?>"><?= $apprenant['NomApprenant'].' '.$apprenant['PrenomApprenant'] ?></option>
                            <?php } ?>  
                          </select>
                        </div>
            
                      <div class="row">
                      <div class="form-group">
                        <span class="input-group-text" id="basic-addon3"
                              >Classe</span
                            >
                          <select name="classe" id="sexe" class="form-control" required>
                            <option value="">-- Choisir --</option>  
                            <?php while($classe=$classes->fetch()){ ?>
                             <option value="<?= $classe['IdClasse'] ?>"><?= $classe['LibelleClasse'] ?></option>
                            <?php } ?> 
                          </select>
                        </div>
                    </div>
                    <div class="card-action d-flex gap-5">
                    <button type="submit" class="btn btn-primary" style="width:150px;" name="saveInsc">iNSCRIRE</button>
                        </div>
                    </div>
                    </div>
                    </div>     
             </form> 
             
             