<?php ob_start() ?>

<div class="page-wrapper">
    <div class="mobile-container">
        <div class="header_index">
            <h1>
                <span class="title-top">Adopte</span>
                <span class="title-bottom">Un<span class="dot"></span></span>
                <span class="title-footer">Etudiant.<span class="dot"></span></span>
            </h1>
        </div>
        <div class="dark-divider">
            <p class="divider-title"> “ L’avenir étudiante entre vos mains.”</p>
        </div>
        <main class="login-section">
            <div class="slider-container">
                <div class="slider">
                    <?php foreach($QuatreEtudiants as $etudiants): ?>
                         <div class="slide">
                            <div class="block-map">
                                <div class="main-map">
                                    <div class="choix-map">
                                        <div class="option-map level">
                                            <p><?= mb_strtoupper(mb_substr($etudiants['LevelName'], 0, 1) . mb_substr($etudiants['LevelName'], -1, 1)) ?></p>
                                        </div>
                                        <div class="option-map spe">
                                            <p><?= $etudiants['SpecialityName'] ?></p>
                                        </div>
                                        <div class="option-map contrat">
                                            <p><?= $etudiants['ContractName'] ?></p>
                                        </div>
                                    </div>
                                    <div class="media">
                                        <div class="profil">
                                            <img class="img" src="assets/img/<?= $etudiants['picture'] ?>" alt="">
                                        </div>
                                        <div class="NomPrenom">
                                            <p class="prenom"><?= $etudiants['Firstname'] ?></p>
                                            <p class="nom"><?= $etudiants['Lastname'] ?></p>
                                        </div>
                                    </div>
                                    <div class="liens">
                                        <?php if (!empty($etudiants['Linkedin'])): ?>
                                            <a class="linkedin" href="<?= $etudiants['Linkedin'] ?>" target="_blank">LinkedIn</a>
                                        <?php endif; ?>
                                        <?php if (!empty($etudiants['Portfolio'])): ?>
                                            <a class="portfolio" href="<?= $etudiants['Portfolio'] ?>" target="_blank">Portfolio</a>
                                        <?php endif; ?>
                                        <?php if (!empty($etudiants['Github'])): ?>
                                            <a class="github" href="<?= $etudiants['Github'] ?>" target="_blank">Github</a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="dark-conteneur">
                                        <p><?= $etudiants['Biography'] ?></p>
                                    </div>
                                </div>  
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </main>
    </div>
    <nav class="nav-footer">
    </nav>
    <div class="mobile-center">
        <div class="submit-zone">
            <?php if(empty($_SESSION['role'])): ?>
                <a href="connexion" class="btn-submit">Se connecter</a>
            <?php elseif(!empty($_SESSION['role'])): ?>
                <a href="index?choix=deconnecter" class="btn-submit">Se déconnecter</a>
            <?php endif ?>
            <a href="studentspace" class="forgot-password">Continuer en tant qu'inviter</a>
        </div>
    </div>

<?php
render('default', true, [
    'title' => 'Acceuil',
    'css' => 'index',
    'content' => ob_get_clean(),
]);
?>