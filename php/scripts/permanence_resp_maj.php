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
 * description : script de modification du responsable d'une permanence
 * utilisation : XMLHttpRequest
 * dependances :
 * ----------------------------------------------------------------------------
 * creation : 13-dec-2026 pchevaillier@gmail.com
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

$annee = (isset($_GET['an'])) ? intval($_GET['an']) : 0;
$semaine = (isset($_GET['sem'])) ? intval($_GET['sem']) : 0;
$code_nouveau_responsable = (isset($_GET['resp'])) ? intval($_GET['resp']) : 0;

// ----------------------------------------------------------------------------
$fait = Enregistreur_Permanence::changer_responsable($semaine,
                                                    $annee,
                                                    $code_nouveau_responsable);

// ----------------------------------------------------------------------------
$status = $fait ? 'ok' : 'erreur';
$donnees = array('res' => $status);
$resultat_json = json_encode($donnees);
echo $resultat_json;
exit();
// ============================================================================
?>
