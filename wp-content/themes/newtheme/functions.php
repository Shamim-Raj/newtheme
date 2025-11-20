<?php
/*
* My theme function
*/
//Theme title

add_theme_support('title-tag');


function raj_css_js_calling(){
    wp_enqueue_style( 'raj-style', get_stylesheet_uri( ));
    wp_register_style('bootstrap',get_template_directory_uri() . '/assets/css/bootstrap.css', array(),'5.3.3', 'all');
    wp_register_style('custom',get_template_directory_uri() . '/assets/css/custom.css', array(),'1.0.0', 'all');
    wp_enqueue_style('bootstrap');
    wp_enqueue_style('custom');
}
//jQuery
    wp_enqueue_script('jquery');
    wp_enqueue_script('bootstrap',get_template_directory_uri() . '/assets/js/bootstrap.js', array(),'5.3.3', 'all', 'true');
    wp_enqueue_script('main',get_template_directory_uri() . '/assets/js/main.js', array(),'5.3.3', 'all', 'true');
   



add_action('wp_enqueue_scripts', 'raj_css_js_calling');

?>