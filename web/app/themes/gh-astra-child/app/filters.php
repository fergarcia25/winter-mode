<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});


add_filter('template_include', function ($template) {

    if (is_singular('product') && has_term(21, 'product_cat')) {

        $new_template = locate_template(
            ['views/single-mis-capacitaciones.blade.php']
        );

        if ($new_template) {
            return $new_template;
        }
    }

    return $template;
});
