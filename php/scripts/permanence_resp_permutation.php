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
 * description : script de permutation des responsables entre deux permanences
 * utilisation : XMLHttpRequest
 * dependances :
 * ----------------------------------------------------------------------------
 * creation : 16-dec-2026 pchevaillier@gmail.com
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

include('php/utilitaires/controle_session.php');
include_once('php/utilitaires/definir_locale.php');

// --- connexion a la base de donnees (et instantiation du 'handler')
include_once('php/bdd/base_donnees.php');

// --- classes utilisees
require_once('php/enregistreur/enregistreur_permanence.php');

// ----------------------------------------------------------------------------
// --- informations fournies dans la requete

$annee1 = (isset($_GET['an1'])) ? intval($_GET['an1']) : 0;
$semaine1 = (isset($_GET['sem1'])) ? intval($_GET['sem1']) : 0;
$annee2 = (isset($_GET['an2'])) ? intval($_GET['an2']) : 0;
$semaine2 = (isset($_GET['sem2'])) ? intval($_GET['sem2']) : 0;

// ----------------------------------------------------------------------------
$fait = Enregistreur_Permanence::permuter_responsable($semaine1, $annee1, $semaine2, $annee2);

// ----------------------------------------------------------------------------
$status = $fait ? 'ok' : 'erreur';
$donnees = array('res' => $status);
$resultat_json = json_encode($donnees);
echo $resultat_json;
exit();
// ============================================================================
?>
