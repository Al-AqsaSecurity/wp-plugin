<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://example.com
 * @since             1.0.0
 * @package           Hybrid_News_Live
 *
 * @wordpress-plugin
 * Plugin Name:       Hybrid News Live
 * Plugin URI:        https://example.com/hybrid-news-live
 * Description:       A comprehensive live news portal with real-time updates, user submissions, live streaming, and advanced content management.
 * Version:           1.0.0
 * Author:            Your Name
 * Author URI:        https://example.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       hybrid-news-live
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define('HYBRID_NEWS_LIVE_VERSION', '1.0.0');

/**
 * Plugin directory path
 */
define('HYBRID_NEWS_LIVE_PATH', plugin_dir_path(__FILE__));

/**
 * Plugin directory URL
 */
define('HYBRID_NEWS_LIVE_URL', plugin_dir_url(__FILE__));

/**
 * Database table prefix for plugin tables
 */
define('HYBRID_NEWS_LIVE_DB_PREFIX', 'hybrid_news_');

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-activator.php
 */
function activate_hybrid_news_live() {
	require_once plugin_dir_path(__FILE__) . 'includes/class-activator.php';
	Hybrid_News_Live_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-deactivator.php
 */
function deactivate_hybrid_news_live() {
	require_once plugin_dir_path(__FILE__) . 'includes/class-deactivator.php';
	Hybrid_News_Live_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_hybrid_news_live');
register_deactivation_hook(__FILE__, 'deactivate_hybrid_news_live');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-hybrid-news-live.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_hybrid_news_live() {
	$plugin = new Hybrid_News_Live();
	$plugin->run();
}
run_hybrid_news_live();
