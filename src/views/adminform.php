<?php ob_start() ?>

<div class="page-wrapper">
    <div class="mobile-container">
        <div class="header_index">
            <h1>
                <?php if (!empty($isEdit)): ?>
                    <span class="title-top">Modifier<span class="dot"></span></span>
                <?php else: ?>
                    <span class="title-top">Ajouter<span class="dot"></span></span>
                <?php endif ?>
                <span class="title-bottom">Un<span class="dot"></span></span>
                <span class="title-footer">Élève.<span class="dot"></span></span>
            </h1>
        </div>

        <div class="dark-divider"></div>

        <main class="login-section">
            <?php if (!empty($errors) && array_key_exists('general', $errors)): ?>
                <p class="erreurmessage"><?= $errors['general'] ?></p>
            <?php endif ?>

            <form action="#" method="POST" class="login-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nom :</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($enregistrer['nom'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('nom', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['nom'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>Prénom :</label>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($enregistrer['prenom'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('prenom', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['prenom'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-photo">
                    <label for="photo">Photo :</label>
                    <label for="photo" class="photo-dropzone">
                        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                        <i class="fa-solid fa-plus"></i>
                        <span class="photo-text">
                            <?= !empty($enregistrer['photo']) ? htmlspecialchars($enregistrer['photo']) : 'Choisir une photo' ?>
                        </span>
                    </label>
                    <?php if (!empty($errors) && array_key_exists('photo', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['photo'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-brief">
                    <label>Bio :</label>
                    <input type="text" name="bio" value="<?= htmlspecialchars($enregistrer['bio'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('bio', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['bio'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label for="contrat">Contrat :</label>
                    <div class="input-arrow">
                        <select id="contrat" name="contrat">
                            <option value="">-- Choisir un contrat --</option>
                            <?php foreach ($contrats as $contrat): ?>
                                <option value="<?= htmlspecialchars($contrat['id_contract']) ?>"
                                    <?= (($enregistrer['contrat'] ?? '') == $contrat['id_contract']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($contrat['ContractName']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <i class="fa-solid fa-chevron-down input-icon"></i>
                    </div>
                    <?php if (!empty($errors) && array_key_exists('contrat', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['contrat'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label for="niveau">Niveau :</label>
                    <div class="input-arrow">
                        <select id="niveau" name="niveau">
                            <option value="">-- Choisir un niveau --</option>
                            <?php foreach ($niveaux as $niveau): ?>
                                <option value="<?= htmlspecialchars($niveau['id_level']) ?>"
                                    <?= (($enregistrer['niveau'] ?? '') == $niveau['id_level']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($niveau['LevelName']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <i class="fa-solid fa-chevron-down input-icon"></i>
                    </div>
                    <?php if (!empty($errors) && array_key_exists('niveau', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['niveau'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label for="specialite">Spécialité :</label>
                    <div class="input-arrow">
                        <select id="specialite" name="specialite">
                            <option value="">-- Choisir une spécialité --</option>
                            <?php foreach ($specialites as $specialite): ?>
                                <option value="<?= htmlspecialchars($specialite['id_speciality']) ?>"
                                    <?= (($enregistrer['specialite'] ?? '') == $specialite['id_speciality']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($specialite['SpecialityName']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <i class="fa-solid fa-chevron-down input-icon"></i>
                    </div>
                    <?php if (!empty($errors) && array_key_exists('specialite', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['specialite'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>Date de naissance :</label>
                    <input type="date" name="naissance" value="<?= htmlspecialchars($enregistrer['naissance'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('naissance', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['naissance'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>Email :</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($enregistrer['email'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('email', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['email'] ?></p>
                    <?php endif ?>
                </div>

                <?php if (empty($isEdit)): ?>
                    <div class="form-group">
                        <label for="password">Mot de passe :</label>
                        <input id="password" type="password" name="password">
                        <?php if (!empty($errors) && array_key_exists('password', $errors)): ?>
                            <p class="erreurmessage"><?= $errors['password'] ?></p>
                        <?php endif ?>
                    </div>
                <?php endif ?>

                <div class="form-group">
                    <label>Tel :</label>
                    <input type="tel" name="tel" value="<?= htmlspecialchars($enregistrer['tel'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('tel', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['tel'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>Ville :</label>
                    <input type="text" name="ville" value="<?= htmlspecialchars($enregistrer['ville'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('ville', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['ville'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>Linkedin :</label>
                    <input type="url" name="linkedin" value="<?= htmlspecialchars($enregistrer['linkedin'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('linkedin', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['linkedin'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>Github :</label>
                    <input type="url" name="github" value="<?= htmlspecialchars($enregistrer['github'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('github', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['github'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>Portfolio :</label>
                    <input type="url" name="portfolio" value="<?= htmlspecialchars($enregistrer['portfolio'] ?? '') ?>">
                    <?php if (!empty($errors) && array_key_exists('portfolio', $errors)): ?>
                        <p class="erreurmessage"><?= $errors['portfolio'] ?></p>
                    <?php endif ?>
                </div>

                <?php if (!empty($isEdit)): ?>
                    <button type="submit" class="btn-submit">Modifier</button>
                <?php else: ?>
                    <button type="submit" class="btn-submit">Ajouter</button>
                <?php endif ?>
            </form>
        </main>
    </div>
</div>

<?php
render('default', true, [
    'title' => 'formulaire-admin',
    'css' => 'formulaire-admin',
    'content' => ob_get_clean(),
]);
?>





