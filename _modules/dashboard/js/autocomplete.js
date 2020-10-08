/**
 * Initialize autocomplete instances for Classic Editor
 * and Meta Boxes, based on the globally registered
 * selectors.
 *
 * @since 	1.0.0
 */
function wp_zinc_autocomplete_initialize() {

	( function( $ ) {

		$( wpzinc_autocomplete.fields.join( ', ' ) ).each( function( e ) {
			if ( $( this ).data( 'autocomplete' ) ) {
				$( this ).autocomplete( 'destroy' );
				$( this ).removeData( 'autocomplete' );
			}

			// Initialize autocomplete
			wp_zinc_autocomplete_initialize_input( this, wpzinc_autocomplete.terms, true );
		} );
		
	} )( jQuery );

}

/**
 * Initializes a single autocomplete input instance for the given input field
 *
 * @since 	1.0.0
 */
function wp_zinc_autocomplete_initialize_input( input, values, destroy_if_already_initialized ) {

	( function( $ ) {

		// Destroy the autocomplete instance if it's already initialized on this element
		if ( destroy_if_already_initialized && $( input ).data( 'autocomplete' ) ) {
			$( input ).autocomplete( 'destroy' );
			$( input ).removeData( 'autocomplete' );
		}

		// If the input is already initialized, don't do anything
		if ( $( input ).data( 'autocomplete' ) ) {
			return;
		}

		// Initialize
		$( input )
			.on( 'keydown', function( event ) {
				if ( event.keyCode === $.ui.keyCode.TAB && $( this ).autocomplete( 'instance' ).menu.active ) {
		          	event.preventDefault();
		        }
		    } )
			.autocomplete( {
	    		minLength: 0,
				source: function( request, response ) {
					response( $.ui.autocomplete.filter( values, request.term.split( /[ ,]+/ ).pop() ) );
				},
	    		focus: function() {
	      			return false;
		        },
		        select: function( event, ui ) {
		        	var terms = this.value.split( /[ ,]+/ );
		         	terms.pop();
		          	terms.push( ui.item.value );
		          	terms.push( "" );
		          	this.value = terms.join( " " );
		          	return false;
		        }
		    } );

	} )( jQuery );

}

/**
 * Initialize autocomplete instances when the page is ready
 *
 * @since 	1.0.0
 */
jQuery( document ).ready( function( $ ) {
	
	wp_zinc_autocomplete_initialize();

} );

/**
 * Gutenberg Block Autocomplete
 *
 * @since 	1.0.0
 */
var wp_zinc_autocompleter = {

    name: 'terms',
    triggerPrefix: '{',
    options: wpzinc_autocomplete.terms,

    getOptionKeywords: function( option ) {

        return option;

    },

    /**
     * Returns the option label to display in the autocomplete
     * drop down.
     *
     * @since 	1.0.0
     *
     * @param 	object 	option 	Autocomplete Option
     * @return 	string 			Label
     */
    getOptionLabel: function( option ) {

        return option;

    },

    /**
     * Appends the returned content to the current block
     * that the user is editing, when the user clicks
     * the autocomplete option.
     *
     * @since 	1.0.0
     *
     * @param 	object 	option 	Chosen Autocomplete Option
     * @return 	string 			Value
     */
    getOptionCompletion: function( option ) {

        return option;

    },

};

/**
 * Append our Autocompleter to Gutenberg Blocks' Autocompleters
 *
 * @since 	1.0.0
 *
 * @param 	array 	completers 	Completers
 * @param 	string 	blockName	Block Name
 */
function append_wp_zinc_auto_completer( completers, blockName ) {

    return completers.concat( wp_zinc_autocompleter );

}

/**
 * Registers our Autocomplete Gutenberg Block Filter
 *
 * @since 	1.0.0
 */
if ( typeof wp.hooks !== 'undefined' ) {
	wp.hooks.addFilter(
	    'editor.Autocomplete.completers',
	    'wp-zinc/autocompleters/terms',
	    append_wp_zinc_auto_completer
	);
}