<div class="page-wrapper">
    <div class="mobile-container">
        <div class="header_index">
            <h1>
                <span class="title-top">Espace</span>
                <span class="title-footer variant">Admin<span class="dot">.</span></span>
            </h1>
        </div>

        <div class="dark-divider"></div>

        <main class="login-section">
            <form action="#" method="POST" class="login-form">

                <a href="adminform" class="btn-submit adminbtn">AJOUTER UN ÉLÈVE.</a>
                <a href="studentspace" class="forgot-password">Voir liste élèves</a>

                <a href="projet" class="btn-submit adminbtn">AJOUTER UN PROJET .</a>
                <a href="allproject" class="forgot-password">Voir liste projets</a>

            </form>
        </main>
    </div>

</div>

<?php
render('default', true, [
    'title' => 'espace-admin',
    'css' => 'espace-admin',
    'content' => ob_get_clean(),
]);
?>



