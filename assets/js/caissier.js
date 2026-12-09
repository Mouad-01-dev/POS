// POS caissier - scan code-barres, panier, total, monnaie, sauvegarde localStorage
(function () {
  var panier = [];
  var storageKey = 'sellio_panier_en_cours';

  function $(id) { return document.getElementById(id); }

  function beep() {
    try {
      var ctx = new (window.AudioContext || window.webkitAudioContext)();
      var osc = ctx.createOscillator();
      var gain = ctx.createGain();
      osc.type = 'sine';
      osc.frequency.value = 880;
      gain.gain.value = 0.05;
      osc.connect(gain); gain.connect(ctx.destination);
      osc.start();
      setTimeout(function(){ osc.stop(); ctx.close(); }, 120);
    } catch (e) { /* bip non support? */ }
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

  function formatMoney(n) {
    return (parseFloat(n) || 0).toFixed(2) + ' DH';
  }

  function getProduitByCode(code) {
    code = String(code || '').trim();
    for (var i = 0; i < PRODUITS.length; i++) {
      if (String(PRODUITS[i].code_barres) === code) return PRODUITS[i];
    }
    return null;
  }

  function getProduitById(id) {
    id = parseInt(id, 10);
    for (var i = 0; i < PRODUITS.length; i++) {
      if (parseInt(PRODUITS[i].id, 10) === id) return PRODUITS[i];
    }
    return null;
  }

  function findPanierItem(id) {
    for (var i = 0; i < panier.length; i++) {
      if (parseInt(panier[i].id,10) === parseInt(id,10)) return panier[i];
    }
    return null;
  }

  function addProduit(produit, qte) {
    qte = parseInt(qte || 1, 10);
    if (!produit) return;
    var item = findPanierItem(produit.id);
    var stock = parseInt(produit.stock, 10);
    var currentQte = item ? parseInt(item.quantite,10) : 0;
    if (currentQte + qte > stock) {
      showMsg('Stock insuffisant pour ' + produit.nom + ' (stock: ' + stock + ')', true);
      return;
    }
    if (item) {
      item.quantite = currentQte + qte;
    } else {
      panier.push({ id: parseInt(produit.id,10), nom: produit.nom, prix: parseFloat(produit.prix_vente), quantite: qte, code_barres: produit.code_barres });
    }
    beep();
    showMsg('Ajout?: ' + produit.nom, false);
    renderPanier();
  }

  function removeProduit(id) {
    var next = [];
    for (var i = 0; i < panier.length; i++) {
      if (parseInt(panier[i].id,10) !== parseInt(id,10)) next.push(panier[i]);
    }
    panier = next;
    renderPanier();
  }

  function changeQte(id, delta) {
    var item = findPanierItem(id);
    if (!item) return;
    var produit = getProduitById(id);
    var stock = produit ? parseInt(produit.stock,10) : 99999;
    var newQte = parseInt(item.quantite,10) + delta;
    if (newQte <= 0) { removeProduit(id); return; }
    if (newQte > stock) { showMsg('Stock insuffisant (max ' + stock + ')', true); return; }
    item.quantite = newQte;
    renderPanier();
  }

  function calcSousTotal() {
    var t = 0;
    for (var i = 0; i < panier.length; i++) { t += parseFloat(panier[i].prix) * parseInt(panier[i].quantite,10); }
    return t;
  }

  function renderPanier() {
    var tbody = $('panierBody');
    if (!tbody) return;
    tbody.innerHTML = '';
    if (panier.length === 0) {
      tbody.innerHTML = '<tr id="panierVide"><td colspan="5" class="py-3 text-gray-500">Panier vide.</td></tr>';
    } else {
      for (var i = 0; i < panier.length; i++) {
        (function(item){
          var st = parseFloat(item.prix) * parseInt(item.quantite,10);
          var tr = document.createElement('tr');
          tr.innerHTML = '<td class="py-2">' + escapeHtml(item.nom) + '<div class="text-xs text-gray-400">' + escapeHtml(item.code_barres || '') + '</div></td>' +
            '<td>' + formatMoney(item.prix) + '</td>' +
            '<td>' +
              '<button type="button" class="px-2 border rounded" data-act="minus" data-id="'+item.id+'">-</button> ' +
              '<span class="px-2">' + item.quantite + '</span> ' +
              '<button type="button" class="px-2 border rounded" data-act="plus" data-id="'+item.id+'">+</button>' +
            '</td>' +
            '<td>' + formatMoney(st) + '</td>' +
            '<td><button type="button" class="text-red-600 text-xs" data-act="del" data-id="'+item.id+'">Suppr</button></td>';
          tbody.appendChild(tr);
        })(panier[i]);
      }
    }
    // bind buttons
    var btns = tbody.querySelectorAll('button[data-act]');
    for (var j = 0; j < btns.length; j++) {
      btns[j].addEventListener('click', function() {
        var act = this.getAttribute('data-act');
        var id = parseInt(this.getAttribute('data-id'),10);
        if (act === 'plus') changeQte(id, 1);
        if (act === 'minus') changeQte(id, -1);
        if (act === 'del') removeProduit(id);
      });
    }
    updateTotals();
    savePanier();
    syncHidden();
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
    if ($('totalAff')) $('totalAff').textContent = formatMoney(total);
    if ($('monnaieAff')) $('monnaieAff').textContent = formatMoney(monnaie);
  }

  function syncHidden() {
    var inp = $('panier_json');
    if (inp) inp.value = JSON.stringify(panier);
  }

  function showMsg(msg, isError) {
    var el = $('scanMsg');
    if (el) { el.textContent = msg; el.style.color = isError ? '#dc2626' : '#16a34a'; }
  }

  function escapeHtml(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
  }

  function handleScanCode(code) {
    code = String(code || '').trim();
    if (!code) return;
    var p = getProduitByCode(code);
    if (!p) { showMsg('Produit introuvable pour le code: ' + code, true); return; }
    addProduit(p, 1);
  }

  function doSearch() {
    var q = ($('searchInput') ? $('searchInput').value : '').trim().toLowerCase();
    var box = $('searchResults');
    if (!box) return;
    box.innerHTML = '';
    if (!q) return;
    var count = 0;
    for (var i = 0; i < PRODUITS.length && count < 10; i++) {
      var p = PRODUITS[i];
      var hay = (String(p.nom) + ' ' + String(p.code_barres)).toLowerCase();
      if (hay.indexOf(q) !== -1) {
        count++;
        var div = document.createElement('div');
        div.className = 'flex justify-between items-center border rounded p-2 text-sm';
        div.innerHTML = '<div><div class="font-medium">' + escapeHtml(p.nom) + '</div><div class="text-xs text-gray-500">' + escapeHtml(p.code_barres) + ' | Stock: ' + parseInt(p.stock,10) + '</div></div>' +
          '<div class="flex items-center gap-2"><span class="font-semibold">' + formatMoney(p.prix_vente) + '</span>' +
          '<button type="button" class="text-white px-2 py-1 rounded text-xs" style="background-color:#2563EB;" data-add-id="'+p.id+'">Ajouter</button></div>';
        box.appendChild(div);
      }
    }
    if (count === 0) { box.innerHTML = '<p class="text-sm text-gray-500">Aucun produit trouv?.</p>'; }
    var addBtns = box.querySelectorAll('button[data-add-id]');
    for (var j = 0; j < addBtns.length; j++) {
      addBtns[j].addEventListener('click', function(){
        var id = parseInt(this.getAttribute('data-add-id'),10);
        var p = getProduitById(id);
        if (p) addProduit(p, 1);
      });
    }
  }

  function validateBeforeSubmit(e) {
    if (!CAISSE_OUVERTE) { e.preventDefault(); showMsg('Caisse ferm?e.', true); return false; }
    if (panier.length === 0) { e.preventDefault(); showMsg('Panier vide.', true); return false; }
    var total = calcSousTotal() - (parseFloat(($('remise') && $('remise').value) || 0));
    if (total < 0) total = 0;
    var mode = $('modePaiement') ? $('modePaiement').value : 'especes';
    var recu = parseFloat(($('montantRecu') && $('montantRecu').value) || 0);
    if (mode === 'especes' && recu < total) {
      e.preventDefault();
      showMsg('Montant re?u insuffisant.', true);
      return false;
    }
    // si carte, on accepte montant re?u = total
    if (mode === 'carte' && recu === 0) { $('montantRecu').value = total.toFixed(2); }
    syncHidden();
    // on laisse le submit se faire; on nettoie le stockage (sera recharg? si ?chec? simple)
    clearPanierStorage();
    return true;
  }

  document.addEventListener('DOMContentLoaded', function () {
    loadPanier();
    renderPanier();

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
      searchInput.addEventListener('keydown', function(e){ if (e.key === 'Enter') { e.preventDefault(); doSearch(); } });
    }

    var remise = $('remise');
    if (remise) remise.addEventListener('input', updateTotals);
    var montantRecu = $('montantRecu');
    if (montantRecu) montantRecu.addEventListener('input', updateTotals);
    var modePaiement = $('modePaiement');
    if (modePaiement) modePaiement.addEventListener('change', function(){
      if (modePaiement.value === 'carte') {
        var total = calcSousTotal() - (parseFloat(($('remise') && $('remise').value) || 0));
        if (total < 0) total = 0;
        $('montantRecu').value = total.toFixed(2);
        updateTotals();
      }
    });

    var btnAnnuler = $('btnAnnuler');
    if (btnAnnuler) btnAnnuler.addEventListener('click', function(){
      if (confirm('Vider le panier ?')) { panier = []; renderPanier(); showMsg('Panier vid?.', false); }
    });

    var form = $('venteForm');
    if (form) form.addEventListener('submit', validateBeforeSubmit);

    // Raccourcis F2 / F9
    document.addEventListener('keydown', function(e){
      if (e.key === 'F2') { e.preventDefault(); if (scanInput) scanInput.focus(); }
      if (e.key === 'F9') {
        e.preventDefault();
        var btn = $('btnValider');
        if (btn && !btn.disabled) { form.requestSubmit ? form.requestSubmit(btn) : btn.click(); }
      }
    });
  });
})();
