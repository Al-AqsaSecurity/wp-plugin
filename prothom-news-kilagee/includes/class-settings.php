<?php

/**
 * The settings functionality of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 */

/**
 * The settings functionality of the plugin.
 *
 * Manages plugin settings and configuration options.
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_Settings {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;

    /**
     * Default settings
     *
     * @since    1.0.0
     * @access   private
     * @var      array    $default_settings    Default plugin settings.
     */
    private $default_settings;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        $this->set_default_settings();
    }

    /**
     * Set default settings
     */
    private function set_default_settings() {
        $this->default_settings = array(
            // General Settings
            'posts_per_page' => 12,
            'enable_comments' => true,
            'auto_approve_comments' => false,
            'enable_user_submissions' => true,
            'require_approval_for_submissions' => true,
            
            // Display Settings
            'enable_breaking_news_ticker' => true,
            'ticker_speed' => 50,
            'show_view_count' => true,
            'show_like_count' => true,
            'show_share_buttons' => true,
            'enable_featured_posts' => true,
            
            // Date & Time Settings
            'date_format' => 'F j, Y',
            'time_format' => 'g:i A',
            'timezone' => 'UTC',
            
            // Media Settings
            'max_upload_size' => 10, // MB
            'allowed_file_types' => 'jpg,jpeg,png,gif,mp4,webm,pdf',
            'image_quality' => 85,
            'enable_image_compression' => true,
            
            // Live Stream Settings
            'enable_live_streams' => true,
            'max_concurrent_streams' => 5,
            'auto_archive_ended_streams' => true,
            'stream_thumbnail_required' => false,
            
            // Search Settings
            'enable_advanced_search' => true,
            'search_suggestions_enabled' => true,
            'max_search_suggestions' => 10,
            
            // Social Media Integration
            'facebook_app_id' => '',
            'twitter_handle' => '',
            'instagram_handle' => '',
            'youtube_channel' => '',
            
            // SEO Settings
            'enable_meta_tags' => true,
            'default_meta_description' => '',
            'enable_open_graph' => true,
            'enable_twitter_cards' => true,
            
            // Analytics
            'google_analytics_id' => '',
            'facebook_pixel_id' => '',
            'enable_view_tracking' => true,
            'enable_engagement_tracking' => true,
            
            // Email Settings
            'notification_email' => '',
            'send_new_submission_notifications' => true,
            'send_new_comment_notifications' => false,
            
            // Performance Settings
            'enable_caching' => true,
            'cache_duration' => 3600, // seconds
            'enable_lazy_loading' => true,
            'compress_css_js' => false,
            
            // Security Settings
            'enable_spam_protection' => true,
            'max_comments_per_hour' => 10,
            'enable_rate_limiting' => true,
            'block_suspicious_ips' => false,
            
            // Newsletter Settings
            'enable_newsletter' => true,
            'newsletter_double_opt_in' => true,
            'newsletter_welcome_email' => true,
            
            // Jobs Settings
            'enable_job_board' => true,
            'jobs_require_approval' => true,
            'job_posting_duration' => 30, // days
            'enable_job_applications' => true,
            
            // Campaign Settings
            'enable_campaigns' => true,
            'campaign_auto_expire' => true,
            'track_campaign_clicks' => true
        );
    }

    /**
     * Initialize settings functionality
     */
    public function init() {
        // AJAX endpoints for settings
        add_action('wp_ajax_save_settings', array($this, 'save_settings'));
        add_action('wp_ajax_reset_settings', array($this, 'reset_settings'));
        add_action('wp_ajax_export_settings', array($this, 'export_settings'));
        add_action('wp_ajax_import_settings', array($this, 'import_settings'));
    }

    /**
     * Get a setting value
     */
    public function get($key, $default = null) {
        $settings = get_option('hybrid_news_settings', array());
        
        if (isset($settings[$key])) {
            return $settings[$key];
        }
        
        if ($default !== null) {
            return $default;
        }
        
        return isset($this->default_settings[$key]) ? $this->default_settings[$key] : null;
    }

    /**
     * Set a setting value
     */
    public function set($key, $value) {
        $settings = get_option('hybrid_news_settings', array());
        $settings[$key] = $value;
        return update_option('hybrid_news_settings', $settings);
    }

    /**
     * Get all settings
     */
    public function get_all() {
        $settings = get_option('hybrid_news_settings', array());
        return array_merge($this->default_settings, $settings);
    }

    /**
     * Save settings via AJAX
     */
    public function save_settings() {
        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions.');
            return;
        }

        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_news_settings_nonce')) {
            wp_send_json_error('Security check failed.');
            return;
        }

        try {
            $new_settings = array();
            
            // Sanitize and validate settings
            foreach ($this->default_settings as $key => $default_value) {
                if (isset($_POST[$key])) {
                    $new_settings[$key] = $this->sanitize_setting($key, $_POST[$key]);
                }
            }

            // Save settings
            $result = update_option('hybrid_news_settings', $new_settings);
            
            if ($result) {
                wp_send_json_success('Settings saved successfully.');
            } else {
                wp_send_json_error('Failed to save settings.');
            }

        } catch (Exception $e) {
            error_log('Settings save error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while saving settings.');
        }
    }

    /**
     * Reset settings to defaults
     */
    public function reset_settings() {
        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions.');
            return;
        }

        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_news_settings_nonce')) {
            wp_send_json_error('Security check failed.');
            return;
        }

        try {
            $result = update_option('hybrid_news_settings', $this->default_settings);
            
            if ($result) {
                wp_send_json_success('Settings reset to defaults successfully.');
            } else {
                wp_send_json_error('Failed to reset settings.');
            }

        } catch (Exception $e) {
            error_log('Settings reset error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while resetting settings.');
        }
    }

    /**
     * Export settings
     */
    public function export_settings() {
        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions.');
            return;
        }

        try {
            $settings = $this->get_all();
            $export_data = array(
                'version' => $this->version,
                'timestamp' => current_time('mysql'),
                'settings' => $settings
            );

            wp_send_json_success(array(
                'data' => base64_encode(json_encode($export_data)),
                'filename' => 'hybrid-news-settings-' . date('Y-m-d-H-i-s') . '.json'
            ));

        } catch (Exception $e) {
            error_log('Settings export error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while exporting settings.');
        }
    }

    /**
     * Import settings
     */
    public function import_settings() {
        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions.');
            return;
        }

        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_news_settings_nonce')) {
            wp_send_json_error('Security check failed.');
            return;
        }

        try {
            $import_data = sanitize_textarea_field($_POST['import_data'] ?? '');
            
            if (empty($import_data)) {
                wp_send_json_error('Import data is required.');
                return;
            }

            // Decode import data
            $decoded_data = json_decode(base64_decode($import_data), true);
            
            if (!$decoded_data || !isset($decoded_data['settings'])) {
                wp_send_json_error('Invalid import data format.');
                return;
            }

            $imported_settings = $decoded_data['settings'];
            $current_settings = $this->get_all();
            
            // Merge with current settings, validating each one
            foreach ($imported_settings as $key => $value) {
                if (array_key_exists($key, $this->default_settings)) {
                    $current_settings[$key] = $this->sanitize_setting($key, $value);
                }
            }

            // Save merged settings
            $result = update_option('hybrid_news_settings', $current_settings);
            
            if ($result) {
                wp_send_json_success('Settings imported successfully.');
            } else {
                wp_send_json_error('Failed to import settings.');
            }

        } catch (Exception $e) {
            error_log('Settings import error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while importing settings.');
        }
    }

    /**
     * Sanitize setting value based on its type
     */
    private function sanitize_setting($key, $value) {
        switch ($key) {
            // Integer values
            case 'posts_per_page':
            case 'ticker_speed':
            case 'max_upload_size':
            case 'image_quality':
            case 'max_concurrent_streams':
            case 'max_search_suggestions':
            case 'cache_duration':
            case 'max_comments_per_hour':
            case 'job_posting_duration':
                return intval($value);

            // Boolean values
            case 'enable_comments':
            case 'auto_approve_comments':
            case 'enable_user_submissions':
            case 'require_approval_for_submissions':
            case 'enable_breaking_news_ticker':
            case 'show_view_count':
            case 'show_like_count':
            case 'show_share_buttons':
            case 'enable_featured_posts':
            case 'enable_image_compression':
            case 'enable_live_streams':
            case 'auto_archive_ended_streams':
            case 'stream_thumbnail_required':
            case 'enable_advanced_search':
            case 'search_suggestions_enabled':
            case 'enable_meta_tags':
            case 'enable_open_graph':
            case 'enable_twitter_cards':
            case 'enable_view_tracking':
            case 'enable_engagement_tracking':
            case 'send_new_submission_notifications':
            case 'send_new_comment_notifications':
            case 'enable_caching':
            case 'enable_lazy_loading':
            case 'compress_css_js':
            case 'enable_spam_protection':
            case 'enable_rate_limiting':
            case 'block_suspicious_ips':
            case 'enable_newsletter':
            case 'newsletter_double_opt_in':
            case 'newsletter_welcome_email':
            case 'enable_job_board':
            case 'jobs_require_approval':
            case 'enable_job_applications':
            case 'enable_campaigns':
            case 'campaign_auto_expire':
            case 'track_campaign_clicks':
                return (bool) $value;

            // Email values
            case 'notification_email':
                return sanitize_email($value);

            // URL values
            case 'youtube_channel':
                return esc_url_raw($value);

            // Text values
            case 'facebook_app_id':
            case 'twitter_handle':
            case 'instagram_handle':
            case 'google_analytics_id':
            case 'facebook_pixel_id':
            case 'date_format':
            case 'time_format':
            case 'timezone':
            case 'allowed_file_types':
                return sanitize_text_field($value);

            // Textarea values
            case 'default_meta_description':
                return sanitize_textarea_field($value);

            // Default
            default:
                return sanitize_text_field($value);
        }
    }

    /**
     * Get setting with type casting
     */
    public function get_bool($key, $default = false) {
        return (bool) $this->get($key, $default);
    }

    public function get_int($key, $default = 0) {
        return (int) $this->get($key, $default);
    }

    public function get_string($key, $default = '') {
        return (string) $this->get($key, $default);
    }

    /**
     * Check if a feature is enabled
     */
    public function is_enabled($feature) {
        $feature_map = array(
            'comments' => 'enable_comments',
            'submissions' => 'enable_user_submissions',
            'breaking_ticker' => 'enable_breaking_news_ticker',
            'live_streams' => 'enable_live_streams',
            'advanced_search' => 'enable_advanced_search',
            'caching' => 'enable_caching',
            'newsletter' => 'enable_newsletter',
            'job_board' => 'enable_job_board',
            'campaigns' => 'enable_campaigns'
        );

        if (isset($feature_map[$feature])) {
            return $this->get_bool($feature_map[$feature]);
        }

        return false;
    }

    /**
     * Get formatted date
     */
    public function format_date($timestamp, $include_time = false) {
        $format = $this->get_string('date_format', 'F j, Y');
        
        if ($include_time) {
            $format .= ' ' . $this->get_string('time_format', 'g:i A');
        }

        return date($format, $timestamp);
    }

    /**
     * Get allowed file types as array
     */
    public function get_allowed_file_types() {
        $types = $this->get_string('allowed_file_types', 'jpg,jpeg,png,gif');
        return array_map('trim', explode(',', $types));
    }

    /**
     * Validate settings
     */
    public function validate_settings($settings) {
        $errors = array();

        // Validate required fields
        if (isset($settings['posts_per_page']) && ($settings['posts_per_page'] < 1 || $settings['posts_per_page'] > 100)) {
            $errors[] = 'Posts per page must be between 1 and 100.';
        }

        if (isset($settings['max_upload_size']) && ($settings['max_upload_size'] < 1 || $settings['max_upload_size'] > 100)) {
            $errors[] = 'Max upload size must be between 1MB and 100MB.';
        }

        if (isset($settings['ticker_speed']) && ($settings['ticker_speed'] < 10 || $settings['ticker_speed'] > 200)) {
            $errors[] = 'Ticker speed must be between 10 and 200.';
        }

        if (isset($settings['notification_email']) && !empty($settings['notification_email']) && !is_email($settings['notification_email'])) {
            $errors[] = 'Invalid notification email address.';
        }

        return $errors;
    }
}
