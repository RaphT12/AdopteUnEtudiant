<?php ob_start() ?>

<div class="page-wrapper">
    <div class="mobile-container">
        <div class="header_index">
            <h1>
                <span class="title-top">Ajouter</span>
                <span class="title-bottom">Un<span class="dot">.</span></span>
                <span class="title-footer">Projet.<span class="dot"></span></span>
            </h1>
        </div>

        <div class="dark-divider"></div>

        <main class="login-section">
            <?php if (!empty($errors) && array_key_exists('general', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['general'] ?></p>
                    <?php endif ?>
            <form action="#" method="POST" enctype="multipart/form-data" class="login-form">
                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input id="nom" name="nom" type="text" maxlength="50" value="<?= htmlspecialchars($enregistrer['nom'] ?? '') ?>" required>
                    <?php if (!empty($errors) && array_key_exists('nom', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['nom'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-photo">
                    <label for="photo">Photo :</label>
                    <label for="photo" class="upload-box">
                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required>
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </label>
                    <?php if (!empty($errors) && array_key_exists('photo', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['photo'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-brief">
                    <label for="brief">Brief :</label>
                    <div class="brief-box">
                        <textarea id="brief" name="brief" rows="4" maxlength="2000" required><?= htmlspecialchars($enregistrer['brief'] ?? '') ?></textarea>
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </div>
                    <?php if (!empty($errors) && array_key_exists('brief', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['brief'] ?></p>
                    <?php endif ?>
                </div>

                <div class="contributors-section">
                    <div class="contributors-header">
                        <span class="contributors-title">Personnes sur le projet :</span>
                        <button type="button" id="add-contributor-btn" class="btn-add-person" aria-label="Ajouter une personne">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>

                    <?php
                    // Les personnes déjà saisies, puis une ligne vide "__i__" qui sert de modèle au JavaScript
                    $lignes = $enregistrer['contributors'] ?? [];
                    $lignes['__i__'] = [];
                    ?>
                    <div id="contributors-container">
                    <?php foreach ($lignes as $i => $ligne): ?>
                        <?php if ($i === '__i__'): ?>
                    </div>
                    <template id="contributor-template">
                        <?php endif ?>

                        <div class="contributor-card">
                            <div class="contributor-top">
                                <span class="contributor-label">Personne</span>
                                <button type="button" class="btn-remove-contributor">Supprimer</button>
                            </div>
                            <div class="contributor-field">
                                <label>Étudiant :
                                    <select name="contributors[<?= htmlspecialchars($i) ?>][student]" required>
                                        <option value="">-- Choisir un étudiant --</option>
                                        <?php foreach ($etudiants as $etudiant): ?>
                                            <option value="<?= htmlspecialchars($etudiant['id_student']) ?>"
                                                <?= (($ligne['student'] ?? '') == $etudiant['id_student']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($etudiant['Lastname'] . ' ' . $etudiant['Firstname']) ?>
                                            </option>
                                        <?php endforeach ?>
                                    </select>
                                </label>
                            </div>
                            <div class="contributor-field">
                                <label>Rôle :
                                    <select name="contributors[<?= htmlspecialchars($i) ?>][role]" required>
                                        <option value="">-- Choisir un rôle --</option>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= htmlspecialchars($role['id_projectrole']) ?>"
                                                <?= (($ligne['role'] ?? '') == $role['id_projectrole']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($role['RoleName']) ?>
                                            </option>
                                        <?php endforeach ?>
                                    </select>
                                </label>
                            </div>
                            <div class="contributor-field">
                                <label>Description :
                                    <textarea name="contributors[<?= htmlspecialchars($i) ?>][explanation]" rows="3" maxlength="100" required><?= htmlspecialchars($ligne['explanation'] ?? '') ?></textarea>
                                </label>
                            </div>
                        </div>
                    <?php endforeach ?>
                    </template>

                    <?php if (!empty($errors) && array_key_exists('contributors', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['contributors'] ?></p>
                    <?php endif ?>
                    
                </div>

                <button type="submit" class="btn-submit">AJOUTER.</button>
            </form>
        </main>
    </div>
</div>

<?php
render('default', true, [
    'title' => 'projet',
    'css' => 'projet',
    'content' => ob_get_clean(),
]);
?>