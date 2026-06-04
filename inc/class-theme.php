<?php

require_once get_template_directory() . '/inc/class-theme-setup.php';
require_once get_template_directory() . '/inc/class-assets.php';
require_once get_template_directory() . '/inc/class-menus.php';

class Tree_Services_Theme {
    public function __construct() {
        new Tree_Services_Theme_Setup();
        new Tree_Services_Assets();
        new Tree_Services_Menus();
    }
}