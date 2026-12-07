<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/asset.php'; ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/i18n.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-VQSFXRTNCS">
    </script>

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
    <link rel="stylesheet" href="<?= asset('styles/styleguide.css') ?>">
    <link rel="stylesheet" href="<?= asset('styles/components.css') ?>">
    <link rel="stylesheet" href="<?= asset('styles/style.css') ?>">
    <script src="<?= asset('components/components.js') ?>"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

</head>
    
<body id="home">

<div id="navbar-placeholder" data-navbar-type="white"></div>

<div id="wrapper">
<div id="wrapper">

    <div class="intro-container">
        <section class="intro">
            <h1 data-i18n="intro.title">UX/UI designer pour produits web et mobile.</h1>
            <p data-i18n="intro.text">5 ans en design UX/UI, après du marketing chez Gameloft et Google. Je couvre tout le processus, de la recherche utilisateur à l'intégration.</p>

            <div class="ticks-line">
                <span class="tick-item" data-i18n="intro.tick1">Dashboards SaaS</span>
                <span class="tick-item" data-i18n="intro.tick2">Apps mobiles</span>
                <span class="tick-item" data-i18n="intro.tick3">Landing pages</span>
                <span class="tick-item" data-i18n="intro.tick4">Design system</span>
            </div>
        </section>

        <div class="stamp-container">
            <img src="images/stamp-blue.png" alt="Vibe-coded from scratch" class="stamp">
        </div>
    </div>

    <section id="Work">
        <div class="work-flex">

        <div id="artconfidential" class="project">
                <a>

                    <div class="project-image-wrap">
                        <img src="images/artconfidential/thumbnail.png" class="project-image" alt="artconfidential">
                         <div class="project-tags">
                            <span class="project-tag">SaaS</span>
                            <span class="project-tag">Art & Culture</span>
                            <span class="project-tag">E-commerce</span>

                        </div>
                    </div>

                    <h3 data-i18n="work.artconfidential">Artconfidential - Refonte UX/UI du dashboard et de l'espace artistes (en cours)</h3>
                </a>
        </div>

            <div id="audion" class="project">
                <a href="/audion">
                    <div class="project-image-wrap">
                        <img src="images/audion/cover.png" class="project-image" alt="audion">
                        <div class="project-tags">
                            <span class="project-tag">Adtech</span>
                            <span class="project-tag">Landing page</span>
                        </div>
                    </div>

                    <h3 data-i18n="work.audion">Audion - Landing page de campagne LinkedIn</h3>
                </a>
            </div>

            <div id="riseup" class="project">
                <a href="/riseup">
                    <div class="project-image-wrap">
                        <img src="images/riseupcover.jpg" class="project-image" alt="riseup">
                        <div class="project-tags">
                            <span class="project-tag">HR & Learning</span>
                            <span class="project-tag">Website</span>
                        </div>
                    </div>

                    <h3 data-i18n="work.riseup">Rise Up - Website redesign and Visual Asset Creation</h3>
                </a>
            </div>

            <div class="project" id="bear">
                <a href="#">
                    <img src="images/hero/bear.png" class="project-image" alt="bear">
                    <h3 data-i18n="work.bear">Bearwww - Création de landing page</h3>
                </a>
            </div>

            <div class="project" id="mavoie">
                <a href="/mavoie">
                    <img src="images/hero/mavoie.jpeg" class="project-image" alt="mavoie">
                    <h3 data-i18n="work.mavoie">MaVoie.org - Refonte UX et UI du site web</h3>
                </a>
            </div>

            <div class="project" id="soliguide">
                <a href="/soliguide">
                    <div class="project-image-wrap">
                        <img src="images/soliguide.webp" class="project-image" alt="soliguide">
                        <div class="project-tags">
                            <span class="project-tag">Non-profit</span>
                            <span class="project-tag">Mobile App</span>
                        </div>
                    </div>
                    <h3 data-i18n="work.soliguide">Soliguide - Refonte UX de l'app mobile</h3>
                </a>
            </div>

            <div class="project" id="osmia">
                <a href="Osmia.php">
                    <img src="images/hero/osmia.webp" class="project-image" alt="osmia">
                    <h3 data-i18n="work.osmia">Osmia - Web Design</h3>
                </a>
            </div>

            <div class="project" id="catan">
                <a href="Catan.php">
                    <img src="images/hero/catan.webp" class="project-image" alt="Catan">
                    <h3 data-i18n="work.catan">Catan - UX Audit</h3>
                </a>
            </div>

            <div id="spotify" class="project">
                <a href="Spotify.php">
                    <img src="images/hero/spotify.webp" class="project-image" alt="spotify">
                    <h3 data-i18n="work.catan">Spotify - App Mobile: Nouvelle fonctionnalité</h3>
                </a>
            </div>

            <div id="parents" class="project">
                <a href="Parents.php">
                    <img src="images/hero/parents.webp" class="project-image" alt="parents">
                    <h3>Parents - Mobile App</h3>
                </a>
            </div>
        </div>
    </section>

    <section class="contact">
        <h2 data-i18n="contact.title">Me contacter</h2>
        <div>
            <a
            class="btn"
            href="mailto:camille.mennesson@gmail.com"
            data-i18n="contact.button"
            >
            Envoyer un email
            </a>
        </div>
    </section>

    <button
        type="button"
        class="btn btn--back-to-top"
        id="btn-back-to-top"
        aria-label="Retour en haut"
        >
        <i class="bi bi-arrow-up-circle-fill" aria-hidden="true"></i>
    </button>
    
</div>

<div id="footer-placeholder" data-footer-type="white"></div>

<script src="<?= asset('scripts/i18n.js') ?>"></script>
<script src="<?= asset('scripts/script.js') ?>"></script>
 
</body>

</html>
