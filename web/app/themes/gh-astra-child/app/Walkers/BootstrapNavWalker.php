<?php

class BootstrapNavWalker extends Walker_Nav_Menu
{
    public function start_lvl( &$output, $depth = 0, $args = null )
    {
        $output .= '<ul class="dropdown-menu">';
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 )
    {
        $classes = empty($item->classes) ? [] : (array) $item->classes;

        $li_class = 'nav-item';
        $a_class  = 'nav-link';

        if (in_array('current-menu-item', $classes)) {
            $a_class .= ' active';
        }

        $output .= '<li class="' . esc_attr($li_class) . '">';

        $atts  = ' class="' . esc_attr($a_class) . '"';
        $atts .= ' href="' . esc_url($item->url) . '"';

        $output .= '<a' . $atts . '>';
        $output .= esc_html($item->title);
        $output .= '</a>';
    }

    public function end_el( &$output, $item, $depth = 0, $args = null )
    {
        $output .= '</li>';
    }
}

