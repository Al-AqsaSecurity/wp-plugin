<?php

/**
 * Fired during plugin deactivation
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		// Clear scheduled events
		wp_clear_scheduled_hook('hybrid_news_update_trending');
		wp_clear_scheduled_hook('hybrid_news_auto_import');
		wp_clear_scheduled_hook('hybrid_news_cleanup');
		
		// Clear any cached data
		if (function_exists('wp_cache_flush')) {
			wp_cache_flush();
		}
		
		// Log deactivation
		error_log('Hybrid News Live plugin deactivated at ' . current_time('mysql'));
	}
}
