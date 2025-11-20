<?php
/*
* My theme function
*/
//Theme title

add_theme_support('title-tag');


function raj_css_js_calling(){
    wp_register_style('slick',get_template_directory_uri() . '/assets/css/slick.css', array(),'1.0.0', 'all');
    wp_enqueue_style( 'raj-style', get_stylesheet_uri( ));
    wp_register_style('bootstrap',get_template_directory_uri() . '/assets/css/bootstrap.css', array(),'5.3.3', 'all');
    wp_register_style('custom',get_template_directory_uri() . '/assets/css/custom.css', array(),'1.0.0', 'all');
    wp_enqueue_style('bootstrap');
    wp_enqueue_style('slick');
    wp_enqueue_style('custom');
//jQuery
    wp_enqueue_script('jquery');
    wp_enqueue_script('jquery-2.2.4.min.js',get_template_directory_uri() . '/assets/js/jquery-2.2.4.min.js', array(),'2.2.4', 'all', 'true');
    wp_enqueue_script('slick',get_template_directory_uri() . '/assets/js/slick.min.js', array(),'5.3.3', 'all', 'true');
    wp_enqueue_script('bootstrap',get_template_directory_uri() . '/assets/js/bootstrap.js', array(),'5.3.3', 'all', 'true');
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js', array(),'1.0.0', 'all', 'true');
   
}

add_action('wp_enqueue_scripts', 'raj_css_js_calling');

//Theme Function
function raj_customizer_register($wp_customize){
    $wp_customize->add_section('raj_header_area', array(
    'title'=>__('Header Area', 'raj'),
    'description'=>'',
    ));
    $wp_customize->add_setting('raj_logo', array(
    'default'=>get_bloginfo('template_directory').'/assets/img/screenshot.png',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'raj_logo', array(
        'label'=>'Logo Upload',
        'description'=>'',
        'setting'=>'raj_logo',
        'section'=> 'raj_header_area',
    )));
}
add_action('customize_register', 'raj_customizer_register');

?>