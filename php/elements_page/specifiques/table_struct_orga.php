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
 * description : Definition de la classe Table_elements
 *  Table d'elements generiques (tous du meme type) 
 *  avec affichage d'un menu d'actions pour chaque element de la table
 * utilisation : php - require_once <chemin_vers_ce_fichier_php>
 * dependances :
 * - bootstrap 4.x
 * utilise avec :
 *  - depuis oct-2026 :
 *    PHP 8.5 sur macOS 27
 * ----------------------------------------------------------------------------
 * creation : 25-mai-2019 pchevaillier@gmail.com
 * revision : 21-dec-2026 pchevaillier@gmail.com + table membres role
 * ----------------------------------------------------------------------------
 * commentaires :
 * - en evolution
 * attention :
 * -
 * a faire :
 * -
 * ============================================================================
 */

// --- Classes utilisees

require_once 'php/metier/struct_orga.php';

require_once 'php/elements_page/generiques/table_elements.php';
require_once 'php/elements_page/specifiques/vue_personne.php';

require_once 'php/bdd/enregistrement_struct_orga.php';
require_once 'php/utilitaires/format_donnees.php';

// ----------------------------------------------------------------------------
class Table_Membres_role extends Table_Elements {

  public ?Composante $composante;
  public ?Role $role;

  public function __construct(Page $page, Composante $composante, Role $role) {
   $this->def_page($page);
   $this->composante = $composante;
   $this->role = $role;
   $membres = array();
   Enregistrement_Entite_Organisationnelle::collecter_membres_role($this->composante->code(),
                                                                  $this->role->code,
                                                                  $membres);
    $this->elements = $membres;
  }

  public function initialiser() { }
    
  protected function afficher_corps() {
    if (!isset($this->elements) || count($this->elements) == 0) {
      echo '<tr><td colspan="3">Role non attribué.</td></tr>';
      return;
    }

    $presentation_nom = new Afficheur_Nom();
    $presentation_tel = new Afficheur_telephone();
    $presentation_courriel = new Afficheur_Courriel_Actif();
    $sujet_courriel = $this->composante->nom(); // pas de sujet particulier ici
    
    $i = 0;
    $n = count($this->elements) - 1;
    foreach ($this->elements as $membre) {
      echo '<tr>';
      $presentation_nom->def_personne($membre);
      $nom = $presentation_nom->formatter();
      $presentation_courriel->def_personne($membre);
      $telephone =  $presentation_tel->formatter($membre->telephone);
      $courriel = $presentation_courriel->formatter("Je te contacte car tu fais partie de " . $this->composante->nom() . ".",  $sujet_courriel);

      echo '<td>' . $nom . '</td>';
      echo '<td><span>' . $telephone . '</span></td>';
      echo '<td>' . $courriel . '</td>';
      
      if (!is_null($this->menu_action)) {
        echo '<td>';
        $this->menu_action->est_premier = ($i == 0);
        $this->menu_action->est_dernier = ($i == $n);
        $this->afficher_menu_actions($perm);
        echo '</td>';
      }
      echo '</tr>';
      $i++;
    }
  }
  
}

class Menu_Action_Membre_role extends Menu_Actions_Element {
  public function __construct($page, string $id_modal = 'aff_msg_rm', string $titre_modal = "Equipe modifiee") {
    parent::__construct($page, $id_modal, $titre_modal);

    // ajout des fichiers des scripts associes aux actions du menu
    //$page->ajouter_script('js/actions_calendrier_permanences.js');    
  }
  
  public function initialiser() {
  }
  
  protected function afficher_corps() {
    $role_membre = $this->item;
    /*
    $get_perm = '&an=' . $perm->annee() . '&sem=' . $perm->semaine();

    $args_perm = $perm->annee() . ',' . $perm->semaine();
    $arg_afficheur = "'" . $this->afficheur_action->id() . "'"; // id de l'element modal pour affichage du resultat de l'action
    
    echo '<a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#' . $this->afficheur_action->id() . '"'
      . ' onclick="return activer_formulaire_nouveau_resp(' . $arg_afficheur . ', ' . $args_perm . ');"'
      . '>Changer responsable...</a>';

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
      $identite_resp = $perm->responsable()->identite();
      $identite_resp = htmlspecialchars($identite_resp, ENT_QUOTES);
      $args_perm = $perm->code_responsable() . ", '" . $identite_resp  . "'," . $perm->annee() . ',' . $perm->semaine();
      $code_onclick = htmlspecialchars('return activer_formulaire_permutation_resp(' . $arg_afficheur . ', ' . $args_perm . ');', ENT_QUOTES);
      echo '<a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#' . $this->afficheur_action->id() . '"'
        . ' onclick="' . $code_onclick . '"'
        . '>Permuter avec...</a>';
    }
    
    echo '<a class="dropdown-item" href="php/scripts/permanences_calendrier_modif.php?a=tr' 
      . $get_perm 
      . '">Tronquer</a>';
      */
  }
}

// ----------------------------------------------------------------------------
  class Table_Entite_Organisationnelle extends Element {
    
    private $roles_membres = array();
    private $composante = null;
    
    public function __construct($page, $composante, $roles_membres) {
      $this->def_page($page);
      $this->composante = $composante;
      
      // on ne retient que les informations sur la composante
      foreach ($roles_membres as $rm) {
        if ($rm->composante()->code() == $this->composante->code())
          $this->roles_membres[] = $rm;
      }
    }
    
    public function initialiser() {
      // rien a faire
    }
    
    protected function afficher_debut() {
      echo '<div class="container"><table class="table table-sm table-striped table-hover">';
      echo '<tbody>';
      //if (strlen($this->legende) > 0)
      //  echo '<caption>' . $this->legende . '</caption>';
    }
    
    
    protected function afficher_corps() {
      $presentation_nom = new Afficheur_Nom();
      $presentation_tel = new Afficheur_telephone();
      $presentation_courriel = new Afficheur_Courriel_Actif();
      $sujet_courriel = ""; // pas de sujet particulier ici
      
      foreach ($this->roles_membres as $rm) {
        echo '<tr>';
        $p = $rm->personne();
        
        $nom_role = $p->est_femme() ? $rm->role()->nom_feminin : $rm->role()->nom_masculin;
        echo '<td>' . $nom_role . '</td>';
        
        $presentation_nom->def_personne($p);
        $presentation_courriel->def_personne($p);
        echo '<td>' . $presentation_nom->formatter() . '</td>';
        echo '<td><span>' . $presentation_tel->formatter($p->telephone) . '</span></td>';
        echo '<td>' . $presentation_courriel->formatter("Je te contacte pour ",  $sujet_courriel) . '</td><td>' . $p->nom_commune . '</td>';
        
        //echo '<td>';
        //$this->afficher_menu_actions($p);
        //echo '</td>';
        echo '</tr>';
      }
    }
    
    protected function afficher_fin() {
      echo "</tbody></table></div>\n";
    }
  }
  
  // ==========================================================================
?>
