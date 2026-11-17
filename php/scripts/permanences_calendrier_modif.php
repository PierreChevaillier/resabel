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
 * description : requetes de modification du calendrier des permanences
 * utilisation : href="permanences_calendrier_modif.php?a=<type_action>&an=<annee>&sem=<semaine>" 
 * dependances :
 * - $_GET['a'] : type d'action
 * - $_GET['an'] : annee
 * - $_GET['sem'] : semaine
 * ----------------------------------------------------------------------------
 * creation : 16-nov-2026 pchevaillier@gmail.com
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

set_include_path('./../../');
  
include('php/utilitaires/controle_session.php');

// --- connexion a la base de donnees (et instantiation du 'handler')
include_once 'php/bdd/base_donnees.php';

// --- classes utilisees

require_once 'php/metier/permanence.php';
require_once 'php/enregistreur/enregistreur_permanence.php';

// ============================================================================

$ok = isset($_GET['a']) && isset($_GET['an']) && isset($_GET['sem']);

if ($ok) {
  $annee = $_GET['an'];
  $semaine = $_GET['sem'];
  $ok = $ok && Permanence::semaine_valide($semaine, $annee);
  if ($ok) {
    $types_action = array('mr', 'pp', 'ps', 'pa', 'tr');
    $ok = $ok && in_array($_GET['a'], $types_action);
  }
}

// ----------------------------------------------------------------------------
if ($ok) {
  $permanence = new Permanence($semaine, $annee);
  $action = $_GET['a'];

  switch ($action) {
    case 'mr':
      //Enregistreur_Permanence::changer_responsable($permanence);
      break;
    case 'pp':
      $precedente = $permanence->precedente();
      Enregistreur_Permanence::permuter_responsable($permanence->semaine(), 
                                                  $permanence->annee(),
                                                  $precedente->semaine(),
                                                  $precedente->annee()
                                                  );
      break;
    case 'ps':
      $suivante = $permanence->prochaine();
      Enregistreur_Permanence::permuter_responsable($permanence->semaine(),
                                                 $permanence->annee(),
                                                 $suivante->semaine(),
                                                 $suivante->annee()
                                                 );
      break;
    case 'pa':
      //Enregistreur_Permanence::permuter_avec($permanence);
      break;
    case 'tr':
      Enregistreur_Permanence::tronquer_calendrier($semaine, $annee);
      break;
  }
}

header("location: ./../../permanences.php");
exit();
// ============================================================================
?>
