<?php
session_start();
// Sécurité : Vendeur ou Admin
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'seller' && $_SESSION['user']['role'] !== 'admin')) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";
$db = (new Database())->getConnection();

// ON RÉCUPÈRE LES VRAIES DONNÉES
$sql = "SELECT p.id, p.nom, p.prixVente, s.quantite, s.seuilAlerte 
        FROM products p 
        JOIN stocks s ON p.id = s.productId 
        WHERE s.quantite > 0 
        ORDER BY p.nom ASC";
$stmt = $db->query($sql);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caisse - Point de Vente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; overflow-x: hidden; }
        
        /* Barre latérale plus propre et fixée au-dessus */
        .sidebar { width: 90px; height: 100vh; background-color: #1e293b; position: fixed; top: 0; left: 0; display: flex; flex-direction: column; align-items: center; padding-top: 20px; z-index: 1000; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .sidebar a { color: #cbd5e1; font-size: 1.5rem; padding: 20px 0; text-decoration: none; width: 100%; text-align: center; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: #334155; color: white; border-left: 4px solid #0d6efd; }
        
        /* Contenu principal bien espacé de la barre noire */
        .main-content { margin-left: 90px; padding: 30px; height: 100vh; }
        
        .product-card { cursor: pointer; transition: transform 0.2s; border-radius: 12px; }
        .product-card:hover { transform: translateY(-5px); border-color: #0d6efd !important; }
        
        .cart-container { height: calc(100vh - 60px); background: white; border-radius: 15px; display: flex; flex-direction: column; }
        .cart-items { flex-grow: 1; overflow-y: auto; padding: 15px; }
        .cart-footer { padding: 20px; border-top: 1px solid #dee2e6; background: #f8f9fa; border-radius: 0 0 15px 15px; }
        
        .products-container { height: calc(100vh - 150px); overflow-y: auto; padding-right: 15px; overflow-x: hidden; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        
        <a href="mes_ventes.php" title="Mes Ventes"><i class="bi bi-receipt"></i></a>
        <div style="flex-grow: 1;"></div>
        <a href="/gestion_de_stock/Controleur/AuthController.php?action=logout" class="text-danger" title="Déconnexion"><i class="bi bi-box-arrow-right"></i></a>
    </div>

    <div class="main-content">
        <div class="row g-4 m-0">
            
            <div class="col-md-8">

                <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> Vente encaissée avec succès ! Les stocks ont été mis à jour.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold m-0">Catalogue Produits</h3>
                    <input type="text" class="form-control w-50 rounded-pill" placeholder="Rechercher un produit..." id="searchBox">
                </div>

                <div class="row g-3 products-container">
                    <?php if (empty($produits)): ?>
                        <div class="col-12 text-center text-muted mt-5">
                            <i class="bi bi-box-seam fs-1"></i>
                            <p>Aucun produit en stock actuellement.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($produits as $p): ?>
                            <div class="col-md-4 col-sm-6">
                                <div class="card product-card h-100 border shadow-sm" 
                                     onclick="ajouterAuPanier(<?= $p['id'] ?>, '<?= addslashes($p['nom']) ?>', <?= $p['prixVente'] ?>, <?= $p['quantite'] ?>)">
                                    <div class="card-body text-center">
                                        <h6 class="card-title fw-bold text-truncate" title="<?= htmlspecialchars($p['nom']) ?>">
                                            <?= htmlspecialchars($p['nom']) ?>
                                        </h6>

                                        <h5 class="text-primary mb-2"><?= number_format($p['prixVente'], 2, ',', ' ') ?> MAD</h5>

                                        <?php 
                                            $isLowStock = ($p['quantite'] <= $p['seuilAlerte']);
                                            $badgeClass = $isLowStock ? 'bg-danger text-white' : 'bg-light text-dark';
                                        ?>
                                        <span class="badge <?= $badgeClass ?> border shadow-sm">
                                            <i class="bi bi-box me-1"></i> Stock: <?= $p['quantite'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="cart-container shadow-sm border">
                    <div class="p-3 border-bottom bg-light" style="border-radius: 15px 15px 0 0;">
                        <h5 class="m-0 fw-bold"><i class="bi bi-bag me-2"></i>Panier Actuel</h5>
                    </div>
                    
                    <div class="cart-items" id="cartItems">
                        <div class="text-center text-muted mt-5" id="emptyCartMsg">
                            <i class="bi bi-cart-x fs-1"></i>
                            <p class="mt-2">Le panier est vide.</p>
                        </div>
                    </div>

                    <div class="cart-footer">
                        <div class="d-flex justify-content-between mb-3 fs-4 fw-bold">
                            <span>Total TTC:</span>
                            <span id="totalAmount" class="text-primary">0.00 MAD</span>
                        </div>
                        
                        <form action="process_sale.php" method="POST" id="formVente">
                            <input type="hidden" name="cart_data" id="cartData">
                            <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill shadow" id="btnValider" disabled>
                                <i class="bi bi-check-circle me-2"></i> Encaisser
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div> </div> <script>
        let panier = {};

        function ajouterAuPanier(id, nom, prix, stockMax) {
            if (panier[id]) {
                if (panier[id].quantite < stockMax) {
                    panier[id].quantite++;
                } else {
                    alert("Stock maximum atteint pour ce produit !");
                }
            } else {
                panier[id] = { nom: nom, prix: prix, quantite: 1, stockMax: stockMax };
            }
            mettreAJourAffichage();
        }

        function modifierQuantite(id, delta) {
            if (panier[id]) {
                let nouvelleQte = panier[id].quantite + delta;
                if (nouvelleQte > 0 && nouvelleQte <= panier[id].stockMax) {
                    panier[id].quantite = nouvelleQte;
                } else if (nouvelleQte === 0) {
                    delete panier[id];
                }
            }
            mettreAJourAffichage();
        }

        function mettreAJourAffichage() {
            const divItems = document.getElementById('cartItems');
            const btnValider = document.getElementById('btnValider');
            const champCache = document.getElementById('cartData');
            
            divItems.innerHTML = '';
            let total = 0;
            let aDesArticles = false;

            for (const [id, article] of Object.entries(panier)) {
                aDesArticles = true;
                let sousTotal = article.prix * article.quantite;
                total += sousTotal;

                divItems.innerHTML += `
                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded border">
                        <div style="width: 50%;">
                            <div class="fw-bold text-truncate" style="font-size: 0.9rem;" title="${article.nom}">${article.nom}</div>
                            <div class="text-muted small">${article.prix.toFixed(2)} MAD</div>
                        </div>
                        <div class="d-flex align-items-center">
                            <button class="btn btn-sm btn-outline-secondary px-2 py-0" onclick="modifierQuantite(${id}, -1)">-</button>
                            <span class="mx-2 fw-bold">${article.quantite}</span>
                            <button class="btn btn-sm btn-outline-secondary px-2 py-0" onclick="modifierQuantite(${id}, 1)">+</button>
                        </div>
                        <div class="fw-bold text-end" style="width: 25%; font-size: 0.9rem;">
                            ${sousTotal.toFixed(2)}
                        </div>
                    </div>
                `;
            }

            document.getElementById('totalAmount').innerText = total.toFixed(2) + ' MAD';

            if (aDesArticles) {
                btnValider.disabled = false;
                champCache.value = JSON.stringify(panier);
            } else {
                divItems.innerHTML = `<div class="text-center text-muted mt-5"><i class="bi bi-cart-x fs-1"></i><p class="mt-2">Le panier est vide.</p></div>`;
                btnValider.disabled = true;
                champCache.value = "";
            }
        }

        document.getElementById('searchBox').addEventListener('input', function() {
            let filter = this.value.toLowerCase();
            let cards = document.querySelectorAll('.product-card');

            cards.forEach(card => {
                let productName = card.querySelector('.card-title').innerText.toLowerCase();
                if (productName.includes(filter)) {
                    card.parentElement.style.display = "";
                } else {
                    card.parentElement.style.display = "none";
                }
            });
        });
    </script>
</body>
</html>