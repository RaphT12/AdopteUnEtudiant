<?php ob_start() ?>

<div class="page-wrapper">
    <div class="mobile-container">
        <div class="header_index">
            <h1>
                <span class="title-top">Mot</span>
                <span class="title-bottom">de passe<span class="dot"></span></span>
                <span class="title-footer">Oublié.<span class="dot"></span></span>
            </h1>
        </div>

        <div class="dark-divider"></div>

        <main class="login-section">
            <form action="#" method="POST" class="login-form">
                <div class="form-group">
                    <label for="email">E-mail :</label>
                    <input id="email" name="email" type="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe :</label>
                    <input id="password" name="password" type="password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirmer le mot de passe :</label>
                    <input id="password_confirm" name="password_confirm" type="password" required>
                </div>

                <button type="submit" class="btn-submit">RÉINITIALISER.</button>
            </form>
        </main>
    </div>
</div>

<?php
render('default', true, [
    'title' => 'mot-de-passe',
    'css' => 'mot-de-passe',
    'content' => ob_get_clean(),
]);
?>
