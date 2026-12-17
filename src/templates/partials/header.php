<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <div class="header">
        <div class="logoHeader">
            <a href="index"><img class="imageLogo" src="assets/img/images.jpeg" alt="Logo"></a>
        </div>
        <nav id="menuOrdi">
            <ul>
                <li><a href="index">Accueil</a></li>
                <li><a href="studentspace">Étudiants</a></li>
                <li><a href="allproject">Projets</a></li>
                <?php if(!empty($_SESSION['role']) && $_SESSION['role'] == 1): ?>
                    <li><a href="user?id=<?= $_SESSION['id_compte'] ?>">Mon espaces</a></li>
                <?php elseif(!empty($_SESSION['role']) && $_SESSION['role'] == 2): ?>
                    <li><a href="adminspace">Admin</a></li>
                <?php endif ?>
            </ul>
        </nav>
        <?php if(empty($_SESSION['role'])): ?>
            <a href="connexion" class="btn-submit boutonHeader">Se connecter</a>
        <?php elseif(!empty($_SESSION['role'])): ?>
            <a href="index?choix=deconnecter" class="btn-submit boutonHeader">Se déconnecter</a>
        <?php endif ?>
        <div id="menu-bouton"></div>
    </div>
</header>

<nav id="menu">
    <ul>
        <li class="choixPage"><a href="index">Accueil</a></li>
        <li class="choixPage"><a href="studentspace">Étudiants</a></li>
        <li class="choixPage"><a href="allproject">Projets</a></li>
        <?php if(!empty($_SESSION['role']) && $_SESSION['role'] == 1): ?>
            <li class="choixPage"><a href="user?id=<?= $_SESSION['id_compte'] ?>">Mon espaces</a></li>
        <?php elseif(!empty($_SESSION['role']) && $_SESSION['role'] == 2): ?>
            <li class="choixPage"><a href="adminspace">Admin</a></li>
        <?php endif ?>
        <li class="btn-submit boutonConnexion">
            <?php if(empty($_SESSION['role'])): ?>
                <a href="connexion">Se connecter</a>
            <?php else: ?>
                <a href="index?choix=deconnecter">Se déconnecter</a>
            <?php endif; ?>
        </li>
    </ul>
</nav>