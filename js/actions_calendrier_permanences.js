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
 * description : Fichier vide -  modele entete
 * utilisation : javascript - controle actions sur le calendrier des permanences
 * dependances : 
 *               ids des elements
 *               bootstrap : boutons et grid
 *               scripts PHP (cote serveur)
 * utilise avec :
 * ----------------------------------------------------------------------------
 * creation : 17-nov-2026 pchevaillier@gmail.com
 * revision : 
 * ----------------------------------------------------------------------------
 * commentaires :
 * - en chantier
 * attention :
 * -
 * a faire :
 * -
 * ============================================================================
 */

// ============================================================================

function activer_formulaire_nouveau_resp(id_modal, annee, semaine) {

  const titre_modal = document.getElementById(id_modal + "_titre");
  const corps_modal = document.getElementById(id_modal + "_corps");
  const bouton_modal = document.getElementById(id_modal + "_btn");
  
  titre_modal.innerHTML = "Semaine " + semaine + " de l'année " + annee;

  let parent = document.getElementById(corps_modal.id);
  while (parent.firstChild) {
    parent.removeChild(parent.firstChild);
  }

  let formulaire = document.createElement("form");
  parent = document.getElementById(corps_modal.id);
  parent.appendChild(formulaire);
 
  const id_select = document.createElement("select_nouveau_resp");

  let label_selecteur = document.createElement("label");
  formulaire.appendChild(label_selecteur);
  label_selecteur.innerHTML = "Nouvelle personne responsable : ";
  label_selecteur.setAttribute("for", id_select);
 
  let selecteur = document.createElement("select");
  formulaire.appendChild(selecteur);
  selecteur.id = id_select;
  selecteur.placeholder = "Choisir une personne";
  selecteur.classList.add("form-select");
  selecteur.setAttribute("required", "true"); 
  
  let conteneur = document.createElement('div');
  conteneur.classList.add("container")
  formulaire.appendChild(conteneur);
  let ligne = document.createElement('div');
  ligne.classList.add("row");
  conteneur.appendChild(ligne);
  let cellule_bnt1 = document.createElement('div');
  cellule_bnt1.style.textAlign = 'center';
  ligne.appendChild(cellule_bnt1);
  
  let bouton = document.createElement("button");
  bouton.type = "submit";
  bouton.classList.add("btn", "btn-success");
  bouton.innerHTML = "Valider changement";
  var params = annee + ", " + semaine + ", '" + id_modal + "', '" + id_select + "'";
  console.log("params fin_selection_responsable: " + params);
  bouton.setAttribute("onclick", "fin_selection_responsable(" + params + ");");
  cellule_bnt1.appendChild(bouton);
  
  let cellule_bnt2 = document.createElement('div');
  //cellule_bnt2.classList.add("col-sm");
  cellule_bnt2.style.textAlign = 'center';
  ligne.appendChild(cellule_bnt2);
  
  let abandon = document.createElement("button");
  abandon.type = "cancel";
  abandon.classList.add("btn", "btn-warning");
  abandon.innerHTML = "Annulation";
  abandon.setAttribute("onclick", "annuler_selection_responsable('" + id_modal + "');");
  cellule_bnt2.appendChild(abandon);


  var xmlhttp = new XMLHttpRequest();
  var url = "php/scripts/permanences_equipe_collecter.php";
  console.log(url);

  var membres = [];
  var ok = false;
  xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        console.log("chargement equipe permanences: ok");
        var dict = JSON.parse(this.responseText);
        for (var entree in dict) {
          valeur = dict[entree];
          p = JSON.parse(valeur);
          //console.log(p);
          membres.push(p);
        }
        for (var i = 0; i < membres.length; i++) {
          let option = document.createElement("option");
          option.value = membres[i].value;
          option.text = membres[i].label;
          selecteur.appendChild(option);
        }
        ok = true;
      }
    };
  
  xmlhttp.open('GET', url, true);
  xmlhttp.send();
  console.log("request sent");
  return ok;
}

function fin_selection_responsable(annee, semaine, id_modal, id_select) {
  const select = document.getElementById(id_select);
  const code_personne = select.options[select.selectedIndex].value;
  //console.log("code_personne: " + code_personne + ",nom_personne : " + select.options[select.selectedIndex].text);
 
  // Enregistrement du nouveau responsable dans la base de donnees
  envoi = {an: annee, sem: semaine, resp: code_personne};  
  var xmlhttp = new XMLHttpRequest();
  var url = "php/scripts/permanence_resp_maj.php?";
  const params = new URLSearchParams(envoi).toString();
  url += params;
  //console.log(url);
  
  var ok = false;
  xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        console.log("retour changement responsable");
        var dict = JSON.parse(this.responseText);
        for (var entree in dict) {
          if (entree == "res") {
            code_erreur = dict[entree];
            //console.log("JSON retour modif repsonsable : " + entree + " =>" + code_erreur);
            afficher_retour_modification_responsable(annee, semaine, id_modal, id_select, code_erreur);
          }
        }
        ok = true;
        return ok;
      }
    };
  
  xmlhttp.open('GET', url, true);
  xmlhttp.send();
  console.log("request sent");
  return ok;
}

// ----------------------------------------------------------------------------
function afficher_retour_modification_responsable(annee, semaine, id_modal, id_select, code_erreur) {
  const titre_modal = document.getElementById(id_modal + "_titre");
  const corps_modal = document.getElementById(id_modal + "_corps");
  const bouton_modal = document.getElementById(id_modal + "_btn");
  const selecteur = document.getElementById(id_select);

  const titre = "Modification permanence semaine " + semaine + " annee " + annee
  console.log("id modal: " + titre_modal.id + ", titre: " + titre + ", code_erreur: " + code_erreur);
  titre_modal.textContent = titre;
  
  while (corps_modal.firstChild) {
    corps_modal.removeChild(corps_modal.firstChild);
  }

  if (code_erreur == 'ok') {
    corps_modal.textContent = "Le responsable est maintenant " + selecteur.options[selecteur.selectedIndex].text;
    bouton_modal.textContent = "Fermer";
    bouton_modal.classList.add("btn","btn-success");
    bouton_modal.addEventListener("click", function() { window.location=document.referrer; });
  }
}

// ----------------------------------------------------------------------------
function annuler_selection_responsable(id_contexte_saisie) {
  const parent = document.getElementById(id_contexte_saisie);
  // Suppression du formulaire de saisie
  while (parent.firstChild) {
    parent.removeChild(parent.firstChild);
  }
  location.reload();
  return true;
}

// ============================================================================
function activer_formulaire_permutation_resp(id_modal, code_resp, identite_resp, annee, semaine) {
  const titre_modal = document.getElementById(id_modal + "_titre");
  const corps_modal = document.getElementById(id_modal + "_corps");
  const bouton_modal = document.getElementById(id_modal + "_btn");
  titre_modal.innerHTML = "Permanence Semaine " + semaine + " année " + annee + " - Responsable actuel : " + identite_resp;

  let parent = document.getElementById(corps_modal.id);
  while (parent.firstChild) {
    parent.removeChild(parent.firstChild);
  }

  let formulaire = document.createElement("form");
  parent = document.getElementById(corps_modal.id);
  parent.appendChild(formulaire);
 
  const id_select = document.createElement("selecteur");

  let label_selecteur = document.createElement("label");
  formulaire.appendChild(label_selecteur);
  label_selecteur.innerHTML = "Permuter avec : ";
  label_selecteur.setAttribute("for", id_select);
 
  let selecteur = document.createElement("select");
  formulaire.appendChild(selecteur);
  selecteur.id = id_select;
  selecteur.placeholder = "Choisir une autre permanence";
  selecteur.classList.add("form-select");
  selecteur.setAttribute("required", "true"); 
  
  let conteneur = document.createElement('div');
  conteneur.classList.add("container")
  formulaire.appendChild(conteneur);
  let ligne = document.createElement('div');
  ligne.classList.add("row");
  conteneur.appendChild(ligne);
  let cellule_bnt1 = document.createElement('div');
  cellule_bnt1.style.textAlign = 'center';
  ligne.appendChild(cellule_bnt1);
  
  let bouton = document.createElement("button");
  bouton.type = "submit";
  bouton.classList.add("btn", "btn-success");
  bouton.innerHTML = "Valider changement";
  var params = annee + ", " + semaine + ", '" + id_modal + "', '" + id_select + "'";
  console.log("params fin_selection_permutation: " + params);
  bouton.setAttribute("onclick", "fin_selection_permutation(" + params + ");");
  cellule_bnt1.appendChild(bouton);
  
  let cellule_bnt2 = document.createElement('div');
  cellule_bnt2.style.textAlign = 'center';
  ligne.appendChild(cellule_bnt2);
  

  var xmlhttp = new XMLHttpRequest();
  var url = "php/scripts/permanences_futures_collecter.php";
  console.log(url);

  var permanences = [];
  var ok = false;
  xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        console.log("retour chargement des permanences...");
        var dict = JSON.parse(this.responseText);
        for (var entree in dict) {
          valeur = dict[entree];
          console.log("entree: " + entree + ", valeur: " + valeur);
          if (entree == "res") {
            ok = false;
            return ok;
          } else {
            permanences.push(valeur);
          }
        }
        for (var i = 0; i < permanences.length; i++) {
          perm = JSON.parse(permanences[i]);
          var cle = "";
          var label = "";
          var annee = "";
          var semaine = "";
          var prenom_resp = "";
          var nom_resp = "";
          for (champ in perm) {
            switch (champ) {
              case "annee":
                annee = perm[champ];
              case "semaine":
                semaine = perm[champ];
              case "prenom_resp":
                prenom_resp = perm[champ];
              case "nom_resp":
                nom_resp = perm[champ]; 
              default:
                console.log("champ: " + champ + ", valeur: " + perm[champ]);
            }
          }
          if (annee != "" && semaine != "" && prenom_resp != "" && nom_resp != "") {
            cle = annee + "_" + semaine;
            label = "Semaine " + semaine + " - " + annee + " -  " + prenom_resp + " " + nom_resp;
            //console.log("cle: " + cle + ", label: " + label);
            let option = document.createElement("option");
            option.value = cle;
            option.text = label;
            selecteur.appendChild(option);
          }
        }
        ok = true;
      }
    };
  
  xmlhttp.open('GET', url, true);
  xmlhttp.send();
  console.log("request sent");
  return ok;
}


function fin_selection_permutation(annee, semaine, id_modal, id_select) {
  const select = document.getElementById(id_select);
  const code_permanence = select.options[select.selectedIndex].value;
  console.log("code_permanence: " + code_permanence + ", libelle_permanence : " + select.options[select.selectedIndex].text);
  const annee2 = code_permanence.split("_")[0];
  const semaine2 = code_permanence.split("_")[1];
  // Enregistrement du nouveau responsable dans la base de donnees
  envoi = {an1: annee, sem1: semaine, an2: annee2, sem2: semaine2};  
  var xmlhttp = new XMLHttpRequest();
  var url = "php/scripts/permanence_resp_permutation.php?";
  const params = new URLSearchParams(envoi).toString();
  url += params;
  //console.log(url);
  
  var ok = false;
  xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        console.log("retour permutation responsable");
        var dict = JSON.parse(this.responseText);
        for (var entree in dict) {
          if (entree == "res") {
            code_erreur = dict[entree];
            console.log("JSON retour permutation responsable : " + entree + " => " + code_erreur);
            //afficher_retour_modification_responsable(annee, semaine, id_modal, id_select, code_erreur);
          }
        }
        ok = true;
        return ok;
      }
    };
  
  xmlhttp.open('GET', url, true);
  xmlhttp.send();
  console.log("request sent");
  return ok;
}

// ============================================================================
