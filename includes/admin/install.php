<?php
/**
 * Installation class
 * 
 * @package   Media_Library_Organizer
 * @author    WP Media Library
 * @version   1.0.0
*/
class Media_Library_Organizer_Install {

    /**
     * Holds the class object.
     *
     * @since   1.0.0
     *
     * @var     object
     */
    public static $instance;

    /**
     * Activation routine
     *
     * @since   1.0.0
     *
     * @param   bool    $network_wide   Network Wide activation
     */
    static public function activate( $network_wide ) {

        // Check if we are on a multisite install, activating network wide, or a single install
        if ( ! is_multisite() || ! $network_wide ) {
            // Single Site activation
            Media_Library_Organizer_Install::get_instance()->install();
        } else {
            // Multisite network wide activation
            $sites = get_sites( array( 
                'number' => 0, 
            ) );
            foreach ( $sites as $site ) {
                switch_to_blog( $site->blog_id );
                Media_Library_Organizer_Install::get_instance()->install();
                restore_current_blog();
            }
        }

    }

    /**
     * Activation routine when a new site is created on a Multisite installation
     * and the Plugin is Network Activated.
     *
     * @since   1.0.0
     */
    public function activate_new_site( $blog_id ) {

        switch_to_blog( $blog_id );
        Media_Library_Organizer_Install::get_instance()->install();
        restore_current_blog();

    }

    /**
     * Deactivation routine
     *
     * @since   1.0.0
     *
     * @param   bool    $network_wide   Network Wide activation
     */
    static public function deactivate( $network_wide ) {

        // Check if we are on a multisite install, activating network wide, or a single install
        if ( ! is_multisite() || ! $network_wide ) {
            // Single Site deactivation
            Media_Library_Organizer_Install::get_instance()->uninstall();
        } else {
            // Multisite network wide deactivation
            $sites = get_sites( array( 
                'number' => 0, 
            ) );
            foreach ( $sites as $site ) {
                switch_to_blog( $site->blog_id );
                Media_Library_Organizer_Install::get_instance()->uninstall();
                restore_current_blog();
            }
        }

    }

    /**
     * Runs the installation routine on the currently active site
     *
     * @since   1.0.0
     */
    public function install() {

        // Get main plugin instance
        $instance = Media_Library_Organizer::get_instance();

        // Update the version number
        update_option( $instance->plugin->name . '-version', $instance->plugin->version ); 

        // Flush rewrite rules at the end of this request
        add_action( 'shutdown', array( $this, 'shutdown' ) );

    }

    /**
     * Runs migration routines when the plugin is updated
     *
     * @since   1.0.0
     */
    public function upgrade() {

        global $wpdb;

        // Get main plugin instance
        $instance = Media_Library_Organizer::get_instance();

        // Get current installed version number
        $installed_version = get_option( $instance->plugin->name . '-version' ); // false | 1.1.7

        // If the version number matches the plugin version, bail
        if ( $installed_version == $instance->plugin->version ) {
            return;
        }

        // Update the version number
        update_option( $instance->plugin->name . '-version', $instance->plugin->version );  

        // Flush rewrite rules at the end of this request
        add_action( 'shutdown', array( $this, 'shutdown' ) );

    }

    /**
     * Runs the uninstallation routine on the currently active site
     *
     * @since   1.0.0
     */
    public function uninstall() {

        // Flush rewrite rules at the end of this request
        add_action( 'shutdown', array( $this, 'shutdown' ) );

    }

    /**
     * Runs steps at the end of the activation, upgrade or deactivation of this Plugin.
     *
     * @since   1.0.0
     */
    public function shutdown() {

        // Flush permalinks
        flush_rewrite_rules();

    }

    /**
     * Returns the singleton instance of the class.
     *
     * @since   1.0.0
     *
     * @return  object Class.
     */
    public static function get_instance() {

        if ( ! isset( self::$instance ) && ! ( self::$instance instanceof self ) ) {
            self::$instance = new self;
        }

        return self::$instance;

    }

}