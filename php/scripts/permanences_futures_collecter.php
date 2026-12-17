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
 * description : script de collecte du calendrier des permanences
 * utilisation : XMLHttpRequest
 * dependances :
 * ----------------------------------------------------------------------------
 * creation : 15-dec-2026 pchevaillier@gmail.com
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

set_include_path('./../../');

include 'php/utilitaires/controle_session.php';
include_once('php/utilitaires/definir_locale.php');

// --- connexion a la base de donnees (et instantiation du 'handler')
include_once 'php/bdd/base_donnees.php';

// --- classes utilisees
require_once('php/collecteur/collecteur_permanence.php');
require_once('php/metier/permanence.php');
require_once('php/metier/personne.php');

// ----------------------------------------------------------------------------
$futures_permanences = null;
$ok = Collecteur_Permanence::permanences_futures($futures_permanences);
//$ok = true;
if (!$ok) {
    $status = $ok ? 'ok' : 'erreur';
    $donnees = array('res' => $status);
    $resultat_json = json_encode($donnees);
} else {
  // Creation de la table code_perm => informations sur la permanence
  $resultats = array();
  foreach ($futures_permanences as $permanence) {
    $x = array();
    $x['annee'] = $permanence->annee();
    $x['semaine'] = $permanence->semaine();
    $x['prenom_resp'] = $permanence->responsable()->prenom();
    $x['nom_resp'] = $permanence->responsable()->nom();
    $resultats[] = json_encode($x);
  }
  if (count($resultats) == 0) {
    $resultat_json = json_encode(array('res' => 'vide'));
  } else {
    $resultat_json = json_encode($resultats);
  }
}
echo $resultat_json;
exit();
// ============================================================================
?>
