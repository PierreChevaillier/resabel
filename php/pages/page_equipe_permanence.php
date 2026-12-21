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
 * description : Definition de la classe Page_Accueil_PersoPage_Equipe_Permanence
 *               gestion de la liste des personnes membres de l'equipe 
 *               assurant les permanences du club
 * utilisation : php - require_once <chemin_vers_ce_fichier_php>
 * dependances :
 * - bootstrap 5.3
 * - valeur variables $_SESSION
 * ----------------------------------------------------------------------------
 * creation : 20-dec-2026 pchevaillier@gmail.com
 * revision :  
 * ----------------------------------------------------------------------------
 * commentaires :
 * - en cours d'evolution
 * attention :
 * - incomplet
 * a faire :
 * ============================================================================
 */

// --- Classes utilisees
require_once 'php/elements_page/generiques/entete_contenu_page.php';
require_once 'php/elements_page/generiques/entete_section.php';
require_once 'php/elements_page/specifiques/page_menu.php';

require_once 'php/metier/struct_orga.php';
require_once 'php/collecteur/collecteur_equipe_permanence.php';
require_once 'php/bdd/enregistrement_struct_orga.php';
require_once 'php/elements_page/specifiques/table_struct_orga.php';

// ----------------------------------------------------------------------------
class Page_Equipe_Permanence extends Page_Menu {
  
  private ?Composante $composante = null;
  private array $roles_possibles = array();
  private array $roles_affectes = array();
 
  private array $tables = array();
  
  public function __construct(string $nom_site, 
                              string $nom_page, 
                              ?array $liste_feuilles_style = null) {
    $code_composante = Collecteur_Equipe_Permanence::$code_equipe_permanence;
    $this->composante = new Composante($code_composante);
    $ok = Enregistrement_Composante::lire($code_composante, $this->composante);
    //print_r($this->composante);
    $ok = Enregistrement_Role_Composante::collecter($code_composante, $this->roles_possibles);  
    $ok = Enregistrement_Entite_Organisationnelle::collecter_codes_roles_affectes($code_composante, 
      $this->roles_affectes); 
    parent::__construct($nom_site, $nom_page, $liste_feuilles_style);
  }

  public function definir_elements() {
    
    parent::definir_elements();
    
    $element = new Entete_Contenu_Page();
    $code_html = '<span class="d-none d-md-inline">' . $this->composante->nom() . '</span>' 
      . '<span class="d-inline d-md-none">' . $this->composante->nom_court() . '</span>';
    $element->def_titre($code_html);
    $this->ajoute_element_haut($element);

    /*
     if (isset($_SESSION['adm'])) {
      $formulaire = new Formulaire_Role_Membre($this);
      $this->ajoute_contenu($formulaire);
     }
    */
     
     // Affichage de la composition de l'équipe
    foreach ($this->roles_affectes as $code_role) {
      $role = $this->roles_possibles[$code_role];
      //print_r($role);
      $element = new Entete_Section();
      $this->ajoute_contenu($element);
      $titre_section_role = "Role " . $role->nom_feminin; 
      if ($role->nom_masculin != $role->nom_feminin)
        $titre_section_role =  $titre_section_role . "/" . $role->nom_masculin;
      $element->def_titre($titre_section_role);
      $table = new Table_Membres_Role($this, $this->composante, $role);
      $this->ajoute_contenu($table);
    }
      
  }

  public function initialiser() {
    /*
    $code_composante = Collecteur_Equipe_Permanence::$code_equipe_permanence;
    $ok = Enregistrement_Composante::lire($code_composante, $this->composante);
    print_r($this->composante);
    $ok = Enregistrement_Role_Composante::collecter($code_composante, $this->roles_possibles);
    print_r($this->roles_possibles);
    */
    /*    $futures_permanences = null;
    $this->enregistrement_permanence->collecter_futures($futures_permanences);
    $this->table->elements = $futures_permanences;
    */
    parent::initialiser();
  }
  
  }
// ============================================================================
?>
