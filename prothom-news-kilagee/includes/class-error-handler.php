<?php
/**
 * Error handling and logging functions
 * 
 * @package HybridNewsLive
 */

class Hybrid_News_Live_Error_Handler {
    
    /**
     * Log error to file and WordPress debug log
     */
    public static function log_error($message, $context = array()) {
        $log_message = sprintf(
            '[%s] Hybrid News Live: %s', 
            date('Y-m-d H:i:s'), 
            $message
        );
        
        if (!empty($context)) {
            $log_message .= ' Context: ' . json_encode($context);
        }
        
        // Log to WordPress debug log if enabled
        if (defined('WP_DEBUG') && WP_DEBUG && defined('WP_DEBUG_LOG') && WP_DEBUG_LOG) {
            error_log($log_message);
        }
        
        // Log to plugin-specific log file
        $log_file = WP_CONTENT_DIR . '/uploads/hybrid-news-live-errors.log';
        $log_dir = dirname($log_file);
        
        if (!file_exists($log_dir)) {
            wp_mkdir_p($log_dir);
        }
        
        file_put_contents($log_file, $log_message . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Safely get property from object with fallback
     */
    public static function safe_get_property($object, $property, $default = '') {
        if (!is_object($object)) {
            return $default;
        }
        
        return isset($object->$property) ? $object->$property : $default;
    }
    
    /**
     * Safely get array value with fallback
     */
    public static function safe_get_array_value($array, $key, $default = '') {
        if (!is_array($array)) {
            return $default;
        }
        
        return isset($array[$key]) ? $array[$key] : $default;
    }
    
    /**
     * Validate and sanitize POST data
     */
    public static function validate_post_data($required_fields = array()) {
        $errors = array();
        $data = array();
        
        foreach ($required_fields as $field => $validation) {
            $value = self::safe_get_array_value($_POST, $field, '');
            
            switch ($validation) {
                case 'text':
                    $data[$field] = sanitize_text_field($value);
                    break;
                case 'email':
                    $data[$field] = sanitize_email($value);
                    if (!is_email($data[$field])) {
                        $errors[] = sprintf(__('Invalid email format for %s', 'hybrid-news-live'), $field);
                    }
                    break;
                case 'url':
                    $data[$field] = esc_url_raw($value);
                    break;
                case 'textarea':
                    $data[$field] = sanitize_textarea_field($value);
                    break;
                case 'html':
                    $data[$field] = wp_kses_post($value);
                    break;
                case 'int':
                    $data[$field] = (int)$value;
                    break;
                case 'slug':
                    $data[$field] = sanitize_title($value);
                    if (empty($data[$field])) {
                        $data[$field] = 'item-' . time();
                    }
                    break;
                default:
                    $data[$field] = sanitize_text_field($value);
            }
            
            // Check if required field is empty
            if (empty($data[$field]) && strpos($validation, '|required') !== false) {
                $errors[] = sprintf(__('%s is required', 'hybrid-news-live'), ucfirst(str_replace('_', ' ', $field)));
            }
        }
        
        return array('data' => $data, 'errors' => $errors);
    }
    
    /**
     * Handle database errors
     */
    public static function handle_db_error($wpdb, $operation = 'Database operation') {
        if ($wpdb->last_error) {
            self::log_error(sprintf('%s failed: %s', $operation, $wpdb->last_error), array(
                'last_query' => $wpdb->last_query
            ));
            return false;
        }
        return true;
    }
}
