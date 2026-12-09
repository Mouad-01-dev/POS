// assets/js/caissier.js
document.addEventListener('DOMContentLoaded', function () {
    // Horloge simple
    var horloge = document.getElementById('horloge');
    function afficherHeure() {
        if (horloge) {
            var d = new Date();
            horloge.textContent = d.toLocaleString('fr-FR');
        }
    }
    afficherHeure();
    setInterval(afficherHeure, 1000);
});
