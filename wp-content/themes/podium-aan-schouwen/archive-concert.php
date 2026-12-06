<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<header class="page-header">
    <h1 class="page-title"><?php esc_html_e('Concertagenda', 'podium-aan-schouwen'); ?></h1>
</header>
<?php
if (have_posts()) :
    get_template_part('template-parts/concert', 'grid');
    the_posts_pagination(array(
        'mid_size'  => 1,
        'prev_text' => __('Vorige', 'podium-aan-schouwen'),
        'next_text' => __('Volgende', 'podium-aan-schouwen'),
        'class'     => 'pagination',
    ));
else :
    echo '<p>' . esc_html__('Er staan nog geen concerten gepland.', 'podium-aan-schouwen') . '</p>';
endif;
get_footer();
