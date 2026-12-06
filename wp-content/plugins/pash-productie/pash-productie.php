<?php
/**
 * Plugin Name: Podium aan Schouwen - Productie
 * Description: Productieplanning per concert: load-in, soundcheck, crew, rider en hospitality. Alleen zichtbaar voor ingelogde medewerkers.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: pash-productie
 */

if (!defined('ABSPATH')) {
    exit;
}

function pash_productie_register_cpt() {
    register_post_type('productie', array(
        'labels' => array(
            'name'          => __('Producties', 'pash-productie'),
            'singular_name' => __('Productie', 'pash-productie'),
            'add_new_item'  => __('Nieuwe productie', 'pash-productie'),
            'edit_item'     => __('Productie bewerken', 'pash-productie'),
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-clipboard',
        'supports'            => array('title', 'editor'),
        'capability_type'     => 'post',
        'show_in_rest'        => true,
    ));
}
add_action('init', 'pash_productie_register_cpt');

function pash_productie_fields() {
    return array(
        'pash_prod_concert'  => __('Gekoppeld concert', 'pash-productie'),
        'pash_prod_loadin'   => __('Load-in (HH:MM)', 'pash-productie'),
        'pash_prod_soundcheck' => __('Soundcheck (HH:MM)', 'pash-productie'),
        'pash_prod_crew'     => __('Crew', 'pash-productie'),
        'pash_prod_rider'    => __('Rider (techniek)', 'pash-productie'),
        'pash_prod_horeca'   => __('Hospitality', 'pash-productie'),
        'pash_prod_status'   => __('Status', 'pash-productie'),
    );
}

function pash_productie_metabox() {
    add_meta_box('pash_productie_details', __('Productiegegevens', 'pash-productie'), 'pash_productie_metabox_html', 'productie', 'normal', 'high');
}
add_action('add_meta_boxes', 'pash_productie_metabox');

function pash_productie_metabox_html($post) {
    wp_nonce_field('pash_productie_meta', 'pash_productie_meta_nonce');
    $fields = pash_productie_fields();
    $concert_id = get_post_meta($post->ID, 'pash_prod_concert', true);
    echo '<table class="form-table" role="presentation">';
    echo '<tr><th scope="row"><label for="pash_prod_concert">' . esc_html($fields['pash_prod_concert']) . '</label></th><td>';
    wp_dropdown_pages(array(
        'post_type'   => 'concert',
        'name'        => 'pash_prod_concert',
        'selected'    => $concert_id,
        'show_option_none' => __('— Kies een concert —', 'pash-productie'),
    ));
    echo '</td></tr>';
    foreach ($fields as $key => $label) {
        if ($key === 'pash_prod_concert') {
            continue;
        }
        $value = get_post_meta($post->ID, $key, true);
        printf(
            '<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="text" id="%1$s" name="%1$s" value="%3$s" class="widefat"></td></tr>',
            esc_attr($key),
            esc_html($label),
            esc_attr($value)
        );
    }
    echo '</table>';
}

function pash_productie_save($post_id) {
    if (!isset($_POST['pash_productie_meta_nonce']) || !wp_verify_nonce($_POST['pash_productie_meta_nonce'], 'pash_productie_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    foreach (array_keys(pash_productie_fields()) as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
    }
}
add_action('save_post_productie', 'pash_productie_save');

function pash_productie_columns($columns) {
    $new = array();
    foreach ($columns as $key => $label) {
        $new[$key] = $label;
        if ($key === 'title') {
            $new['concert']  = __('Concert', 'pash-productie');
            $new['loadin']   = __('Load-in', 'pash-productie');
            $new['status']   = __('Status', 'pash-productie');
        }
    }
    return $new;
}
add_filter('manage_productie_posts_columns', 'pash_productie_columns');

function pash_productie_column_content($column, $post_id) {
    switch ($column) {
        case 'concert':
            $concert_id = get_post_meta($post_id, 'pash_prod_concert', true);
            if ($concert_id && get_post($concert_id)) {
                echo '<a href="' . esc_url(get_edit_post_link($concert_id)) . '">' . esc_html(get_the_title($concert_id)) . '</a>';
            } else {
                echo '&mdash;';
            }
            break;
        case 'loadin':
            echo esc_html(get_post_meta($post_id, 'pash_prod_loadin', true)) ?: '&mdash;';
            break;
        case 'status':
            echo esc_html(get_post_meta($post_id, 'pash_prod_status', true)) ?: '&mdash;';
            break;
    }
}
add_action('manage_productie_posts_custom_column', 'pash_productie_column_content', 10, 2);

function pash_productie_shortcode($atts) {
    if (!is_user_logged_in()) {
        return '<p>' . esc_html__('Deze productieplanning is alleen zichtbaar voor ingelogde medewerkers.', 'pash-productie') . '</p>';
    }
    $atts = shortcode_atts(array('concert' => 0), $atts, 'productie');
    $args = array(
        'post_type'      => 'productie',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    );
    if (absint($atts['concert'])) {
        $args['meta_query'] = array(
            array('key' => 'pash_prod_concert', 'value' => absint($atts['concert']), 'compare' => '='),
        );
    }
    $query = new WP_Query($args);
    if (!$query->have_posts()) {
        return '<p>' . esc_html__('Nog geen producties aangemaakt.', 'pash-productie') . '</p>';
    }
    ob_start();
    echo '<table class="pash-productie-table widefat striped"><thead><tr>';
    echo '<th>' . esc_html__('Productie', 'pash-productie') . '</th>';
    echo '<th>' . esc_html__('Concert', 'pash-productie') . '</th>';
    echo '<th>' . esc_html__('Load-in', 'pash-productie') . '</th>';
    echo '<th>' . esc_html__('Soundcheck', 'pash-productie') . '</th>';
    echo '<th>' . esc_html__('Crew', 'pash-productie') . '</th>';
    echo '<th>' . esc_html__('Rider', 'pash-productie') . '</th>';
    echo '<th>' . esc_html__('Hospitality', 'pash-productie') . '</th>';
    echo '<th>' . esc_html__('Status', 'pash-productie') . '</th>';
    echo '</tr></thead><tbody>';
    while ($query->have_posts()) {
        $query->the_post();
        $concert_id = get_post_meta(get_the_ID(), 'pash_prod_concert', true);
        echo '<tr>';
        echo '<td><a href="' . esc_url(get_edit_post_link(get_the_ID())) . '">' . esc_html(get_the_title()) . '</a></td>';
        echo '<td>' . ($concert_id ? esc_html(get_the_title($concert_id)) : '&mdash;') . '</td>';
        echo '<td>' . esc_html(get_post_meta(get_the_ID(), 'pash_prod_loadin', true)) . '</td>';
        echo '<td>' . esc_html(get_post_meta(get_the_ID(), 'pash_prod_soundcheck', true)) . '</td>';
        echo '<td>' . esc_html(get_post_meta(get_the_ID(), 'pash_prod_crew', true)) . '</td>';
        echo '<td>' . esc_html(get_post_meta(get_the_ID(), 'pash_prod_rider', true)) . '</td>';
        echo '<td>' . esc_html(get_post_meta(get_the_ID(), 'pash_prod_horeca', true)) . '</td>';
        echo '<td>' . esc_html(get_post_meta(get_the_ID(), 'pash_prod_status', true)) . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('productie', 'pash_productie_shortcode');
