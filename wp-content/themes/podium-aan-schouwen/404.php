<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<header class="page-header">
    <h1 class="page-title"><?php esc_html_e('Pagina niet gevonden', 'podium-aan-schouwen'); ?></h1>
</header>
<p><?php esc_html_e('Deze pagina bestaat niet (meer). Bekijk de agenda voor upcoming concerten.', 'podium-aan-schouwen'); ?></p>
<p><a class="button" href="<?php echo esc_url(get_post_type_archive_link('concert')); ?>"><?php esc_html_e('Naar de agenda', 'podium-aan-schouwen'); ?></a></p>
<?php
get_footer();
