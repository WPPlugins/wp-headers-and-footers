<?php

/**
 * WordPress Heade and Footer Setup
 */
if ( !class_exists('WPHeaderAndFooter_Setting' ) ):
class WPHeaderAndFooter_Setting {

    private $settings_api;

    function __construct() {

      include_once( WPHEADERANDFOOTER_DIR_PATH . 'classes/class-settings-api.php' );
        $this->settings_api = new WPHeaderAndFooter_Settings_API;

        add_action( 'admin_init', array($this, 'admin_init') );
        add_action( 'admin_menu', array($this, 'register_options_page') );
    }

    function admin_init() {

        //set the settings
        $this->settings_api->set_sections( $this->get_settings_sections() );
        $this->settings_api->set_fields( $this->get_settings_fields() );

        //initialize settings
        $this->settings_api->admin_init();
    }

    /**
    * Register the plugin settings panel
    */
    function register_options_page() {

        add_submenu_page( 'options-general.php', __( 'WP Headers and Footers', 'wp-header-and-footer' ), __( 'WP Headers and Footers', 'wp-header-and-footer' ), 'manage_options', 'wp-header-and-footer', array( $this, 'wp_header_and_footer_callback' ) );
    }

    function get_settings_sections() {
        $sections = array(
          array(
            'id'    => 'wpheaderandfooter_basics',
            'title' => __( 'Settings', 'wp-header-and-footer' ),
            'desc'  => __( 'WP Headers and Footers.', 'wp-header-and-footer' ),
          )
        );
        return $sections;
    }

    /**
     * Returns all the settings fields
     *
     * @return array settings fields
     */
    function get_settings_fields() {
        $settings_fields = array(
            'wpheaderandfooter_basics' => array(
                array(
                  'name'        => 'wp_header_textarea',
                  'label'       => __( 'Scripts in Header', 'wp-header-and-footer' ),
                  'desc'        => sprintf( __( 'These scripts will be printed in the %1$s%2$s%3$s section.', 'wp-header-and-footer' ), '&#60', 'head' ,'&#62' ),
                  'type'        => 'textarea'
                ),
                array(
                  'name'        => 'wp_footer_textarea',
                  'label'       => __( 'Scripts in Footer', 'wp-header-and-footer' ),
                  'desc'        => sprintf( __( 'These scripts will be printed above the %1$s%2$s%3$s tag.', 'wp-header-and-footer' ), '&#60', '/body' ,'&#62'),
                  'type'        => 'textarea'
                )
            )
        );

        return $settings_fields;
    }

    function wp_header_and_footer_callback() {
        echo '<div class="wrap wp-header-and-footer">';

        $this->settings_api->show_navigation();
        $this->settings_api->show_forms();

        echo '</div>';
    }

    /**
     * Get all the pages
     *
     * @return array page names with key value pairs
     */
    function get_pages() {
        $pages = get_pages();
        $pages_options = array();
        if ( $pages ) {
            foreach ($pages as $page) {
                $pages_options[$page->ID] = $page->post_title;
            }
        }

        return $pages_options;
    }

}
endif;
