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
 * description : Definition des classes de presentations (='vue')
 *               d'un objet de la classe Support_Activite
 * utilisation : php - require_once <chemin_vers_ce_fichier_php>
 * dependances :
 * - bootstrap 5.x
 * utilise avec :
 *  - depuis oct-2026 :
 *    PHP 8.5 sur macOS 27
 * ----------------------------------------------------------------------------
 * creation : 29-aug-2020 pchevaillier@gmail.com
 * revision : 17-dec-2026 pchevaillier@gmail.com + Menu_Actions extends Menu_Actions_Element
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
require_once 'php/metier/support_activite.php';

require_once 'php/elements_page/generiques/element.php';
require_once 'php/elements_page/generiques/table_elements.php';
require_once 'php/elements_page/generiques/modal.php';

// ============================================================================  
class Menu_Actions_Support_Activite extends Menu_Actions_Element {

  public $afficheur_info = null;
  
  public function __construct($page) {
    $this->def_page($page);
    // ajout des fichiers des scripts associes aux actions du menu
    $page->javascripts[] = "js/requete_info_support_activite.js";
    $page->javascripts[] = "js/requete_maj_support_actif.js";
    
    // Element modal pour affichage des informations sur l'objet
    $this->afficheur_info = new Element_Modal();
    $this->afficheur_info->def_id('aff_sup_act');
    $this->afficheur_info->def_titre('Informations Support');
    $this->page()->ajoute_contenu($this->afficheur_info);
    
    // Element modal pour indiquer le resultat d'une action
    $this->afficheur_action = new Element_Modal();
    $this->afficheur_action->def_id('aff_msg_sup_act');
    $this->afficheur_action->def_titre('Action effectuée');
    $this->page()->ajoute_contenu($this->afficheur_action);
      
  }
  
  public function initialiser() {  
  }

  protected function afficher_corps() {
    $support = $this->item;
    echo '<a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#' . $this->afficheur_info->id() 
      . '"  onclick="return requete_info_support_activite(' . $this->item->code() 
      .', \'' . $this->afficheur_info->id() . '\');">Afficher</a>';
    if (isset($_SESSION['adm'])) {
      $type_objet = (is_a($this->item, 'Bateau')) ? 'bat' : 'erg';
      echo '<a class="dropdown-item" href="support_activite.php?a=m&typ=' . $type_objet . '&sua=' . $this->item->code() . '">Modifier</a>';
      if ($this->item->est_actif())
        echo '<a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#' . $this->afficheur_action->id() 
          . '"  onclick="return requete_maj_support_actif(' . $this->item->code() . ', 0, \'' . $this->afficheur_action->id() . '\');">Rendre inactif</a>';
      else
        echo '<a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#' . $this->afficheur_action->id() 
          . '"  onclick="return requete_maj_support_actif(' . $this->item->code() . ', 1, \'' . $this->afficheur_action->id() . '\');">Rendre actif</a>';
    }
  }

}    
// ============================================================================
?>
