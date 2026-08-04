<?php $classes=$db->query("SELECT LibelleClasse,actif FROM classes,niveaux WHERE classes.IdNiveau=niveaux.IdNiveau"); ?>

                <div class="" style="min-height:300px">
                  <div class="card-header">
                    <div class="card-title text-primary alert alert-success d-flex" style="text-align:center; border:1px dashed black; justify-content:space-between">CLASSES <span class="btn btn-primary disabled">Definir</span></div>
                  </div>
          