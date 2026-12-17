<?php ob_start() ?>

<div class="page-wrapper">
    <div class="mobile-container">
        <div class="header_index">
            <h1>
                <span class="title-top">Vous</span>
                <span class="title-footer variant">Connecter<span class="dot">.</span></span>
            </h1>
        </div>

        <div class="dark-divider"></div>

        <main class="login-section">
            <form action="#" method="post" class="login-form">
                <div class="form-group">
                    <label for="email">E-mail :</label>
                    <input type="email" name="email">
                    <?php if(!empty($erreur) && array_key_exists('email', $erreur)): ?>
                        <p class="erreurmessage"><?= $erreur['email'] ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe :</label>
                    <input type="password" name="password">
                    <?php if(!empty($erreur) && array_key_exists('password', $erreur)): ?>
                        <p class="erreurmessage"><?= $erreur['password'] ?></p>
                    <?php endif ?>
                </div>

                <a href="password" class="forgot-password">Mot de passe oublié</a>

                <button type="submit" class="btn-submit">SE CONNECTER.</button>
                <?php if (!empty($erreur['introuvable'])): ?>
                    <p class="erreurmessage"><?= $erreur['introuvable'] ?></p>
                <?php endif ?>
            </form>
        </main>
    </div>
<?php
$hash = password_hash('etudiant01', PASSWORD_DEFAULT);
echo $hash; ?>
</div>

<?php
render('default', true, [
    'title' => 'formulaire',
    'css' => 'formulaire',
    'content' => ob_get_clean(),
]);
?>

