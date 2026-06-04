<?php

class Tree_Services_Assets {

    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    public function enqueue_assets() {

        // Google Fonts
        wp_enqueue_style(
            'google-fonts',
            'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap',
            array(),
            null
        );

        // Phone country code selector CSS
        wp_enqueue_style(
            'intl-tel-input-css',
            'https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css',
            array(),
            '25.3.1'
        );

        // Theme CSS
        wp_enqueue_style(
            'tree-main',
            get_template_directory_uri() . '/assets/css/main.css',
            array('google-fonts'),
            time()
        );

        wp_enqueue_style(
            'tree-header',
            get_template_directory_uri() . '/assets/css/header.css',
            array('tree-main'),
            time()
        );

        wp_enqueue_style(
            'tree-home',
            get_template_directory_uri() . '/assets/css/home.css',
            array('tree-header'),
            time()
        );

        wp_enqueue_style(
            'tree-contact',
            get_template_directory_uri() . '/assets/css/contact.css',
            array('tree-home', 'intl-tel-input-css'),
            time()
        );

        wp_enqueue_style(
            'tree-footer',
            get_template_directory_uri() . '/assets/css/footer.css',
            array('tree-contact'),
            time()
        );

        wp_enqueue_style(
            'tree-chatbot',
            get_template_directory_uri() . '/assets/css/chatbot.css',
            array('tree-footer'),
            time()
        );

        wp_enqueue_style(
            'tree-responsive',
            get_template_directory_uri() . '/assets/css/responsive.css',
            array('tree-chatbot'),
            time()
        );

        // Phone country code selector JS
        wp_enqueue_script(
            'intl-tel-input-js',
            'https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js',
            array(),
            '25.3.1',
            true
        );

        // Main theme JS
        wp_enqueue_script(
            'main-script',
            get_template_directory_uri() . '/assets/js/main.js',
            array('intl-tel-input-js'),
            time(),
            true
        );
    }
}