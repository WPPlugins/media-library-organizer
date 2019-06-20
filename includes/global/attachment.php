<?php
/**
 * Represents an existing Attachment in the Media Library.
 * 
 * @package   Media_Library_Organizer
 * @author    WP Media Library
 * @version   1.0.5
 */
class Media_Library_Organizer_Attachment {

    private $attachment_id;

    private $title;

    private $alt_text;

    private $caption;

    private $description;

    private $media_categories;

    private $taxonomy;


    /**
     * Creates a new Attachment object, representing the given Attachment ID.
     * 
     * @since   1.0.5
     *
     * @param   int     $attachment_id  Attachment ID
     */
    public function __construct( $attachment_id ) {

        // Get taxonomy
        $this->taxonomy = Media_Library_Organizer()->get_class( 'taxonomy' )->get_taxonomy();

        // Get attachment
        $attachment = get_post( $attachment_id );

        // Store attachment data in class
        $this->attachment_id = $attachment_id;
        $this->set_title( $attachment->post_title );
        $this->set_alt_text( get_post_meta( $this->attachment_id, '_wp_attachment_image_alt', true ) );
        $this->set_caption( $attachment->post_excerpt );
        $this->set_description( $attachment->post_content );
        $this->set_media_categories( wp_get_object_terms( $this->attachment_id, $this->taxonomy->name, array(
            'fields' => 'ids',
        ) ) );

    }

    public function get_title() {

        return $this->title;

    }

    public function get_alt_text() {

        return $this->alt_text;

    }

    public function get_caption() {

        return $this->caption;

    }

    public function get_description() {

        return $this->description;

    }

    public function get_media_categories() {

        return $this->media_categories;

    }

    public function set_title( $title ) {

        $this->title = sanitize_text_field( $title );

    }

    public function set_alt_text( $alt_text ) {

        $this->alt_text = sanitize_text_field( $alt_text );
        
    }

    public function set_caption( $caption ) {

        $this->caption = sanitize_text_field( $caption );
        
    }

    public function set_description( $description ) {

        $this->description = sanitize_text_field( $description );
        
    }

    public function set_media_categories( $media_categories ) {

        // Bail if no media categories were assigned
        if ( ! is_array( $media_categories ) ) {
            $this->media_categories = false;
            return;
        }
        if ( count( $media_categories ) == 0 ) {
            $this->media_categories = false;
            return;
        }

        // Cast media categories as Term IDs
        foreach ( $media_categories as $index => $term_id ) {
            $media_categories[ $index ] = absint( sanitize_text_field( $term_id ) );
        }

        $this->media_categories = $media_categories;
        
    }

    public function has_title() {

        return ( ! empty( $this->title ) );
        
    }

    public function has_alt_text() {

        return ( ! empty( $this->alt_text ) );
        
    }

    public function has_caption() {

        return ( ! empty( $this->caption ) );
        
    }

    public function has_description() {

        return ( ! empty( $this->description ) );
        
    }

    public function has_media_categories() {

        if ( ! $this->media_categories ) {
            return false;
        }

        return ( ( count( $this->media_categories ) > 0 ) ? true : false );

    }

    /**
     * Updates the Attachment in the WordPress database.
     *
     * @since   1.0.5
     */
    public function update() {

        // Update the Post (Attachment)
        wp_update_post( array(
            'ID'                        => (int) $this->attachment_id,
            'post_title'                => $this->title,
            'post_excerpt'              => $this->caption,
            'post_content'              => $this->description,
        ) );

        // Update the Alt Tag
        update_post_meta( $this->attachment_id, '_wp_attachment_image_alt', $this->alt_text );

        // Update the Media Categories
        if ( ! $this->media_categories ) {
            return;
        }
        wp_set_object_terms( $this->attachment_id, $this->media_categories, $this->taxonomy->name, false );

    }

}