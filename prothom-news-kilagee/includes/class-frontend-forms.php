<?php

/**
 * The frontend forms functionality of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 */

/**
 * The frontend forms functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for frontend form handling.
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_Frontend_Forms {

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
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register AJAX hooks
     */
    public function init() {
        // For logged in users
        add_action('wp_ajax_submit_news', array($this, 'handle_news_submission'));
        add_action('wp_ajax_submit_comment', array($this, 'handle_comment_submission'));
        add_action('wp_ajax_like_post', array($this, 'handle_like_post'));
        add_action('wp_ajax_subscribe_newsletter', array($this, 'handle_newsletter_subscription'));
        add_action('wp_ajax_search_news', array($this, 'handle_news_search'));
        
        // For non-logged in users
        add_action('wp_ajax_nopriv_submit_news', array($this, 'handle_news_submission'));
        add_action('wp_ajax_nopriv_submit_comment', array($this, 'handle_comment_submission'));
        add_action('wp_ajax_nopriv_like_post', array($this, 'handle_like_post'));
        add_action('wp_ajax_nopriv_subscribe_newsletter', array($this, 'handle_newsletter_subscription'));
        add_action('wp_ajax_nopriv_search_news', array($this, 'handle_news_search'));
    }

    /**
     * Handle news submission form
     */
    public function handle_news_submission() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_news_submit')) {
            wp_die('Security check failed');
        }

        try {
            global $wpdb;
            
            // Sanitize input data
            $title = sanitize_text_field($_POST['title'] ?? '');
            $content = sanitize_textarea_field($_POST['content'] ?? '');
            $category = sanitize_text_field($_POST['category'] ?? '');
            $location = sanitize_text_field($_POST['location'] ?? '');
            $author_name = sanitize_text_field($_POST['author_name'] ?? '');
            $contact_info = sanitize_email($_POST['contact_info'] ?? '');
            
            // Validate required fields
            if (empty($title) || empty($content)) {
                wp_send_json_error('Title and content are required.');
                return;
            }

            // Handle file upload
            $media_url = '';
            $media_type = '';
            
            if (!empty($_FILES['media']['name'])) {
                $upload_result = $this->handle_file_upload($_FILES['media']);
                if ($upload_result['success']) {
                    $media_url = $upload_result['url'];
                    $media_type = $upload_result['type'];
                } else {
                    wp_send_json_error('File upload failed: ' . $upload_result['error']);
                    return;
                }
            }

            // Insert into user submissions table
            $result = $wpdb->insert(
                $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX . 'user_submissions',
                array(
                    'user_id' => get_current_user_id(),
                    'title' => $title,
                    'content' => $content,
                    'media_url' => $media_url,
                    'media_type' => $media_type,
                    'category' => $category,
                    'location' => $location,
                    'contact_info' => $contact_info,
                    'approval_status' => 'pending',
                    'submitted_at' => current_time('mysql')
                ),
                array('%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
            );

            if ($result === false) {
                wp_send_json_error('Database error occurred.');
                return;
            }

            // Send notification email to admin
            $this->send_submission_notification($title, $author_name);

            wp_send_json_success('Your news submission has been received and is pending approval.');
            
        } catch (Exception $e) {
            error_log('News submission error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while processing your submission.');
        }
    }

    /**
     * Handle comment submission
     */
    public function handle_comment_submission() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_news_comment')) {
            wp_die('Security check failed');
        }

        try {
            global $wpdb;
            
            // Sanitize input data
            $post_id = intval($_POST['post_id'] ?? 0);
            $content = sanitize_textarea_field($_POST['content'] ?? '');
            $author_name = sanitize_text_field($_POST['author_name'] ?? '');
            $author_email = sanitize_email($_POST['author_email'] ?? '');
            $reply_to = intval($_POST['reply_to'] ?? 0);
            
            // Validate required fields
            if (empty($post_id) || empty($content) || empty($author_name)) {
                wp_send_json_error('Post ID, content, and name are required.');
                return;
            }

            // Check if post exists
            $post_exists = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE id = %d",
                $post_id
            ));

            if (!$post_exists) {
                wp_send_json_error('Post not found.');
                return;
            }

            // Insert comment
            $result = $wpdb->insert(
                $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX . 'comments',
                array(
                    'post_id' => $post_id,
                    'user_id' => get_current_user_id(),
                    'author_name' => $author_name,
                    'author_email' => $author_email,
                    'content' => $content,
                    'reply_to' => $reply_to,
                    'status' => 'approved', // Auto-approve for now
                    'ip_address' => $_SERVER['REMOTE_ADDR'],
                    'user_agent' => $_SERVER['HTTP_USER_AGENT'],
                    'created_at' => current_time('mysql')
                ),
                array('%d', '%d', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s')
            );

            if ($result === false) {
                wp_send_json_error('Failed to save comment.');
                return;
            }

            $comment_id = $wpdb->insert_id;

            // Get the saved comment for response
            $comment = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "comments WHERE id = %d",
                $comment_id
            ));

            wp_send_json_success(array(
                'message' => 'Comment posted successfully.',
                'comment' => $comment
            ));
            
        } catch (Exception $e) {
            error_log('Comment submission error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while posting your comment.');
        }
    }

    /**
     * Handle post like/unlike
     */
    public function handle_like_post() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_news_like')) {
            wp_die('Security check failed');
        }

        try {
            global $wpdb;
            
            $post_id = intval($_POST['post_id'] ?? 0);
            
            if (empty($post_id)) {
                wp_send_json_error('Post ID is required.');
                return;
            }

            // Update like count
            $result = $wpdb->query($wpdb->prepare(
                "UPDATE {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts SET like_count = like_count + 1 WHERE id = %d",
                $post_id
            ));

            if ($result === false) {
                wp_send_json_error('Failed to update like count.');
                return;
            }

            // Get updated like count
            $new_count = $wpdb->get_var($wpdb->prepare(
                "SELECT like_count FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE id = %d",
                $post_id
            ));

            wp_send_json_success(array(
                'message' => 'Post liked successfully.',
                'like_count' => $new_count
            ));
            
        } catch (Exception $e) {
            error_log('Like post error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while liking the post.');
        }
    }

    /**
     * Handle newsletter subscription
     */
    public function handle_newsletter_subscription() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_news_newsletter')) {
            wp_die('Security check failed');
        }

        try {
            global $wpdb;
            
            $email = sanitize_email($_POST['email'] ?? '');
            $name = sanitize_text_field($_POST['name'] ?? '');
            $preferences = sanitize_text_field($_POST['preferences'] ?? '');
            
            if (empty($email)) {
                wp_send_json_error('Email is required.');
                return;
            }

            // Check if email already exists
            $existing = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "newsletter WHERE email = %s",
                $email
            ));

            if ($existing > 0) {
                wp_send_json_error('This email is already subscribed.');
                return;
            }

            // Insert subscription
            $result = $wpdb->insert(
                $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX . 'newsletter',
                array(
                    'email' => $email,
                    'name' => $name,
                    'preferences' => $preferences,
                    'status' => 'active',
                    'subscribed_at' => current_time('mysql')
                ),
                array('%s', '%s', '%s', '%s', '%s')
            );

            if ($result === false) {
                wp_send_json_error('Failed to save subscription.');
                return;
            }

            wp_send_json_success('Successfully subscribed to newsletter.');
            
        } catch (Exception $e) {
            error_log('Newsletter subscription error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while processing your subscription.');
        }
    }

    /**
     * Handle news search
     */
    public function handle_news_search() {
        try {
            global $wpdb;
            
            $query = sanitize_text_field($_POST['query'] ?? '');
            $category = sanitize_text_field($_POST['category'] ?? '');
            $page = intval($_POST['page'] ?? 1);
            $per_page = 10;
            $offset = ($page - 1) * $per_page;
            
            if (empty($query)) {
                wp_send_json_error('Search query is required.');
                return;
            }

            // Build search query
            $where_conditions = array("(title LIKE %s OR content LIKE %s)");
            $params = array("%{$query}%", "%{$query}%");
            
            if (!empty($category)) {
                $where_conditions[] = "category = %s";
                $params[] = $category;
            }
            
            $where_conditions[] = "status = %s";
            $params[] = 'published';
            
            $where_clause = implode(' AND ', $where_conditions);
            
            // Get total count
            $total_query = "SELECT COUNT(*) FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE $where_clause";
            $total = $wpdb->get_var($wpdb->prepare($total_query, $params));
            
            // Get posts
            $posts_query = "SELECT * FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE $where_clause ORDER BY created_at DESC LIMIT %d OFFSET %d";
            $params[] = $per_page;
            $params[] = $offset;
            
            $posts = $wpdb->get_results($wpdb->prepare($posts_query, $params));

            wp_send_json_success(array(
                'posts' => $posts,
                'total' => $total,
                'page' => $page,
                'per_page' => $per_page,
                'total_pages' => ceil($total / $per_page)
            ));
            
        } catch (Exception $e) {
            error_log('News search error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while searching.');
        }
    }

    /**
     * Handle file upload
     */
    private function handle_file_upload($file) {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return array('success' => false, 'error' => 'Upload error occurred.');
        }

        // Validate file type
        $allowed_types = array('image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/webm');
        if (!in_array($file['type'], $allowed_types)) {
            return array('success' => false, 'error' => 'File type not allowed.');
        }

        // Validate file size (max 10MB)
        $max_size = 10 * 1024 * 1024; // 10MB
        if ($file['size'] > $max_size) {
            return array('success' => false, 'error' => 'File size too large.');
        }

        // Use WordPress upload functionality
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        
        $upload = wp_handle_upload($file, array('test_form' => false));
        
        if (isset($upload['error'])) {
            return array('success' => false, 'error' => $upload['error']);
        }

        return array(
            'success' => true,
            'url' => $upload['url'],
            'type' => $file['type'],
            'size' => $file['size']
        );
    }

    /**
     * Send notification email for new submission
     */
    private function send_submission_notification($title, $author_name) {
        $admin_email = get_option('admin_email');
        $subject = 'New News Submission: ' . $title;
        $message = "A new news submission has been received.\n\n";
        $message .= "Title: {$title}\n";
        $message .= "Author: {$author_name}\n";
        $message .= "Please review it in the admin panel.";
        
        wp_mail($admin_email, $subject, $message);
    }
}
