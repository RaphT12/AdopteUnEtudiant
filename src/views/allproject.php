<?php ob_start() ?>

<div class="page-wrapper">
    <div class="mobile-container">
        <div class="header_index">
            <h1>
                <span class="title-top">Les</span>
                <span class="title-bottom">Différents<span class="dot">.</span></span>
                <span class="title-footer">Projets.<span class="dot">.</span></span>
            </h1>
        </div>

        <div class="dark-divider"></div>

        <div class="filtrer">
            <div class="title-block">
                <span class="title-footer variantFilter">Filtres<span class="dot">.</span></span>
            </div>

            <div class="formulaireFiltre">
                <form action="" method="get">
                    <div class="champselect">
                        <div class="champs">
                            <label for="niveau"></label>
                            <select name="niveau" id="niveau">
                                <option value="">Niv</option>
                                <?php foreach ($level as$lev): ?>
                                    <option value="<?= htmlspecialchars((string) $lev['id_level']) ?>"><?= htmlspecialchars($lev['LevelName']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="champs">
                            <label for="spe"></label>
                            <select name="spe" id="spe">
                                <option value="">Spé</option>
                                <?php foreach ($specialite as$spe): ?>
                                    <option value="<?= htmlspecialchars((string) $spe['id_speciality']) ?>"><?= htmlspecialchars($spe['SpecialityName']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="champs">
                            <label for="contrat"></label>
                            <select name="contrat" id="contrat">
                                <option value="">Contrat</option>
                                <?php foreach ($contrat as$contract): ?>
                                    <option value="<?= htmlspecialchars((string) $contract['id_contract']) ?>"><?= htmlspecialchars($contract['ContractName']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Filtrer</button>
                </form>
            </div>
        </div>
    </div>

    <main class="projets-sections">
        <?php if (!empty($projet) && is_array($projet)): ?>
            <?php foreach ($projet as $nomProjet => $listeProjets): ?>
                <section class="projet-section">
                    <div class="main-divider">
                        <div class="main-divider-inner">
                            <a href="#"><?= htmlspecialchars((string) $nomProjet, ENT_QUOTES, 'UTF-8') ?></a>
                        </div>
                    </div>

                    <div class="carousel-projets">
                        <?php foreach ($listeProjets as $item): ?>
                            <?php
                                $idProjet = htmlspecialchars((string) ($item['id_project'] ?? ''), ENT_QUOTES, 'UTF-8');
                                $nomItem = htmlspecialchars((string) ($item['ProjectName'] ?? 'Projet'), ENT_QUOTES, 'UTF-8');
                                $sujet = htmlspecialchars((string) ($item['subject'] ?? ''), ENT_QUOTES, 'UTF-8');
                                $imageNom = trim((string) ($item['ProjectPicture'] ?? ''));
                                $cheminImage = $imageNom !== '' ? 'assets/img/' . rawurlencode($imageNom) : '';
                                $participantsJson = htmlspecialchars(
                                    json_encode($item['participants'] ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?: '[]',
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                            ?>
                            <div class="block-projet">
                                <div
                                    class="main-projet"
                                    data-id="<?= $idProjet ?>"
                                    data-name="<?= $nomItem ?>"
                                    data-subject="<?= $sujet ?>"
                                    data-picture="<?= htmlspecialchars($imageNom, ENT_QUOTES, 'UTF-8') ?>"
                                    data-participants="<?= $participantsJson ?>"
                                    onclick="openProjectPopup(this)">
                                    <a href="#" onclick="event.preventDefault();">
                                        <?php if ($cheminImage !== ''): ?>
                                            <img
                                                src="<?= htmlspecialchars($cheminImage, ENT_QUOTES, 'UTF-8') ?>"
                                                alt="<?= $nomItem ?>"
                                                loading="lazy">
                                        <?php endif; ?>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>



    <div id="popup-overlay">
        <div class="popup-content">
            <div class="popup-header">
                <span class="header-title">Nom du projet.</span>
                <button type="button" class="popup-close" aria-label="Fermer">&times;</button>
            </div>

            <div class="popup-body">
                <div class="popup-preview-box">
                    <img class="popup-img" src="" alt="" style="display:none; width:100%; height:100%; object-fit:cover; border-radius:inherit;">
                </div>

                <div class="popup-brief-box">
                    <span class="popup-brief-text">brief</span>
                </div>

                <h2 class="popup-subtitle">L’équipe</h2>
                <div class="popup-contributors"></div>
            </div>
        </div>
    </div>
</div>

<?php
render('default', true, [
    'title' => 'différents-projets',
    'css' => 'différents-projets',
    'content' => ob_get_clean(),
]);
?>
