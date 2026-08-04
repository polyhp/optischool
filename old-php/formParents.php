<?php if(isset($_SESSION['idAppr'])){echo $_SESSION['idAppr'];} ?>         
         
          <form action="creerApprenant.php" method="POST">  <!--  ********************FORMULAIRE DE CREATION D'UN PÄRENTT**************   -->
                <div class="card">
                    <?php if(isset($successMsg)){ ?><div class="alert alert-success"><strong><?php if(isset($successMsg)){echo $successMsg;} ?> </strong></div><?php } ?>
                  </div>
                  <div class="card-body">
                    <div class="row">
                         
                                                      
                          <div class="input-group mb-3">
                            <span class="input-group-text bg-primary text-white" id="basic-addon3"
                              >Nom</span
                            >
                            <input
                              type="text"
                              class="form-control"
                              id="nom"
                              name="nomParent"
                              aria-describedby="basic-addon3"
                              required
                            />
                          </div>
                                                            
                          <div class="input-group mb-3">
                            <span class="input-group-text bg-primary text-white" id="basic-addon3" 
                              >Prénom</span
                            >
                            <input
                              type="text"
                              class="form-control"
                              id="prenom"
                              name="prenomParent"
                              aria-describedby="basic-addon3"
                              required
                            />
                          </div>
                        
                      
                      
                        <div class="input-group mb-3">
                        <span class="input-group-text bg-primary text-white" id="basic-addon3"
                              >Sexe</span
                            >
                          <select name="sexeParent" id="sexe" class="form-control" required>
                            <option value="">Choisir</option>
                            <option value="M">Masculin</option>
                            <option value="F">Feminin</option>
                          </select>
                        </div>
                          <div class="input-group mb-3">
                          <span class="input-group-text bg-primary text-white" id="basic-addon3"
                              >Telephone</span
                            >
                            <input
                              type="number"
                              placeholder="Telephone . . ."
                              class="form-control"
                              id="contact"
                              name="contactParent"
                              required
                            />
                          </div>
                        
          
                                                          
                          <div class="input-group mb-3">
                            <span class="input-group-text bg-primary text-white" id="basic-addon3"
                              >Profession</span
                            >
                            <input
                              type="text"
                              class="form-control"
                              id="nom"
                              name="professionParent"
                              aria-describedby="basic-addon3"
                            />
                          </div>
                                                            
                          <div class="input-group mb-3">
                            <span class="input-group-text bg-primary text-white" id="basic-addon3"
                              >Adresse</span
                            >
                            <input
                              type="text"
                              class="form-control"
                              id="prenom"
                              name="adresseParent"
                              aria-describedby="basic-addon3"
                            />
                          </div>
                         
                    </div>
                    <div class="card-action text-end">
                    <button type="submit" class="btn btn-success" name="saveParent">Enregistrer</button>
                    <button type="button" data-bs-dismiss="modal" class="btn btn-danger">Fermer</button>
                    </div>
                 </div>
               </div>
             </form> 
             <?php // include "modules/listPar.php";
             //<div style="display:<?php if(isset($formParent)){echo $formParent;} else{ echo 'none';
             ?>
      