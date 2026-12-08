<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un film</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>

<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Ajouter un nouveau film</h1>

        <?php
        if ($mode == "ajout") {
            echo "<div class='message'>Enregistrement effectué avec succès !</div>";
        }
        ?>

        <form action="" method="POST">
            <label for="nom_produit">Nom du film</label>
            <input type="text" id="nom_produit" name="nom_produit" required />

            <label for="desc_produit">Description</label>
            <textarea id="desc_produit" name="desc_produit" required></textarea>

            <label for="fk_categ">Catégorie</label>
            <select id="fk_categ" name="fk_categ" required>
                <?php
                while ($ligne = $resultats->fetch()) {
                    echo "<option value='" . htmlspecialchars($ligne->id_categ) . "'>" . htmlspecialchars($ligne->nom_categ) . "</option>";
                }
                ?>
            </select>

            <label for="tags">Tags <span class="field-hint">(maintenir Ctrl pour en sélectionner plusieurs -
                    optionnel)</span></label>
            <select id="tags" name="tags[]" multiple>
                <?php
                while ($ligne_tag = $resultats_tags->fetch()) {
                    echo "<option value='" . htmlspecialchars($ligne_tag->id_tag) . "'>" . htmlspecialchars($ligne_tag->nom_tag) . "</option>";
                }
                ?>
            </select>

            <?php foreach ($roles as $role): ?>
                <?php $rid = (int) $role['id_role']; ?>
                <label for="part_role_<?= $rid ?>">Participants - <?= htmlspecialchars($role['nom_role']) ?> <span
                        class="field-hint">(maintenir Ctrl pour en sélectionner plusieurs - optionnel)</span></label>
                <select id="part_role_<?= $rid ?>" name="participations[<?= $rid ?>][]" multiple>
                    <?php foreach ($persons as $pers): ?>
                        <option value="<?= (int) $pers['id_pers'] ?>">
                            <?= htmlspecialchars($pers['prenom_pers'] . ' ' . $pers['nom_pers']) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endforeach; ?>

            <input type="submit" value="Ajouter le film" />
        </form>

        <p><a href="ReadProductController.php" class="back-link">&larr; Retour à la liste des films</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>

</html>