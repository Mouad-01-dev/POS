// assets/js/stock.js - recherche + filtre rayon sur le registre de stock
document.addEventListener('DOMContentLoaded', function () {
    var search = document.getElementById('searchTable');
    var table = document.getElementById('dataTable');
    var chips = document.querySelectorAll('[data-stock-filter]');
    if (!table) return;

    var activeFilter = 'all';

    function apply() {
        var valeur = search ? search.value.toLowerCase().trim() : '';
        var lignes = table.querySelectorAll('tbody tr');

        lignes.forEach(function (ligne) {
            var cat = ligne.getAttribute('data-categorie');
            var matchCat = activeFilter === 'all' || (cat !== null && cat === activeFilter);
            var matchTexte = !valeur || ligne.textContent.toLowerCase().indexOf(valeur) > -1;
            ligne.style.display = (matchCat && matchTexte) ? '' : 'none';
        });
    }

    if (search) {
        search.addEventListener('input', apply);
        var clear = document.getElementById('clearStockSearch');
        if (clear) {
            clear.addEventListener('click', function () {
                search.value = '';
                activeFilter = 'all';
                chips.forEach(function (c) {
                    var on = c.getAttribute('data-stock-filter') === 'all';
                    c.classList.toggle('is-selected', on);
                    c.setAttribute('aria-pressed', on ? 'true' : 'false');
                });
                apply();
                search.focus();
            });
        }
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            activeFilter = chip.getAttribute('data-stock-filter');
            chips.forEach(function (c) {
                var on = c === chip;
                c.classList.toggle('is-selected', on);
                c.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            apply();
        });
    });

    apply();
});
