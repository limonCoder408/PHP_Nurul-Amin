<?php
/**
 * The footer template file
 *
 * @package Recruitement_Exam_Theme
 * @since 1.0.0
 */
?>

</div><!-- #page -->

<footer id="colophon" class="site-footer">
    <div class="footer-content">
        <?php
        if (is_active_sidebar('footer-1')) {
            dynamic_sidebar('footer-1');
        }
        ?>

        <div class="site-info">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('All rights reserved.', 'recruitement-exam-theme'); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>

