<?php ob_start() ?>

<div class="page-wrapper">
    <div class="mobile-container">
        <div class="header_index">
            <h1>
                <span class="title-top">Espace</span>
                <span class="title-bottom"></span></span>
                <span class="title-footer variant">Etudiant.<span class="dot"></span></span>
            </h1>
        </div>
        <div class="dark-divider"></div>
        <div class="filtrer">
            <div class ="title-block">
                <span class="title-footer variantFilter">Filtres<span class="dot"></span></span>
            </div>

            <div class="formulaireFiltre">
                <form action="" method="get">
                    <div class="champselect">
                        <div class="champs">
                            <label for="niveau"></label>
                            <select name="niveau" id="niveau">
                                <option value="">Niv</option>
                                <?php foreach($level as $lev): ?>
                                    <option value="<?= $lev['id_level'] ?>"><?= $lev['LevelName'] ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="champs">
                            <label for="spe"></label>
                            <select name="spe" id="spe">
                                <option value="">Spé</option>
                                <?php foreach($specialite as $spe): ?>
                                    <option value="<?= $spe['id_speciality'] ?>"><?= $spe['SpecialityName'] ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="champs">
                            <label for="contrat"></label>
                            <select name="contrat" id="contrat">
                                <option value="">Contrat</option>
                                <?php foreach($contrat as $contract): ?>
                                    <option value="<?= $contract['id_contract'] ?>"><?= $contract['ContractName'] ?></option>
                                <?php endforeach ?>
                            </select>
                        </div> 
                    </div>
                    <button type="submit" class="btn-submit">Filtrer</button>
                </form>
            </div>
        </div>
    </div>
    <nav class="nav-footer">
    </nav>

    <div class="etudiants">
        <?php foreach($listeEtudiant as $etudiants): ?>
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
                        <a class="btn-submit btnCard" href="user?id=<?= $etudiants['id_student'] ?>">Voir +</a>
                    </div>  
                </div>
            </div>
        <?php endforeach ?>
    </div>

</div>

<?php
render('default', true, [
    'title' => 'espace-etudiant',
    'css' => 'espace-etudiant',
    'content' => ob_get_clean(),
]);
?>
