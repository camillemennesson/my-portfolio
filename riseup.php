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


<body id="riseup">

<div id="floating-nav-placeholder"></div>
<div id="navbar-placeholder" data-navbar-type="white"></div>

<div id="wrapper">

<header class="intro">
<div class="intro-body">
    <div class="intro-text">
        <h1 data-i18n="riseup.heroTitle">Riseup - Website Redesign</h1>
        <h2 data-i18n="riseup.heroSubtitle">
            UX/UI redesign for Rise Up, a B2B Learning Management System (LMS). I led UX research and website redesign, from user interviews and interface design to HubSpot implementation.
        </h2>
    </div>
    <div class="intro-meta">
        <dl>
            <dt data-i18n="riseup.roleLabel">Role
            </dt>
            <dd data-i18n="riseup.roleValue">
                UX/UI audit · User research · Interface design · Visual asset creation · Development handoff
            </dd>
        </dl>
        <dl>
            <dt data-i18n="riseup.timeframeLabel">Timeframe</dt>
            <dd data-i18n="riseup.timeframeValue">6 months</dd>
        </dl>
        <dl>
            <dt data-i18n="riseup.linkLabel">Link
            </dt>
            <dd><a href="https://www.riseup.ai/en/" target="_blank" rel="noopener noreferrer">
                    <span data-i18n="riseup.viewWebsite">View website</span> 
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </dd>
        </dl>
        <dl>
            <dt data-i18n="riseup.toolsLabel">Tools</dt>
                <div class="intro-badges">
                    <div class="badge" title="Figma">
                        <img src="images/figma2.svg" loading="lazy" alt="figma logo">
                    </div>
                    <div class="badge" title="Notion">
                        <img src="images/notionlogo.svg" loading="lazy" alt="notion logo">
                    </div>
                    <div class="badge" title="Hubspot">
                        <img src="images/hubspot.png" loading="lazy" alt="hubpost logo">
                    </div>
                    <div class="badge" title="Hotjar">
                        <img src="images/hotjar.svg" loading="lazy" alt="hotjar logo">
                    </div>
                </div>
        </dl>
    </div>
</div>
     <div class="intro-image">
        <img src="images/riseupcover.jpg" alt="Rise Up website homepage" id="hero-riseup">
    </div>
</header>


<section class="case-study">
<div class="case-study-container">
    <nav id="sticky-toc" class="sticky-toc">

    <h4 class="toc-title" data-i18n="riseup.tocTitle">Table of contents</h4>
    <ul>
        <li><a href="#overview" data-i18n="riseup.tocOverview">Overview</a></li>
        <li><a href="#audit" data-i18n="riseup.tocAudit">Audit</a></li>
        <li><a href="#research" data-i18n="riseup.tocResearch">Research</a></li>
        <li><a href="#uxuidesign" data-i18n="riseup.tocUX/UIDesign">UX/UI Design</a></li>
        <li><a href="#integration" data-i18n="riseup.tocIntegration">Integration & Launch</a></li>
        <li><a href="#outcome" data-i18n="riseup.tocOutcome">Outcome</a></li>
    </ul>
    </nav>

<div class="case-study-content">
    <section class="testimonials">
        <blockquote class="testimonial">
<svg class="quote-icon" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" width="60" height="60" aria-hidden="true">
                <style type="text/css">
                    .st0{fill:#FFFFF;}
                </style>
                <g>
                    <path class="st0" d="M119.472,66.59C53.489,66.59,0,120.094,0,186.1c0,65.983,53.489,119.487,119.472,119.487
                        c0,0-0.578,44.392-36.642,108.284c-4.006,12.802,3.135,26.435,15.945,30.418c9.089,2.859,18.653,0.08,24.829-6.389
                        c82.925-90.7,115.385-197.448,115.385-251.8C238.989,120.094,185.501,66.59,119.472,66.59z"/>
                    <path class="st0" d="M392.482,66.59c-65.983,0-119.472,53.505-119.472,119.51c0,65.983,53.489,119.487,119.472,119.487
                        c0,0-0.578,44.392-36.642,108.284c-4.006,12.802,3.136,26.435,15.945,30.418c9.089,2.859,18.653,0.08,24.828-6.389
                        C479.539,347.2,512,240.452,512,186.1C512,120.094,458.511,66.59,392.482,66.59z"/>
                </g>
            </svg>
                <p data-i18n="riseup.testimonial">Camille is an outstanding UX/UI designer who makes the complex process of a website or app redesign feel easy!
                We collaborated on the rebuild of the Rise Up website, transforming it into both a brand showcase for a learning
                tech innovator and a powerful demand-generation engine. She was deeply committed to realising our vision,
                 constantly challenging assumptions, and introducing fresh ideas to keep the site aligned with evolving trends.
                 Thanks to her expertise and drive, we delivered on time and with a result we’re proud of.</p>
            <footer>
                <img src="images/samhebron.jpeg" alt="Samantha Hebron" class="author-image">
                <span> <a href="https://www.linkedin.com/in/cmennesson/details/recommendations/?detailScreenTabIndex=0&locale=en_US"
                target="_blank" rel="noopener noreferrer">Samantha Hebron</a><br><span data-i18n="riseup.recommenderTitle">Head of Marketing @Rise Up</span>
                </span>
            </footer>
        </blockquote>
    </section>

        <hr style="border:none; border-top:1px solid #d3d3d3; margin:1rem 0;" />

        <div id="overview">
        <h3 data-i18n="riseup.overviewTitle">Overview</h3>
        <p data-i18n="riseup.overviewText">The project involved auditing the existing website,
             conducting 14 interviews with internal stakeholders, clients and prospects, and 
             translating Rise Up’s new brand identity into a redesigned website. I created wireframes,
              prototypes, UI mockups and visual assets in Figma, then supported the developer through integration and launch.
        <div id="audit">
            <h3 data-i18n="riseup.auditTitle">Audit</h3>
            <p style="margin-bottom:2em">I audited the existing website to identify UX/UI issues and areas for improvement.</p>
                <ul class="key-challenges">
                    <li><b data-i18n="riseup.audit1Title">Unclear value proposition</b>
                        <span data-i18n="riseup.audit1Text"> The platform’s offering and key differentiators needed to be easier to understand.</span>
                    </li>
                    <li><b data-i18n="riseup.audit2Title">Navigation & content structure</b>
                        <span data-i18n="riseup.audit2Text"> Content was buried under a confusing structure, making it hard to find relevant information.</span>
                    </li>
                    <li><b data-i18n="riseup.audit3Title">User expectations</b>
                        <span data-i18n="riseup.audit3Text"> Pricing and feature details weren’t clearly presented, creating distrust.</span>
                    </li>
                    <li><b data-i18n="riseup.audit4Title">Technical constraints</b>
                        <span data-i18n="riseup.audit4Text">The designs had to work within HubSpot’s website environment.</span>
                    </li>
                    <li><b data-i18n="riseup.audit5Title">Visual consistency</b>
                        <span data-i18n="riseup.audit5Text">The redesign needed to translate Rise Up’s new brand identity into a cohesive digital experience.</span>
                    </li>
                </ul>
            
        </div>

        <div class="image-item">
            <img src="images/riseup/challenges.png" alt="Key challenges" class="site-image">
        </div>

    <div id="research">
        <h3 data-i18n="riseup.researchTitle">Research</h3>
        <div class="process-steps">
            <div class="step">
               <h4 data-i18n="riseup.research1Title">User Interviews</h4>
                <p data-i18n="riseup.research1Text">I conducted 9 interviews with existing clients, prospects,
                     and professionals in HR and learning. The goal was to understand their needs, expectations, 
                     and perspectives on learning platforms and the information they look for when evaluating a solution.
                </p>
            </div>
            <div class="step">
                <h4 data-i18n="riseup.research2Title">Stakeholder Interviews</h4>
                <p data-i18n="riseup.research2Text">I conducted 5 internal interviews with Rise Up team members,
                     including leadership and representatives from Learning and Sales, to understand business 
                     objectives and gather perspectives on the existing website.</p>
            </div>
            <div class="step">
                <h4 data-i18n="riseup.research3Title">Competitive Evaluation</h4>
                <p data-i18n="riseup.research3Text">Analyzed the UX and UI of main competitor websites to benchmark industry standards, best practices and where Rise Up could stand out.</p>
            </div>
        </div>

        <div class="image-item" id="image-1">
                <img src="images/riseup/userinterviews.jpg" alt="User Interviews Quotes" class="site-image">
            </div>
        <div class="image-item" id="image-2" style="display: none;">
                <img src="images/riseup/stakeholdersinterviews.jpg" alt="Venn Diagram of Internal vs. External expectations " class="site-image">
            </div>
        <div class="image-item" id="image-3" style="display: none;">
                <img src="images/competitiveanalysis.png" alt="Competitive Evaluation lxp" class="site-image">
            </div>


    <div id="uxuidesign">
        <h3 data-i18n="riseup.solutionsTitle">UX/UI Design</h3>
        <ul class="key-challenges">
            <li><b data-i18n="riseup.solution1Title">Information architecture</b>
                <span data-i18n="riseup.solution1Text">Reworked page structure and content hierarchy to make the offering easier to navigate.</span>
            </li>
            <li><b data-i18n="riseup.solution2Title">Interface design</b>
                <span data-i18n="riseup.solution2Text">Created wireframes, prototypes, and high-fidelity mockups in Figma.</span>
            </li>
            <li><b data-i18n="riseup.solution3Title">Brand integration</b>
                <span data-i18n="riseup.solution3Text">Applied the new visual identity across the website interfaces.</span>
            </li>
            <li><b data-i18n="riseup.solution4Title">Visual assets</b>
                <span data-i18n="riseup.solution4Text">Created static graphics and 2D animated videos to illustrate the platform and its features.</span>
             </li>
            <li><b data-i18n="riseup.solution5Title">Key pages</b>
                <span data-i18n="riseup.solution5Text">Designed website pages and content layouts to present the product and guide visitors through the offering.</span>
            </li>
        </ul>
        <div class="image-item">
            <img src="images/riseup/home.jpg" alt="Screenshot of homepage" class="site-image">
        </div>
        <div class="image-item">
            <img src="images/riseup/home2.jpg" alt="Screenshot of website integrations feature" class="site-image">
        </div>
        <div class="image-item">
            <img src="images/riseup/pricing.png" alt="Screenshot of pricing page" class="site-image">
        </div>
    </div>


        <div id="integration">
            <h3 data-i18n="riseup.integrationTitle">Integration & Launch</h3>
                <p data-i18n="riseup.integrationText">I handed off the designs to the developer and supported their implementation in HubSpot through to launch. 
                I also handled the project’s cross-functional tasks, including deadline tracking, client communication, and day-to-day project follow-up.
                <br><br>
                The redesigned website was delivered, integrated, and published.
                </p>
        </div>
    <div id="outcome">
        <h3 data-i18n="riseup.outcomeTitle">Outcome</h3>
        <p data-i18n="riseup.outcomeIntro">
            The redesigned website was launched on HubSpot, aligned with Rise Up’s new brand identity. 
            I also created a Figma how-to guide and a design style guide to help the team update website assets 
            and maintain brand consistency over time.
            <br><br>
            Most of the visual assets I created remain in use on the current website.
       </p>
    </div>
    </div>

    </section>

    <section id="case-study-footer">
        <!-- Button to read the next case study -->
        <div class="button-container">
          <a
            href="/soliguide"
            class="btn btn--case-study"
            data-i18n="riseup.nextCaseStudy">
            Read the next case study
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

<script src="<?= asset('scripts/i18n.js') ?>"></script>
<script src="<?= asset('scripts/script.js') ?>"></script>
 
</body>
</div>

</html>