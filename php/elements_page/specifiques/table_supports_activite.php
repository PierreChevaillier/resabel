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
 * description : Definition de la classe d'affichage 
 *               de la liste de supports d'activite
 * utilisation : php - require_once <chemin_vers_ce_fichier_php>
 * dependances :
 * - bootstrap 5.x
 * utilise avec :
 *  - depuis oct-2026 :
 *    PHP 8.5 sur macOS 27
 * ----------------------------------------------------------------------------
 * creation : 28-aug-2020 pchevaillier@gmail.com
 * revision : 31-may-2024 pchevaillier@gmail.com + affichages usage et actif
 * revision: 05-jul-2024 pchevaillier@gmail.com + affichage photo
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

require_once 'php/elements_page/generiques/table_elements.php';
  
// ============================================================================
class Table_Supports_activite extends Table_Elements {
  
  public function initialiser() {
      // Rien de specifique a faire ici
  }

  protected function afficher_corps() {
    
    if (!isset($this->elements)) return; // on ne sait jamais...
    
    echo '<tr><th></th><th style="text-align:center;">Numéro</th><th>Nom</th><th>Type</th><th>Usage</th><th>Service</th><th>Nb place</th>';
    if (!is_null($this->menu_action))
      echo '<th>&nbsp;</th>';
    echo '</tr>';
    
    foreach ($this->elements as $item) {
      if ($item->est_actif() || isset($_SESSION['adm'])) {
        echo '<tr>';
        
        $photo = "";
        if (strlen($item->nom_fichier_image()) > 0) {
          $chemin_fichier_image = '../photos/supports_activite/' . $item->nom_fichier_image();
          $photo = '<img src="' . $chemin_fichier_image . '" alt="' . $item->nom_fichier_image() . '" width=128>';
        }
        echo '<td style="text-align:center;">'. $photo . '</td>';
        
        echo '<td style="text-align:center;">'. $item->numero() . '</td>';
        echo '<td>'. $item->nom() . '</td>';
        echo '<td>'. $item->type->nom() . '</td>';

        $usage = '';
        if ($item->est_pour_competition()) $usage = 'compet';
        elseif ($item->est_pour_loisir()) $usage = 'loisir';
        echo '<td>' . $usage . '</td>';
        
        $service = '';
        if ($item->est_actif()) $service = 'actif';
        else $service = 'désarmé';
        
        echo '<td>' . $service. '</td>';
        echo '<td>' . $item->capacite() . '</td>';
        echo '<td>';
        $this->afficher_menu_actions($item);
        echo '</td></tr>';
      }
    }
  }
  
}

// ============================================================================
?>
