<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
    </div>
</main>
<footer class="site-footer">
    <div class="container">
        <?php if (is_active_sidebar('pash-footer')) : ?>
            <div class="widget-area footer-widgets">
                <?php dynamic_sidebar('pash-footer'); ?>
            </div>
        <?php endif; ?>
        <?php $footer_text = get_theme_mod('pash_footer_text', ''); ?>
        <?php if ($footer_text) : ?>
            <div class="footer-text"><?php echo wp_kses_post($footer_text); ?></div>
        <?php else : ?>
            <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?> &middot;
                <a href="<?php echo esc_url(home_url('/agenda/')); ?>"><?php esc_html_e('Agenda', 'podium-aan-schouwen'); ?></a>
            </p>
        <?php endif; ?>
        <?php
        wp_nav_menu(array(
            'theme_location' => 'footer',
            'container'      => false,
            'fallback_cb'    => false,
            'depth'          => 1,
        ));
        ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
