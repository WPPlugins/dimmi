<?php
/**
 * Removes everything the plugin saved when it is deleted from Plugins.
 *
 * @package dimmi
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'dimmi_bot_key' );
// Saved only by version 1.1.0 and earlier.
delete_option( 'dimmi_widget_src' );
