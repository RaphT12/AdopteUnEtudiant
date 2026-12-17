<?php ob_start() ?>

<div class="page-wrapper">

    <div class="header_index">
        <h1>
            <span class="title-top">Votre</span>
            <span class="title-footer variant">Compte.</span>
        </h1>
    </div>

    <section class="container-card">
        <div class="card-top">
            <div class="profilinfo">
                <div class="avatar">
                    <img class="imgUser" src="assets/img/<?= $student['picture'] ?>" alt="">
                </div>
                <div class="info">
                    <p class="prenom"><?= $student['Firstname'] ?></p>
                    <p><?= $student['Lastname'] ?></p>
                </div>
            </div>
            <div>
                <?php if(!empty($_SESSION['id_compte']) && $_SESSION['id_compte'] == $student['id_student']) :?>
                    <a href="adminform" class="edit" aria-label="Modifier mon profil">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 17.2V21h3.8L18 9.8 14.2 6zM20.7 7a1 1 0 0 0 0-1.4l-2.3-2.3a1 1 0 0 0-1.4 0l-1.8 1.8L19 8.9z"/></svg>
                    </a>
                <?php elseif(!empty($_SESSION['role']) && $_SESSION['role'] == 2): ?>
                    <a href="adminform" class="edit" aria-label="Modifier mon profil">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 17.2V21h3.8L18 9.8 14.2 6zM20.7 7a1 1 0 0 0 0-1.4l-2.3-2.3a1 1 0 0 0-1.4 0l-1.8 1.8L19 8.9z"/></svg>
                    </a>
                <?php endif ?>
            </div>
        </div>
        <div class="container-map">
            <span class="option-map level"><?= $student['LevelName'] ?></span>
            <span class="option-map spe"><?= $student['SpecialityName'] ?></span>
            <span class="option-map contrat"><?= $student['ContractName'] ?></span>
        </div>
    </section>

    <section class="container-bio">
        <h2 class="media-title">Bio.</h2>
        <div class="bio-box">
            <p><?= $student['Biography'] ?></p>
        </div>
        <div class="liens">
            <?php if (!empty($student['Linkedin'])): ?>
                <a class="linkedin" href="<?= $student['Linkedin'] ?>" target="_blank">LinkedIn</a>
            <?php endif; ?>
            <?php if (!empty($student['Portfolio'])): ?>
                <a class="portfolio" href="<?= $student['Portfolio'] ?>" target="_blank">Portfolio</a>
            <?php endif; ?>
            <?php if (!empty($student['Github'])): ?>
                <a class="github" href="<?= $student['Github'] ?>" target="_blank">Github</a>
            <?php endif; ?>
        </div>
    </section>

    <h2 class="dark-divider">Compétences.</h2>
    <div class="container-competences">
        <?php foreach($skill as $skil): ?>
            <div class="competences"><?= $skil['NameSkills'] ?></div>
        <?php endforeach ?>
    </div>

    <h2 class="dark-divider">Projets.</h2>
    <div class="container-projet">
        <?php foreach($project as $pro): ?>
            <img class="card" src="assets/img/<?= $pro['ProjectPicture'] ?>" alt="">
        <?php endforeach ?>
    </div>

    <h2 class="dark-divider">Formulaire.</h2>
    <section class="login-section">
        <form action="#" method="POST" class="login-form">
            <div class="form-group">
                <label for="entreprise">Nom entreprise. :</label>
                <input type="text" id="entreprise" name="entreprise" required>
            </div>
            <div class="form-group">
                <label for="objet">Objet. :</label>
                <input type="text" id="objet" name="objet" required>
            </div>
            <div class="form-message">
                <label for="message">Message. :</label>
                <textarea id="message" name="message" required></textarea>
            </div>
            <button type="submit" class="btn-submit">ENVOYER.</button>
        </form>
    </section>
</div>

<?php
render('default', true, [
    'title' => 'utilisateur',
    'css' => 'utilisateur',
    'content' => ob_get_clean(),
]);
?>
