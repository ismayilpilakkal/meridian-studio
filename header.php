<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header">
        <div class="header-inner">
            <!-- Logo -->
            <div class="logo">
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">Meridian</a>
            </div>

            <!-- Navigation Menu -->
            <nav class="nav-menu" id="nav-menu">
                <?php
                if (has_nav_menu('primary')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'nav-links',
                    ));
                } else {
                    echo '<ul class="nav-links"><li><a href="#">' . esc_html__('Assign menu in Dashboard', 'meridian') . '</a></li></ul>';
                }
                ?>
            </nav>

            <!-- Header Actions -->
            <div class="header-actions">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn-primary desktop-only">
                    <?php esc_html_e('Start a project', 'meridian'); ?>
                </a>
                <button class="hamburger" id="hamburger" aria-label="<?php esc_attr_e('Menu', 'meridian'); ?>" aria-expanded="false">
                    &#9776;
                </button>
            </div>
        </div>
    </header>