<div class="wrap">
    <h1 class="wp-heading-inline dashicons-before dashicons-admin-media">
        <?php echo $this->base->plugin->displayName; ?> 

        <span>
            <?php echo $screen['label']; ?>
        </span>
    </h1>

    <?php
    // Notices
    foreach ( $this->notices as $type => $notices_type ) {
        if ( count( $notices_type ) == 0 ) {
            continue;
        }
        ?>
        <div class="<?php echo ( ( $type == 'success' ) ? 'updated' : $type ); ?> notice">
            <?php
            foreach ( $notices_type as $notice ) {
                ?>
                <p><?php echo $notice; ?></p>
                <?php
            }
            ?>
        </div>
        <?php
    }
    ?>

	<div class="wrap-inner">
		<?php
		// Description
	    if ( isset( $screen['description'] ) && ! empty( $screen['description'] ) ) {
	    	?>
	    	<p class="description">
	    		<?php echo $screen['description']; ?>
		    </p>
	    	<?php
	    }
	    
	    // Add a Documentation Tab, if a Documentation link exists
		if ( isset( $screen['documentation'] ) && ! empty( $screen['documentation'] ) ) {
			?>
		    <!-- Tabs -->
			<h2 class="nav-tab-wrapper">
				<a href="<?php echo $screen['documentation']; ?>" class="nav-tab last documentation" target="_blank">
	    			<?php _e( 'Documentation', 'media-library-organizer' ); ?>
	    			<span class="dashicons dashicons-admin-page"></span>
	    		</a>
			</h2>
			<?php
		}
		?>

		<div id="poststuff">
	    	<div id="post-body" class="metabox-holder columns-<?php echo $screen['columns']; ?>">
	    		<!-- Content -->
	    		<div id="post-body-content">
		            <div id="normal-sortables" class="meta-box-sortables ui-sortable publishing-defaults">  
		            	<form name="post" method="post" action="<?php echo $_SERVER['REQUEST_URI']; ?>" id="<?php echo $this->base->plugin->name; ?>" enctype="multipart/form-data">
			            	<?php
			            	// Load sub view
			            	require_once( $screen['view'] );
			            	
			            	// Load nonce field
			            	wp_nonce_field( $this->base->plugin->name . '_' . $screen['name'], $this->base->plugin->name . '_nonce' ); 
			            	?>
		            	</form>
					</div>
					<!-- /normal-sortables -->
	    		</div>
	    		<!-- /post-body-content -->

	    		<!-- Sidebar -->
	    		<?php
	        	if ( $screen['name'] == 'settings' ) {
	        		?>
	        		<div id="postbox-container-1" class="postbox-container">
		        		<div class="postbox">
					        <h3 class="hndle"><?php _e( 'Notifications', 'media-library-organizer' ); ?></h3>

					        <div class="option">
					            <p class="description">
					            	<?php _e( 'Subscribe to our newsletter and receive updates on Media Library Organizer', 'media-library-organizer' ); ?>
					            </p>
					        </div>

					        <form action="https://n7studios.createsend.com/t/r/s/ujlrvu/" method="post" id="subForm" target="_blank">
					        	<div class="option">
					        		<div class="left">
					        			<strong><?php _e( 'Your Name', 'media-library-organizer' ); ?></strong>
					        		</div>
					        		<div class="right">
					        			<input id="fieldName" name="cm-name" type="text" class="widefat" />
					        		</div>
					        	</div>

					        	<div class="option">
					        		<div class="left">
					        			<strong><?php _e( 'Your Email', 'media-library-organizer' ); ?></strong>
					        		</div>
					        		<div class="right">
					        			<input id="fieldEmail" name="cm-ujlrvu-ujlrvu" type="email" class="widefat" required />
					        		</div>
					        	</div>

					        	<div class="option">
					        		<input type="submit" value="<?php _e( 'Subscribe', 'media-library-organizer' ); ?>" class="button button-primary" />
					        	</div>
					        </form>
					    </div>
				    </div>
					<?php
	        	}
	        	?>
	    	</div>
		</div> 
		<!-- /poststuff -->
	</div><!-- ./wrap-inner -->       
</div>