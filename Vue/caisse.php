<?php
// 1. SÉCURITÉ ET SESSION
session_start();
if (!isset($_SESSION['user_id'])) {
    // Si l'utilisateur n'est pas connecté, on le renvoie vers la page de login
    // Ajuste le chemin selon ton arborescence exacte
    header("Location: ../Contrôleur/login.php");
    exit();
}

// 2. RÉCUPÉRATION DES DONNÉES (Catalogue)
require_once '../Modèle/Database.php';
$database = new Database();
$db = $database->getConnection();

// On ne sélectionne que les produits qui ont du stock !
$query = "SELECT id, nom, prix_vente, quantite_stock FROM produits WHERE quantite_stock > 0 ORDER BY nom ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$produits = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caisse - Gestion des Ventes</title>
    <style>
        /* Un peu de CSS basique pour structurer l'écran en deux parties */
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 20px; }
        .caisse-container { display: flex; gap: 30px; }
        .catalogue, .panier-actuel { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .catalogue { width: 60%; }
        .panier-actuel { width: 40%; position: sticky; top: 20px; height: fit-content; }
        .produit-card { display: flex; justify-content: space-between; padding: 10px; border-bottom: 1px solid #eee; }
        button { cursor: pointer; padding: 8px 12px; border: none; background: #007bff; color: white; border-radius: 4px; }
        button:hover { background: #0056b3; }
        .btn-valider { background: #28a745; width: 100%; font-size: 1.2em; padding: 15px; margin-top: 20px; }
        .btn-valider:hover { background: #218838; }
        .btn-valider:disabled { background: #ccc; cursor: not-allowed; }
    </style>
</head>
<body>

<h1>Interface de Caisse</h1>
<p>Connecté en tant que vendeur ID : <?php echo $_SESSION['user_id']; ?></p>

<div class="caisse-container">
    <div class="catalogue">
        <h2>Catalogue Produits</h2>
        <?php if(count($produits) > 0): ?>
            <?php foreach($produits as $p): ?>
                <div class="produit-card">
                        <span>
                            <strong><?php echo htmlspecialchars($p['nom']); ?></strong><br>
                            <small>Stock : <?php echo $p['quantite_stock']; ?> | Prix : <?php echo number_format($p['prix_vente'], 2); ?> €</small>
                        </span>
                    <button onclick="ajouterAuPanier(<?php echo $p['id']; ?>, '<?php echo addslashes($p['nom']); ?>', <?php echo $p['prix_vente']; ?>, <?php echo $p['quantite_stock']; ?>)">
                        Ajouter
                    </button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun produit en stock actuellement.</p>
        <?php endif; ?>
    </div>

    <div class="panier-actuel">
        <h2>Panier en cours</h2>
        <ul id="liste-panier" style="list-style-type: none; padding: 0;">
        </ul>
        <hr>
        <h3>Total TTC : <span id="total-prix">0.00</span> €</h3>
        <button id="btn-valider" class="btn-valider" onclick="preparerValidation()">Valider la Vente</button>
    </div>
</div>

<script>
    let panier = [];

    function ajouterAuPanier(idProduit, nomProduit, prixUnitaire, stockMax) {
        let articleExistant = panier.find(article => article.id === idProduit);

        if (articleExistant) {
            if (articleExistant.quantite < stockMax) {
                articleExistant.quantite += 1;
            } else {
                alert("Stock maximum atteint pour ce produit !");
            }
        } else {
            panier.push({ id: idProduit, nom: nomProduit, prix: prixUnitaire, quantite: 1, max: stockMax });
        }
        rafraichirInterface();
    }

    function modifierQuantite(idProduit, changement) {
        let article = panier.find(article => article.id === idProduit);
        if (article) {
            let nouvelleQuantite = article.quantite + changement;
            if (nouvelleQuantite > 0 && nouvelleQuantite <= article.max) {
                article.quantite = nouvelleQuantite;
            } else if (nouvelleQuantite <= 0) {
                panier = panier.filter(a => a.id !== idProduit);
            }
        }
        rafraichirInterface();
    }

    function rafraichirInterface() {
        const conteneurListe = document.getElementById('liste-panier');
        const affichageTotal = document.getElementById('total-prix');
        let totalTTC = 0;

        conteneurListe.innerHTML = '';

        panier.forEach(article => {
            let sousTotal = article.prix * article.quantite;
            totalTTC += sousTotal;

            let li = document.createElement('li');
            li.style.marginBottom = "15px";
            li.innerHTML = `
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>${article.nom} <br><small>${article.prix}€ x ${article.quantite} = <strong>${sousTotal.toFixed(2)}€</strong></small></span>
                        <div>
                            <button style="padding: 5px 10px; background: #6c757d;" onclick="modifierQuantite(${article.id}, -1)">-</button>
                            <button style="padding: 5px 10px; background: #6c757d;" onclick="modifierQuantite(${article.id}, 1)">+</button>
                        </div>
                    </div>
                `;
            conteneurListe.appendChild(li);
        });

        affichageTotal.textContent = totalTTC.toFixed(2);
    }

    async function preparerValidation() {
        if (panier.length === 0) {
            alert("Le panier est vide !");
            return;
        }

        const btnValider = document.getElementById('btn-valider');
        btnValider.disabled = true;
        btnValider.textContent = "Validation...";

        try {
            // Requête vers ton contrôleur PHP
            const reponse = await fetch('../Contrôleur/SaleController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(panier)
            });

            const data = await reponse.json();

            if (reponse.ok && data.status === 'success') {
                alert("✅ Succès : " + data.message);
                panier = [];
                // On recharge la page pour mettre à jour les stocks affichés dans le catalogue
                window.location.reload();
            } else {
                alert("❌ Erreur : " + data.message);
            }
        } catch (erreur) {
            console.error("Erreur Fetch :", erreur);
            alert("Erreur de communication avec le serveur.");
        } finally {
            btnValider.disabled = false;
            btnValider.textContent = "Valider la Vente";
        }
    }
</script>
</body>
</html>
