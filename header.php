<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php if (!is_home() && !is_front_page()) : ?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top site-header">
    <div class="container-fluid">
        <!-- Brand/Logo Section -->
        <div class="navbar-brand d-flex align-items-center">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="Logo" class="header-logo me-3" width="45" height="45">
            <div class="brand-text">
                <h1 class="site-title mb-0">
                    <a href="<?php echo home_url(); ?>" class="text-decoration-none"><?php bloginfo('name'); ?></a>
                </h1>
                <?php if (get_bloginfo('description')) : ?>
                    <p class="site-description small mb-0 d-none d-md-block"><?php bloginfo('description'); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Hamburger Button for Mobile -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'navbar-nav ms-auto',
                'fallback_cb' => function() {
                    echo '<ul class="navbar-nav ms-auto">';
                    echo '<li class="nav-item"><a class="nav-link d-flex align-items-center" href="' . get_permalink(wc_get_page_id('shop')) . '"><i class="bi bi-shop me-2"></i><span>' . esc_html__('Shop', 'minecraft-theme') . '</span></a></li>';
                    echo '<li class="nav-item"><a class="nav-link d-flex align-items-center position-relative" href="' . get_permalink(wc_get_page_id('cart')) . '"><i class="bi bi-cart3 me-2"></i><span>' . esc_html__('Cart', 'minecraft-theme') . '</span><span class="cart-count badge bg-danger rounded-pill ms-2" id="cart-count"></span></a></li>';
                    echo '<li class="nav-item"><a class="nav-link d-flex align-items-center" href="' . get_permalink(wc_get_page_id('myaccount')) . '"><i class="bi bi-person me-2"></i><span>' . esc_html__('My Account', 'minecraft-theme') . '</span></a></li>';
                    echo '</ul>';
                }
            )); 
            ?>
        </div>
    </div>
</nav>
<?php endif; ?>

<main class="site-main container-fluid">
