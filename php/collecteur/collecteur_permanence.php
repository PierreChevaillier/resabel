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
 * description : Definition de la classe Collecteur_Permanence
 * utilisation : php - require_once <chemin_vers_ce_fichier_php>
 * dependances :
 * - 
 * ----------------------------------------------------------------------------
 * creation : 09-oct-2024 pchevaillier@gmail.com
 * revision : 20-feb-2025 pchevaillier@gmail.com
 * revision : 16-dec-2026 pchevaillier@gmail.com + collecter les permanences futures
* ----------------------------------------------------------------------------
 * commentaires :
 * -
 * attention :
 * -
 * a faire :
 * -
 * ============================================================================
 */
declare(strict_types=1);

require_once 'php/metier/permanence.php';
require_once 'php/metier/membre.php';
require_once 'php/bdd/enregistrement_permanence.php';

// ============================================================================
class Collecteur_Permanence {
  
  public static function est_de_permanence(Personne $personne): bool {
    $permanence = Permanence::cette_semaine();
    $enregistrement_perm = new Enregistrement_Permanence($permanence);
    $condition = $enregistrement_perm->a_comme_responsable($personne);
    return $condition;
  }

  public static function calendrier_est_vide(): bool {
    $condition = false;
    $derniere_permanence = Enregistrement_Permanence::rechercher_derniere();
    $condition = is_null($derniere_permanence);
    return $condition;
  }
  
  public static function derniere_permanence_est_avant_cette_semaine(): bool {
    $condition = true; // cas ou le calendrier est vide
    $derniere_permanence = Enregistrement_Permanence::rechercher_derniere();
    if (!is_null($derniere_permanence)) {
      $perm = Permanence::cette_semaine();
      $jour_perm = $perm->jour();
      $jour_derniere = $derniere_permanence->jour();
      $condition = $jour_perm->est_apres($jour_derniere);
    }
    return $condition;
  }
  
  public static function premiere_permanence_extension_calendrier(): ?Permanence {
    $premiere = null;
    if (self::calendrier_est_vide() || self::derniere_permanence_est_avant_cette_semaine()) {
      $premiere = Permanence::cette_semaine();
    } else {
      $perm = Enregistrement_Permanence::rechercher_derniere();
      $premiere = $perm->prochaine();
    }
    return $premiere;
  }
  
  public static function derniere_permanence_extension_calendrier(Permanence $premiere,
                                                                  int $nb_semaines): ?Permanence {
    //$nb_semaines = self::effectif_equipe_permanence();
    $j = $premiere->jour();
    $duree_extention = new DateInterval('P' . $nb_semaines * 7 . 'D');
    $jour_derniere = $j->add($duree_extention);
    $derniere = new Permanence($jour_derniere->numero_semaine(),
                               $jour_derniere->annee_semaine());
    return $derniere;
  }
  
  public static function dates_extension_calendrier(int $nb_semaines,
                                                    string & $date_texte_premiere,
                                                    string & $date_texte_derniere): void {
    $premiere = self::premiere_permanence_extension_calendrier();
    $date_texte_premiere = $premiere->jour_texte();
    $derniere = self::derniere_permanence_extension_calendrier($premiere, $nb_semaines);
    $date_texte_derniere = $derniere->jour_texte();
    return;
  }

  public static function permanences_futures(& $futures): bool {
    $perm = Permanence::cette_semaine();
    $enregistrement = new Enregistrement_Permanence($perm);
    $enregistrement->collecter_futures($futures);
    $ok = true;
    return $ok;
  }
}
// ============================================================================
?>

