const affichageChrono = document.getElementById("chrono");
const champReponse = document.getElementById("champ-reponse");
const bouton = document.getElementById("btn-valider");
const msg_temps = document.getElementById("message-temps");
const retry = document.getElementById("btn-retry")
let tempsRestant = 30;
const cleStorage = "fin_" + window.location.search;
let heureFin = sessionStorage.getItem(cleStorage);

if (!heureFin){
    heureFin = Date.now() + 30000;
    sessionStorage.setItem(cleStorage, heureFin);
}
const intervalle = setInterval(function(){
    tempsRestant--;
    affichageChrono.innerHTML = tempsRestant;
    if (tempsRestant <= 0){
        clearInterval(intervalle)
        champReponse.disabled=true;
        bouton.disabled=true;
        retry.disabled=true;
        msg_temps.innerHTML = "C'est fini ! Vous avez pris trop de temps pour répondre à l'énigme !";    }

},1000)