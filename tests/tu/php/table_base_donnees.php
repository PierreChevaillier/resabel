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
 *               sur une table de la base de donnees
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

// ============================================================================

abstract class Table_Base_Donnees { 
  
  protected static ?PDO $bdd = null;

  public readonly string $nom_table;

  public function __construct(string $nom_table) {
    $this->nom_table = $nom_table;
  }

  public function connecter_base(): void {
    print("Connection to the database" . PHP_EOL);
    self::$bdd = Base_Donnees::acces();
  }

  public function deconnecter_base(): void {
    print("Delete connection handler" . PHP_EOL);
    self::$bdd = null;
  }
  
  protected string $source {
    get => PREFIX_TABLE . $this->nom_table;
  }

  public function nombre_enregistrement(): int {
    $nombre = -1;
    $sql_query = 'SELECT count(*) as n FROM ' . $this->source;
    $resultat = self::$bdd->query($sql_query);
    if ($donnee = $resultat->fetch(PDO::FETCH_OBJ))
      $nombre = $donnee->n;
    $resultat->closeCursor();
    return $nombre;
  }

  public function vider_table(): void {
    $sql_query = 'TRUNCATE TABLE ' . $this->source;
    self::$bdd->query($sql_query);
  }

  public function reinitialiser_table(): void {
    $this->vider_table();
    $this->creer_donnees();
  }

  abstract public function creer_donnees(): bool;

}

// ============================================================================
?>
