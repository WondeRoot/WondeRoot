const affichageChrono = document.getElementById("secondes");
const champReponse = document.getElementById("champ-reponse");
const bouton = document.getElementById("btn-valider");
const msg_temps = document.getElementById("message-temps");
const zoneRetry = document.getElementById("zone-retry");
const estValide = affichageChrono.dataset.valide === "1";
const idEnigme = affichageChrono.dataset.id;
let tempsRestant = parseInt(affichageChrono.textContent, 10);

function afficherRetry() {
    if (zoneRetry && !document.getElementById("btn-retry") && idEnigme) {
        const lien = document.createElement("a");
        lien.href = `enigme_jeu1.php?id=${encodeURIComponent(idEnigme)}&retry=1`;
        lien.id = "btn-retry";
        lien.className = "btn-retry";
        lien.textContent = "Réessayer";
        zoneRetry.appendChild(lien);
    }
}

function finDuTemps() {
    affichageChrono.textContent = "0";
    champReponse.disabled = true;
    bouton.disabled = true;
    msg_temps.innerHTML = "C'est fini ! Vous avez pris trop de temps pour répondre à l'énigme !";
    afficherRetry();
}

if (estValide) {
    champReponse.disabled = true;
    bouton.disabled = true;
} else if (isNaN(tempsRestant) || tempsRestant <= 0) {
    finDuTemps();
} else {
    affichageChrono.textContent = tempsRestant;
    const intervalle = setInterval(() => {
        tempsRestant--;
        if (tempsRestant <= 0) {
            clearInterval(intervalle);
            finDuTemps();
        } else {
            affichageChrono.textContent = tempsRestant;
        }
    }, 1000);
}