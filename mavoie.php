<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/asset.php'; ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/i18n.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-VQSFXRTNCS"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-VQSFXRTNCS');
</script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400..700&display=swap" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n="about.metaTitle">About</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('styles/styleguide.css') ?>">
    <link rel="stylesheet" href="<?= asset('styles/components.css') ?>">
    <link rel="stylesheet" href="<?= asset('styles/style.css') ?>">
    <script src="<?= asset('components/components.js') ?>"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <div id="navbar-placeholder" data-navbar-type="white"></div>
</head>



<body id="mavoie">

<div id="floating-nav-placeholder"></div>
<div id="navbar-placeholder" data-navbar-type="white"></div>

<div id="wrapper">

<header class="intro">
<div class="intro-body">
    <div class="intro-text">
        <h1>Audit et redesign du site Mavoie.org</h1>
        <h2>Mavoie est une association engagée pour le retour à l’emploi des jeunes en France.
            Elle propose des parcours d’accompagnement et des ressources en ligne afin d’aider les 16–25 ans
             à construire leur avenir professionnel.
        </h2>
    </div>
    <div class="intro-meta">
        <dl>
            <dt>Rôle</dt>
            <dd>RECHERCHE, DESIGN</dd>
        </dl>
        <dl>
            <dt>Équipe</dt>
            <dd>1 PRODUCT MANAGER, 2 DÉVELOPPEURS</dd>
        </dl>
        <dl>
            <dt>Durée</dt>
            <dd>1 AN</dd>
        </dl>
        <dl>
            <dt>Outils</dt>
                <div class="intro-badges">
                    <div class="badge" title="Figma">
                        <img src="images/figma2.svg" loading="lazy" alt="figma logo">
                    </div>
                    <div class="badge" title="Notion">
                        <img src="images/notionlogo.svg" loading="lazy" alt="notion logo">
                    </div>
                    <div class="badge" title="Webflow">
                        <img src="images/webflow-icon.svg" loading="lazy" alt="webflow logo">
                    </div>
                    <div class="badge" title="Hotjar">
                        <img src="images/hotjar.svg" loading="lazy" alt="hotjar logo">
                    </div>
                    <div class="badge" title="Maze">
                        <img src="images/maze.jpg" loading="lazy" alt="maze logo">
                    </div>
                </div>
        </dl>
    </div>
</div>
     <div class="intro-image">
        <img src="images/hero/mavoie.jpeg" alt="MaVoie website screenshot" id="hero-mavoie">
    </div>
</header>
 
<section class="case-study">
    <div class="case-study-container">
        
    <nav id="sticky-toc" class="sticky-toc">
            <h4 class="toc-title">Table of contents</h4>
            <ul>
                <li><a href="#challenge">Challenges</a></li>
                <li><a href="#research">Recherche Utilisateur</a></li>
                <li><a href="#solution">Solution</a></li>
                <li><a href="#aperçu">Aperçu du Site</a></li>
                <li><a href="#résultats">Résultats</a></li>
            </ul>
        </nav>

<div class="case-study-content">
    <div id="challenge">
        <h3>Challenges</h3>
        <h4>Équipe Réduite</h4>
            <p>Collaborer efficacement avec un
                développeur front-end et un développeur back-end, tous deux très juniors.
            </p>
        <h4> Contraintes Techniques </h4>
        <p>Travailler avec des développeurs juniors nécessitait une communication
            claire et des spécifications précises pour assurer la mise en œuvre
             correcte des designs.
        </p>
        <h4>Problème de Vision/Stratégie </h4>
        <p>Le manque de clarté sur ce qu'ils faisaient exactement
            se ressentait dans les solutions proposées sur leur site, rendant difficile
             la création d'une expérience utilisateur cohérente.
        </p>


        <div id="research">
        <h3>Recherche Utilisateur</h3>
        <h4>Entretiens</h4>
            <p>Réalisation d'entretiens utilisateurs et d'analyses de parcours pour identifier les points de friction.
            Création de personas pour mieux comprendre les besoins et attentes des utilisateurs cibles.
            </p>
        <h4>Analyse quantitative avec Google Analytics et Hotjar</h4>
        <p>Identification de problèmes UX et de points d'abandon pendant le questionnaire grâce à l'analyse des données de Google Analytics et des heatmaps de Hotjar.
        Correction des problèmes identifiés pour améliorer le parcours utilisateur.
        </p>


    <div id="solution">
        <h3>Solution</h3>
        <h4>Design Intuitif</h4>
            <p>
    - Refonte complète de l'interface avec une mise en page plus claire et des éléments visuels modernes.
    - Ajout d'animations subtiles pour guider l'utilisateur à travers le site.teurs cibles.
            </p>
        <h4>Optimisation du Questionnaire</h4>
        <p>- Simplification des questions et amélioration de la présentation pour rendre le questionnaire moins intimidant.
        - Ajout de feedbacks instantanés pour encourager les utilisateurs à continuer.
        </p>
    </div>

        <h3>Aperçu du site</h3>

        <div id="aperçu" class="image-gallery">

            <div class="image-item">
                <p>Page d'accueil</p>
                <img src="images/homepage.png" alt="Description of image 1" class="site-image">
            </div>
            <div class="image-item">
                <p>Questionnaire</p>
                <img src="images/test.png" alt="Description of image 2" class="site-image">
            </div>
            <div class="image-item">
                <p>Page mission</p>

                <img src="images/mission.png" alt="Description of image 3" class="site-image">
            </div>
            <div class="image-item">
                <p>Page formations</p>

                <img src="images/cards.png" alt="Description of image 4" class="site-image">
            </div>
            <div class="image-item">
                <p>Page équipe</p>

                <img src="images/equipe.png" alt="Description of image 5" class="site-image">
            </div>
        </div>

        <div id="résultats">
        <h3>Résultats</h3>
        <h4>Amélioration de l'UX/UI</h4>
            <p>Les retours utilisateurs ont montré une satisfaction accrue avec la nouvelle interface.            </p>
        <h4>Augmentation du Taux de Conversion</h4>
        <p>Le taux de complétion du questionnaire a augmenté de 10% grâce aux améliorations apportées.
        </p>
        </div>

    </div>
</section>

<section id="case-study-footer">
        <!-- Button to read the next case study -->

        <div class="button-container">
          <div class="button-container">
            <a
                href="/soliguide"
                class="btn btn--case-study"
                data-i18n="audion.nextCaseStudy">
                Lire le prochain case study
            </a>
        </div>
        </div>

        <div id="footer-placeholder" data-footer-type="white"></div>
</section>
    
    <button
        type="button"
        class="btn-back-to-top"
        id="btn-back-to-top"
        > 
        <i class="bi bi-arrow-up-circle-fill"></i>
    </button>

<script src="<?= asset('scripts/i18n.js') ?>"></script>
<script src="<?= asset('scripts/script.js') ?>"></script>
 
</body>
</html>
