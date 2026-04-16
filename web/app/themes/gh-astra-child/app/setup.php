<?php

/**
 * Theme setup.
 */

namespace App;

use Illuminate\Support\Facades\Vite;
require_once get_stylesheet_directory() . '/app/Walkers/BootstrapNavWalker.php';


/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
    $style = Vite::asset('resources/css/editor.css');
    

    $settings['styles'][] = [
        'css' => "@import url('{$style}')",
    ];

    return $settings;
});

/**
 * Inject scripts into the block editor.
 *
 * @return void
 */
add_filter('admin_head', function () {
    if (! get_current_screen()?->is_block_editor()) {
        return;
    }

    $dependencies = json_decode(Vite::content('editor.deps.json'));

    foreach ($dependencies as $dependency) {
        if (! wp_script_is($dependency)) {
            wp_enqueue_script($dependency);
        }
    }

    echo Vite::withEntryPoints([
        'resources/js/editor.js',
    ])->toHtml();
});

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
    return $file === 'theme.json'
        ? public_path('build/assets/theme.json')
        : $path;
}, 10, 2);




/**
 * Register alerts custom error/success in the user panel.
 * @return void
 */
add_filter('query_vars', function ($vars) {
    $vars[] = 'error_msg';
    $vars[] = 'success_msg';
    return $vars;
});


/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus.
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus([
        'primary_navigation' => __('Primary Navigation', 'sage'),
    ]);

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');


    /**
     * Enable responsive embed support.
     *
     * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');

    /* Enable WooCommerce support. */
 /*
    add_theme_support('woocommerce');
   
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    */

}, 20);



/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Primary', 'sage'),
        'id' => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name' => __('Footer', 'sage'),
        'id' => 'sidebar-footer',
    ] + $config);
});


/**
 * Register the theme assets.
 * 
 */

add_action('init', function () {

    if (
        isset($_POST['_wpnonce']) &&
        wp_verify_nonce($_POST['_wpnonce'], 'custom_register')
    ) {

        $name      = sanitize_text_field($_POST['name']);
        $email     = sanitize_email($_POST['email']);
        $password  = $_POST['password'];
        $birthdate = sanitize_text_field($_POST['birthdate']);

        if (email_exists($email)) {
            wp_die('El email ya está registrado.');
        }

        $user_id = wp_create_user($email, $password, $email);

        if (!is_wp_error($user_id)) {

            wp_update_user([
                'ID' => $user_id,
                'display_name' => $name,
            ]);

            update_user_meta($user_id, 'birthdate', $birthdate);

            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);

            wp_redirect(home_url('/dashboard'));
            exit;
        }
    }
});


/**
 * Handle user logout.
 * 
 */
add_action('init', function () {

    if (isset($_GET['custom_logout'])) {
        wp_logout();
        wp_redirect(home_url('/login'));
        exit;
    }

});


/**
 * mis datos - user panel section
 * 
 */

add_action('init', function() {

    if (!is_user_logged_in()) return;

    if (
        isset($_POST['_wpnonce']) &&
        wp_verify_nonce($_POST['_wpnonce'], 'update_user_data')
    ) {

        $user_id = get_current_user_id();

        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $birthdate = sanitize_text_field($_POST['birthdate']);

        wp_update_user([
            'ID' => $user_id,
            'display_name' => $name,
            'user_email' => $email,
        ]);

        update_user_meta($user_id, 'birthdate', $birthdate);

        wp_redirect(add_query_arg('updated', 'true', get_permalink()));
        exit;
    }
});

/**
 * change password - user panel section
 * 
 */

add_action('template_redirect', function() {

    if (!is_user_logged_in()) return;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

    if (
        !isset($_POST['_wpnonce']) ||
        !wp_verify_nonce($_POST['_wpnonce'], 'change_password_action')
    ) {
        return;
    }

    $user = wp_get_current_user();

    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $redirect_url = get_permalink(); // siempre volver a esta página

    // Validar contraseña actual
    if (!wp_check_password($current_password, $user->user_pass, $user->ID)) {
        wp_redirect(add_query_arg('error_msg', 'La contraseña actual es incorrecta.', $redirect_url));
        exit;
    }

    // Validar coincidencia
    if ($new_password !== $confirm_password) {
        wp_redirect(add_query_arg('error_msg', 'Las contraseñas no coinciden.', $redirect_url));
        exit;
    }

    // Validar longitud
    if (strlen($new_password) < 8) {
        wp_redirect(add_query_arg('error_msg', 'La nueva contraseña debe tener al menos 8 caracteres.', $redirect_url));
        exit;
    }

    // Actualizar contraseña
    wp_set_password($new_password, $user->ID);

    // Mantener sesión activa
    wp_set_auth_cookie($user->ID);

    wp_redirect(add_query_arg('success_msg', urlencode('La contraseña se actualizó correctamente.'), $redirect_url));
    exit;

});


