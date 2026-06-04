<?php

class Tree_Services_Menus {

    public function __construct() {
        add_action('after_setup_theme', array($this, 'register_menus'));
    }

    public function register_menus() {
        register_nav_menus(array(
            'primary_menu' => __('Primary Menu', 'tree-services'),
            'footer_menu'  => __('Footer Menu', 'tree-services'),
        ));
    }
}