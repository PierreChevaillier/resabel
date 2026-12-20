<?php
  // ==========================================================================
  // contexte : Resabel - systeme de REServAtion de Bateaux En Ligne
  // description : Definition de la classe Page_Permanences
  //               Informations sur les personnes de permanence
  // copyright (c) 2018-2019 AMP. Tous droits reserves.
  // --------------------------------------------------------------------------
  // utilisation : php - require_once <chemin-fichier.php'
  // dependances :
  // teste avec : PHP 7.1 sur Mac OS 10.14 ; PHP 7.0 sur hebergeur web
  // --------------------------------------------------------------------------
  // creation : 30-mai-2019 pchevaillier@gmail.com
  // revision : 04-jun-2019 pchevaillier@gmail.com
  // --------------------------------------------------------------------------
  // commentaires :
  // attention :
  // a faire :
  // ==========================================================================

// --- Classes utilisees
require_once 'php/elements_page/generiques/entete_contenu_page.php';
require_once 'php/elements_page/generiques/entete_section.php';
require_once 'php/elements_page/specifiques/page_menu.php';

require_once 'php/metier/permanence.php';
require_once 'php/bdd/enregistrement_permanence.php';
require_once 'php/elements_page/specifiques/vue_permanence.php';
require_once 'php/elements_page/specifiques/table_permanences.php';

// ----------------------------------------------------------------------------
class Page_Permanences extends Page_Menu {
  
  private ?Table_Elements $table = null;
  private ?Enregistrement_Permanence $enregistrement_permanence = null;
  
  public function definir_elements() {
    
    parent::definir_elements();
    
    $element = new Entete_Contenu_Page();
    $element->def_titre("Permanences");
    $this->ajoute_element_haut($element);
  
    // Affichage de la permanence de la semaine
    $perm_semaine = Permanence::cette_semaine();      
    $this->enregistrement_permanence = new Enregistrement_Permanence($perm_semaine);
    $existe = $this->enregistrement_permanence->lire();
    if ($existe) {
      $afficheur_permanence = new Afficheur_Permanence($this);
      $afficheur_permanence->permanence = $this->enregistrement_permanence->permanence;
      $this->ajoute_contenu($afficheur_permanence);
    }
    
    // Affichage du calendrier des permanences futures
    $element = new Entete_Section();
    $element->def_titre("Calendrier des permanences");
    $this->ajoute_contenu($element);
    
    $this->table = new Table_Permanences($this);
    $this->ajoute_contenu($this->table);

    if (isset($_SESSION['adm'])) {
      $this->table->menu_action = new Menu_Actions_Permanence($this);      
    }

     if (isset($_SESSION['adm'])) {
      // Possibilite de creer une nouvelle serie de perms
      $e = new Element_Code();
      $code_html = '<div style="text-align: center; margin-bottom: 20px;">';
      $code_html = $code_html . '<a href="php/scripts/permanences_creation_pour_equipe.php" class="btn btn-primary btn" role="button">Etendre le calendrier des permanences</a>';
      $code_html = $code_html . '</div>' . PHP_EOL;
      $e->def_code($code_html);
      $this->ajoute_contenu($e);
    }
   
  }

  public function initialiser() {
    $futures_permanences = null;
    $this->enregistrement_permanence->collecter_futures($futures_permanences);
    $this->table->elements = $futures_permanences;
    parent::initialiser();
  }
  
  }
// ============================================================================
?>
