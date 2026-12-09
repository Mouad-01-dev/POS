// assets/js/stock.js
document.addEventListener('DOMContentLoaded', function () {
    var btnDark = document.getElementById('btnDarkMode');
    if (btnDark) {
        btnDark.addEventListener('click', function () {
            document.body.classList.toggle('dark');
            var mode = document.body.classList.contains('dark') ? '1' : '0';
            localStorage.setItem('sellio_dark', mode);
            document.body.style.backgroundColor = (mode === '1') ? '#0F172A' : '#F1F5F9';
        });
    }
    var mode = localStorage.getItem('sellio_dark');
    if (mode === '1') { document.body.classList.add('dark'); document.body.style.backgroundColor = '#0F172A'; }

    var search = document.getElementById('searchTable');
    var table = document.getElementById('dataTable');
    if (search && table) {
        search.addEventListener('input', function () {
            var valeur = search.value.toLowerCase();
            var lignes = table.querySelectorAll('tbody tr');
            lignes.forEach(function (ligne) {
                ligne.style.display = (ligne.textContent.toLowerCase().indexOf(valeur) > -1) ? '' : 'none';
            });
        });
    }
});
