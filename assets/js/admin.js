// assets/js/admin.js - recherche tableau (thème géré par ui.js)
document.addEventListener('DOMContentLoaded', function () {

    // Recherche simple dans un tableau
    var search = document.getElementById('searchTable');
    var table = document.getElementById('dataTable');
    if (search && table) {
        search.addEventListener('input', function () {
            var valeur = search.value.toLowerCase();
            var lignes = table.querySelectorAll('tbody tr');
            lignes.forEach(function (ligne) {
                var texte = ligne.textContent.toLowerCase();
                if (texte.indexOf(valeur) > -1) {
                    ligne.style.display = '';
                } else {
                    ligne.style.display = 'none';
                }
            });
        });
    }
});
