<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- SECTION: TOP HEADER -->
<header class="main-header">
    <div class="container">
        <div class="main-header__content">
            
            <!-- Logo on the left -->
            <div class="main-header__logo">
                <button class="mobile-menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <img src="<?php echo get_uploads_url(); ?>/2025/09/logo.png" alt="SG Casino" class="main-header__logo-image">
            </div>
            
            <!-- Central navigation -->
            <nav class="main-header__navigation">
                <a href="#" class="main-header__nav-link">Jeux</a>
                <a href="#" class="main-header__nav-link">Catégories</a>
                <a href="#" class="main-header__nav-link">Fournisseurs</a>
            </nav>
            
            <!-- Buttons on the right -->
            <div class="main-header__auth-buttons">
                <button class="main-header__auth-btn">SE CONNECTER</button>
                <button class="main-header__auth-btn">S'INSCRIRE</button>
            </div>
            
        </div>
    </div>
</header>