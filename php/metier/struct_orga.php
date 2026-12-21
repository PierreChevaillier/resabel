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
 * description : Acces aux informations stockees en base de donnees
 *               sur la structure organisationnelle : composantes, roles...
 * utilisation : php require_once <chemin_vers_ce_fichier_php>
 * dependances :
 * ----------------------------------------------------------------------------
 * creation : 25-mai-2019 pchevaillier@gmail.com
 * revision : 21-dec-2026 pchevaillier@gmail.com + typage et commentaires
 * ----------------------------------------------------------------------------
 * commentaires :
 * -
 * attention :
 * -
 * a faire :
 * -
 * ============================================================================
 */

require_once 'php/metier/membre.php';
  
  // --------------------------------------------------------------------------
  
class Composante {
  private $code = 0;
  public function code() { return $this->code; }
  public function def_code($valeur) { $this->code = $valeur;}

  private $genre = ""; // pour accord (LE bureau, LA commission...)
  public function genre() { return $this->genre; }
  public function def_genre($valeur) { $this->genre = $valeur; }

  private $nom = ""; // utf8
  public function nom() { return $this->nom; }
  public function def_nom($valeur) { $this->nom = $valeur; }

  private $nom_court = ""; // utf8
  public function nom_court() { return $this->nom_court; }
  public function def_nom_court($valeur) { $this->nom_court = $valeur; }

  private $courriel_contact = "";
  public function courriel_contact() { return $this->courriel_contact; }
  public function def_courriel_contact($valeur) { $this->courriel_contact = $valeur; }

  private $liste_diffusion = "";
  public function liste_diffusion() { return $this->liste_diffusion; }
  public function def_liste_diffusion($valeur) { $this->liste_diffusion = $valeur; }

  public function __construct($code) {
    $this->code = $code;
  }
  
}

// ----------------------------------------------------------------------------
class Role {
  
  public int $code = 0;
  public string $nom_masculin = "";
  public string $nom_feminin = "";

  public function __construct(int $code) {
    $this->code = $code;
  }

}
  
// ----------------------------------------------------------------------------
/*
* Definition d'un role dans une composante
*  (ex : president du bureau, secretaire de la commission sportive)
*/
class Role_Composante {
  public ?Composante $composante = null;
  public ?Role $role = null;

  /*
  * Le rang sert a ordonner la presentation de la liste des roles d'une composante 
  * (ex : president en premier, vice-president en deuxieme... 
  * ou responsable en premier et ensuite les membres de la commission sportive)
  */
  public int $rang_role = 1;

  /*
  * un role principal donne des privileges d'administration de la composante.
  * (aka role manager). Il peut modifier la composition de la composante 
  * (ajouter ou retirer une attribution de role a un membre. 
  */ 
  public bool $role_principal = false;

  /*
  * un membre ne peut pas occuper ce role et un autre role dans la meme composante 
  *  (ex : president et secretaire du bureau)
  * pas pris en compte actueellement
  */
  public bool $exclusif = false;

  public function __construct(Role $role, Composante $composante) {
    $this->role = $role;
    $this->composante = $composante;
  }

}

// ----------------------------------------------------------------------------
/*
* Definition d'un (des) role(s) d'un membre dans une composante.
* Association ternaire Composante - Role - membre
* Un role dans une composante peut etre attribue a plusieurs membres 
* (ex : membres du bureau, membres de la commission sportive).
* Un membre peut occuper plusieurs roles dans une composante. 
* (ex : secretaire et tresorier du bureau)
* Un membre peut occuper plusieurs roles dans plusieurs composantes 
* (ex : secretaire du bureau et membre de la commission sportive)
* Un role dans une composante peut etre occupe par plusieurs membres.
*/
class Role_Membre {
  public ?Membre $membre = null;
  public ?Role_Composante $role_composante = null;
  public int $rang = 1;
  
  
  public function __construct(Membre $membre, Role_Composante $role_composante) {
    $this->membre = $membre;
    $this->role_composante = $role_composante;
  }

  /* 
  * Les 3 member ends de la relation ternaire 
  */
  public function composante(): ?Composante { 
    if (!is_null($this->role_composante)) return $this->role_composante->composante;
    else  return null; 
  }

  public function role(): ?Role { 
    if (!is_null($this->role_composante)) return $this->role_composante->role;
    else  return null;
  }

  public function personne(): ?Membre { return $this->membre; }

  }
  
// ============================================================================
?>
