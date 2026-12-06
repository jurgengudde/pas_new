<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<header class="page-header">
    <h1 class="page-title"><?php the_archive_title(); ?></h1>
</header>
<?php
if (have_posts()) :
    while (have_posts()) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header">
                <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="entry-meta"><?php echo esc_html(get_the_date()); ?></div>
            </header>
            <div class="entry-content"><?php the_excerpt(); ?></div>
        </article>
        <?php
    endwhile;
    the_posts_pagination(array('class' => 'pagination'));
else :
    echo '<p>' . esc_html__('Niets gevonden.', 'podium-aan-schouwen') . '</p>';
endif;
get_footer();
