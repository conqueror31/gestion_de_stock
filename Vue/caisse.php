<?php
// Vue/caisse.php
session_start();

require_once __DIR__ . '/../Modèle/Database.php';
require_once __DIR__ . '/../Modèle/cart.php';

$cart = new Cart();
$products = [];
$errorMessage = null;

try {
    $database = new Database();
    $pdo = $database->getConnection();

    if ($pdo) {
        $sql = "SELECT p.id, p.nom, p.prixVente, p.categoryId, p.supplierId, p.createdAt"
             . " FROM products p"
             . " ORDER BY p.nom ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($products as &$product) {
            if (!isset($product['stock'])) {
                $product['stock'] = 999;
            }
            if (!isset($product['seuilAlerte'])) {
                $product['seuilAlerte'] = 0;
            }
            if (!isset($product['categorie'])) {
                $product['categorie'] = $product['categoryId'] ? 'Catégorie #' . $product['categoryId'] : '';
            }
        }
        unset($product);
    }
} catch (PDOException $e) {
    $errorMessage = 'Erreur de chargement des produits : ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caisse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .topbar { background: #212529; color: #fff; padding: .75rem 1.5rem; display: flex; align-items: center; gap: 1rem; }
        .layout { display: flex; height: calc(100vh - 52px); }
        /* Produits */
        .zone-produits { flex: 1; overflow-y: auto; padding: 1.25rem; }
        .product-card { cursor: pointer; transition: box-shadow .15s, transform .15s; }
        .product-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.12); transform: translateY(-2px); }
        .product-card.disabled-card { opacity: .5; pointer-events: none; }
        /* Panier */
        .zone-panier { width: 340px; min-width: 340px; background: #fff; border-left: 1px solid #dee2e6; display: flex; flex-direction: column; }
        .panier-header { padding: 1rem; border-bottom: 1px solid #dee2e6; font-weight: 700; font-size: 1rem; }
        .panier-items { flex: 1; overflow-y: auto; padding: .5rem 1rem; }
        .panier-footer { padding: 1rem; border-top: 1px solid #dee2e6; }
        .item-row { display: flex; align-items: center; gap: .5rem; padding: .5rem 0; border-bottom: 1px solid #f1f3f5; font-size: .875rem; }
        .item-nom { flex: 1; font-weight: 600; }
        .qty-btn { width: 26px; height: 26px; padding: 0; font-size: .8rem; }
        .total-ttc { font-size: 1.25rem; font-weight: 700; }
        .badge-ok   { background: #d1fae5; color: #065f46; font-size:.75rem; }
        .badge-warn { background: #fef3c7; color: #92400e; font-size:.75rem; }
        .badge-no   { background: #fee2e2; color: #991b1b; font-size:.75rem; }
    </style>
</head>
<body>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger m-3">
        <?= htmlspecialchars($errorMessage) ?>
    </div>
<?php endif; ?>

<!-- TOPBAR -->
<div class="topbar">
    <i class="bi bi-shop"></i>
    <strong>Caisse</strong>
    <span class="text-secondary" style="font-size:.85rem;">
        <?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?>
    </span>
    <div class="ms-auto d-flex gap-2">
        <a href="?action=historique" class="btn btn-sm btn-outline-light">
            <i class="bi bi-clock-history"></i> Historique
        </a>
        <a href="../Controleur/AuthController.php?action=logout" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
    </div>
</div>

<div class="layout">

    <!-- ZONE PRODUITS -->
    <div class="zone-produits">

        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control"
                   placeholder="Rechercher un produit...">
        </div>

        <div class="row g-3" id="productsGrid">
            <?php foreach ($products as $p): ?>
                <?php
                $stock = (int)$p['stock'];
                $seuil = (int)$p['seuilAlerte'];
                if ($stock === 0)         { $sc = 'badge-no';   $sl = 'Rupture'; }
                elseif ($stock <= $seuil) { $sc = 'badge-warn'; $sl = "Stock: $stock ⚠"; }
                else                      { $sc = 'badge-ok';   $sl = "Stock: $stock"; }
                ?>
                <div class="col-6 col-md-4 col-lg-3 product-item"
                     data-nom="<?= strtolower(htmlspecialchars($p['nom'])) ?>">
                    <div class="card product-card h-100 <?= $stock === 0 ? 'disabled-card' : '' ?>"
                         onclick="ajouterAuPanier(
                         <?= (int)$p['id'] ?>,
                                 '<?= addslashes(htmlspecialchars($p['nom'])) ?>',
                         <?= (float)$p['prixVente'] ?>,
                         <?= $stock ?>
                                 )">
                        <div class="card-body p-3">
                            <span class="badge <?= $sc ?> mb-2 d-inline-block"><?= $sl ?></span>
                            <div class="fw-bold mb-1"><?= htmlspecialchars($p['nom']) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($p['categorie']) ?></div>
                            <div class="text-primary fw-bold mt-2"><?= number_format((float)$p['prixVente'], 2) ?> MAD</div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <p id="noResults" class="text-muted mt-3" style="display:none;">Aucun produit trouvé.</p>
    </div>

    <!-- ZONE PANIER -->
    <div class="zone-panier">

        <div class="panier-header">
            <i class="bi bi-cart3 text-primary me-2"></i>Panier
            <span class="badge bg-primary ms-2" id="cartCount">0</span>
        </div>

        <div class="panier-items" id="panierItems">
            <p class="text-muted text-center mt-4" id="panierVide">
                <i class="bi bi-cart-x d-block fs-2 mb-2"></i>Panier vide
            </p>
        </div>

        <div class="panier-footer">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">Total TTC</span>
                <span class="total-ttc" id="totalTTC">0.00 MAD</span>
            </div>
            <button class="btn btn-success w-100 mb-2" id="btnValider"
                    disabled onclick="validerVente()">
                <i class="bi bi-check-circle me-1"></i>Valider la vente
            </button>
            <button class="btn btn-outline-secondary w-100 btn-sm" onclick="viderPanier()">
                <i class="bi bi-trash me-1"></i>Vider le panier
            </button>
        </div>
    </div>
</div>

<!-- MODAL REÇU -->
<div class="modal fade" id="modalRecu" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-check-circle-fill me-2"></i>Vente validée
                </h5>
            </div>
            <div class="modal-body text-center">
                <p>N° de vente : <strong id="recuSaleId"></strong></p>
                <hr>
                <div id="recuLignes" class="text-start mb-3"></div>
                <hr>
                <p class="fs-5 fw-bold">
                    Total : <span id="recuTotal" class="text-success"></span>
                </p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success w-100" data-bs-dismiss="modal"
                        onclick="resetCaisse()">
                    <i class="bi bi-arrow-repeat me-1"></i>Nouvelle vente
                </button>
            </div>
        </div>
    </div>
</div>

<!-- TOAST -->
<div class="position-fixed bottom-0 start-50 translate-middle-x p-3" style="z-index:9999;">
    <div id="liveToast" class="toast align-items-center border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toastMsg"></div>
            <button type="button" class="btn-close me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ── Panier local ───────────────────────────────────────────────
    var panier = {}; // { id: { nom, prix, quantite, stock } }

    function ajouterAuPanier(id, nom, prix, stock) {
        if (panier[id]) {
            if (panier[id].quantite >= stock) {
                afficherToast('Stock maximum atteint.', 'warning');
                return;
            }
            panier[id].quantite++;
        } else {
            panier[id] = { nom: nom, prix: prix, quantite: 1, stock: stock };
        }

        fetch('?action=addToCart', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ productId: id, quantite: 1 })
        })
            .then(function(r) { return r.json(); })
            .then(function(d) {
                if (!d.success) {
                    afficherToast(d.message, 'danger');
                    if (panier[id]) panier[id].quantite--;
                    renderPanier();
                }
            });

        renderPanier();
        afficherToast(nom + ' ajouté', 'success');
    }

    function changerQty(id, delta) {
        if (!panier[id]) return;
        var nq = panier[id].quantite + delta;
        if (nq <= 0) { supprimerItem(id); return; }
        if (nq > panier[id].stock) { afficherToast('Stock insuffisant.', 'warning'); return; }
        panier[id].quantite = nq;

        fetch('?action=updateCart', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ productId: id, quantite: nq })
        });
        renderPanier();
    }

    function supprimerItem(id) {
        var nom = panier[id] ? panier[id].nom : '';
        delete panier[id];
        fetch('?action=removeFromCart', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ productId: id })
        });
        renderPanier();
        if (nom) afficherToast(nom + ' retiré', 'secondary');
    }

    function viderPanier() {
        panier = {};
        fetch('?action=clearCart', { method: 'POST' });
        renderPanier();
    }

    function renderPanier() {
        var entries  = Object.entries(panier);
        var container = document.getElementById('panierItems');
        var vide      = document.getElementById('panierVide');
        var btnVal    = document.getElementById('btnValider');
        var countEl   = document.getElementById('cartCount');

        container.querySelectorAll('.item-row').forEach(function(e) { e.remove(); });

        if (entries.length === 0) {
            vide.style.display  = 'block';
            btnVal.disabled     = true;
            countEl.textContent = '0';
            document.getElementById('totalTTC').textContent = '0.00 MAD';
            return;
        }

        vide.style.display = 'none';
        btnVal.disabled    = false;

        var total = 0, totalQty = 0;

        entries.forEach(function(entry) {
            var id   = entry[0];
            var item = entry[1];
            var sub  = item.prix * item.quantite;
            total    += sub;
            totalQty += item.quantite;

            var row = document.createElement('div');
            row.className = 'item-row';
            row.innerHTML =
                '<div class="item-nom">' +
                escHtml(item.nom) +
                '<div class="text-muted" style="font-weight:400;">' + item.prix.toFixed(2) + ' MAD</div>' +
                '</div>' +
                '<div class="d-flex align-items-center gap-1">' +
                '<button class="btn btn-outline-secondary qty-btn" onclick="changerQty(' + id + ',-1)">−</button>' +
                '<span class="fw-bold px-1">' + item.quantite + '</span>' +
                '<button class="btn btn-outline-secondary qty-btn" onclick="changerQty(' + id + ',1)">+</button>' +
                '</div>' +
                '<div class="fw-bold text-primary" style="min-width:60px;text-align:right;">' + sub.toFixed(2) + '</div>' +
                '<button class="btn btn-sm btn-outline-danger" onclick="supprimerItem(' + id + ')">' +
                '<i class="bi bi-x"></i>' +
                '</button>';
            container.appendChild(row);
        });

        countEl.textContent = totalQty;
        document.getElementById('totalTTC').textContent = total.toFixed(2) + ' MAD';
    }

    function validerVente() {
        var btn = document.getElementById('btnValider');
        btn.disabled  = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Validation...';

        fetch('?action=valider', { method: 'POST' })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    afficherRecu(data);
                } else {
                    afficherToast(data.message, 'danger');
                    btn.disabled  = false;
                    btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Valider la vente';
                }
            })
            .catch(function() {
                afficherToast('Erreur réseau.', 'danger');
                btn.disabled  = false;
                btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Valider la vente';
            });
    }

    function afficherRecu(data) {
        document.getElementById('recuSaleId').textContent = '#' + data.saleId;
        document.getElementById('recuTotal').textContent  = parseFloat(data.total).toFixed(2) + ' MAD';

        var lignes = Object.values(panier).map(function(item) {
            return '<div class="d-flex justify-content-between">' +
                '<span>' + escHtml(item.nom) + ' × ' + item.quantite + '</span>' +
                '<strong>' + (item.prix * item.quantite).toFixed(2) + ' MAD</strong>' +
                '</div>';
        }).join('');

        document.getElementById('recuLignes').innerHTML = lignes || '<em class="text-muted">—</em>';
        new bootstrap.Modal(document.getElementById('modalRecu')).show();
    }

    function resetCaisse() {
        panier = {};
        renderPanier();
        document.getElementById('btnValider').innerHTML =
            '<i class="bi bi-check-circle me-1"></i>Valider la vente';
    }

    // ── Recherche locale ───────────────────────────────────────────
    document.getElementById('searchInput').addEventListener('input', function() {
        var q = this.value.toLowerCase().trim();
        var found = 0;
        document.querySelectorAll('.product-item').forEach(function(item) {
            var match = !q || item.dataset.nom.includes(q);
            item.style.display = match ? '' : 'none';
            if (match) found++;
        });
        document.getElementById('noResults').style.display = found === 0 ? 'block' : 'none';
    });

    // ── Helpers ────────────────────────────────────────────────────
    function afficherToast(msg, type) {
        var el = document.getElementById('liveToast');
        el.className = 'toast align-items-center text-bg-' + (type || 'success') + ' border-0';
        document.getElementById('toastMsg').textContent = msg;
        new bootstrap.Toast(el, { delay: 3000 }).show();
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    // Init
    renderPanier();
</script>
</body>
</html>