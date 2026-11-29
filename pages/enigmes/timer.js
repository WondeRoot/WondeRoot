const affichageChrono = document.getElementById("chrono");
const champReponse = document.getElementById("champ-reponse");
const bouton = document.getElementById("btn-valider");
const msg_temps = document.getElementById("message-temps");
const retry = document.getElementById("btn-retry");

const cleStorage = "fin_" + window.location.search;
let heureFin = sessionStorage.getItem(cleStorage);

if (!heureFin) {
    heureFin = Date.now() + 30000;
    sessionStorage.setItem(cleStorage, heureFin);
}

function mettreAJourChrono() {
    const tempsRestant = Math.ceil((heureFin - Date.now()) / 1000);

    if (tempsRestant <= 0) {
        clearInterval(intervalle);
        affichageChrono.innerHTML = 0;
        champReponse.disabled = true;
        bouton.disabled = true;
        if (retry) {
            retry.style.display = "none";
        }
        msg_temps.innerHTML = "C'est fini ! Vous avez pris trop de temps pour répondre à l'énigme !";
    } else {
        affichageChrono.innerHTML = tempsRestant;
    }
}

if (typeof enigmeReussie !== "undefined" && enigmeReussie) {
    sessionStorage.removeItem(cleStorage);
    champReponse.disabled = true;
    bouton.disabled = true;
} else {
    // Si le temps enregistré dans le navigateur est déjà dépassé, on relance un nouveau chrono de 30s
    if (heureFin <= Date.now()) {
        heureFin = Date.now() + 30000;
        sessionStorage.setItem(cleStorage, heureFin);
    }
    const intervalle = setInterval(mettreAJourChrono, 1000);
    mettreAJourChrono();
}