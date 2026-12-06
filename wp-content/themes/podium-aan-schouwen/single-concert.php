<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
while (have_posts()) :
    the_post();
    $datum = pash_concert_date();
    $aanvang = get_post_meta(get_the_ID(), 'pash_aanvang', true);
    $deuren = get_post_meta(get_the_ID(), 'pash_deuren', true);
    $zaal = get_post_meta(get_the_ID(), 'pash_zaal', true);
    $prijs = get_post_meta(get_the_ID(), 'pash_prijs', true);
    $status = pash_ticket_status();
    $wicket = pash_wicket_url();
    ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('concert-detail'); ?>>
        <header class="entry-header">
            <span class="concert-date"><?php echo esc_html(pash_format_date($datum)); ?></span>
            <h1 class="entry-title"><?php the_title(); ?></h1>
        </header>
        <?php if (has_post_thumbnail()) : ?>
            <div class="concert-featured"><?php the_post_thumbnail('large'); ?></div>
        <?php endif; ?>
        <dl class="concert-meta">
            <?php if ($datum) : ?>
                <div><dt><?php esc_html_e('Datum', 'podium-aan-schouwen'); ?></dt><dd><?php echo esc_html(pash_format_date($datum)); ?></dd></div>
            <?php endif; ?>
            <?php if ($deuren) : ?>
                <div><dt><?php esc_html_e('Deuren open', 'podium-aan-schouwen'); ?></dt><dd><?php echo esc_html($deuren); ?></dd></div>
            <?php endif; ?>
            <?php if ($aanvang) : ?>
                <div><dt><?php esc_html_e('Aanvang', 'podium-aan-schouwen'); ?></dt><dd><?php echo esc_html($aanvang); ?></dd></div>
            <?php endif; ?>
            <?php if ($zaal) : ?>
                <div><dt><?php esc_html_e('Locatie', 'podium-aan-schouwen'); ?></dt><dd><?php echo esc_html($zaal); ?></dd></div>
            <?php endif; ?>
            <?php if ($prijs) : ?>
                <div><dt><?php esc_html_e('Entree', 'podium-aan-schouwen'); ?></dt><dd><?php echo esc_html($prijs); ?></dd></div>
            <?php endif; ?>
        </dl>
        <div class="entry-content">
            <?php the_content(); ?>
        </div>
        <div class="concert-actions" style="margin-top:28px;">
            <?php if ($wicket) : ?>
                <a class="wicket-button" href="<?php echo esc_url($wicket); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo $status ? esc_html($status) : esc_html__('Bestel tickets via Wicket', 'podium-aan-schouwen'); ?>
                </a>
            <?php elseif ($status) : ?>
                <span class="button secondary"><?php echo esc_html($status); ?></span>
            <?php endif; ?>
        </div>
    </article>
<?php
endwhile;
get_footer();
