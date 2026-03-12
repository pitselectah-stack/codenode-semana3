<?php

function primeracodenode_setup() {
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => __('Menú principal', 'primeracodenode'),
        'footer'=> __('menú footer','primeracodenode'), 
    ));
}

add_action('after_setup_theme', 'primeracodenode_setup');

?>