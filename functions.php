<?php
/**
 * Theme Functions
 */

function flowintoone_theme_support() {
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('custom-header');
    add_theme_support('post-thumbnails', ['post', 'page', 'movie']);
    add_theme_support('post-formats', ['aside', 'gallery']);
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', [
        'comment-list',
        'comment-form',
        'search-form',
        'gallery',
        'caption',
        'style',
        'script'
    ]);
}
add_action('after_setup_theme', 'flowintoone_theme_support');


function flowintoone_menu() {
    register_nav_menus([
        'primary' => "Desktop Top Menu"
    ]);
}
add_action('init','flowintoone_menu');

// // === MEDIA UPLOADER for custom template ===
// function my_enqueue_media_uploader() {
//     if (is_page_template('page-crea-negozio.php')) {
//         wp_enqueue_media();
//         wp_enqueue_script('my-media-uploader',
//             get_template_directory_uri() . '/js/media-uploader.js',
//             ['jquery'], null, true
//         );
//     }
// }
// add_action('admin_enqueue_scripts', 'my_enqueue_media_uploader');


function flowintoone_register_style() {
    $version = wp_get_theme()->get('Version');

    wp_enqueue_style('custom-css', get_stylesheet_directory_uri() . '/assets/css/main.css'); 
    wp_enqueue_style('flowintoone-bootstrap','https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css', [], '4.4.1', 'all');
    wp_enqueue_style('flowintoone-fontawesome','https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css', [], '5.13.0', 'all');
    wp_enqueue_style('flowintoone-swiper', get_template_directory_uri() . '/inc/swiperJs/swiper-bundle.min.css', [], null, 'all');
    wp_enqueue_style('flowintoone-tailwind', get_template_directory_uri() . '/tailwind/output.css', [], $version, 'all');
    wp_enqueue_style('flowintoone-style', get_template_directory_uri() . '/style.css', [], $version, 'all');
}
add_action('wp_enqueue_scripts', 'flowintoone_register_style');

// === SCRIPTS ===
function flowintoone_register_scrip() {
    wp_enqueue_script('jquery');

    wp_enqueue_script('flowintoone-swiper-scrip',
        get_template_directory_uri() . '/inc/swiperJs/swiper-bundle.min.js',
        [], null, true
    );

    wp_enqueue_script('flow_main',
        get_template_directory_uri() . '/assets/js/custom-js.js',
        [], '1.0', true
    );
    // Make flow_main a module
    add_filter('script_loader_tag', function ($tag, $handle) {
        if ($handle === 'flow_main') {
            return str_replace('<script ', '<script type="module" ', $tag);
        }
        return $tag;
    }, 10, 2);

    wp_enqueue_script('flowintoone-bootstrap-scrip',
        'https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js',
        ['jquery'], '4.4.1', true
    );
    wp_enqueue_script('flowintoone-popper-scrip',
        'https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js',
        [], '1.16.0', true
    );
}
add_action('wp_enqueue_scripts', 'flowintoone_register_scrip');

// === AOS ===
function load_aos_scripts() {
    wp_enqueue_style('aos-css', 'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css');
    wp_enqueue_script('aos-js', 'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js', [], null, true);
    wp_add_inline_script('aos-js', 'AOS.init();');
}
add_action('wp_enqueue_scripts', 'load_aos_scripts');

// === IMAGE SIZE ===
add_action('after_setup_theme', function () {
    add_image_size('shop_card_240x360', 240, 320, true);
});
add_filter('image_size_names_choose', function ($sizes) {
    $sizes['shop_card_240x360'] = __('Shop Card 240×360', 'flowintoone');
    return $sizes;
});

// === AJAX SEARCH ===
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script(
        'my-search-js',
        get_template_directory_uri() . '/assets/js/modules/search.js',
        [], null, true
    );
    wp_localize_script('my-search-js', 'MyAjax', [
        'ajaxurl'   => admin_url('admin-ajax.php'),
        'nonce'     => wp_create_nonce('my_ajax_search'),
        'minLength' => 2,
        'perPage'   => 8,
    ]);
});

add_action('wp_ajax_my_ajax_search', 'my_ajax_search');
add_action('wp_ajax_nopriv_my_ajax_search', 'my_ajax_search');
function my_ajax_search() {
    if ( empty($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'my_ajax_search') ) {
        wp_send_json_error(['message' => 'Invalid request.'], 403);
    }
    $query = isset($_POST['query']) ? sanitize_text_field(wp_unslash($_POST['query'])) : '';
    $paged = isset($_POST['page']) ? max(1, (int) $_POST['page']) : 1;

    if ( mb_strlen($query) < 2 ) {
        wp_send_json_success(['html' => '<p class="text-sm opacity-70">Type at least 2 characters…</p>', 'has_more' => false]);
    }

    $per_page = isset($_POST['perPage']) ? max(1, (int) $_POST['perPage']) : 8;
    $args = [
        'post_type'      => ['shop', 'supplier', 'freelancer'],
        's'              => $query,
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $paged,
        'orderby'        => 'relevance',
    ];
    $wpq = new WP_Query($args);

    ob_start();
    if ($wpq->have_posts()) {
        while ($wpq->have_posts()) {
            $wpq->the_post(); ?>
            <article class="fio-shop-card p-4 border rounded-2xl mb-3 hover:shadow-sm transition">
                <a class="fio-shop-card__thumb" href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) {
                        the_post_thumbnail('shop_card_240x360', ['class'=>'fio-shop-card__img','loading'=>'lazy']);
                    } else { ?>
                        <div class="fio-shop-card__placeholder" aria-hidden="true"></div>
                    <?php } ?>
                </a>
                <a class="fio-shop-card__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                <a class="fio-shop-card__cta" href="<?php the_permalink(); ?>"><?php esc_html_e('View shop','flowintoone'); ?></a>
            </article>
        <?php }
        wp_reset_postdata();
    }
    $html = ob_get_clean(); 
    wp_send_json_success([
        'html'     => $html ?: '<p>No results found.</p>',
        'has_more' => $paged < $wpq->max_num_pages,
    ]);
}

// === CONTACT FORM ===
add_action('admin_post_nopriv_fio_contact_submit', 'fio_handle_contact_form');
add_action('admin_post_fio_contact_submit', 'fio_handle_contact_form');
function fio_handle_contact_form() {
    if ( ! isset($_POST['fio_contact_nonce_field']) || ! wp_verify_nonce($_POST['fio_contact_nonce_field'], 'fio_contact_nonce') ) {
        wp_die(__('Security check failed.', 'fio'));
    }
    if ( ! empty($_POST['website']) ) {
        wp_safe_redirect(add_query_arg('contact','error',wp_get_referer() ?: home_url('/')));
        exit;
    }
    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $subject = sanitize_text_field($_POST['subject'] ?? 'New message');
    $message = wp_kses_post($_POST['message'] ?? '');

    if ( empty($name) || empty($email) || empty($message) || ! is_email($email) ) {
        wp_safe_redirect(add_query_arg('contact','invalid',wp_get_referer() ?: home_url('/')));
        exit;
    }
    $to      = 'flowintoone.web@gmail.com';
    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    ];
    $body = wpautop("Name: $name\nEmail: $email\nSubject: $subject\n\nMessage:\n$message");
    $sent = wp_mail($to, 'Contact: ' . $subject, $body, $headers);

    $flag = $sent ? 'success' : 'failed';
    wp_safe_redirect(add_query_arg('contact', $flag, wp_get_referer() ?: home_url('/')));
    exit;
}
require_once get_template_directory() . '/template-helpers.php';

/**
 * FLOW — Register ACF Blocks
 * Requires ACF Pro active.
 */

add_action('acf/init', function () {
  if (!function_exists('acf_register_block_type')) return;

  $base = get_template_directory();
  $defs = [
    ['slug'=>'ui-palette',     'title'=>'FLOW • UI Palette',   'icon'=>'admin-appearance'],
    ['slug'=>'hero-rotator',   'title'=>'FLOW • Hero Rotator', 'icon'=>'cover-image'],
    ['slug'=>'hero-cards',     'title'=>'FLOW • Hero Cards',   'icon'=>'slides'],
    ['slug'=>'products-grid',  'title'=>'FLOW • Products Grid','icon'=>'screenoptions'],
    ['slug'=>'about',          'title'=>'FLOW • About',        'icon'=>'id-alt'],
    ['slug'=>'materials',      'title'=>'FLOW • Materials',    'icon'=>'admin-customize'],
    ['slug'=>'contacts',       'title'=>'FLOW • Contacts',     'icon'=>'phone'],
    ['slug'=>'footer-note',    'title'=>'FLOW • Footer Note',  'icon'=>'editor-kitchensink'],
  ];

  foreach ($defs as $d) {
    $name = "flow-{$d['slug']}";
    $dir  = "$base/blocks/$name";
    acf_register_block_type([
      'name'            => $name,
      'title'           => __($d['title'],'flowintoone'),
      'category'        => 'layout',
      'icon'            => $d['icon'],
      'mode'            => 'preview',
      'supports'        => ['align'=>['wide','full'],'anchor'=>true],
      'render_template' => "$dir/render.php",
    ]);
    }
});

// (Optional) Make a default block template for the `shop` CPT
add_action('init', function () {
  add_filter('register_post_type_args', function($args,$type){
    if ($type !== 'shop') return $args;
    $args['template'] = [
      ['acf/flow-ui-palette', []],
      ['acf/flow-hero-rotator', []], 
      ['acf/flow-products-grid', []],
      ['acf/flow-about', []],
      ['acf/flow-materials', []],
      ['acf/flow-contacts', []],
      ['acf/flow-footer-note', []],
    ];
    $args['template_lock'] = false; 
    return $args;
  }, 10, 2);
});
