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
 * creation : 13-nov-2026 pchevaillier@gmail.com
 * revision : 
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
require_once 'php/elements_page/generiques/element.php';

// ============================================================================  

abstract class Table_elements extends Element {

  // elements de la table (1 ligne = 1 element)
  public $elements = array() {
    get {
      return $this->elements;
    }
    set {
      $this->elements = $value;
    }
  }
  
  public ?Element $menu_action = null { 
    get {
      return $this->menu_action;
    }
    set {
      $this->menu_action = $value;
    }
  }
  
  protected function afficher_debut(): void {
    echo '<div class="container"><div class="table-responsive"><table class="table table-striped align-middle table-hover">';
    echo '<tbody>' . PHP_EOL;
  }
  
  protected function afficher_menu_actions($item): void {
    if (!is_null($this->menu_action)) {  // il n'y a pas necessairement de menu (depend du contexte)
      $this->menu_action->item = $item;
      $this->menu_action->initialiser();
      $this->menu_action->afficher();
    }
  }
  
  protected function afficher_fin(): void {
    echo '</tbody>' . PHP_EOL;
    echo '</table></div></div>' . PHP_EOL;  
  }

}

// ----------------------------------------------------------------------------
abstract class Menu_Actions_Element extends Element {
  
  public bool $est_premier = false;
  public bool $est_dernier = false;
  
  public bool $est_unique {
    get => $this->est_premier && $this->est_dernier;
  }

  public $item = null {    // necessairement generique
    get {
      return $this->item;
    }
    set {
      $this->item = $value;
    }
  }

  public readonly Element_Modal $afficheur_action;
 
  public function __construct(Page $page, string $id_modal = 'aff_msg_action', string $titre_modal = 'Action effectuée') {
    $this->def_page($page);

    $this->afficheur_action = new Element_Modal();
    $this->afficheur_action->def_id($id_modal);
    $this->afficheur_action->def_titre($titre_modal);
    $this->page()->ajoute_contenu($this->afficheur_action);
      
  } 

  protected function afficher_debut() {
    echo '<div class="dropdown">' . PHP_EOL;
    echo '<button class="btn  btn-outline-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button>';
    echo '<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">' . PHP_EOL;
  }

  protected function afficher_fin() {
    echo "</div></div>\n";
  } 
}
// ============================================================================
?>
