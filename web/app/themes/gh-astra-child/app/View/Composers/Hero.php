<?php
namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Hero extends Composer
{
protected static $views = ['sections.hero'];


public function with()
{
return [
'logo' => get_field('hero_logo'),
'title' => get_field('hero_title'),
'text' => get_field('hero_text'),
'button' => get_field('hero_button_link'),
'image' => get_field('hero_image'),
];
}
}