<?php
/* ============================================================================
 * Resabel - systeme de REServAtion de Bateau En Ligne
 * Copyright (C) 2024 Pierre Chevaillier
 * contact: pchevaillier@gmail.com 70 allee de Broceliande, 29200 Brest, France
 * ----------------------------------------------------------------------------
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License,
 * or any later version.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * See the GNU General Public License for more details.
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 * ----------------------------------------------------------------------------
 * description : Definition des classes de presentation des permanences
 * utilisation : php - require_once <chemin_vers_ce_fichier_php>
 * dependances :
 * - bootstrap 4.x
 * utilise avec :
 *  - depuis oct-2026 :
 *    PHP 8.5 sur macOS 27
 * ----------------------------------------------------------------------------
 * creation : 30-mai-2019 pchevaillier@gmail.com
 * revision : 13-nov-2026 pchevaillier@gmail.com
 * ----------------------------------------------------------------------------
 * commentaires :
 * - 
 * attention :
 * -
 * a faire :
 * -
 * ============================================================================
 */

// --- Classes utilisees
require_once 'php/metier/permanence.php';
require_once 'php/metier/calendrier.php';

require_once 'php/elements_page/generiques/element.php';
require_once 'php/elements_page/generiques/table_elements.php';

require_once 'php/elements_page/specifiques/vue_personne.php';

// ============================================================================  

  class Afficheur_Permanence extends Element {
    
    public $permanence;
    public function def_permanence(Permanence $objet) {
      $this->permanence = $objet;
    }
    
    public function __construct($page) {
        $this->def_page($page);
    }
    
    public function initialiser() { }
    
    protected function afficher_debut() {
      echo "\n<div style=\"padding:10px\">\n";
    }
    
    protected function afficher_jour() {
      echo "<p>semaine " . $this->permanence->semaine() .  "<br /> " . $this->permanence->jour_texte();
    }
    
    protected function afficher_responsable() {
      $personne = $this->permanence->responsable();
      if (!isset($personne)) return;
      
      $presentation_nom = new Afficheur_Nom();
      $presentation_nom->def_personne($personne);
      $prenom_nom = $presentation_nom->formatter();
      
      $presentation_tel = new Afficheur_telephone();
      $telephone = $presentation_tel->formatter($this->permanence->responsable()->telephone);
      
      $presentation_courriel = new Afficheur_Courriel_Actif();
      $presentation_courriel->def_personne($personne);
      $sujet_courriel = "Permanence";
      $message_courriel = "Je te contacte car tu es de permanence cette semaine.";
      $courriel = $presentation_courriel->formatter($message_courriel, $sujet_courriel);
      
      $contact = "<ul class=\"list-inline\"><li class=\"list-inline-item\">" . $telephone . "</li><li class=\"list-inline-item\">" . $courriel . "</li></ul>";
      echo $prenom_nom . $contact;
    }
    
    protected function afficher_corps() {
      echo "<div class=\"row\">\n";
      echo "<div class=\"col-sm-6\" style=\"font-size:24px\">";
      $this->afficher_jour();
      echo "</div>\n";
      echo "<div class=\"col-sm-6\" style=\"text-align:right;font-size:24px\">";
      $this->afficher_responsable();
      echo "</div>\n";
      echo "</div>\n";
    }
      
    protected function afficher_fin() {
      echo "</div>\n";
    }
  }

// ----------------------------------------------------------------------------
class Afficheur_Responsable_Permanence extends Afficheur_Permanence {
  
  protected function afficher_corps() {
    $this->afficher_responsable();
  }
}
// ----------------------------------------------------------------------------
class Menu_Actions_Permanence extends Menu_Actions_Element {

  public function __construct($page, string $id_modal = 'aff_msg_perm', string $titre_modal = "Permanences modifiées") {
    parent::__construct($page, $id_modal, $titre_modal);

    // ajout des fichiers des scripts associes aux actions du menu
    //$page->javascripts[] = "js/requete_info_support_activite.js";
    //$page->javascripts[] = "js/requete_maj_support_actif.js";
    
  }
  
  public function initialiser() {
  }
  
  protected function afficher_corps() {
    $perm = $this->item;
    $get_perm = '&an=' . $perm->annee() . '&sem=' . $perm->semaine();

    $args_perm = $perm->annee() . ',' . $perm->semaine();
    $arg_afficheur = "'" . $this->afficheur_action->id() . "'";

      // type_action = mpp, ps, pa, pp, ps, tr
      // id_affichage = id de l'element modal pour affichage du resultat de l'action
      // annee, semaine de la permanence
/*
      echo '<a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#' . $this->afficheur_action->id() . '"'
      . ' onclick="return requete_maj_calendrier_permanences(' . $this->support_activite->code() . ', 1, \'' . $this->afficheur_action->id() 
      . '\');"'
      . '>Rendre actif</a>';
*/
    //echo '<a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#' . $this->afficheur_info->id() . '"  onclick="return requete_info_support_activite(' . $this->permanence->code() .', \'' . $this->afficheur_info->id() . '\');">Afficher</a>';
  
      echo '<a class="dropdown-item" href="php/scripts/permanences_calendrier_modif.php?a=mr' 
    . $get_perm
    . '">Changer responsable</a>';

    if (!$this->est_premier) {
      echo '<a class="dropdown-item" href="php/scripts/permanences_calendrier_modif.php?a=pp' 
      . $get_perm 
      . '">Permuter avec précédente</a>';
    }
    if (!$this->est_dernier) {
      echo '<a class="dropdown-item" href="php/scripts/permanences_calendrier_modif.php?a=ps' 
      . $get_perm  
      . '">Permuter avec suivante</a>';
    }
    if (!$this->est_unique) {
      echo '<a class="dropdown-item" href="php/scripts/permanences_calendrier_modif.php?a=pa' 
        .   $get_perm 
        . '">Permuter avec ...</a>';
    }
    echo '<a class="dropdown-item" href="php/scripts/permanences_calendrier_modif.php?a=tr' 
      . $get_perm 
      . '">Tronquer</a>';
  }
  
}


// ============================================================================
?>
