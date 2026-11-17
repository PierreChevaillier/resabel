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
 * description : Tests fonctionnels unitaires de la classe Enregistrement_Permanence
 * utilisation : phpunit --testdox <chemin_vers_ce_fichier_php>
 * dependances :
 * - structure table
 * utilise avec :
 * - PHP 8.2 et PHPUnit 9.5 sur macOS 13.6
 * ----------------------------------------------------------------------------
 * creation : 05-oct-2024 pchevaillier@gmail.com
 * revision : 30-oct-2026 pchevaillier@gmail.com creation locale des enreg. dans la table
 * ----------------------------------------------------------------------------
 * commentaires :
 * - en evolution
 * attention :
 * -
 * a faire :
 * - a completer
 * ============================================================================
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

// ----------------------------------------------------------------------------
// --- Classes de l'enviromment de test
include_once './base_donnees.php';

// --- Classes de l'application
set_include_path('./../../../');

// classe sous test
require_once('php/bdd/enregistrement_permanence.php');

// autres classes
require_once 'php/metier/calendrier.php';
require_once 'php/metier/permanence.php';

// ============================================================================
/**
 * Test case.
 */
class Enregistrement_PermanenceTest extends TestCase {

  private static ?PDO $bdd = null;
  private static $nom_table = "permanences";

  private $enregistrement;
//  private $permanences = array();

  private int $annee = 2026;
  private $codes_membre = [101, 102, 103];


  public static function setUpBeforeClass(): void {
    print("Test case: Connection to the database" . PHP_EOL);
    self::$bdd = Base_Donnees::acces();
  }

  public static function tearDownAfterClass(): void {
    print("Test case: Delete connection handler" . PHP_EOL);
    self::$bdd = null;
  }
  
  /**
   * Prepares the environment before running a test.
   */
  protected function setUp(): void {
    parent::setUp();
    $this->vider_table();
  }


  private function creer_permanences_existantes(): bool {
    $source = PREFIX_TABLE . self::$nom_table;

    $requete = self::$bdd->prepare("INSERT INTO " . $source
                                   . " (annee, semaine, code_membre)"
                                   . "VALUES (:annee, :semaine, :code_membre)"
                                   );
    $ok = false;
    try {
      // permanences de l'annee
      $semaine = 1;
      foreach ($this->codes_membre as $code_membre) {
        $requete->bindParam(':annee', $this->annee, PDO::PARAM_INT);
        $requete->bindParam(':semaine', $semaine, PDO::PARAM_INT);
        $requete->bindParam(':code_membre', $code_membre, PDO::PARAM_INT);
        $ok = $requete->execute();
        if (! $ok) break;
        $semaine = $semaine + 1;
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
      Base_Donnees::sortir_sur_exception($source, $e);
    }
    return $ok;
  }

  private function nombre_enregistrement(): int {
    $nombre = -1;
    $source = PREFIX_TABLE . self::$nom_table;
    $sql_query = 'SELECT count(*) as n FROM ' . $source;
    $resultat = self::$bdd->query($sql_query);
    if ($donnee = $resultat->fetch(PDO::FETCH_OBJ))
      $nombre = $donnee->n;
    $resultat->closeCursor();
    return $nombre;
  }

  private function vider_table(): void {
    $source = PREFIX_TABLE . self::$nom_table;
    $sql_query = 'TRUNCATE TABLE ' . $source;
    self::$bdd->query($sql_query);
  }

  private function lire_code_responsable(Permanence $perm) : int {
    try {
      $code_resp = 0;
      $annee = $perm->annee();
      $semaine = $perm->semaine();
      $source = PREFIX_TABLE . self::$nom_table;
      
      $code_sql = "SELECT code_membre FROM " .  $source . " WHERE annee = :annee AND semaine = :semaine LIMIT 1";
      echo $code_sql . PHP_EOL;
      $requete= self::$bdd->prepare($code_sql);
      $requete->bindParam(':annee', $annee, PDO::PARAM_INT);
      $requete->bindParam(':semaine', $semaine, PDO::PARAM_INT);
      $requete->execute();
      $requete->execute();
      if ($donnee = $requete->fetch(PDO::FETCH_OBJ))
         $code_resp = $donnee->code_membre;
      return $code_resp;
    } catch (PDOException $e) {
      Base_Donnees::sortir_sur_exception(self::source(), $e);
    }
  }
   
  /**
   * Teste le nom de la table source des informations
   */
  public function testSourceTablePermanence(): void {
    $this->assertEquals(PREFIX_TABLE . self::$nom_table, Enregistrement_Permanence::source());
  }

  /**
   * Attention : la table peut etre vide
   */
  public function testLireDernierePermanenceEnregistree(): void {

    /**
     * Cas ou la table des permanences est vide
     */
    $perm = Enregistrement_Permanence::rechercher_derniere(); // methode sous test
    $this->assertNull($perm);

    /**
     * Cas ou la table contient deja des permanences
     */
    $this->creer_permanences_existantes();

    $perm = Enregistrement_Permanence::rechercher_derniere(); // methode sous test
    $this->assertNotNull($perm);
    $this->assertEquals($this->annee, $perm->annee());
    $nb_semaine = count($this->codes_membre);
    $this->assertEquals($nb_semaine, $perm->semaine());
    $this->assertEquals($this->codes_membre[$nb_semaine - 1], $perm->code_responsable());

    /*
    echo PHP_EOL, "derniere permanence enregistree :",
        " annee = " , $perm->annee(),
        " semaine = " , $perm->semaine(),
      PHP_EOL;
      */
  }
  
  /**
   * Recherche des eventuelles parmanences posterieures a une permanence donnee
   */
  public function testCollectePermanencesFutures(): void {
 
    $futures = array();
    $annee = 0;
    $semaine = 0;
    $this->enregistrement = new Enregistrement_Permanence();
    
    /**
     *  Cas ou la table est vide : 
     *  on a besoin d'une permanence de reference fictive
     *  on la choisit tres ancienne
     */
    $perm = new Permanence($semaine = 1, $annee = 1970);
    $this->enregistrement->def_permanence($perm);    
    $this->enregistrement->collecter_futures($futures); // methode sous test
    $this->assertEquals(0, count($futures));

    /**
     * A partir de maintenant, la table contient des enregistrements
     */
    $this->creer_permanences_existantes();

    /**
     * cas ou il n'y a pas de permanence enregistrees apres la permanence
     */
    $derniere = Enregistrement_Permanence::rechercher_derniere();
    $annee = $derniere->annee() + 1;
    $semaine = 1;
    $perm = new Permanence($semaine, $annee);
    $this->enregistrement->def_permanence($perm);    
    $this->enregistrement->collecter_futures($futures); // methode sous test
    $this->assertEquals(0, count($futures));
    
    // cas d'une permanence dans l'annee civile courante
    if (! is_null($derniere)) {
      $annee = $derniere->annee();
      $semaine = max(1, $derniere->semaine() - 1);
      $perm = new Permanence($semaine, $annee);
    
      echo PHP_EOL, "permanence reference :",
        " annee = " , $perm->annee(),
        " semaine = " , $perm->semaine(),
      PHP_EOL;
      
      $this->enregistrement = new Enregistrement_Permanence();
      $this->enregistrement->def_permanence($perm);
    
      $futures = array();
      $this->enregistrement->collecter_futures($futures);
      $n = count($futures);
      $this->assertEquals(2, $n);
      $this->assertEquals($annee, $futures[0]->annee());
      $this->assertEquals($semaine, $futures[0]->semaine());
      $this->assertEquals($derniere->annee(), $futures[1]->annee());
      $this->assertEquals($derniere->semaine(), $futures[1]->semaine());
    }
    
    // cas d'une permanence avant l'annee civile courante
    // ATTENTION : suppose que la donnee existe (cf. $this->creer_permanences_existantes())
    if (! is_null($derniere)) {
      $annee = $derniere->annee() - 1;
      $semaine = max(1, $derniere->semaine() - 1);
      $perm = new Permanence($semaine, $annee);
    
      echo PHP_EOL, "permanence reference (dans annee avant la derniere) :", " annee = " , $perm->annee(), " semaine = " , $perm->semaine(), PHP_EOL;
      
      $this->enregistrement = new Enregistrement_Permanence();
      $this->enregistrement->def_permanence($perm);
    
      $futures = array();
      $this->enregistrement->collecter_futures($futures); // methode sous test
      $nb_futures = count($futures);
      $n = $derniere->nombre_semaines_depuis($perm);
        
      echo PHP_EOL, "derniere semaine de l'annee precedente :", $num_semaine_dernier_jour, PHP_EOL;
      
      $this->assertEquals($n, $nb_futures, "nombre de permanence(s)"); // premiere verification a faire
      $this->assertEquals($annee, $futures[0]->annee(), "annee de la premiere future perm");
      $this->assertEquals($semaine, $futures[0]->semaine(), "semaine de la premiere future perm");
      $this->assertEquals($derniere->annee(), $futures[$nb_futures - 1]->annee());
      $this->assertEquals($derniere->semaine(), $futures[$nb_futures - 1]->semaine());
    }
  }

  /**
   * Evaluation de l'identite du responsable d'une permanence
   */
  public function testPermanenceACommeResponsable(): void {

    // -- Cas ou la table est vide
    $permanence = new Permanence($semaine = 1, $annee = 1970);
    $enregistrement_perm = new Enregistrement_Permanence($permanence);

    $personne = new Personne(1);
    $condition = $enregistrement_perm->a_comme_responsable($personne);
    $this->assertFalse($condition);

    $this->creer_permanences_existantes();

    // Il faut une permanence qui existe, on prend la derniere
    $perm = Enregistrement_Permanence::rechercher_derniere();
    if (! is_null($perm)) {
      $this->enregistrement = new Enregistrement_Permanence();
      $this->enregistrement->def_permanence($perm);
      
      $code_membre = $perm->code_responsable();
      $personne = new Personne($code_membre);
      
      $valeur = $this->enregistrement->a_comme_responsable($personne);
      $this->assertTrue($valeur);
      
      $code_membre = $code_membre + 1;
      $autre_personne = new Personne($code_membre);
      
      $valeur = $this->enregistrement->a_comme_responsable($autre_personne);
      $this->assertFalse($valeur);
    }
  }
  
  public function testChangementResponsable(): void {
    // Il faut une permanence, on prend la derniere
    $this->creer_permanences_existantes();
    $perm = Enregistrement_Permanence::rechercher_derniere();

    if (! is_null($perm)) {
      $code_resp_avant = $perm->code_responsable();
      
      $this->enregistrement = new Enregistrement_Permanence();
      $this->enregistrement->def_permanence($perm);
      
      $code_nouveau_resp = $code_resp_avant + 1;
      $fait = $this->enregistrement->changer_responsable($code_nouveau_resp);
      $this->assertTrue($fait);
      
      $code_membre_apres = $this->lire_code_responsable($perm);
      $this->assertEquals($code_nouveau_resp , $code_membre_apres);
      
      // effacement effet de bord du test
      $this->enregistrement->changer_responsable($code_resp_avant);
    }
  }

  /**
   * Test de la suppression des permanences posterieure a une permanence, 
   *  y compris cette derniere
   */
  
  public function testSuppressionPermanenceEtSuivantes(): void {

    /**
     * Cas ou la permanence n'a pas ete definie
     */
    $this->enregistrement = new Enregistrement_Permanence();
    $status = $this->enregistrement->supprimer_permanence_et_suivantes();
    $this->assertEquals(-1, $status);
  
    /**
     * Cas ou la table est vide
     */
    $perm = new Permanence($semaine = 1, $annee = 1970);
    $this->enregistrement->def_permanence($perm);    

    $status = $this->enregistrement->supprimer_permanence_et_suivantes();
    $this->assertEquals(1, $status);

    // ---------------------------------------------------------------------------
    // A partir de maintenant, la table contient des donnees coherentes

    $this->creer_permanences_existantes();
    $n0 = $this->nombre_enregistrement();

    $derniere = Enregistrement_Permanence::rechercher_derniere();

    /**
     * cas ou il n'y a pas de permanence enregistrees apres la permanence
     * => aucun enregistrement n'est supprime
     */
    $annee = $derniere->annee() + 1;
    $semaine = 1;
    $perm = new Permanence($semaine, $annee);
    $this->enregistrement->def_permanence($perm);    
    $status = $this->enregistrement->supprimer_permanence_et_suivantes();
    $this->assertEquals(1, $status);
    $n1 = $this->nombre_enregistrement();
    $this->assertEquals($n0, $n1);

    /**
     * cas d'une permanence dans l'annee civile courante
     * */ 
    $annee = $derniere->annee();
    $semaine = max(1, $derniere->semaine() - 1);
    $perm = new Permanence($semaine, $annee);
  
    $this->enregistrement->def_permanence($perm);
    $status = $this->enregistrement->supprimer_permanence_et_suivantes();
    $this->assertEquals(1, $status);
    $n1 = $this->nombre_enregistrement();
    $nb_permanences_supprimees = $derniere->nombre_semaines_depuis($perm);
    $this->assertEquals($n0 - $nb_permanences_supprimees, $n1);

    // cas d'une permanence avant l'annee civile courante
    // ATTENTION : suppose que la donnee existe (cf. $this->creer_permanences_existantes())
    
    $derniere = Enregistrement_Permanence::rechercher_derniere();
    if (! is_null($derniere)) {
      $annee = $derniere->annee() - 1;
      $semaine = max(1, $derniere->semaine() - 1);
      $perm = new Permanence($semaine, $annee);    
      $this->enregistrement->def_permanence($perm);

      $n0 = $this->nombre_enregistrement();
      $status = $this->enregistrement->supprimer_permanence_et_suivantes();
      $this->assertEquals(1, $status);
      $n1 = $this->nombre_enregistrement();
      $nb_permanences_supprimees = $derniere->nombre_semaines_depuis($perm);
      $this->assertEquals($n0 - $nb_permanences_supprimees, $n1);
    }

  }
}
// ==========================================================================
?>
