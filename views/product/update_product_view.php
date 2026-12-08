<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un film</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Modifier un film</h1>

        <?php if (!$product): ?>
            <div class="message error">Film introuvable.</div>
        <?php else: ?>

            <?php if ($mode == "modif"): ?>
                <div class="message">Modification effectuée avec succès !</div>
            <?php endif; ?>

            <form action="" method="POST">
                <label for="nom_produit">Nom du film</label>
                <input type="text" id="nom_produit" name="nom_produit" value="<?= htmlspecialchars($product['nom_produit']) ?>" required />

                <label for="desc_produit">Description</label>
                <textarea id="desc_produit" name="desc_produit" required><?= htmlspecialchars($product['desc_produit']) ?></textarea>

                <label for="fk_categ">Catégorie</label>
                <select id="fk_categ" name="fk_categ" required>
                    <?php
                    while ($ligne = $resultats->fetch()) {
                        if ($ligne->id_categ == $product['fk_categ']) {
                            $selected = " selected";
                        } else {
                            $selected = "";
                        }
                        echo "<option value='" . htmlspecialchars($ligne->id_categ) . "'" . $selected . ">" . htmlspecialchars($ligne->nom_categ) . "</option>";
                    }
                    ?>
                </select>

                <label for="tags">Tags <span class="field-hint">(maintenir Ctrl pour en sélectionner ou désélectionner plusieurs)</span></label>
                <select id="tags" name="tags[]" multiple>
                    <?php
                    while ($ligne_tag = $resultats_tags->fetch()) {
                        if (in_array((int) $ligne_tag->id_tag, $selected_tag_ids, true)) {
                            $selected_tag = " selected";
                        } else {
                            $selected_tag = "";
                        }
                        echo "<option value='" . htmlspecialchars($ligne_tag->id_tag) . "'" . $selected_tag . ">" . htmlspecialchars($ligne_tag->nom_tag) . "</option>";
                    }
                    ?>
                </select>

                <input type="submit" value="Enregistrer les modifications" />
            </form>

        <?php endif; ?>

        <p><a href="ReadProductController.php" class="back-link">&larr; Retour à la liste des films</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
