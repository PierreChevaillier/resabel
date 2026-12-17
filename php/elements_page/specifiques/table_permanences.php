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
 *               du calendrier des permanences futures
 * utilisation : php - require_once <chemin_vers_ce_fichier_php>
 * dependances :
 * - 
 * utilise avec :
 *  - depuis oct-2026 :
 *    PHP 8.5 sur macOS 27
 * ----------------------------------------------------------------------------
 * creation : 04-jun-2019 pchevaillier@gmail.com
 * revision : 14-nov-2026 pchevaillier@gmail.com + menu_actions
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
require_once 'php/elements_page/specifiques/vue_personne.php';
  
// ----------------------------------------------------------------------------
class Table_Permanences extends Table_Elements {
    
  public function initialiser() {
    // Rien de specifique a faire ici
  }
    
  protected function afficher_corps() {
    
    $presentation_nom = new Afficheur_Nom();
    $presentation_tel = new Afficheur_telephone();
    $presentation_courriel = new Afficheur_Courriel_Actif();
    $sujet_courriel = "Permanence"; // pas de sujet particulier ici
    
    if (!isset($this->elements)) {
      echo '<tr><td colspan="6">Aucune permanence future n\'est programmée.</td></tr>';
      return;
    }
    $i = 0;
    $n = count($this->elements) - 1;
    foreach ($this->elements as $perm) {
      echo '<tr>';
      echo '<td>' . $perm->semaine() . '</td>';
      echo '<td>' . $perm->jour_texte() . '</td>';
      $resp = $perm->responsable();
      $nom = '';
      $telephone = '';
      $courriel = '';
      if (isset($resp)) {
        $presentation_nom->def_personne($resp);
        $nom = $presentation_nom->formatter();
        $presentation_courriel->def_personne($resp);
        $telephone =  $presentation_tel->formatter($resp->telephone);
        $courriel = $presentation_courriel->formatter("Je te contacte car tu es de permanence la semaine du " . $perm->jour_texte() . ".",  $sujet_courriel);
      }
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
  
// ============================================================================
?>
