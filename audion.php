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


<body id="audion">

<div id="floating-nav-placeholder"></div>
<div id="navbar-placeholder" data-navbar-type="white"></div>

<div id="wrapper">

<header class="intro">
<div class="intro-body">
    <div class="intro-text">
        <h1 data-i18n="audion.title">Audion: transformer un clic LinkedIn en lead</h1>
        <h2 data-i18n="audion.subtitle">Pour le lancement d’Audion aux États-Unis, 
            j’ai créé la landing page de leur campagne LinkedIn:
             design, textes et intégration Webflow.
        </h2>
    </div>
    <div class="intro-meta">
       <dl>
  <dt data-i18n="audion.roleLabel">Rôle</dt>
  <dd data-i18n="audion.role">UX/UI DESIGN, COPYWRITING, INTÉGRATION WEBFLOW</dd>
</dl>

<dl>
  <dt data-i18n="audion.teamLabel">Équipe</dt>
  <dd data-i18n="audion.team">Chef de projet, SEO, SEA, tracking</dd>
</dl>

<dl>
  <dt data-i18n="audion.durationLabel">Durée</dt>
  <dd data-i18n="audion.duration">6 SEMAINES</dd>
</dl>
       
         <dl>
  <dt data-i18n="audion.linkLabel">Lien</dt>
  <dd>
    <a href="https://resources.audion.ai/" target="_blank" rel="noopener noreferrer">
      <span data-i18n="audion.websiteLink">Voir le site</span>
      <i class="bi bi-arrow-up-right"></i>
    </a>
  </dd>
</dl>
         <dl>
        <dt data-i18n="audion.toolsLabel">Outils</dt>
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
        
                 
                </div>
        </dl>
    </div>
</div>
     <div class="intro-image">
<video class="site-image" autoplay loop muted playsinline preload="metadata"
           poster="images/audion/demo-poster.jpg">
        <source src="images/audion/herovideo.webm" type="video/webm">
    </video>    </div>
</header>


<section class="case-study">
<div class="case-study-container">
    <nav id="sticky-toc" class="sticky-toc">

    <h4 class="toc-title" data-i18n="audion.tocTitle">Sommaire</h4>
<ul>
  <li><a href="#contexte" data-i18n="audion.tocContext">Contexte</a></li>
  <li><a href="#strategie" data-i18n="audion.tocStrategy">Stratégie</a></li>
  <li><a href="#decisions" data-i18n="audion.tocDecisions">Décisions clés</a></li>
  <li><a href="#resultats" data-i18n="audion.tocResults">Résultats</a></li>
</ul>
    </nav>

<div class="case-study-content">
 
        <hr style="border:none; border-top:1px solid #d3d3d3; margin:1rem 0;" />
 
<div id="contexte">
  <h3 data-i18n="audion.contextTitle">Contexte</h3>

  <p>
    <span data-i18n="audion.contextP1a">Audion, une plateforme d'IA pour la publicité audio, se lance aux États-Unis avec une campagne de publicités LinkedIn ciblant les CMOs. L'appât : un livre blanc de 22 pages, le</span>
    <em>2026 US Channel Mix Report</em>
    <span data-i18n="audion.contextP1b">, sur la répartition des budgets média américains. Ma mission : concevoir la landing page où arrivent les clics, pour transformer ce trafic en leads qualifiés. Je suis intervenue uniquement sur cette page de campagne, pas sur le site officiel d'Audion.</span>
  </p>

  <p data-i18n="audion.contextP2">
    Le chef de projet me briefait. J'ai travaillé avec le SEO, le SEA et le tracking, et validé les choix avec les CMOs et les sales d'Audion.
  </p>

  <ul class="key-challenges">
    <li>
      <b data-i18n="audion.challenge1Title">Un public mobile</b>
      <span data-i18n="audion.challenge1Text">La plupart des utilisateurs de LinkedIn naviguent depuis leur téléphone : la page devait d'abord fonctionner sur mobile.</span>
    </li>
    <li>
      <b data-i18n="audion.challenge2Title">Une attention courte</b>
      <span data-i18n="audion.challenge2Text">Après un clic sur une pub, la page doit confirmer la promesse de la créa en quelques secondes.</span>
    </li>
    <li>
      <b data-i18n="audion.challenge3Title">Des décideurs très sollicités</b>
      <span data-i18n="audion.challenge3Text">Convaincre un CMO de laisser ses coordonnées, pour une marque encore peu connue aux États-Unis.</span>
    </li>
    <li>
      <b data-i18n="audion.challenge4Title">Deux objectifs</b>
      <span data-i18n="audion.challenge4Text">Obtenir des leads avant tout, et faire découvrir Audion à ceux qui arrivent sur la page.</span>
    </li>
  </ul>
</div>
 
<div id="strategie">
  <h3 data-i18n="audion.strategyTitle">Stratégie</h3>

  <div class="process-steps">
    <div class="step">
      <h4 data-i18n="audion.strategy1Title">Deux objectifs</h4>
      <p data-i18n="audion.strategy1Text">
        Obtenir des leads qualifiés grâce au formulaire, puis présenter Audion à ceux qui arrivent sur la page.
      </p>
    </div>

    <div class="step">
      <h4 data-i18n="audion.strategy2Title">Version A : conversion d'abord</h4>
      <p data-i18n="audion.strategy2Text">
        Un hero centré sur le livre blanc et le formulaire, un aperçu du contenu, de la preuve sociale, puis une présentation d'Audion.
      </p>
    </div>

    <div class="step">
      <h4 data-i18n="audion.strategy3Title">Version B : marque et conversion</h4>
      <p data-i18n="audion.strategy3Text">
        Un hero qui mêle proposition de valeur et formulaire, puis « pourquoi l'audio ? » et une présentation plus poussée d'Audion.
      </p>
    </div>
  </div>

  <!-- Conserve ici les trois images existantes : image-1, image-2 et image-3. -->

  <p data-i18n="audion.strategyConclusion">
    La page finale reprend la structure de la version A, avec une section sur les atouts de l'audio issue de la B.
  </p>
</div>
 
    <div id="decisions">
  <h3 data-i18n="audion.decisionsTitle">Décisions clés</h3>

  <ul class="key-challenges">
    <li>
      <b data-i18n="audion.decision1Title">Un formulaire à 3 champs au lieu de 5</b>
      <span data-i18n="audion.decision1Text">
        Les sales voulaient 5 champs pour récolter un maximum de données. J'ai recommandé 2 à 3 champs maximum, car chaque champ en plus fait chuter le taux de complétion, surtout sur mobile. Le formulaire final compte 3 champs : nom, rôle (annonceur, agence ou adtech) et e-mail professionnel.
      </span>
    </li>
    <li>
      <b data-i18n="audion.decision2Title">Un hero qui donne envie de télécharger</b>
      <span data-i18n="audion.decision2Text">
        Dès le premier écran : un titre centré sur le bénéfice, un visuel du rapport, la mention « 22 pages », des logos de marques pour rassurer et le formulaire.
      </span>
    </li>
    <li>
      <b data-i18n="audion.decision3Title">Une page de remerciement qui prolonge la visite</b>
      <span data-i18n="audion.decision3Text">
        Une confirmation du téléchargement, puis un appel à l'action vers Audion et trois cartes pour continuer à explorer.
      </span>
    </li>
    <li>
      <b data-i18n="audion.decision4Title">Des itérations sans test utilisateur</b>
      <span data-i18n="audion.decision4Text">
        Pas de test utilisateur sur ce projet : j'ai ajusté la page avec mon expérience des landing pages et les retours des sales et des CMOs. Les allers-retours ont porté sur le formulaire, les visuels, le titre et les textes, les icônes, les logos et les boutons.
      </span>
    </li>
  </ul>

  <!-- Conserve ici la vidéo existante. -->
</div>
 
   <div id="resultats">
  <h3 data-i18n="audion.resultsTitle">Résultats</h3>

  <p data-i18n="audion.resultsText">
    La landing est livrée en 6 semaines et en ligne : elle a servi de destination aux publicités LinkedIn. Elle arrive en bout de funnel et le trafic est resté limité, donc je n'ai pas de données de conversion fiables à partager.
  </p>

  <h4 data-i18n="audion.takeawaysTitle">Ce que j'en retiens</h4>
  <p data-i18n="audion.takeawaysText">
    Proposer deux versions rend la discussion plus concrète. Et sur le formulaire, parler en leads et en taux de complétion m'a aidée à convaincre les sales : mon passé marketing a servi.
  </p>

  <h4 data-i18n="audion.nextStepsTitle">Ce que je ferais ensuite</h4>
  <p data-i18n="audion.nextStepsText">
    Tester deux titres et deux longueurs de formulaire, et analyser les sessions mobiles pour repérer où les utilisateurs abandonnent.
  </p>

  <!-- Conserve ici l'image thankyoupage.png. -->
</div>

</div>
</div>
</section>
 
    <section id="case-study-footer">
        <!-- Button to read the next case study -->
        <div class="button-container">
          <a
            href="/riseup"
            class="btn btn--case-study"
            data-i18n="audion.nextCaseStudy">
            Lire le prochain case study
          </a>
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
 
</div>

<script src="<?= asset('scripts/i18n.js') ?>"></script>
<script src="<?= asset('scripts/script.js') ?>"></script>
 
</body>
</html>