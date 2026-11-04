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
 * description : Tests fonctionnels unitaires de la classe Permanence
 * utilisation : phpunit --testdox <chemin_vers_ce_fichier_php>
 * dependances :
 * - aucune
 * utilise avec :
 * - PHP 8.5 et PHPUnit 13.4 sur macOS 27
 * ----------------------------------------------------------------------------
 * creation : 04-nov-2026 pchevaillier@gmail.com
 * revision : 
 * ----------------------------------------------------------------------------
 * commentaires :
 * - 
 * attention :
 * -
 * a faire :
 * - a completer
 * ============================================================================
 */
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

set_include_path('./../../..');

require_once 'php/metier/permanence.php';

/**
 * Permanence test case.
 */
final class PermanenceTest extends TestCase {

  /**
   * instance of the class under test
   * @var $permanence
   */
  private Permanence $permanence;

  /**
   * Tests
   */
  public function testNombreSemainesDepuis(): void {
    $a1 = 2026; // 53 semaines en 2026
    $s1= 5;

    $a2 = $a1;
    $s2 = $s1;
    $this->permanence = new Permanence($semaine = $s2, $annee = $a2);
    $permanence = new Permanence($semaine = $s1, $annee = $a1);
    $nb_semaines = $this->permanence->nombre_semaines_depuis($permanence); // under test
    $this->assertEquals(1, $nb_semaines);

    $a2 = $a1;
    $s2 = $s1 - 2;
    $this->permanence = new Permanence($semaine = $s2, $annee = $a2);
    $permanence = new Permanence($semaine = $s1, $annee = $a1);
    $nb_semaines = $this->permanence->nombre_semaines_depuis($permanence); // under test
    $this->assertEquals($s2 - $s1 + 1, $nb_semaines);

    $a2 = $a1 + 1; // 2027, 52 semaines en 2027
    $s2 = $s1 - 2;
    $this->permanence = new Permanence($semaine = $s2, $annee = $a2);
    $nb_semaines = $this->permanence->nombre_semaines_depuis($permanence); // under test
    $n = (53 - $s1 + 1) + $s2;
    $this->assertEquals($n, $nb_semaines);

    $a2 = $a1 + 2; // 2028
    $s2 = $s1 - 2;
    $this->permanence = new Permanence($semaine = $s2, $annee = $a2);
    $nb_semaines = $this->permanence->nombre_semaines_depuis($permanence); // under test
    $n = (53 - $s1 + 1) + 52 + $s2;
    $this->assertEquals($n, $nb_semaines);
  }
 
}
// ===========================================================================
?>
