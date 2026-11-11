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
 * description : Test unitaire de la classe Enregistreur_Permanence
 * utilisation : phpunit --testdox <chemin_vers_ce_fichier_php>
 * dependances :
 * - enregistrement present dans la table de la base de donnees de test
 * ----------------------------------------------------------------------------
 * creation : 09-oct-2024 pchevaillier@gmail.com
 * revision : 15-feb-2026 pchevaillier@gmail.com + testTroncatureCalendrierPermanencesPourEquipe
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
require_once('php/enregistreur/enregistreur_permanence.php');

// --- autres classes
require_once('php/bdd/enregistrement_permanence.php');

// ============================================================================
/**
 * Test case.
 */
final class Enregistreur_PermanenceTest extends TestCase {
  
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

  public function testExtensionCalendrierPermanencesPourEquipe(): void {

    $codes_membres = [];
    $ok = Enregistreur_Permanence::etendre_calendrier($codes_membres); // methode sous test
    $this->assertEquals(0, $ok);

    $codes_membres = [101, 102, 103];
    $ok = Enregistreur_Permanence::etendre_calendrier($codes_membres); // methode sous test
    $this->assertEquals(1, $ok);
  }
  
  public function testTroncatureCalendrierPermanencesPourEquipe(): void {

    $taille_equipe = count($this->table_permanences->codes_membre);

    // -- A partir d'une annee dans le futur, donc rien a tronquer
    $annee = 2999;
    $semaine = 1;
    $status = Enregistreur_Permanence::tronquer_calendrier($semaine, $annee); // methode sous test
    $this->assertEquals(1, $status);
    
    // -- A partir d'une permanence dans le passe
    $this->table_permanences->reinitialiser_table();
    $annee = $this->table_permanences->annee;
    $semaine = $taille_equipe;
    $status = Enregistreur_Permanence::tronquer_calendrier($semaine, $annee); // methode sous test
    $this->assertEquals(1, $status);
  }
  
  public function testModificationResponsablePermanence(): void {
    
    $this->table_permanences->creer_donnees();

    // arguments avec valeur non valide
    $annee = 0;
    $semaine = 0;
    $code_nouveau_responsable = 0;
    $fait = Enregistreur_Permanence::changer_responsable($semaine,
                                                       $annee,
                                                       $code_nouveau_responsable);
    $this->assertFalse($fait);

    // Enregistrement inexistant
    $annee = 2099;
    $semaine = 1;
    $code_nouveau_responsable = 101;
    $fait = Enregistreur_Permanence::changer_responsable($semaine,
                                                       $annee,
                                                       $code_nouveau_responsable);
    $this->assertFalse($fait);

    // Enregistrement existant et arguments avec valeur correcte
    $perm = Enregistrement_Permanence::rechercher_derniere();
    $annee = $perm->annee();
    $semaine = $perm->semaine();
    $code_nouveau_responsable = $code_ancien_responsable + 1;

    $fait = Enregistreur_Permanence::changer_responsable($semaine,
                                                       $annee,
                                                       $code_nouveau_responsable);
    $this->assertTrue($fait);
    $perm = Enregistrement_Permanence::rechercher_derniere();
    $this->assertEquals($code_nouveau_responsable, $perm->code_responsable());
    
  }

  public function testPermutationResponsablesEntreDeuxPermanences(): void {
    
    $taille_equipe = count($this->table_permanences->codes_membre);
    $this->table_permanences->creer_donnees();

    // arguments avec valeurs invalides
    $annee_1 = 0; // invalide
    $semaine_1 = 0; // invalide
    $annee_2 = $this->table_permanences->annee;
    $semaine_2 = $taille_equipe - 1;
    $fait = Enregistreur_Permanence::permuter_responsable($semaine_1,
                                                       $annee_1,
                                                       $semaine_2,
                                                       $annee_2);
    $this->assertFalse($fait);
  
    // Deuxieme perm inexistante
    $annee_1 = 2099;
    $semaine_1 = 1;
    $annee_2 = $this->table_permanences->annee;
    $semaine_2 = $taille_equipe - 1;
    $code_resp2_avant = Enregistrement_Permanence::lire_code_responsable($semaine_2, $annee_2);
    
    $fait = Enregistreur_Permanence::permuter_responsable($semaine_1,
                                                       $annee_1,
                                                       $semaine_2,
                                                       $annee_2);
    $this->assertFalse($fait);
    $code_resp2_apres = Enregistrement_Permanence::lire_code_responsable($semaine_2, $annee_2);
    $this->assertEquals($code_resp2_avant, $code_resp2_apres);
    
    // Deuxieme perm inexistante
    $annee_1 = $this->table_permanences->annee;
    $semaine_1 = $taille_equipe - 1;
    $annee_2 = 2099;
    $semaine_2 = 1;
    $code_resp1_avant = Enregistrement_Permanence::lire_code_responsable($semaine_1, $annee_1);
    
    $fait = Enregistreur_Permanence::permuter_responsable($semaine_1,
                                                       $annee_1,
                                                       $semaine_2,
                                                       $annee_2);
    $this->assertFalse($fait);
    $code_resp1_apres = Enregistrement_Permanence::lire_code_responsable($semaine_1, $annee_1);
    $this->assertEquals($code_resp1_avant, $code_resp1_apres);
    
    // arguments avec valeurs valides
    $annee_1 = $this->table_permanences->annee;
    $semaine_1 = 1;
    $annee_2 = $this->table_permanences->annee;
    $semaine_2 = $taille_equipe - 1;
    
    $code_resp1_avant = Enregistrement_Permanence::lire_code_responsable($semaine_1, $annee_1);
    $code_resp2_avant = Enregistrement_Permanence::lire_code_responsable($semaine_2, $annee_2);

    $fait = Enregistreur_Permanence::permuter_responsable($semaine_1,
                                                       $annee_1,
                                                       $semaine_2,
                                                       $annee_2);
    $this->assertTrue($fait);
    $code_resp1_apres = Enregistrement_Permanence::lire_code_responsable($semaine_1, $annee_1);
    $code_resp2_apres = Enregistrement_Permanence::lire_code_responsable($semaine_2, $annee_2);
    $this->assertEquals($code_resp1_apres, $code_resp2_avant);
    $this->assertEquals($code_resp2_apres, $code_resp1_avant);
  }
}
// ============================================================================
?>
