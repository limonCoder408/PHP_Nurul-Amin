<?php
/**
 * The header template file
 *
 * @package Recruitement_Exam_Theme
 * @since 1.0.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="top-bar-content">
            <div class="location-info">
                <span class="location-icon">📍</span>
                <span><?php echo esc_html(get_theme_mod('location_text', 'Riyadh, Saudi Arabia')); ?></span>
            </div>
            <div class="promotional-text">
                <?php echo esc_html(get_theme_mod('promotional_text', 'Enjoy up to 50% off on your first trip!')); ?>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="main-navigation">
        <div class="site-logo">
            <?php
            if (has_custom_logo()) {
                the_custom_logo();
            } else {
                ?>
                <div class="logo-icon">👥</div>
                <span><?php bloginfo('name'); ?></span>
                <?php
            }
            ?>
        </div>

        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_id'        => 'primary-menu',
            'container'      => false,
            'menu_class'     => 'nav-menu',
            'fallback_cb'    => false,
        ));
        ?>

        <div class="nav-actions">
            <select class="language-selector">
                <option value="en">English</option>
                <option value="ar">العربية</option>
            </select>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-secondary"><?php _e('Contact Us', 'recruitement-exam-theme'); ?></a>
            <a href="<?php echo esc_url(home_url('/book')); ?>" class="btn btn-primary"><?php _e('Book Now', 'recruitement-exam-theme'); ?></a>
            <div class="social-icons">
                <a href="#" aria-label="Facebook"><span class="dashicons dashicons-facebook-alt"></span></a>
                <a href="#" aria-label="Instagram"><span class="dashicons dashicons-instagram"></span></a>
                <a href="#" aria-label="Twitter"><span class="dashicons dashicons-twitter"></span></a>
                <a href="#" aria-label="YouTube"><span class="dashicons dashicons-video-alt3"></span></a>
            </div>
        </div>
    </nav>
</header>

<div id="page" class="site">

