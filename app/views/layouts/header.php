<?php
/** @var array<string, mixed> $site */
/** @var string $currentRoute */
$pageTitle       = $pageTitle       ?? 'Bienvenue';
$pageDescription = $pageDescription ?? ($site['tagline'] ?? '');
$current         = $currentRoute ?? '/';
$phoneClean      = $site['phone_clean'] ?? preg_replace('/\s+/', '', $site['phone']);
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="author" content="<?= e($site['name']) ?>">
    <meta name="theme-color" content="#0b0d12">

    <!-- Open Graph -->
    <meta property="og:title" content="<?= e($pageTitle . ' | ' . $site['name']) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="website">

    <title><?= e($pageTitle . ' | ' . $site['name']) ?></title>

    <!-- Fonts: Bodoni Moda (Editorial Serif) & Plus Jakarta Sans (Modern Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lucide-static@latest/font/lucide.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>?v=1.2">
</head>
<body data-route="<?= e($current) ?>">

<a class="skip-link" href="#main">Aller au contenu</a>

<header class="site-header" id="siteHeader">
    <div class="container nav-container">
        <a href="<?= e(url('/')) ?>" class="brand" aria-label="Accueil <?= e($site['name']) ?>">
            <span class="brand-mark" aria-hidden="true">L</span>
            <span class="brand-text">
                <span class="brand-name"><?= e($site['name']) ?></span>
                <span class="brand-tag">Casablanca · depuis 2010</span>
            </span>
        </a>

        <!-- Style Editorial Final pour Mobile -->
        <style>
            @media (max-width: 768px) {
                /* On cache les liens horizontaux par défaut */
                .primary-nav, #nav-links { display: none !important; }
                
                /* L'overlay plein écran ultra-opaque */
                #nav-links.show-menu { 
                    display: flex !important; 
                    position: fixed !important; 
                    inset: 0 !important; 
                    background: #0b0d12 !important; 
                    z-index: 99999 !important; /* Priorité absolue sur le slider */
                    flex-direction: column !important; 
                    justify-content: center !important;
                    align-items: center !important;
                }

                /* Container de la liste */
                #nav-links ul { 
                    display: flex !important; 
                    flex-direction: column !important; 
                    gap: 30px !important; 
                    text-align: center !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }

                /* Style des liens "Editorial" */
                #nav-links ul li a { 
                    font-family: 'Bodoni Moda', serif !important;
                    font-size: 2.2rem !important; 
                    color: white !important; 
                    text-transform: capitalize !important;
                    letter-spacing: -0.02em !important;
                    transition: color 0.3s;
                }
                
                #nav-links ul li a:hover { color: #c9a961 !important; }

                /* Le Hamburger (Le bouton doit rester visible) */
                #hamburger { 
                    display: flex !important; 
                    flex-direction: column !important; 
                    gap: 7px !important; 
                    z-index: 100000 !important; 
                    position: relative !important; 
                }
                #hamburger span { width: 32px !important; height: 2px !important; background: #c9a961 !important; display: block !important; }
                
                /* Nettoyage Header */
                .nav-cta, .brand-tag { display: none !important; }
                .nav-container { display: flex !important; justify-content: space-between !important; align-items: center !important; width: 100% !important; padding: 0 20px !important; }
                .brand-name { font-size: 1.3rem !important; position: relative; z-index: 100000; }
                .brand-mark { z-index: 100000; }
            }
        </style>

        <div id="nav-links" class="primary-nav">
            <ul>
                <li><a href="<?= e(url('/')) ?>" class="<?= $current === '/' ? 'is-active' : '' ?>">Accueil</a></li>
                <li class="has-dropdown">
                    <a href="#" class="<?= in_array($current, ['/meuble-de-bureau', '/informatique', '/sonorisation']) ? 'is-active' : '' ?>" onclick="return false;">
                        Matériel
                        <i class="lucide lucide-chevron-down"></i>
                    </a>
                    <ul class="dropdown">
                        <li><a href="<?= e(url('/meuble-de-bureau')) ?>">Meuble de bureau</a></li>
                        <li><a href="<?= e(url('/informatique')) ?>">Informatique</a></li>
                        <li><a href="<?= e(url('/sonorisation')) ?>">Sonorisation</a></li>
                    </ul>
                </li>
                <li><a href="<?= e(url('/realisations')) ?>" class="<?= $current === '/realisations' ? 'is-active' : '' ?>">Réalisations</a></li>
                <li><a href="<?= e(url('/partenaires')) ?>" class="<?= $current === '/partenaires' ? 'is-active' : '' ?>">Partenaires</a></li>
                <li><a href="<?= e(url('/blog')) ?>" class="<?= $current === '/blog' ? 'is-active' : '' ?>">Blog</a></li>
                <li><a href="<?= e(url('/a-propos-de-nous')) ?>" class="<?= $current === '/a-propos-de-nous' ? 'is-active' : '' ?>">À propos</a></li>
                <li><a href="<?= e(url('/contact')) ?>" class="<?= $current === '/contact' ? 'is-active' : '' ?>">Contact</a></li>
            </ul>
        </div>

        <div class="header-actions">
            <a href="tel:<?= e($phoneClean) ?>" class="btn btn-primary nav-cta" aria-label="Appeler maintenant">
                <i class="lucide lucide-phone"></i>
                <span><?= e($site['phone']) ?></span>
            </a>
            <button id="hamburger" class="nav-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-links">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main id="main">
