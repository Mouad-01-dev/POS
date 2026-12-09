// assets/js/admin.js - JS simple (mode sombre + recherche tableau)
document.addEventListener('DOMContentLoaded', function () {

    // Mode sombre (localStorage)
    var btnDark = document.getElementById('btnDarkMode');
    var body = document.body;

    // Appliquer le mode sauvegardé
    var mode = localStorage.getItem('sellio_dark');
    if (mode === '1') {
        body.classList.add('dark');
        body.style.backgroundColor = '#0F172A';
    }

    if (btnDark) {
        btnDark.addEventListener('click', function () {
            body.classList.toggle('dark');
            if (body.classList.contains('dark')) {
                localStorage.setItem('sellio_dark', '1');
                body.style.backgroundColor = '#0F172A';
            } else {
                localStorage.setItem('sellio_dark', '0');
                body.style.backgroundColor = '#F1F5F9';
            }
        });
    }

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
