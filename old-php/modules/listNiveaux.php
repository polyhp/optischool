
<?php $niveaux=$db->query("SELECT * FROM niveaux");

if(isset($_POST['okLevel']) && !empty($_POST['niveaux']))
{
 $levels[]=$_POST['niveaux'];
 foreach($levels as $level)
 {
   foreach($level as $levelItem)
   {
    $db->query("UPDATE niveaux set actif=1 WHERE IdNiveau = '$levelItem' ");
   }
 }
}

if(isset($_POST['dieLevel']) && !empty($_POST['niveaux']))
{
 $levels[]=$_POST['niveaux'];
 foreach($levels as $level)
 {
   foreach($level as $levelItem)
   {
    $db->query("UPDATE niveaux set actif=0 WHERE IdNiveau = '$levelItem' ");
   }
 }
}
?>

                <div class="" style="min-height:300px">
                  <div class="card-header">
                    <div class="card-title text-primary alert alert-success d-flex" style="text-align:center; border:1px dashed black; justify-content:space-between">Niveaux
                    <span  type="button" name="see" data-id="annee" class="btnModal btn btn-primary disabled "><i class="fas fa-ok text-light" data-bs-toggle="modal" data-bs-target="#niveaux" style="color:blue">Definir</i></span>
                    </div>
                  </div>
                    <div class="table-responsive">
                     
                    


  <div class="modal fade" id="niveaux" tabindex="-1" aria-labelledby="niveaux" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenteredScrollableTitle">Ajouter les niveaux</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="bodymodal">
        <?php $annees=$db->query("SELECT * FROM anneescolaire"); $niveaux=$db->query("SELECT * FROM niveaux"); ?>

        <form action="" method="post">
         <label for="niveaux">Selectionner les niveaux</label>
         <select name="niveaux[]" id="niveaux" class="form-control" multiple>
         <?php while($niveau=$niveaux->fetch()){ ?>
         <?php if($niveau['actif']!=1){ ?>
          <option value="<?= $niveau['IdNiveau'] ?>" class="text-dark"> <?= $niveau['Code'] ?> </option>
         <?php }} ?>
         </select>
         <button type="submit" class="btn btn-success" name="okLevel">Ajouter</button>
        </form><br><br>

        <form action="" method="post">
         <label for="niveaux">Déjà ajouté(s)</label>
         <select name="niveaux[]" id="niveaux" class="form-control" multiple>
         <?php $niveaux=$db->query("SELECT * FROM niveaux"); while($niveau=$niveaux->fetch()){ ?>
         <?php if($niveau['actif']!=0){ ?>
          <option value="<?= $niveau['IdNiveau'] ?>" class="text-dark"> <?= $niveau['Code'] ?> </option>
         <?php }} ?>
         </select>
         <button type="submit" class="btn btn-danger" name="dieLevel">Annuler</button>
        </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div> 