// POS caissier - scan code-barres, panier, total, monnaie, sauvegarde localStorage
// Markup du ticket : .ticket-ligne (papier) ; aucune dépendance externe.
(function () {
  var panier = [];
  var storageKey = 'sellio_panier_en_cours';
  var catalogue = (typeof PRODUITS !== 'undefined' && PRODUITS) ? PRODUITS : [];
  var holdVente = false;

  function $(id) { return document.getElementById(id); }

  function beep() {
    if (window.Sellio && window.Sellio.beep) window.Sellio.beep();
  }

  function loadPanier() {
    try {
      var raw = localStorage.getItem(storageKey);
      if (raw) {
        var data = JSON.parse(raw);
        if (Array.isArray(data)) { panier = data; }
      }
    } catch (e) { panier = []; }
  }

  function savePanier() {
    try { localStorage.setItem(storageKey, JSON.stringify(panier)); } catch (e) {}
  }

  function clearPanierStorage() {
    try { localStorage.removeItem(storageKey); } catch (e) {}
  }

  function formatNumber(n) {
    var value = parseFloat(n) || 0;
    try {
      return value.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    } catch (e) {
      return value.toFixed(2);
    }
  }

  function formatMoney(n) {
    return formatNumber(n) + ' DH';
  }

  function escapeHtml(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
  }

  function getProduitByCode(code) {
    code = String(code || '').trim();
    for (var i = 0; i < catalogue.length; i++) {
      if (String(catalogue[i].code_barres) === code) return catalogue[i];
    }
    return null;
  }

  function getProduitById(id) {
    id = parseInt(id, 10);
    for (var i = 0; i < catalogue.length; i++) {
      if (parseInt(catalogue[i].id, 10) === id) return catalogue[i];
    }
    return null;
  }

  function findPanierItem(id) {
    for (var i = 0; i < panier.length; i++) {
      if (parseInt(panier[i].id, 10) === parseInt(id, 10)) return panier[i];
    }
    return null;
  }

  function showMsg(msg, isError) {
    var el = $('scanMsg');
    if (el) {
      el.textContent = msg;
      el.classList.remove('is-error', 'is-ok');
      el.classList.add(isError ? 'is-error' : 'is-ok');
    }
  }

  function showVenteMsg(msg, isError) {
    var el = $('venteMsg');
    if (!el) return;
    el.textContent = msg || '';
    el.classList.remove('is-error', 'is-ok');
    if (msg) el.classList.add(isError ? 'is-error' : 'is-ok');
  }

  function montrerDernier(produit) {
    if (!produit) return;
    var nom = $('lastName');
    var code = $('lastCode');
    var prix = $('lastPrice');
    if (nom) nom.textContent = produit.nom;
    if (code) code.textContent = produit.code_barres || 'Sans code';
    if (prix) prix.textContent = formatMoney(produit.prix_vente);
  }

  function addProduit(produit, qte) {
    qte = parseInt(qte || 1, 10);
    if (!produit) return;
    var item = findPanierItem(produit.id);
    var stock = parseInt(produit.stock, 10);
    var currentQte = item ? parseInt(item.quantite, 10) : 0;
    if (currentQte + qte > stock) {
      showMsg('Stock insuffisant pour ' + produit.nom + ' (stock : ' + stock + ')', true);
      return;
    }
    if (item) {
      item.quantite = currentQte + qte;
    } else {
      panier.push({
        id: parseInt(produit.id, 10),
        nom: produit.nom,
        prix: parseFloat(produit.prix_vente),
        quantite: qte,
        code_barres: produit.code_barres
      });
    }
    montrerDernier(produit);
    beep();
    showMsg('Ajouté : ' + produit.nom, false);
    renderPanier(produit.id);
  }

  function removeProduit(id) {
    var next = [];
    for (var i = 0; i < panier.length; i++) {
      if (parseInt(panier[i].id, 10) !== parseInt(id, 10)) next.push(panier[i]);
    }
    panier = next;
    renderPanier();
  }

  function changeQte(id, delta) {
    var item = findPanierItem(id);
    if (!item) return;
    var produit = getProduitById(id);
    var stock = produit ? parseInt(produit.stock, 10) : 99999;
    var newQte = parseInt(item.quantite, 10) + delta;
    if (newQte <= 0) { removeProduit(id); return; }
    if (newQte > stock) { showMsg('Stock insuffisant (max ' + stock + ')', true); return; }
    item.quantite = newQte;
    renderPanier(item.id);
  }

  function calcSousTotal() {
    var t = 0;
    for (var i = 0; i < panier.length; i++) { t += parseFloat(panier[i].prix) * parseInt(panier[i].quantite, 10); }
    return t;
  }

  function calcArticles() {
    var q = 0;
    for (var i = 0; i < panier.length; i++) { q += parseInt(panier[i].quantite, 10); }
    return q;
  }

  function renderPanier(highlightId) {
    var box = $('panierBody');
    if (!box) return;
    box.innerHTML = '';

    if (panier.length === 0) {
      box.innerHTML = '<div class="ticket-vide">Panier vide · scannez un article</div>';
    } else {
      for (var i = 0; i < panier.length; i++) {
        var item = panier[i];
        var st = parseFloat(item.prix) * parseInt(item.quantite, 10);
        var row = document.createElement('div');
        row.className = 'ticket-ligne ticket-ligne--panier';
        row.setAttribute('data-line', item.id);
        row.innerHTML =
          '<div>' +
            '<div class="ticket-ligne__nom">' + escapeHtml(item.nom) + '</div>' +
            '<div class="ticket-ligne__meta">' + escapeHtml(item.code_barres || '') + ' · ' + formatMoney(item.prix) + '</div>' +
          '</div>' +
          '<div class="ligne-qte">' +
            '<button type="button" class="qte-btn" data-act="minus" data-id="' + item.id + '" aria-label="Retirer un ' + escapeHtml(item.nom) + '">−</button>' +
            '<span class="qte-valeur">' + item.quantite + '</span>' +
            '<button type="button" class="qte-btn" data-act="plus" data-id="' + item.id + '" aria-label="Ajouter un ' + escapeHtml(item.nom) + '">+</button>' +
            '<button type="button" class="qte-btn qte-btn--suppr" data-act="del" data-id="' + item.id + '" aria-label="Supprimer ' + escapeHtml(item.nom) + '">×</button>' +
          '</div>' +
          '<div class="ticket-ligne__prix">' + formatMoney(st) + '</div>';
        box.appendChild(row);
      }
    }

    var btns = box.querySelectorAll('button[data-act]');
    for (var j = 0; j < btns.length; j++) {
      btns[j].addEventListener('click', function () {
        var act = this.getAttribute('data-act');
        var id = parseInt(this.getAttribute('data-id'), 10);
        if (act === 'plus') changeQte(id, 1);
        if (act === 'minus') changeQte(id, -1);
        if (act === 'del') removeProduit(id);
      });
    }

    updateTotals();
    savePanier();
    syncHidden();

    if (highlightId && window.Sellio && window.Sellio.blink) {
      window.Sellio.blink(box.querySelector('[data-line="' + highlightId + '"]'));
    }
  }

  function updateTotals() {
    var sousTotal = calcSousTotal();
    var remise = parseFloat(($('remise') && $('remise').value) || 0);
    if (remise < 0) remise = 0;
    var total = sousTotal - remise;
    if (total < 0) total = 0;
    var recu = parseFloat(($('montantRecu') && $('montantRecu').value) || 0);
    var monnaie = recu - total;
    if (monnaie < 0) monnaie = 0;

    if ($('sousTotal')) $('sousTotal').textContent = formatMoney(sousTotal);
    if ($('remiseAff')) $('remiseAff').textContent = formatMoney(remise);
    if ($('totalAff')) $('totalAff').textContent = formatNumber(total);
    if ($('monnaieAff')) $('monnaieAff').textContent = formatMoney(monnaie);
    if ($('payTotal')) $('payTotal').textContent = formatMoney(total);

    var q = calcArticles();
    if ($('articleCount')) $('articleCount').textContent = q + (q > 1 ? ' articles' : ' article');
  }

  function syncHidden() {
    var inp = $('panier_json');
    if (inp) inp.value = JSON.stringify(panier);
  }

  function handleScanCode(code) {
    code = String(code || '').trim();
    if (!code) return;
    var p = getProduitByCode(code);
    if (!p) { showMsg('Produit introuvable pour le code : ' + code, true); return; }
    addProduit(p, 1);
  }

  function doSearch() {
    var q = ($('searchInput') ? $('searchInput').value : '').trim().toLowerCase();
    var box = $('searchResults');
    if (!box) return;
    box.innerHTML = '';
    if (!q) return;
    var count = 0;
    for (var i = 0; i < catalogue.length && count < 10; i++) {
      var p = catalogue[i];
      var hay = (String(p.nom) + ' ' + String(p.code_barres)).toLowerCase();
      if (hay.indexOf(q) !== -1) {
        count++;
        var div = document.createElement('div');
        div.className = 'resultat-produit';
        div.innerHTML =
          '<div>' +
            '<div class="resultat-nom">' + escapeHtml(p.nom) + '</div>' +
            '<div class="resultat-meta">' + escapeHtml(p.code_barres) + ' · Stock : ' + parseInt(p.stock, 10) + '</div>' +
          '</div>' +
          '<div class="resultat-droite">' +
            '<span class="resultat-prix">' + formatMoney(p.prix_vente) + '</span>' +
            '<button type="button" class="bouton bouton--sm" data-add-id="' + p.id + '">Ajouter</button>' +
          '</div>';
        box.appendChild(div);
      }
    }
    if (count === 0) { box.innerHTML = '<p class="resultat-vide">Aucun produit trouvé.</p>'; }
    var addBtns = box.querySelectorAll('button[data-add-id]');
    for (var j = 0; j < addBtns.length; j++) {
      addBtns[j].addEventListener('click', function () {
        var p = getProduitById(this.getAttribute('data-add-id'));
        if (p) addProduit(p, 1);
      });
    }
  }

  function totalApresRemise() {
    var total = calcSousTotal() - (parseFloat(($('remise') && $('remise').value) || 0));
    if (total < 0) total = 0;
    return total;
  }

  function choisirMode(mode) {
    var sel = $('modePaiement');
    var stamp = $('ticketStamp');

    ['payEspeces', 'payCarte', 'payAttente'].forEach(function (id) {
      var btn = $(id);
      if (btn) btn.classList.toggle('is-selected', btn.getAttribute('data-pay') === mode);
    });

    if (mode === 'attente') {
      holdVente = true;
      if (stamp) stamp.textContent = 'En attente';
      showMsg('Vente mise en attente · panier conservé.', false);
      showVenteMsg('Vente en attente · choisissez Espèces ou Carte pour encaisser.', false);
      return;
    }

    holdVente = false;
    if (sel) sel.value = mode;
    if (stamp) stamp.textContent = mode === 'carte' ? 'Carte' : 'Espèces';

    if (mode === 'carte') {
      if ($('montantRecu')) $('montantRecu').value = totalApresRemise().toFixed(2);
      updateTotals();
      showMsg('Paiement carte sélectionné.', false);
      showVenteMsg('Paiement par carte · montant ajusté au total.', false);
    } else {
      showMsg('Paiement espèces sélectionné.', false);
      showVenteMsg('Saisissez le montant reçu puis validez.', false);
      if ($('montantRecu')) { $('montantRecu').focus(); $('montantRecu').select(); }
    }
  }

  function validateBeforeSubmit(e) {
    if (!CAISSE_OUVERTE) { e.preventDefault(); showVenteMsg('Caisse fermée.', true); return false; }
    if (panier.length === 0) { e.preventDefault(); showVenteMsg('Panier vide.', true); return false; }
    if (holdVente) { e.preventDefault(); showVenteMsg('Vente en attente : choisissez Espèces ou Carte pour encaisser.', true); return false; }
    var total = totalApresRemise();
    var mode = $('modePaiement') ? $('modePaiement').value : 'especes';
    var recu = parseFloat(($('montantRecu') && $('montantRecu').value) || 0);
    if (mode === 'especes' && recu < total) {
      e.preventDefault();
      showVenteMsg('Montant reçu insuffisant.', true);
      if ($('montantRecu')) $('montantRecu').focus();
      return false;
    }
    if (mode === 'carte' && recu === 0 && $('montantRecu')) { $('montantRecu').value = total.toFixed(2); }
    syncHidden();
    if ($('btnValider')) { $('btnValider').disabled = true; $('btnValider').textContent = 'Encaissement…'; }
    clearPanierStorage();
    return true;
  }

  document.addEventListener('DOMContentLoaded', function () {
    loadPanier();
    renderPanier();
    if (panier.length) montrerDernier({ nom: panier[panier.length - 1].nom, code_barres: panier[panier.length - 1].code_barres, prix_vente: panier[panier.length - 1].prix });

    var scanInput = $('scanInput');
    if (scanInput) {
      scanInput.focus();
      scanInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          var code = scanInput.value.trim();
          if (code) { handleScanCode(code); scanInput.value = ''; }
        }
      });
    }

    var btnSearch = $('btnSearch');
    if (btnSearch) btnSearch.addEventListener('click', doSearch);
    var searchInput = $('searchInput');
    if (searchInput) {
      searchInput.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); doSearch(); } });
    }

    var remise = $('remise');
    if (remise) remise.addEventListener('input', updateTotals);
    var montantRecu = $('montantRecu');
    if (montantRecu) montantRecu.addEventListener('input', updateTotals);
    var modePaiement = $('modePaiement');
    if (modePaiement) modePaiement.addEventListener('change', function () { choisirMode(modePaiement.value); });

    var payBtns = document.querySelectorAll('[data-pay]');
    for (var i = 0; i < payBtns.length; i++) {
      payBtns[i].addEventListener('click', function () { choisirMode(this.getAttribute('data-pay')); });
    }

    var quick = $('quickTiles');
    if (quick) {
      quick.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-add-id]');
        if (!btn) return;
        var p = getProduitById(btn.getAttribute('data-add-id'));
        if (p) addProduit(p, 1);
      });
    }

    var btnAnnuler = $('btnAnnuler');
    if (btnAnnuler) btnAnnuler.addEventListener('click', function () {
      if (confirm('Vider le panier ?')) {
        panier = [];
        renderPanier();
        showMsg('Panier vidé.', false);
        showVenteMsg('', false);
      }
    });

    var form = $('venteForm');
    if (form) form.addEventListener('submit', validateBeforeSubmit);

    document.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z') {
        if (panier.length) {
          e.preventDefault();
          panier.pop();
          renderPanier();
        }
      }
    });
  });
})();
