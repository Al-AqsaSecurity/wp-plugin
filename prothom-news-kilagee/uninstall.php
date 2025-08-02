<?php
/**
 * Uninstall script for Hybrid News Live
 * 
 * This file is executed when the plugin is deleted through WordPress admin
 * 
 * @package HybridNewsLive
 */

// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Security check
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Database table prefix for plugin tables
 */
if (!defined('HYBRID_NEWS_LIVE_DB_PREFIX')) {
    define('HYBRID_NEWS_LIVE_DB_PREFIX', 'hybrid_news_');
}

/**
 * Remove all plugin data on uninstall
 */
function hybrid_news_live_uninstall() {
    global $wpdb;
    
    $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
    
    // Drop all plugin tables
    $tables = array(
        'posts',
        'categories', 
        'media',
        'comments',
        'live_streams',
        'highlights',
        'newsletter',
        'user_submissions',
        'import_sources',
        'trending',
        'jobs',
        'campaigns'
    );
    
    foreach ($tables as $table) {
        $table_name = $table_prefix . $table;
        $wpdb->query("DROP TABLE IF EXISTS {$table_name}");
    }
    
    // Remove all plugin options
    $options = array(
        'hybrid_news_live_version',
        'hybrid_news_live_settings',
        'hybrid_news_live_breaking_settings',
        'hybrid_news_live_stream_settings',
        'hybrid_news_live_newsletter_settings'
    );
    
    foreach ($options as $option) {
        delete_option($option);
    }
    
    // Clear scheduled events
    wp_clear_scheduled_hook('hybrid_news_live_update_breaking');
    wp_clear_scheduled_hook('hybrid_news_live_import_feeds');
    wp_clear_scheduled_hook('hybrid_news_live_cleanup');
    
    // Remove uploaded files
    $upload_dir = wp_upload_dir();
    $plugin_uploads = $upload_dir['basedir'] . '/hybrid-news-live/';
    
    if (is_dir($plugin_uploads)) {
        // Recursively delete plugin upload directory
        function hybrid_news_remove_directory($dir) {
            if (is_dir($dir)) {
                $objects = scandir($dir);
                foreach ($objects as $object) {
                    if ($object != "." && $object != "..") {
                        if (is_dir($dir . "/" . $object)) {
                            hybrid_news_remove_directory($dir . "/" . $object);
                        } else {
                            unlink($dir . "/" . $object);
                        }
                    }
                }
                rmdir($dir);
            }
        }
        
        hybrid_news_remove_directory($plugin_uploads);
    }
    
    // Clear any cached data
    wp_cache_flush();
}

// Execute uninstall
hybrid_news_live_uninstall();
