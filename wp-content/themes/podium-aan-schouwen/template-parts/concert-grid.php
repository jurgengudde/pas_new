<?php
if (!defined('ABSPATH')) {
    exit;
}
$query = isset($args['query']) ? $args['query'] : $GLOBALS['wp_query'];
?>
<ul class="concert-grid">
    <?php while ($query->have_posts()) : $query->the_post(); ?>
        <li class="concert-card">
            <?php if (has_post_thumbnail()) : ?>
                <a class="concert-thumb" href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('pash-concert'); ?>
                </a>
            <?php endif; ?>
            <div class="concert-body">
                <span class="concert-date">
                    <?php echo esc_html(pash_format_date(pash_concert_date())); ?>
                    <?php $aanvang = get_post_meta(get_the_ID(), 'pash_aanvang', true); ?>
                    <?php if ($aanvang) : ?> &middot; <?php echo esc_html($aanvang); ?><?php endif; ?>
                </span>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <?php $zaal = get_post_meta(get_the_ID(), 'pash_zaal', true); ?>
                <?php if ($zaal) : ?>
                    <p class="concert-venue"><?php echo esc_html($zaal); ?></p>
                <?php endif; ?>
                <?php if (has_excerpt()) : ?>
                    <p class="concert-excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
                <?php endif; ?>
                <div class="concert-actions">
                    <?php $wicket = pash_wicket_url(); ?>
                    <?php if ($wicket) : ?>
                        <a class="wicket-button" href="<?php echo esc_url($wicket); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Tickets', 'podium-aan-schouwen'); ?></a>
                    <?php endif; ?>
                    <a class="button secondary" href="<?php the_permalink(); ?>"><?php esc_html_e('Meer info', 'podium-aan-schouwen'); ?></a>
                </div>
            </div>
        </li>
    <?php endwhile; ?>
</ul>
