<?php
// Vue/historique.php
// Variable injectée par SaleController : $historique (array)
/** @var array $historique */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['seller', 'supplier'], true)) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

// Si la vue est appelée directement sans passer par le contrôleur,
// on évite l'erreur en initialisant un historique vide.
if (!isset($historique) || !is_array($historique)) {
    $historique = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des ventes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .topbar {
            background: #212529; color: #fff;
            padding: .75rem 1.5rem;
            display: flex; align-items: center; gap: 1rem;
        }
        .badge-validee  { background: #d1fae5; color: #065f46; }
        .badge-annulee  { background: #fee2e2; color: #991b1b; }
        .badge-en_cours { background: #fef3c7; color: #92400e; }
        .sale-row { cursor: pointer; transition: background .15s; }
        .sale-row:hover { background: #f1f5f9 !important; }
        .detail-panel {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 1.25rem;
            margin-top: .5rem;
            display: none;
        }
    </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <i class="bi bi-clock-history"></i>
    <strong>Historique des ventes</strong>
    <span class="text-secondary" style="font-size:.85rem;">
        <?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?>
    </span>
    <div class="ms-auto d-flex gap-2">
        <a href="caisse.php" class="btn btn-sm btn-outline-light">
            <i class="bi bi-cart3"></i> Caisse
        </a>
        <a href="../Contrôleur/AuthController.php?action=logout" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
    </div>
</div>

<div class="container-lg py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-receipt me-2 text-primary"></i>Mes ventes
        </h5>
        <span class="badge bg-primary"><?= count($historique) ?> vente(s)</span>
    </div>

    <?php if (empty($historique)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox d-block fs-1 mb-3"></i>
            Aucune vente enregistrée.
        </div>

    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Articles</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                        <th>Détail</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($historique as $v): ?>
                        <?php
                        $badgeClass = match($v['status']) {
                            'validee'  => 'badge-validee',
                            'annulee'  => 'badge-annulee',
                            default    => 'badge-en_cours'
                        };
                        $statusLabel = match($v['status']) {
                            'validee'  => 'Validée',
                            'annulee'  => 'Annulée',
                            default    => 'En cours'
                        };
                        ?>
                        <tr class="sale-row" onclick="toggleDetail(<?= $v['id'] ?>)">
                            <td class="fw-bold text-primary">#<?= $v['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($v['dateVente'])) ?></td>
                            <td><?= (int)$v['nbArticles'] ?> article(s)</td>
                            <td class="fw-bold"><?= number_format((float)$v['totalTTC'], 2) ?> MAD</td>
                            <td>
                                <span class="badge <?= $badgeClass ?>"><?= $statusLabel ?></span>
                            </td>
                            <td>
                                <i class="bi bi-chevron-down text-muted" id="icon-<?= $v['id'] ?>"></i>
                            </td>
                        </tr>
                        <tr id="detail-row-<?= $v['id'] ?>" style="display:none;">
                            <td colspan="6" class="p-0 px-3 pb-2">
                                <div class="detail-panel" id="detail-<?= $v['id'] ?>">
                                    <div class="text-center text-muted py-2">
                                        <span class="spinner-border spinner-border-sm me-2"></span>
                                        Chargement...
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Total général -->
        <div class="card border-0 shadow-sm mt-3 p-3">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-muted">Total général (ventes validées)</span>
                <span class="fs-5 fw-bold text-success">
                    <?php
                    $totalGeneral = array_sum(array_map(
                        fn($v) => $v['status'] === 'validee' ? (float)$v['totalTTC'] : 0,
                        $historique
                    ));
                    echo number_format($totalGeneral, 2) . ' MAD';
                    ?>
                </span>
            </div>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var loadedDetails = {};

    function toggleDetail(saleId) {
        var row    = document.getElementById('detail-row-' + saleId);
        var panel  = document.getElementById('detail-' + saleId);
        var icon   = document.getElementById('icon-' + saleId);
        var isOpen = row.style.display !== 'none';

        if (isOpen) {
            row.style.display  = 'none';
            panel.style.display = 'none';
            icon.className = 'bi bi-chevron-down text-muted';
            return;
        }

        row.style.display   = '';
        panel.style.display = 'block';
        icon.className = 'bi bi-chevron-up text-primary';

        // Charger une seule fois
        if (loadedDetails[saleId]) return;
        loadedDetails[saleId] = true;

        fetch('../Contrôleur/SaleController.php?action=detailVente&saleId=' + saleId)
            .then(function(r) { return r.json(); })
            .then(function(items) {
                if (!items.length) {
                    panel.innerHTML = '<em class="text-muted">Aucun article.</em>';
                    return;
                }
                var html = '<table class="table table-sm mb-0">' +
                    '<thead><tr>' +
                    '<th>Produit</th><th>Qté</th><th>Prix unitaire</th><th>Sous-total</th>' +
                    '</tr></thead><tbody>';

                items.forEach(function(item) {
                    html += '<tr>' +
                        '<td>' + escHtml(item.produit) + '</td>' +
                        '<td>' + item.quantite + '</td>' +
                        '<td>' + parseFloat(item.prixUnitaire).toFixed(2) + ' MAD</td>' +
                        '<td class="fw-bold">' + parseFloat(item.sousTotal).toFixed(2) + ' MAD</td>' +
                        '</tr>';
                });
                html += '</tbody></table>';
                panel.innerHTML = html;
            })
            .catch(function() {
                panel.innerHTML = '<span class="text-danger">Erreur de chargement.</span>';
            });
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
</script>
</body>
</html>