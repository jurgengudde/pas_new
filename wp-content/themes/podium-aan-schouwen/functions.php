<?php

if (!defined('ABSPATH')) {
    exit;
}

define('PASH_VERSION', '1.0.0');
define('PASH_THEME_DIR', get_template_directory());

function pash_setup() {
    load_theme_textdomain('podium-aan-schouwen', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array('height' => 56, 'width' => 240, 'flex-height' => true));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    register_nav_menus(array(
        'primary' => __('Hoofdmenu', 'podium-aan-schouwen'),
        'footer'  => __('Footermenu', 'podium-aan-schouwen'),
    ));
    add_image_size('pash-concert', 640, 360, true);
}
add_action('after_setup_theme', 'pash_setup');

function pash_enqueue() {
    wp_enqueue_style('pash-style', get_stylesheet_uri(), array(), PASH_VERSION);
    wp_enqueue_script('pash-main', get_template_directory_uri() . '/assets/js/main.js', array(), PASH_VERSION, true);
    if (is_singular('concert')) {
        wp_enqueue_script('pash-laposta', get_template_directory_uri() . '/assets/js/laposta.js', array(), PASH_VERSION, true);
        wp_localize_script('pash-laposta', 'pashAjax', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('pash_laposta_nonce'),
        ));
    }
    if (is_page() || is_front_page()) {
        wp_enqueue_script('pash-laposta', get_template_directory_uri() . '/assets/js/laposta.js', array(), PASH_VERSION, true);
        wp_localize_script('pash-laposta', 'pashAjax', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('pash_laposta_nonce'),
        ));
    }
}
add_action('wp_enqueue_scripts', 'pash_enqueue');

function pash_customizer_css() {
    $bg = get_theme_mod('pash_bg_color', '#ffffff');
    $text = get_theme_mod('pash_text_color', '#1a1a1a');
    $accent = get_theme_mod('pash_accent_color', '#c8102e');
    $muted = get_theme_mod('pash_muted_color', '#6b6b6b');
    $border = get_theme_mod('pash_border_color', '#e6e6e6');
    $width = absint(get_theme_mod('pash_content_width', 1200));
    if ($width < 600) {
        $width = 1200;
    }
    $body_size = absint(get_theme_mod('pash_body_font_size', 17));
    if ($body_size < 12 || $body_size > 24) {
        $body_size = 17;
    }
    ?>
    <style id="pash-customizer-css">
        :root {
            --pash-bg: <?php echo esc_attr($bg); ?>;
            --pash-text: <?php echo esc_attr($text); ?>;
            --pash-accent: <?php echo esc_attr($accent); ?>;
            --pash-muted: <?php echo esc_attr($muted); ?>;
            --pash-border: <?php echo esc_attr($border); ?>;
            --pash-content-width: <?php echo esc_attr($width); ?>px;
        }
        body { font-size: <?php echo esc_attr($body_size); ?>px; }
    </style>
    <?php
}
add_action('wp_head', 'pash_customizer_css');

function pash_register_customizer($wp_customize) {
    $wp_customize->add_section('pash_design', array(
        'title'    => __('Ontwerp', 'podium-aan-schouwen'),
        'priority' => 30,
    ));

    $colors = array(
        'pash_bg_color'     => array(__('Achtergrondkleur', 'podium-aan-schouwen'), '#ffffff'),
        'pash_text_color'   => array(__('Tekstkleur', 'podium-aan-schouwen'), '#1a1a1a'),
        'pash_accent_color' => array(__('Accentkleur (knoppen/links)', 'podium-aan-schouwen'), '#c8102e'),
        'pash_muted_color'  => array(__('Secundaire tekstkleur', 'podium-aan-schouwen'), '#6b6b6b'),
        'pash_border_color' => array(__('Lijnkleur', 'podium-aan-schouwen'), '#e6e6e6'),
    );
    foreach ($colors as $id => $data) {
        $wp_customize->add_setting($id, array('default' => $data[1], 'sanitize_callback' => 'sanitize_hex_color'));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $id, array(
            'label'   => $data[0],
            'section' => 'pash_design',
        )));
    }

    $wp_customize->add_setting('pash_content_width', array('default' => 1200, 'sanitize_callback' => 'absint'));
    $wp_customize->add_control('pash_content_width', array(
        'label'   => __('Contentbreedte (px)', 'podium-aan-schouwen'),
        'section' => 'pash_design',
        'type'    => 'number',
    ));

    $wp_customize->add_setting('pash_body_font_size', array('default' => 17, 'sanitize_callback' => 'absint'));
    $wp_customize->add_control('pash_body_font_size', array(
        'label'   => __('Tekstgrootte (px)', 'podium-aan-schouwen'),
        'section' => 'pash_design',
        'type'    => 'number',
    ));

    $wp_customize->add_section('pash_agenda', array(
        'title'    => __('Concertagenda', 'podium-aan-schouwen'),
        'priority' => 40,
    ));

    $wp_customize->add_setting('pash_home_events', array('default' => 6, 'sanitize_callback' => 'absint'));
    $wp_customize->add_control('pash_home_events', array(
        'label'   => __('Aantal concerten op de homepage', 'podium-aan-schouwen'),
        'section' => 'pash_agenda',
        'type'    => 'number',
    ));

    $wp_customize->add_setting('pash_agenda_page', array('default' => 0, 'sanitize_callback' => 'absint'));
    $wp_customize->add_control('pash_agenda_page', array(
        'label'       => __('Agenda-pagina', 'podium-aan-schouwen'),
        'section'     => 'pash_agenda',
        'type'        => 'select',
        'choices'     => pash_page_choices(),
    ));

    $wp_customize->add_section('pash_integraties', array(
        'title'    => __('Integraties', 'podium-aan-schouwen'),
        'priority' => 50,
    ));

    $wp_customize->add_setting('pash_laposta_api_key', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pash_laposta_api_key', array(
        'label'       => __('LaPosta API-sleutel', 'podium-aan-schouwen'),
        'description' => __('Vind je in je LaPosta-account onder Instellingen > API.', 'podium-aan-schouwen'),
        'section'     => 'pash_integraties',
        'type'        => 'password',
    ));

    $wp_customize->add_setting('pash_laposta_list_id', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pash_laposta_list_id', array(
        'label'   => __('LaPosta lijst-ID', 'podium-aan-schouwen'),
        'section' => 'pash_integraties',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('pash_laposta_embed', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('pash_laposta_embed', array(
        'label'       => __('LaPosta embed-URL (alternatief voor API)', 'podium-aan-schouwen'),
        'description' => __('Als je liever de gehoste LaPosta-formulier gebruikt, plak hier de embed-URL.', 'podium-aan-schouwen'),
        'section'     => 'pash_integraties',
        'type'        => 'url',
    ));

    $wp_customize->add_setting('pash_wicket_default_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('pash_wicket_default_url', array(
        'label'       => __('Standaard Wicket-ticketpagina', 'podium-aan-schouwen'),
        'description' => __('Wordt gebruikt als een concert geen eigen Wicket-URL heeft.', 'podium-aan-schouwen'),
        'section'     => 'pash_integraties',
        'type'        => 'url',
    ));

    $wp_customize->add_setting('pash_footer_text', array('default' => '', 'sanitize_callback' => 'wp_kses_post'));
    $wp_customize->add_control('pash_footer_text', array(
        'label'   => __('Footertekst', 'podium-aan-schouwen'),
        'section' => 'pash_integraties',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'pash_register_customizer');

function pash_page_choices() {
    $choices = array(0 => __('— Kies een pagina —', 'podium-aan-schouwen'));
    foreach (get_pages() as $page) {
        $choices[$page->ID] = $page->post_title;
    }
    return $choices;
}

function pash_register_concert_cpt() {
    register_post_type('concert', array(
        'labels' => array(
            'name'          => __('Concerten', 'podium-aan-schouwen'),
            'singular_name' => __('Concert', 'podium-aan-schouwen'),
            'add_new_item'  => __('Nieuw concert', 'podium-aan-schouwen'),
            'edit_item'     => __('Concert bewerken', 'podium-aan-schouwen'),
        ),
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => array('slug' => 'agenda'),
        'menu_icon'     => 'dashicons-tickets-alt',
        'supports'      => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'show_in_rest'  => true,
    ));
}
add_action('init', 'pash_register_concert_cpt');

function pash_concert_meta_fields() {
    return array(
        'pash_datum'      => __('Datum (YYYY-MM-DD)', 'podium-aan-schouwen'),
        'pash_aanvang'    => __('Aanvang (HH:MM)', 'podium-aan-schouwen'),
        'pash_deuren'     => __('Deuren open (HH:MM)', 'podium-aan-schouwen'),
        'pash_zaal'       => __('Zaal / locatie', 'podium-aan-schouwen'),
        'pash_prijs'      => __('Entree prijs', 'podium-aan-schouwen'),
        'pash_wicket_url' => __('Wicket ticket-URL', 'podium-aan-schouwen'),
        'pash_tickets'    => __('Ticketstatus', 'podium-aan-schouwen'),
    );
}

function pash_add_concert_metabox() {
    add_meta_box('pash_concert_details', __('Concertgegevens', 'podium-aan-schouwen'), 'pash_concert_metabox_html', 'concert', 'normal', 'high');
}
add_action('add_meta_boxes', 'pash_add_concert_metabox');

function pash_concert_metabox_html($post) {
    wp_nonce_field('pash_concert_meta', 'pash_concert_meta_nonce');
    $fields = pash_concert_meta_fields();
    echo '<table class="form-table" role="presentation">';
    foreach ($fields as $key => $label) {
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

function pash_save_concert_meta($post_id) {
    if (!isset($_POST['pash_concert_meta_nonce']) || !wp_verify_nonce($_POST['pash_concert_meta_nonce'], 'pash_concert_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    foreach (array_keys(pash_concert_meta_fields()) as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
    }
}
add_action('save_post_concert', 'pash_save_concert_meta');

function pash_concert_date($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    return get_post_meta($post_id, 'pash_datum', true);
}

function pash_format_date($date) {
    if (!$date) {
        return '';
    }
    $ts = strtotime($date);
    if (!$ts) {
        return $date;
    }
    $months = array('', 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december');
    $days = array('zondag', 'maandag', 'dinsdag', 'woensdag', 'donderdag', 'vrijdag', 'zaterdag');
    return $days[(int) date('w', $ts)] . ' ' . (int) date('j', $ts) . ' ' . $months[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

function pash_get_concerts($args = array()) {
    $defaults = array(
        'posts_per_page' => -1,
        'meta_key'       => 'pash_datum',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
    );
    $args = wp_parse_args($args, $defaults);
    if (!isset($args['meta_query'])) {
        $args['meta_query'] = array(
            array(
                'key'     => 'pash_datum',
                'value'   => current_time('Y-m-d'),
                'compare' => '>=',
                'type'    => 'DATE',
            ),
        );
    }
    return new WP_Query(array_merge($args, array('post_type' => 'concert', 'post_status' => 'publish')));
}

function pash_wicket_url($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    $url = get_post_meta($post_id, 'pash_wicket_url', true);
    if (!$url) {
        $url = get_theme_mod('pash_wicket_default_url', '');
    }
    return $url;
}

function pash_ticket_status($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    return get_post_meta($post_id, 'pash_tickets', true);
}

function pash_agenda_shortcode($atts) {
    $atts = shortcode_atts(array(
        'aantal' => 0,
        'verleden' => 'nee',
    ), $atts, 'agenda');

    $args = array('posts_per_page' => absint($atts['aantal']) ?: 12);
    if ($atts['verleden'] !== 'ja') {
        $args['meta_query'] = array(
            array(
                'key'     => 'pash_datum',
                'value'   => current_time('Y-m-d'),
                'compare' => '>=',
                'type'    => 'DATE',
            ),
        );
    }
    $query = pash_get_concerts($args);

    ob_start();
    if ($query->have_posts()) {
        get_template_part('template-parts/concert', 'grid', array('query' => $query));
    } else {
        echo '<p>' . esc_html__('Er staan nog geen concerten gepland.', 'podium-aan-schouwen') . '</p>';
    }
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('agenda', 'pash_agenda_shortcode');

function pash_nieuwsbrief_shortcode() {
    $embed = get_theme_mod('pash_laposta_embed', '');
    ob_start();
    if ($embed) {
        printf('<div class="laposta-embed"><iframe src="%s" width="100%%" height="420" style="border:0;" loading="lazy" title="Nieuwsbrief aanmelden"></iframe></div>', esc_url($embed));
        return ob_get_clean();
    }
    ?>
    <form class="laposta-form" id="pash-laposta-form" method="post">
        <label for="pash-laposta-email"><?php esc_html_e('E-mailadres', 'podium-aan-schouwen'); ?></label>
        <input type="email" id="pash-laposta-email" name="email" required placeholder="jij@voorbeeld.nl">
        <label for="pash-laposta-naam"><?php esc_html_e('Naam (optioneel)', 'podium-aan-schouwen'); ?></label>
        <input type="text" id="pash-laposta-naam" name="naam" placeholder="<?php esc_attr_e('Je naam', 'podium-aan-schouwen'); ?>">
        <button type="submit" class="button"><?php esc_html_e('Aanmelden', 'podium-aan-schouwen'); ?></button>
        <p class="laposta-message" id="pash-laposta-message" role="status" aria-live="polite"></p>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('nieuwsbrief', 'pash_nieuwsbrief_shortcode');

function pash_laposta_subscribe() {
    check_ajax_referer('pash_laposta_nonce', 'nonce');
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $naam = isset($_POST['naam']) ? sanitize_text_field(wp_unslash($_POST['naam'])) : '';
    if (!$email || !is_email($email)) {
        wp_send_json_error(array('message' => __('Vul een geldig e-mailadres in.', 'podium-aan-schouwen')));
    }
    $api_key = get_theme_mod('pash_laposta_api_key', '');
    $list_id = get_theme_mod('pash_laposta_list_id', '');
    if (!$api_key || !$list_id) {
        wp_send_json_error(array('message' => __('LaPosta is nog niet geconfigureerd. Neem contact op met de beheerder.', 'podium-aan-schouwen')));
    }
    $body = array(
        'email' => $email,
        'list'  => array($list_id),
        'custom_fields' => $naam ? array('naam' => $naam) : array(),
        'ip'    => isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '',
    );
    $response = wp_remote_post('https://api.laposta.nl/v2/member', array(
        'headers' => array(
            'Authorization' => 'Basic ' . base64_encode($api_key . ':'),
            'Content-Type'  => 'application/json',
        ),
        'body'    => wp_json_encode($body),
        'timeout' => 15,
    ));
    if (is_wp_error($response)) {
        wp_send_json_error(array('message' => __('Aanmelden is mislukt, probeer het later opnieuw.', 'podium-aan-schouwen')));
    }
    $code = wp_remote_retrieve_response_code($response);
    if ($code >= 200 && $code < 300) {
        wp_send_json_success(array('message' => __('Bedankt voor je aanmelding!', 'podium-aan-schouwen')));
    }
    $data = json_decode(wp_remote_retrieve_body($response), true);
    $message = isset($data['error']['message']) ? $data['error']['message'] : __('Aanmelden is mislukt.', 'podium-aan-schouwen');
    wp_send_json_error(array('message' => $message));
}
add_action('wp_ajax_pash_laposta_subscribe', 'pash_laposta_subscribe');
add_action('wp_ajax_nopriv_pash_laposta_subscribe', 'pash_laposta_subscribe');

function pash_wicket_button_shortcode($atts) {
    $atts = shortcode_atts(array('url' => '', 'label' => __('Tickets', 'podium-aan-schouwen')), $atts, 'wicket_button');
    $url = $atts['url'] ?: pash_wicket_url();
    if (!$url) {
        return '';
    }
    return sprintf(
        '<a class="wicket-button" href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
        esc_url($url),
        esc_html($atts['label'])
    );
}
add_shortcode('wicket_button', 'pash_wicket_button_shortcode');

function pash_concert_archive_order($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->is_post_type_archive('concert') || $query->is_tax('concert')) {
        $query->set('meta_key', 'pash_datum');
        $query->set('orderby', 'meta_value');
        $query->set('order', 'ASC');
        $query->set('posts_per_page', 24);
    }
}
add_action('pre_get_posts', 'pash_concert_archive_order');

function pash_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'podium-aan-schouwen'),
        'id'            => 'pash-sidebar',
        'before_widget' => '<section class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    register_sidebar(array(
        'name'          => __('Footer', 'podium-aan-schouwen'),
        'id'            => 'pash-footer',
        'before_widget' => '<section class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'pash_widgets_init');
