<?php
/**
 * Admin functionality for Hybrid News Live
 *
 * @package HybridNewsLive
 */

class Hybrid_News_Live_Admin {

    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'admin_init'));
        add_action('wp_ajax_hybrid_news_save_post', array($this, 'ajax_save_post'));
        add_action('wp_ajax_hybrid_news_delete_post', array($this, 'ajax_delete_post'));
        add_action('wp_ajax_hybrid_news_approve_submission', array($this, 'ajax_approve_submission'));
    }

    /**
     * Add admin menu pages
     */
    public function add_admin_menu() {
        // Main menu
        add_menu_page(
            __('Hybrid News Manager', 'hybrid-news-live'),
            __('Hybrid News', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-live',
            array($this, 'dashboard_page'),
            'dashicons-admin-media',
            6
        );

        // Add/Manage News
        add_submenu_page(
            'hybrid-news-live',
            __('Add/Manage News', 'hybrid-news-live'),
            __('Manage News', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-manage',
            array($this, 'manage_news_page')
        );

        // Add New News
        add_submenu_page(
            'hybrid-news-live',
            __('Add New News', 'hybrid-news-live'),
            __('Add News', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-add',
            array($this, 'add_news_page')
        );

        // Breaking News Highlights
        add_submenu_page(
            'hybrid-news-live',
            __('Breaking News Highlights', 'hybrid-news-live'),
            __('Breaking News', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-breaking',
            array($this, 'breaking_news_page')
        );

        // Live Streaming Manager
        add_submenu_page(
            'hybrid-news-live',
            __('Live Streaming Manager', 'hybrid-news-live'),
            __('Live Streams', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-live-streams',
            array($this, 'live_streams_page')
        );

        // Bulk Upload
        add_submenu_page(
            'hybrid-news-live',
            __('Bulk Upload', 'hybrid-news-live'),
            __('Bulk Upload', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-bulk-upload',
            array($this, 'bulk_upload_page')
        );

        // Campaigns & Jobs
        add_submenu_page(
            'hybrid-news-live',
            __('Campaigns & Jobs', 'hybrid-news-live'),
            __('Campaigns & Jobs', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-campaigns',
            array($this, 'campaigns_jobs_page')
        );

        // User Submissions
        add_submenu_page(
            'hybrid-news-live',
            __('User Submissions', 'hybrid-news-live'),
            __('User Submissions', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-submissions',
            array($this, 'user_submissions_page')
        );

        // Categories
        add_submenu_page(
            'hybrid-news-live',
            __('Categories', 'hybrid-news-live'),
            __('Categories', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-categories',
            array($this, 'categories_page')
        );

        // Settings
        add_submenu_page(
            'hybrid-news-live',
            __('Plugin Settings', 'hybrid-news-live'),
            __('Settings', 'hybrid-news-live'),
            'manage_options',
            'hybrid-news-settings',
            array($this, 'settings_page')
        );
    }

    /**
     * Initialize admin settings
     */
    public function admin_init() {
        register_setting('hybrid_news_settings', 'hybrid_news_breaking_ticker_speed');
        register_setting('hybrid_news_settings', 'hybrid_news_posts_per_page');
        register_setting('hybrid_news_settings', 'hybrid_news_enable_comments');
        register_setting('hybrid_news_settings', 'hybrid_news_default_language');
        register_setting('hybrid_news_settings', 'hybrid_news_enable_multilingual');
        register_setting('hybrid_news_settings', 'hybrid_news_enable_live_updates');
        register_setting('hybrid_news_settings', 'hybrid_news_live_update_interval');
        register_setting('hybrid_news_settings', 'hybrid_news_contact_email');
    }

    /**
     * Dashboard page
     */
    public function dashboard_page() {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        // Get statistics
        $stats = array(
            'total_news' => $wpdb->get_var("SELECT COUNT(*) FROM {$table_prefix}posts WHERE status = 'published'"),
            'breaking_news' => $wpdb->get_var("SELECT COUNT(*) FROM {$table_prefix}posts WHERE is_breaking = 1 AND status = 'published'"),
            'live_streams' => $wpdb->get_var("SELECT COUNT(*) FROM {$table_prefix}live_streams WHERE status = 'live'"),
            'pending_submissions' => $wpdb->get_var("SELECT COUNT(*) FROM {$table_prefix}user_submissions WHERE approval_status = 'pending'"),
            'total_views' => $wpdb->get_var("SELECT SUM(view_count) FROM {$table_prefix}posts"),
            'total_comments' => $wpdb->get_var("SELECT COUNT(*) FROM {$table_prefix}comments WHERE status = 'approved'")
        );

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/dashboard.php';
    }

    /**
     * Manage news page
     */
    public function manage_news_page() {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $page = isset($_GET['paged']) ? (int)$_GET['paged'] : 1;
        $per_page = 20;
        $offset = ($page - 1) * $per_page;
        
        $news_posts = $wpdb->get_results($wpdb->prepare(
            "SELECT n.*, c.name as category_name 
             FROM {$table_prefix}posts n 
             LEFT JOIN {$table_prefix}categories c ON n.category_id = c.id 
             ORDER BY n.created_at DESC 
             LIMIT %d OFFSET %d",
            $per_page, $offset
        ));
        
        $total_posts = $wpdb->get_var("SELECT COUNT(*) FROM {$table_prefix}posts");
        $total_pages = ceil($total_posts / $per_page);

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/manage-news.php';
    }

    /**
     * Add news page
     */
    public function add_news_page() {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        $news_post = null;
        
        if ($edit_id) {
            $news_post = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$table_prefix}posts WHERE id = %d", $edit_id
            ));
        }
        
        // Get categories
        $categories = $wpdb->get_results("SELECT * FROM {$table_prefix}categories WHERE is_active = 1 ORDER BY sort_order, name");
        
        // Handle form submission
        if (isset($_POST['save_news']) && wp_verify_nonce($_POST['_wpnonce'], 'save_news')) {
            $this->save_news_post();
        }

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/add-news.php';
    }

    /**
     * Breaking news page
     */
    public function breaking_news_page() {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $breaking_news = $wpdb->get_results(
            "SELECT * FROM {$table_prefix}posts 
             WHERE is_breaking = 1 AND status = 'published' 
             ORDER BY publish_time DESC LIMIT 20"
        );
        
        $highlights = $wpdb->get_results(
            "SELECT h.*, p.title as post_title 
             FROM {$table_prefix}highlights h 
             LEFT JOIN {$table_prefix}posts p ON h.post_id = p.id 
             WHERE h.is_active = 1 
             ORDER BY h.priority DESC, h.created_at DESC"
        );

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/breaking-news.php';
    }

    /**
     * Live streams page
     */
    public function live_streams_page() {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $streams = $wpdb->get_results(
            "SELECT * FROM {$table_prefix}live_streams ORDER BY created_at DESC"
        );

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/live-streams.php';
    }

    /**
     * Bulk upload page
     */
    public function bulk_upload_page() {
        if (isset($_POST['upload_csv']) && wp_verify_nonce($_POST['_wpnonce'], 'upload_csv')) {
            $this->handle_csv_upload();
        }

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/bulk-upload.php';
    }

    /**
     * Campaigns and jobs page
     */
    public function campaigns_jobs_page() {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $campaigns = $wpdb->get_results(
            "SELECT * FROM {$table_prefix}campaigns ORDER BY created_at DESC LIMIT 20"
        );
        
        $jobs = $wpdb->get_results(
            "SELECT * FROM {$table_prefix}jobs ORDER BY created_at DESC LIMIT 20"
        );

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/campaigns-jobs.php';
    }

    /**
     * User submissions page
     */
    public function user_submissions_page() {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $submissions = $wpdb->get_results(
            "SELECT s.*, u.display_name as user_name 
             FROM {$table_prefix}user_submissions s 
             LEFT JOIN {$wpdb->users} u ON s.user_id = u.ID 
             ORDER BY s.submitted_at DESC"
        );

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/user-submissions.php';
    }

    /**
     * Categories page
     */
    public function categories_page() {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $categories = $wpdb->get_results(
            "SELECT * FROM {$table_prefix}categories ORDER BY sort_order, name"
        );

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/categories.php';
    }

    /**
     * Settings page
     */
    public function settings_page() {
        if (isset($_POST['save_settings']) && wp_verify_nonce($_POST['_wpnonce'], 'save_settings')) {
            $this->save_settings();
        }

        include HYBRID_NEWS_LIVE_PLUGIN_DIR . 'templates/admin/settings.php';
    }

    /**
     * Save news post
     */
    private function save_news_post() {
        global $wpdb;
        // Validate and sanitize form data
        $validation_rules = array(
            'title' => 'text|required',
            'slug' => 'slug',
            'content' => 'html',
            'excerpt' => 'textarea',
            'lang' => 'text',
            'category_id' => 'int',
            'tags' => 'text',
            'featured_image' => 'url',
            'status' => 'text',
            'publish_time' => 'text'
        );
        
        $validation_result = Hybrid_News_Live_Error_Handler::validate_post_data($validation_rules);
        
        if (!empty($validation_result['errors'])) {
            foreach ($validation_result['errors'] as $error) {
                Hybrid_News_Live_Error_Handler::log_error('Form validation error: ' . $error);
            }
            wp_redirect(admin_url('admin.php?page=hybrid-news-add&error=validation'));
            exit;
        }
        
        $data = $validation_result['data'];
        $data['is_breaking'] = isset($_POST['is_breaking']) ? 1 : 0;
        $data['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;
        $data['author_id'] = get_current_user_id();
        
        // Set default publish time if empty
        if (empty($data['publish_time'])) {
            $data['publish_time'] = date('Y-m-d H:i:s');
        }
        
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $edit_id = isset($_POST['edit_id']) ? (int)$_POST['edit_id'] : 0;
        
        if ($edit_id) {
            $wpdb->update("{$table_prefix}posts", $data, array('id' => $edit_id));
            $post_id = $edit_id;
        } else {
            $wpdb->insert("{$table_prefix}posts", $data);
            $post_id = $wpdb->insert_id;
        }
        
        // Handle media uploads
        if (!empty($_POST['media_urls'])) {
            $this->save_post_media($post_id, $_POST['media_urls']);
        }
        
        wp_redirect(admin_url('admin.php?page=hybrid-news-manage&saved=1'));
        exit;
    }

    /**
     * Save post media
     */
    private function save_post_media($post_id, $media_urls) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        // Delete existing media
        $wpdb->delete("{$table_prefix}media", array('post_id' => $post_id));
        
        foreach ($media_urls as $media) {
            if (!empty($media['url'])) {
                $wpdb->insert("{$table_prefix}media", array(
                    'post_id' => $post_id,
                    'media_type' => sanitize_text_field($media['type']),
                    'url' => esc_url_raw($media['url']),
                    'thumbnail' => esc_url_raw($media['thumbnail']),
                    'caption' => sanitize_text_field($media['caption'])
                ));
            }
        }
    }

    /**
     * Handle CSV upload
     */
    private function handle_csv_upload() {
        if (empty($_FILES['csv_file']['tmp_name'])) {
            wp_die(__('No file uploaded.', 'hybrid-news-live'));
        }
        
        $importer = new Hybrid_News_Live_Importer();
        $result = $importer->import_csv($_FILES['csv_file']['tmp_name']);
        
        if ($result) {
            wp_redirect(admin_url('admin.php?page=hybrid-news-bulk-upload&imported=' . $result));
        } else {
            wp_redirect(admin_url('admin.php?page=hybrid-news-bulk-upload&error=1'));
        }
        exit;
    }

    /**
     * Save settings
     */
    private function save_settings() {
        $settings = array(
            'hybrid_news_breaking_ticker_speed',
            'hybrid_news_posts_per_page',
            'hybrid_news_enable_comments',
            'hybrid_news_default_language',
            'hybrid_news_enable_multilingual',
            'hybrid_news_enable_live_updates',
            'hybrid_news_live_update_interval',
            'hybrid_news_contact_email'
        );
        
        foreach ($settings as $setting) {
            if (isset($_POST[$setting])) {
                update_option($setting, sanitize_text_field($_POST[$setting]));
            }
        }
        
        wp_redirect(admin_url('admin.php?page=hybrid-news-settings&saved=1'));
        exit;
    }

    /**
     * AJAX: Save post
     */
    public function ajax_save_post() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Permission denied.', 'hybrid-news-live'));
        }
        
        // Handle AJAX save logic here
        wp_send_json_success(array('message' => __('Post saved successfully.', 'hybrid-news-live')));
    }

    /**
     * AJAX: Delete post
     */
    public function ajax_delete_post() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Permission denied.', 'hybrid-news-live'));
        }
        
        $post_id = (int)$_POST['post_id'];
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $deleted = $wpdb->delete("{$table_prefix}posts", array('id' => $post_id));
        
        if ($deleted) {
            wp_send_json_success(array('message' => __('Post deleted successfully.', 'hybrid-news-live')));
        } else {
            wp_send_json_error(array('message' => __('Failed to delete post.', 'hybrid-news-live')));
        }
    }

    /**
     * AJAX: Approve submission
     */
    public function ajax_approve_submission() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Permission denied.', 'hybrid-news-live'));
        }
        
        $submission_id = (int)$_POST['submission_id'];
        $action = sanitize_text_field($_POST['action_type']);
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $updated = $wpdb->update(
            "{$table_prefix}user_submissions",
            array(
                'approval_status' => $action,
                'reviewed_at' => current_time('mysql'),
                'reviewed_by' => get_current_user_id()
            ),
            array('id' => $submission_id)
        );
        
        if ($updated) {
            wp_send_json_success(array('message' => __('Submission updated successfully.', 'hybrid-news-live')));
        } else {
            wp_send_json_error(array('message' => __('Failed to update submission.', 'hybrid-news-live')));
        }
    }
}
