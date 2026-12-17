<?php ob_start() ?>

<div class="form">
    <form action="" method="post">
        <label for="token">Acceder au site :</label>
        <input type="text" name="token">
        <?php if(!empty($erreurs) && array_key_exists('token', $erreurs)): ?>
            <p class="erreurmessage"><?= $erreurs['token'] ?></p>
        <?php endif ?>
        <button class="btn-submit" type="submit">acceder</button>
    </form>
</div>

<?php
render('default', true, [
	'title' => 'Acces',
	'css' => 'acces',
	'content' => ob_get_clean(),
]);
?>
