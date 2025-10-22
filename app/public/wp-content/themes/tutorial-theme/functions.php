<?php

//Load Stylesheets
function load_css()
{
    wp_register_style('bootstrap', get_template_directory_uri () . '/css/bootstrap.min.css', array(), false, 'all');
    wp_enqueue_style('bootstrap');

    // ✅ Bootstrap Icons
    wp_register_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css', array(), null, 'all');
    wp_enqueue_style('bootstrap-icons');

    wp_register_style('main', get_template_directory_uri () . '/css-main/main.css', array(), false, 'all');
    wp_enqueue_style('main');

    wp_register_style('header', get_template_directory_uri () . '/css-main/header.css', array(), false, 'all');
    wp_enqueue_style('header');


}
add_action('wp_enqueue_scripts', 'load_css');

//Load Javascript
function load_js()
{
    wp_register_script('bootstrap', get_template_directory_uri () . 'js/bootstrap.min.js', 'jquery', false, true);
    wp_enqueue_script('bootstrap');
}
add_action('wp_enqueue_scripts', 'load_js');

//Theme Options
add_theme_support('menus');

//Menus
register_nav_menus(
    array(
        'top-menu' => 'Top Menu Location', 
        'mobile-menu' => 'Moible Menu Location',
    )

);