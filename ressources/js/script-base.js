/**
 * URL de l'API
 */
currentURL = window.location.href.split('?')[0];
shatteredURL = currentURL.split('/');
while (shatteredURL[shatteredURL.length - 1] !== 'web') {
    shatteredURL.pop();
}
const ROOT_URL = shatteredURL.join('/') + '/api';



emailField = document.getElementById("email");
loginField = document.getElementById("login");
boutonEnvoie = document.getElementById("boutonEnvoiCompte");

boutonEnvoie.addEventListener("click", (e) => {
    if (!adresseMailValide(emailField.value)) {
        e.preventDefault();
        alert("L'adresse e-mail n'est pas valide.");
    }
    if (!loginValide(loginField.value)) {
        e.preventDefault();
        alert("Le login n'est pas valide.");
    }
});