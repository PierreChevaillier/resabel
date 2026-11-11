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
 * description : Classe utilitaire pour les tests unitaires 
 *               sur la table des permanences
 * utilisation : PHP 8.5, include_once <chemin_vers_ce_fichier_php>
 * dependances :
 * - 
 * ----------------------------------------------------------------------------
 * creation : 06-nov-2026 pchevaillier@gmail.com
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
declare(strict_types=1);

// ----------------------------------------------------------------------------
// --- Acces a la base de donnees dediee au test
include_once './base_donnees.php';
include_once './table_base_donnees.php';

// ============================================================================

class Table_Permanences extends Table_Base_Donnees {
  
  public array $codes_membre = [101, 102, 103] {
    get { return $this->codes_membre; }
  }

  public int $annee = 2026 {
    get { return $this->annee; }
  }

  public function creer_donnees(): bool {

    $requete = self::$bdd->prepare("INSERT INTO " . $this->source
                                   . " (annee, semaine, code_membre)"
                                   . "VALUES (:annee, :semaine, :code_membre)"
                                   );
    $ok = false;
    try {
      // permanences de l'annee
      $semaine = 1;
      $annee = $this->annee;
      foreach ($this->codes_membre as $code_membre) {
        $requete->bindParam(':annee', $annee, PDO::PARAM_INT);
        $requete->bindParam(':semaine', $semaine, PDO::PARAM_INT);
        $requete->bindParam(':code_membre', $code_membre, PDO::PARAM_INT);
        $ok = $requete->execute();
        if (! $ok) break;
        $semaine++;
      }
      // permanences de l'annee precedente
      $annee = $this->annee - 1;
      $dernier_jour = new Instant($annee . '-12-31 23:59:00');
      $num_semaine_dernier_jour = $dernier_jour->numero_semaine();
      if ($num_semaine_dernier_jour == 1) {
        $dernier_jour = new Instant($annee . '-12-24 23:59:00');
        $num_semaine_dernier_jour = $dernier_jour->numero_semaine();
      }
      $code_membre = $this->codes_membre[0];
      for ($semaine = 1; $semaine <= $num_semaine_dernier_jour; $semaine++) {
        $requete->bindParam(':annee', $annee, PDO::PARAM_INT);
        $requete->bindParam(':semaine', $semaine, PDO::PARAM_INT);
        $requete->bindParam(':code_membre', $code_membre, PDO::PARAM_INT);
        $ok = $requete->execute();
        if (! $ok) break;
      }
    } catch (PDOexception $e) {
      Base_Donnees::sortir_sur_exception($this->source(), $e);
    }
    return $ok;
  } 

  public function creer_donnees_apres_cette_semaine(): bool {
    $requete = self::$bdd->prepare("INSERT INTO " . $this->source
                                   . " (annee, semaine, code_membre)"
                                   . "VALUES (:annee, :semaine, :code_membre)"
                                   );
    $ok = false;
    $perm = Permanence::cette_semaine();
    
    try {
      foreach ($this->codes_membre as $code_membre) {
        $annee = $perm->annee();
        $semaine = $perm-> semaine();
        $requete->bindParam(':annee', $this->annee, PDO::PARAM_INT);
        $requete->bindParam(':semaine', $semaine, PDO::PARAM_INT);
        $requete->bindParam(':code_membre', $code_membre, PDO::PARAM_INT);
        $ok = $requete->execute();
        if (! $ok) break;
        $perm = $perm->prochaine();
      }
    } catch (PDOexception $e) {
      Base_Donnees::sortir_sur_exception($this->source(), $e);
    }
    return $ok;
  }
}
// ============================================================================
?>
