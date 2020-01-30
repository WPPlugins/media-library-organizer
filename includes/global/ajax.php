<?php
/**
 * AJAX class
 * 
 * @package   Media_Library_Organizer
 * @author    WP Media Library
 * @version   1.0.9
 */
class Media_Library_Organizer_AJAX {

    /**
     * Holds the base class object.
     *
     * @since   1.0.9
     *
     * @var     object
     */
    public $base;

    /**
     * Constructor
     *
     * @since   1.0.9
     *
     * @param   object $base    Base Plugin Class
     */
    public function __construct( $base ) {

        // Store base class
        $this->base = $base;

        add_action( 'wp_ajax_media_library_organizer_search_authors', array( $this, 'search_authors' ) );
        add_action( 'wp_ajax_media_library_organizer_search_taxonomy_terms', array( $this, 'search_taxonomy_terms' ) );

    }

    /**
     * Searches for Authors for the given freeform text
     *
     * @since   1.0.9
     */
    public function search_authors() {

        // Get vars
        $query = sanitize_text_field( $_REQUEST['query'] );

        // Get results
        $users = new WP_User_Query( array(
            'search' => '*' . $query . '*',
        ) );

        // If an error occured, bail
        if ( is_wp_error( $users ) ) {
            return wp_send_json_error( $users->get_error_message() );
        }

        // Build array
        $users_array = array();
        $results = $users->get_results();
        if ( ! empty( $results ) ) {
            foreach ( $results as $user ) {
                $users_array[] = array(
                    'id'        => $user->ID,
                    'user_login'=> $user->user_login,
                );
            }
        }

        // Done
        wp_send_json_success( $users_array );

    }

    /**
     * Searches Categories for the given freeform text
     *
     * @since   1.0.9
     */
    public function search_taxonomy_terms() {

        // Get vars
        $query = sanitize_text_field( $_REQUEST['query'] );

        // Get results
        $terms = new WP_Term_Query( array(
            'taxonomy'  => Media_Library_Organizer()->get_class( 'taxonomy' )->taxonomy_name,
            'search'    => $query,
        ) );

        // If an error occured, bail
        if ( is_wp_error( $terms ) ) {
            return wp_send_json_error( $terms->get_error_message() );
        }

        // Build array
        $terms_array = array();
        if ( ! empty( $terms->terms ) ) {
            foreach ( $terms->terms as $term ) {
                $terms_array[] = array(
                    'id'    => $term->term_id,
                    'term'  => $term->name,
                    'slug'  => $term->slug,
                );
            }
        }

        // Done
        wp_send_json_success( $terms_array );

    }

}