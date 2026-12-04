<?php
/**
 * Info Admin Menu
 */
add_action( 'after_setup_theme', function() {
if ( ! class_exists( 'Restoiva_Theme_Info' ) ) {
    class Restoiva_Theme_Info{

        private $config;
        private $theme_name;
        private $theme_slug;
        private $theme_version;
        private $page_title;

        /**
         * Constructor.
         */
        public function __construct( $config ) {
            $this->config = $config;
            $this->prepare_class();

            /* Admin menu */
            add_action( 'admin_menu', array( $this, 'restoiva_admin_menu' ) );

            /* Enqueue script and style for about page */
            add_action( 'admin_enqueue_scripts', array( $this, 'style_and_scripts' ) );
        }

        /**
         * Prepare and setup class properties.
         */
        public function prepare_class() {
            $theme = wp_get_theme();
            $this->theme_name    = esc_attr( $theme->get( 'Name' ) );
            $this->theme_slug    = $theme->get_template();
            $this->theme_version = $theme->get( 'Version' );
            $this->page_title    = $this->theme_name . esc_html__( ' Info', 'restoiva-restaurant-and-online-food' );
        }
        
        /**
         * Adding Theme Info Menu under Appearance.
         */
        function restoiva_admin_menu() {
            if ( ! empty( $this->page_title ) ) {
                add_theme_page( $this->page_title, esc_html__( 'Restoiva - Restaurant Theme', 'restoiva-restaurant-and-online-food' ), 'edit_theme_options', $this->theme_slug . '-info', array(
                    $this,
                    'restoiva_theme_info_screen',
                ) );
            }
        }

        /**
         * Render the info content screen.
         */
        public function restoiva_theme_info_screen() {

            $theme_name_config = esc_attr ( wp_get_theme()->get('Name') );
            $theme_name_config_url = strtolower( str_replace( ' ', '-', $theme_name_config ) );

            if ( ! empty( $this->config[ 'info_title' ] ) ) {
                $welcome_title = $this->config[ 'info_title' ];
            }
            if ( ! empty( $this->config[ 'info_content' ] ) ) {
                $welcome_content = $this->config[ 'info_content' ];
            }
            if ( ! empty( $this->config[ 'quick_links' ] ) ) {
                $quick_links = $this->config[ 'quick_links' ];
            }

            if (
                ! empty( $welcome_title ) ||
                ! empty( $welcome_content ) ||
                ! empty( $quick_links )
            ) {

              // echo '<div class="theme-wrap_banner"> <img src="' . esc_url( get_template_directory_uri() . "/assets/images/offer-banner.jpg" ) . '" alt="screenshot" /></div>';

                echo '<div class="wrap about-wrap info-wrap epsilon-wrap">';
                echo '<div class="header-wrap display-grid col-grid-2 align-center">';
                echo '<div class="theme-detail col">';

                if ( ! empty( $welcome_title ) ) {
                    echo '<h1>';
                    echo esc_html( $welcome_title );
                    if ( ! empty( $this->theme_version ) ) {
                        echo esc_html( $this->theme_version );
                    }
                    echo '</h1>';
                }
                if ( ! empty( $welcome_content ) ) {
                    echo '<div class="about-text">' . wp_kses_post( $welcome_content ) . '</div>';
                }

                echo '</div>';
                echo '<div class="theme-img col">';
                
                echo '<img src="' . esc_url( get_template_directory_uri() . "/screenshot.png" ) . '" alt="screenshot" />';
                echo '</a>';
                echo '</div>';
                echo '</div>';
                echo '</div><!--/.wrap.about-wrap-->';
            }
        }

        /**
         * Load css and scripts for the theme info page
         */
        public function style_and_scripts() {
            wp_enqueue_style( 'restoiva-restaurant-and-online-food-info-css', get_template_directory_uri() . '/inc/admin/info.css' );

        }
    }
}

$theme_name_config = esc_attr ( wp_get_theme()->get('Name') );
$theme_name_config_url = strtolower( str_replace( ' ', '-', $theme_name_config ) );

$config = array(

    // Main welcome title
    'info_title' => sprintf( esc_html__( 'Welcome to %s - ', 'restoiva-restaurant-and-online-food' ), $theme_name_config ),

    // Main welcome content
    'info_content' => sprintf( esc_html__( 'Restoiva is a modern and responsive WordPress theme for restaurants, cafés, bistros, coffee shops, bars, pubs, pizzerias, pastry shops, seafood restaurants, and other food-related businesses. Built with flexibility and ease of customization in mind, Restoiva works seamlessly with Elementor, allowing you to create and customize your website pages using a simple drag-and-drop interface without requiring coding skills. The theme provides dedicated layouts for showcasing restaurant menus, food items, services, dining experiences, and reservation information. It is also suitable for businesses offering online food ordering and table booking services. Restoiva can be used for a wide range of restaurant websites, including fine dining restaurants, casual restaurants, cafés, coffee shops, pizza restaurants, seafood restaurants, bakeries, pastry shops, pubs, and food delivery businesses. With a clean design, responsive layouts, WooCommerce compatibility, and easy customization options, Restoiva provides a solid foundation for creating a professional restaurant and online food website.', 'restoiva-restaurant-and-online-food' ), '<b>'.$theme_name_config.'</b>' ),

);

return new Restoiva_Theme_Info( $config );
});