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
 * description : Test unitaire de la classe Collecteur_Permanence
 * utilisation : phpunit --testdox <chemin_vers_ce_fichier_php>
 * dependances :
 * - enregistrement present dans la table de la base de donnees de test
 * ----------------------------------------------------------------------------
 * creation : 09-oct-2024 pchevaillier@gmail.com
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

use PHPUnit\Framework\TestCase;

// ----------------------------------------------------------------------------
// --- Classes de l'environnement de test

// --- Acces a la base de donnees dediee au test
include_once './base_donnees.php';

require_once './table_permanences.php';

// --- Classes de l'application
set_include_path('./../../../');

include_once('php/utilitaires/definir_locale.php');

// --- Classe sous test
require_once('php/collecteur/collecteur_permanence.php');

// ============================================================================
/**
 * Test case.
 */
final class Collecteur_PermanenceTest extends TestCase {
  
  private Table_Permanences $table_permanences;

   /**
   * Prepares the environment before running a test.
   */
  protected function setUp(): void {
    parent::setUp();
    $this->table_permanences = new Table_Permanences('permanences');
    $this->table_permanences->connecter_base();
    $this->table_permanences->vider_table();
  }

  /**
   * Cleans up the environment after running a test.
   */
  protected function tearDown(): void {
    $this->table_permanences->deconnecter_base();
    parent::tearDown();
  }

  /**
   * Unit tests.
   */

  public function testCalendrierEstVide(): void {

  // --- cas ou le calendrier est vide
    $vide = Collecteur_Permanence::calendrier_est_vide();
    $this->assertTrue($vide);

    // --- cas ou le calendrier n'est pas vide
    $this->table_permanences->creer_donnees();
    $vide = Collecteur_Permanence::calendrier_est_vide();
    $this->assertFalse($vide);
  }
  
  public function testDernierePermanenceAvantCetteSemaine(): void {

    // --- cas ou le calendrier est vide
    $avant = Collecteur_Permanence::derniere_permanence_est_avant_cette_semaine();
    $this->assertTrue($avant);

    // --- cas ou la derniere permanence est dans le passe
    $this->table_permanences->creer_donnees();
    $avant = Collecteur_Permanence::derniere_permanence_est_avant_cette_semaine();
    $this->assertTrue($avant);

    // --- cas ou la derniere permanence est dans le futur
    $this->table_permanences->vider_table();
    $this->table_permanences->creer_donnees_apres_cette_semaine();    
    $avant = Collecteur_Permanence::derniere_permanence_est_avant_cette_semaine();
    $this->assertFalse($avant);

  }
  
  public function testPremierePermanenceExtensionCalendrier(): void {
    $cette_semaine = Permanence::cette_semaine();

    // --- cas ou le calendrier est vide
    $premiere = Collecteur_Permanence::premiere_permanence_extension_calendrier();
    $this->assertTrue($premiere->egale($cette_semaine));

    // --- cas ou la derniere permanence est dans le passe
    $this->table_permanences->creer_donnees();
    $premiere = Collecteur_Permanence::premiere_permanence_extension_calendrier();
    $this->assertTrue($premiere->egale($cette_semaine));

    // --- cas ou la derniere permanence est dans le futur
    $this->table_permanences->vider_table();
    $this->table_permanences->creer_donnees_apres_cette_semaine();
    $derniere = Enregistrement_Permanence::rechercher_derniere();
    $perm = $derniere->prochaine();
    $premiere = Collecteur_Permanence::premiere_permanence_extension_calendrier();
    $this->assertTrue($premiere->egale($perm));

  }
  
  public function testDernierePermanenceExtensionCalendrier(): void {
    $premiere = Collecteur_Permanence::premiere_permanence_extension_calendrier();
    $nb_semaines = 0;
    $derniere = Collecteur_Permanence::derniere_permanence_extension_calendrier($premiere, $nb_semaines);
    $this->assertTrue($derniere->egale($premiere));
    //print("Extension du " . $premiere->jour_texte() . " au " . $derniere->jour_texte() . PHP_EOL);
    
    $nb_semaines = 3;
    $derniere = Collecteur_Permanence::derniere_permanence_extension_calendrier($premiere, $nb_semaines);
    $this->assertEquals($nb_semaines, $derniere->nombre_semaines_depuis($premiere) - 1);
    //print("Extension du " . $premiere->jour_texte() . " au " . $derniere->jour_texte() . PHP_EOL);
  }
  
  public function testDatesExtensionCalendrier(): void {
    $debut = "";
    $fin = "";
    $nb_semaines = 3;
    Collecteur_Permanence::dates_extension_calendrier($nb_semaines, $debut, $fin);
    print("Extension du " . $debut . " au " . $fin . PHP_EOL);
  }

  public function testPermanencesFutures(): void {
    $this->table_permanences->creer_donnees();
    $futures = array();
    $ok = Collecteur_Permanence::permanences_futures($futures);
    $this->assertTrue($ok);
    $this->assertNotEmpty($futures);
  }
}
// ============================================================================
?>
