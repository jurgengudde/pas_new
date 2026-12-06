<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();

$agenda_page_id = absint(get_theme_mod('pash_agenda_page', 0));
$agenda_link = $agenda_page_id ? get_permalink($agenda_page_id) : get_post_type_archive_link('concert');
$aantal = absint(get_theme_mod('pash_home_events', 6));
$aantal = $aantal > 0 ? $aantal : 6;
?>

<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header">
                <h1 class="entry-title"><?php the_title(); ?></h1>
            </header>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
<?php endif; ?>

<section class="upcoming-concerts">
    <h2 class="page-title"><?php esc_html_e('Agenda', 'podium-aan-schouwen'); ?></h2>
    <?php
    $query = pash_get_concerts(array('posts_per_page' => $aantal));
    if ($query->have_posts()) :
        get_template_part('template-parts/concert', 'grid', array('query' => $query));
        wp_reset_postdata();
    else :
        echo '<p>' . esc_html__('Er staan nog geen concerten gepland.', 'podium-aan-schouwen') . '</p>';
    endif;
    ?>
    <p style="margin-top:24px;">
        <a class="button" href="<?php echo esc_url($agenda_link); ?>"><?php esc_html_e('Volledige agenda', 'podium-aan-schouwen'); ?></a>
    </p>
</section>

<?php get_footer();
