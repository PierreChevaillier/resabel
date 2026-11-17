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
 * description : classe Permanence - personne resp. organisation des sorties
 * utilisation : php - require_once <chemin_vers_ce_fichier_php>
 * dependances :
 * - aucune
 * ----------------------------------------------------------------------------
 * creation : 28-mai-2019 pchevaillier@gmail.com
 * revision : 28-dec-2019 pchevaillier@gmail.com impact refonte Calendrier
 * revision : 09-oct-2024 pchevaillier@gmail.com typage
 * revision : 15-fev-2025 pchevaillier@gmail.com + prochaine()
 * revision : 04-nov-2026 pchevaillier@gmail.com + nombre_semaines_depuis() * cette_semaine()
 * ----------------------------------------------------------------------------
 * commentaires :
 * -
 * attention :
 * -
 * a faire :
 * -
 * ============================================================================
 */

require_once 'php/metier/calendrier.php';
require_once 'php/metier/personne.php';
  
// ============================================================================
class Permanence {
  
  public static function semaine_valide(int $semaine, int $annee): bool {
    $condition = ($semaine > 0 && $semaine < 54) && ($annee > 2014 && $annee < 2100);
    return $condition;
  }
  
  public $responsable = null;
  public function responsable(): ?Personne { return $this->responsable; }
  public function def_responsable(Personne $personne): void { $this->responsable = $personne;}
  
  private $semaine = 0;
  public function semaine(): int { return $this->semaine; }
  
  private $annee = 0;
  public function annee(): int { return $this->annee; }
  
  public function code_responsable(): int { return $this->responsable->code(); }
  
  public function __construct(int $semaine, int $annee) {
    $this->semaine = $semaine;
    $this->annee = $annee;
  }

  /**
   * Creation de la permanence pour la semaine en cours
   */
  public static function cette_semaine(): Permanence {
    $j = Calendrier::aujourdhui();
    return new Permanence($j->numero_semaine(), Calendrier::annee_semaine($j));
  }

  public function prochaine(): Permanence {
    $j = $this->jour();
    $jour_prochaine = $j->add(new DateInterval('P7D'));
    $prochaine = new Permanence($jour_prochaine->numero_semaine(),
                                Calendrier::annee_semaine($jour_prochaine));
    return $prochaine;
  }
  
  public function precedente(): Permanence {
    $j = $this->jour();
    $jour_precedente = $j->sub(new DateInterval('P7D'));
    $precedente = new Permanence($jour_precedente->numero_semaine(),
                                Calendrier::annee_semaine($jour_precedente));
    return $precedente;
  }

  public function egale(Permanence $perm): bool {
    return (($this->annee == $perm->annee) && ($this->semaine == $perm->semaine));
  }
  
  public function jour(): Instant {
    return Calendrier::date_jour_semaine(6, $this->semaine, $this->annee);
  }
  
  public function jour_texte(): string {
    return $this->jour()->date_texte();
  }

  public function nombre_semaines_depuis(Permanence $permanence): int {
    $a1 = $permanence->annee();
    $a2 = $this->annee();
    if ($a1 == $a2) {
        $n = $this->semaine() - $permanence->semaine();
    } else {
      $n = 0;
      for ($a = $a1; $a <= $a2; $a++) {
        if ($a == $a2) {
          $n = $n + $this->semaine();
        } else {
          $dernier_jour = new Instant($a . '-12-31 23:59:00');
          $num_semaine_dernier_jour = $dernier_jour->numero_semaine();
          if ($num_semaine_dernier_jour == 1) {
            $dernier_jour = new Instant($a . '-12-24 23:59:00');
            $num_semaine_dernier_jour = $dernier_jour->numero_semaine();
          }
          if ($a == $a1) {
            $n = $n + $num_semaine_dernier_jour - $permanence->semaine();
          } else {
            $n = $n + $num_semaine_dernier_jour;
          } 
        }
      }
    }
    $n = $n + 1; // on compte la semaine de la permanence de depart
    return $n;
  }

}

// ============================================================================
?>
