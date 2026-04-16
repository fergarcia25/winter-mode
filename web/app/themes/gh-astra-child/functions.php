<?php

use Roots\Acorn\Application;

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our theme. We will simply require it into the script here so that we
| don't have to worry about manually loading any of our classes later on.
|
*/

if (! file_exists($composer = __DIR__.'/vendor/autoload.php')) {
    wp_die(__('Error locating autoloader. Please run <code>composer install</code>.', 'sage'));
}

require $composer;

/*
|--------------------------------------------------------------------------
| Register The Bootloader
|--------------------------------------------------------------------------
|
| The first thing we will do is schedule a new Acorn application container
| to boot when WordPress is finished loading the theme. The application
| serves as the "glue" for all the components of Laravel and is
| the IoC container for the system binding all of the various parts.
|
*/

Application::configure()
    ->withProviders([
        App\Providers\ThemeServiceProvider::class,
    ])
    ->boot();

/*
|--------------------------------------------------------------------------
| Register Sage Theme Files
|--------------------------------------------------------------------------
|
| Out of the box, Sage ships with categorically named theme files
| containing common functionality and setup to be bootstrapped with your
| theme. Simply add (or remove) files from the array below to change what
| is registered alongside Sage.
|
*/

collect(['setup', 'filters'])
    ->each(function ($file) {
        if (! locate_template($file = "app/{$file}.php", true, true)) {
            wp_die(
                /* translators: %s is replaced with the relative file path */
                sprintf(__('Error locating <code>%s</code> for inclusion.', 'sage'), $file)
            );
        }
    });

// Forzar que todos los productos usen nuestro Blade personalizado
add_filter('template_include', function($template) {
    if (is_singular('product')) {
        $custom_template = get_stylesheet_directory() . '/views/simple-product.blade.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }
    return $template;
});



/**FG
 * Handle user registration from the custom registration page.
 *
 * @return void
 */
add_action('template_redirect', function() {

    if (is_page_template('auth/register.blade.php') && $_SERVER['REQUEST_METHOD'] === 'POST') {

    print_r($_POST);exit();

        if (!wp_verify_nonce($_POST['_wpnonce'], 'custom_register')) {
            wp_die('Security error');
        }

        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $password = $_POST['password'];
        $birthdate = sanitize_text_field($_POST['birthdate']);

        if (email_exists($email)) {
            wp_redirect(add_query_arg('error', 'exists', wp_get_referer()));
            exit;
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

/**FG
 * Handle user login from the custom login page.
 * 
 * @return void
 */
add_action('template_redirect', function() {

    if (is_page_template('auth/login.blade.php') && $_SERVER['REQUEST_METHOD'] === 'POST') {

        if (!wp_verify_nonce($_POST['_wpnonce'], 'custom_login')) {
            wp_die('Security error');
        }

        $creds = [
            'user_login' => $_POST['email'],
            'user_password' => $_POST['password'],
            'remember' => true
        ];

        $user = wp_signon($creds, false);

        if (is_wp_error($user)) {
            wp_redirect(add_query_arg('error', 'invalid', wp_get_referer()));
            exit;
        }

        wp_redirect(home_url('/dashboard'));
        exit;
    }
});

