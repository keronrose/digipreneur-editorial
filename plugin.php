<?php
/*
Plugin Name: Digipreneur Editorial
Description: A three-collection WordPress publication with reading tools, a podcast sidebar, Google favourites and an interactive contents panel.
Version: 0.1.0
Author: Keron Rose
Author URI: https://keronrose.com/
License: GPL-2.0-or-later
Requires PHP: 7.4
Requires at least: 6.0
Update URI: https://github.com/keronrose/digipreneur-editorial
*/
defined('ABSPATH') || exit;
add_filter('template_include',function($template){
    if (is_admin() || is_feed() || is_embed() || is_preview() || wp_is_block_theme() || is_customize_preview()) return $template;
    if (is_home() || (is_singular('post') && !post_password_required() && get_post_status()==='publish')) {
        return __DIR__.'/journal.php';
    }
    return $template;
}, 50);
