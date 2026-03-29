<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Produit</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f7f6; }
        .form-container { max-width: 500px; margin: 40px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        label { font-weight: bold; display: block; margin-top: 15px; color: #555; }
        input, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #0056b3; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #888; }
        .back-link:hover { color: #333; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>➕ Ajouter un produit</h2>

        <form action="index.php?action=ajouter" method="POST">
            
            <label for="nom">Nom du produit :</label>
            <input type="text" id="nom" name="nom" required placeholder="Ex: Ordinateur Portable">

            <label for="description">Description :</label>
            <textarea id="description" name="description" rows="3" placeholder="Détails du produit..."></textarea>

            <label for="prixAchat">Prix d'Achat (DH) :</label>
            <input type="number" step="0.01" id="prixAchat" name="prixAchat" required>

            <label for="prixVente">Prix de Vente (DH) :</label>
            <input type="number" step="0.01" id="prixVente" name="prixVente" required>

            <label for="categoryId">ID de la Catégorie :</label>
            <input type="number" id="categoryId" name="categoryId" required>

            <label for="supplierId">ID du Fournisseur :</label>
            <input type="number" id="supplierId" name="supplierId" required>

            <label for="quantite">Quantité initiale en stock :</label>
            <input type="number" id="quantite" name="quantite" required placeholder="Ex: 50">

            <label for="seuilAlerte">Seuil d'alerte (Stock bas) :</label>
            <input type="number" id="seuilAlerte" name="seuilAlerte" required placeholder="Ex: 5">

            <button type="submit">Enregistrer le produit</button>
            
            <a href="index.php?action=produits" class="back-link">← Retour au catalogue</a>
        </form>
    </div>

</body>
</html>
