<?php
/**
 * AJAX functionality for live updates
 *
 * @package HybridNewsLive
 */

class Hybrid_News_Live_Ajax {

    public function __construct() {
        $this->init_ajax_hooks();
    }

    /**
     * Initialize AJAX hooks
     */
    private function init_ajax_hooks() {
        // Public AJAX actions
        add_action('wp_ajax_hybrid_get_breaking_news', array($this, 'get_breaking_news'));
        add_action('wp_ajax_nopriv_hybrid_get_breaking_news', array($this, 'get_breaking_news'));
        
        add_action('wp_ajax_hybrid_get_live_updates', array($this, 'get_live_updates'));
        add_action('wp_ajax_nopriv_hybrid_get_live_updates', array($this, 'get_live_updates'));
        
        add_action('wp_ajax_hybrid_load_more_news', array($this, 'load_more_news'));
        add_action('wp_ajax_nopriv_hybrid_load_more_news', array($this, 'load_more_news'));
        
        add_action('wp_ajax_hybrid_search_news', array($this, 'search_news'));
        add_action('wp_ajax_nopriv_hybrid_search_news', array($this, 'search_news'));
        
        add_action('wp_ajax_hybrid_track_view', array($this, 'track_view'));
        add_action('wp_ajax_nopriv_hybrid_track_view', array($this, 'track_view'));
        
        add_action('wp_ajax_hybrid_submit_comment', array($this, 'submit_comment'));
        add_action('wp_ajax_nopriv_hybrid_submit_comment', array($this, 'submit_comment'));
        
        add_action('wp_ajax_hybrid_newsletter_signup', array($this, 'newsletter_signup'));
        add_action('wp_ajax_nopriv_hybrid_newsletter_signup', array($this, 'newsletter_signup'));
        
        add_action('wp_ajax_hybrid_user_submission', array($this, 'user_submission'));
        add_action('wp_ajax_nopriv_hybrid_user_submission', array($this, 'user_submission'));
        
        add_action('wp_ajax_hybrid_get_trending', array($this, 'get_trending'));
        add_action('wp_ajax_nopriv_hybrid_get_trending', array($this, 'get_trending'));
        
        add_action('wp_ajax_hybrid_increment_stream_viewer', array($this, 'increment_stream_viewer'));
        add_action('wp_ajax_nopriv_hybrid_increment_stream_viewer', array($this, 'increment_stream_viewer'));
        
        // Admin AJAX actions
        add_action('wp_ajax_hybrid_admin_update_post_status', array($this, 'admin_update_post_status'));
        add_action('wp_ajax_hybrid_admin_delete_post', array($this, 'admin_delete_post'));
        add_action('wp_ajax_hybrid_admin_bulk_action', array($this, 'admin_bulk_action'));
        add_action('wp_ajax_hybrid_admin_save_highlight', array($this, 'admin_save_highlight'));
        
        // Calendar widget AJAX actions
        add_action('wp_ajax_hybrid_get_categories', array($this, 'get_categories'));
        add_action('wp_ajax_hybrid_get_news_by_date', array($this, 'get_news_by_date'));
        
        // Additional frontend features
        add_action('wp_ajax_hybrid_send_chat_message', array($this, 'send_chat_message'));
        add_action('wp_ajax_nopriv_hybrid_send_chat_message', array($this, 'send_chat_message'));
        add_action('wp_ajax_hybrid_load_chat_messages', array($this, 'load_chat_messages'));
        add_action('wp_ajax_nopriv_hybrid_load_chat_messages', array($this, 'load_chat_messages'));
        add_action('wp_ajax_hybrid_load_weather', array($this, 'load_weather'));
        add_action('wp_ajax_nopriv_hybrid_load_weather', array($this, 'load_weather'));
        add_action('wp_ajax_hybrid_load_social_feed', array($this, 'load_social_feed'));
        add_action('wp_ajax_nopriv_hybrid_load_social_feed', array($this, 'load_social_feed'));
        add_action('wp_ajax_hybrid_load_poll', array($this, 'load_poll'));
        add_action('wp_ajax_nopriv_hybrid_load_poll', array($this, 'load_poll'));
        add_action('wp_ajax_hybrid_submit_poll_vote', array($this, 'submit_poll_vote'));
        add_action('wp_ajax_nopriv_hybrid_submit_poll_vote', array($this, 'submit_poll_vote'));
        add_action('wp_ajax_hybrid_load_news_stats', array($this, 'load_news_stats'));
        add_action('wp_ajax_nopriv_hybrid_load_news_stats', array($this, 'load_news_stats'));
        add_action('wp_ajax_hybrid_like_post', array($this, 'like_post'));
        add_action('wp_ajax_nopriv_hybrid_like_post', array($this, 'like_post'));
        add_action('wp_ajax_hybrid_load_comments', array($this, 'load_comments'));
        add_action('wp_ajax_nopriv_hybrid_load_comments', array($this, 'load_comments'));
        add_action('wp_ajax_hybrid_load_live_updates', array($this, 'load_live_updates'));
        add_action('wp_ajax_nopriv_hybrid_load_live_updates', array($this, 'load_live_updates'));
    }

    /**
     * Get breaking news for ticker
     */
    public function get_breaking_news() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $posts_handler = new Hybrid_News_Live_Posts();
        $live_handler = new Hybrid_News_Live_Live();
        
        $breaking_posts = $posts_handler->get_breaking_news(10);
        $highlights = $live_handler->get_breaking_highlights(10);
        
        $ticker_items = array();
        
        // Add breaking news posts
        foreach ($breaking_posts as $post) {
            $ticker_items[] = array(
                'text' => $post->title,
                'url' => home_url('/news/' . $post->slug),
                'type' => 'news',
                'time' => $post->publish_time
            );
        }
        
        // Add highlights
        foreach ($highlights as $highlight) {
            $url = '';
            if ($highlight->post_id) {
                $url = home_url('/news/' . $highlight->post_slug);
            } elseif ($highlight->stream_id) {
                $url = home_url('/live/' . $highlight->stream_id);
            }
            
            $ticker_items[] = array(
                'text' => $highlight->short_text,
                'url' => $url,
                'type' => 'highlight',
                'time' => $highlight->created_at
            );
        }
        
        // Sort by time
        usort($ticker_items, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });
        
        wp_send_json_success($ticker_items);
    }

    /**
     * Get live updates for streams
     */
    public function get_live_updates() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $stream_id = (int)$_POST['stream_id'];
        $last_update = sanitize_text_field($_POST['last_update']);
        
        if (!$stream_id) {
            wp_send_json_error(array('message' => 'Invalid stream ID'));
        }
        
        $live_handler = new Hybrid_News_Live_Live();
        $highlights = $live_handler->get_stream_highlights($stream_id);
        
        $updates = array();
        foreach ($highlights as $highlight) {
            if ($highlight->created_at > $last_update) {
                $updates[] = array(
                    'id' => $highlight->id,
                    'text' => $highlight->short_text,
                    'time' => $highlight->created_at,
                    'priority' => $highlight->priority
                );
            }
        }
        
        wp_send_json_success(array(
            'updates' => $updates,
            'last_update' => current_time('mysql')
        ));
    }

    /**
     * Load more news (infinite scroll)
     */
    public function load_more_news() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $page = (int)$_POST['page'];
        $per_page = (int)$_POST['per_page'] ?: 10;
        $category = sanitize_text_field($_POST['category']);
        $lang = sanitize_text_field($_POST['lang']);
        
        $posts_handler = new Hybrid_News_Live_Posts();
        
        $args = array(
            'limit' => $per_page,
            'offset' => ($page - 1) * $per_page
        );
        
        if ($category) {
            $cat = $posts_handler->get_category_by_slug($category);
            if ($cat) {
                $args['category_id'] = $cat->id;
            }
        }
        
        if ($lang) {
            $args['lang'] = $lang;
        }
        
        $posts = $posts_handler->get_posts($args);
        
        if (empty($posts)) {
            wp_send_json_error(array('message' => 'No more posts'));
        }
        
        $html = '';
        foreach ($posts as $post) {
            $html .= $this->render_news_item($post);
        }
        
        wp_send_json_success(array(
            'html' => $html,
            'has_more' => count($posts) === $per_page
        ));
    }

    /**
     * Search news
     */
    public function search_news() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $query = sanitize_text_field($_POST['query']);
        $limit = (int)$_POST['limit'] ?: 20;
        
        if (strlen($query) < 3) {
            wp_send_json_error(array('message' => 'Query too short'));
        }
        
        $posts_handler = new Hybrid_News_Live_Posts();
        $posts = $posts_handler->search_posts($query, $limit);
        
        $results = array();
        foreach ($posts as $post) {
            $results[] = array(
                'id' => $post->id,
                'title' => $post->title,
                'excerpt' => wp_trim_words($post->content, 20),
                'url' => home_url('/news/' . $post->slug),
                'image' => $post->featured_image,
                'category' => $post->category_name,
                'date' => $post->publish_time
            );
        }
        
        wp_send_json_success($results);
    }

    /**
     * Track post view
     */
    public function track_view() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $post_id = (int)$_POST['post_id'];
        
        if (!$post_id) {
            wp_send_json_error(array('message' => 'Invalid post ID'));
        }
        
        $posts_handler = new Hybrid_News_Live_Posts();
        $posts_handler->increment_view_count($post_id);
        
        wp_send_json_success();
    }

    /**
     * Submit comment
     */
    public function submit_comment() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $post_id = (int)$_POST['post_id'];
        $comment_text = sanitize_textarea_field($_POST['comment_text']);
        $author_name = sanitize_text_field($_POST['author_name']);
        $author_email = sanitize_email($_POST['author_email']);
        
        if (!$post_id || !$comment_text) {
            wp_send_json_error(array('message' => 'Missing required fields'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $data = array(
            'post_id' => $post_id,
            'user_id' => get_current_user_id(),
            'author_name' => $author_name,
            'author_email' => $author_email,
            'comment_text' => $comment_text,
            'status' => get_option('hybrid_news_auto_approve_comments') ? 'approved' : 'pending',
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT']
        );
        
        $result = $wpdb->insert("{$table_prefix}comments", $data);
        
        if ($result) {
            wp_send_json_success(array(
                'message' => __('Comment submitted successfully', 'hybrid-news-live'),
                'status' => $data['status']
            ));
        } else {
            wp_send_json_error(array('message' => 'Failed to submit comment'));
        }
    }

    /**
     * Newsletter signup
     */
    public function newsletter_signup() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $email = sanitize_email($_POST['email']);
        $name = sanitize_text_field($_POST['name']);
        
        if (!$email || !is_email($email)) {
            wp_send_json_error(array('message' => 'Invalid email address'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        // Check if email already exists
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$table_prefix}newsletter WHERE email = %s",
            $email
        ));
        
        if ($existing) {
            wp_send_json_error(array('message' => 'Email already subscribed'));
        }
        
        $result = $wpdb->insert("{$table_prefix}newsletter", array(
            'email' => $email,
            'name' => $name,
            'status' => 'active'
        ));
        
        if ($result) {
            wp_send_json_success(array('message' => 'Successfully subscribed to newsletter'));
        } else {
            wp_send_json_error(array('message' => 'Failed to subscribe'));
        }
    }

    /**
     * User submission
     */
    public function user_submission() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $title = sanitize_text_field($_POST['title']);
        $content = sanitize_textarea_field($_POST['content']);
        $category = sanitize_text_field($_POST['category']);
        $location = sanitize_text_field($_POST['location']);
        $contact_info = sanitize_text_field($_POST['contact_info']);
        
        if (!$title || !$content) {
            wp_send_json_error(array('message' => 'Title and content are required'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $data = array(
            'user_id' => get_current_user_id(),
            'title' => $title,
            'content' => $content,
            'category' => $category,
            'location' => $location,
            'contact_info' => $contact_info,
            'approval_status' => 'pending'
        );
        
        $result = $wpdb->insert("{$table_prefix}user_submissions", $data);
        
        if ($result) {
            wp_send_json_success(array('message' => 'Submission sent for review'));
        } else {
            wp_send_json_error(array('message' => 'Failed to submit'));
        }
    }

    /**
     * Get trending topics
     */
    public function get_trending() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $trending = $wpdb->get_results(
            "SELECT * FROM {$table_prefix}trending ORDER BY trend_score DESC LIMIT 10"
        );
        
        wp_send_json_success($trending);
    }

    /**
     * Increment stream viewer count
     */
    public function increment_stream_viewer() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $stream_id = (int)$_POST['stream_id'];
        
        if (!$stream_id) {
            wp_send_json_error(array('message' => 'Invalid stream ID'));
        }
        
        $live_handler = new Hybrid_News_Live_Live();
        $live_handler->increment_viewer_count($stream_id);
        
        wp_send_json_success();
    }

    /**
     * Admin: Update post status
     */
    public function admin_update_post_status() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        $post_id = (int)$_POST['post_id'];
        $status = sanitize_text_field($_POST['status']);
        
        $posts_handler = new Hybrid_News_Live_Posts();
        $result = $posts_handler->update_post($post_id, array('status' => $status));
        
        if ($result) {
            wp_send_json_success(array('message' => 'Status updated'));
        } else {
            wp_send_json_error(array('message' => 'Failed to update status'));
        }
    }

    /**
     * Admin: Delete post
     */
    public function admin_delete_post() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        $post_id = (int)$_POST['post_id'];
        
        $posts_handler = new Hybrid_News_Live_Posts();
        $result = $posts_handler->delete_post($post_id);
        
        if ($result) {
            wp_send_json_success(array('message' => 'Post deleted'));
        } else {
            wp_send_json_error(array('message' => 'Failed to delete post'));
        }
    }

    /**
     * Admin: Bulk actions
     */
    public function admin_bulk_action() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        $action = sanitize_text_field($_POST['action']);
        $post_ids = array_map('intval', $_POST['post_ids']);
        
        if (empty($post_ids)) {
            wp_send_json_error(array('message' => 'No posts selected'));
        }
        
        $posts_handler = new Hybrid_News_Live_Posts();
        $success_count = 0;
        
        foreach ($post_ids as $post_id) {
            switch ($action) {
                case 'publish':
                    if ($posts_handler->update_post($post_id, array('status' => 'published'))) {
                        $success_count++;
                    }
                    break;
                case 'draft':
                    if ($posts_handler->update_post($post_id, array('status' => 'draft'))) {
                        $success_count++;
                    }
                    break;
                case 'delete':
                    if ($posts_handler->delete_post($post_id)) {
                        $success_count++;
                    }
                    break;
            }
        }
        
        wp_send_json_success(array(
            'message' => sprintf('Successfully processed %d posts', $success_count)
        ));
    }

    /**
     * Admin: Save highlight
     */
    public function admin_save_highlight() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        $highlight_id = (int)$_POST['highlight_id'];
        $short_text = sanitize_text_field($_POST['short_text']);
        $priority = (int)$_POST['priority'];
        $post_id = (int)$_POST['post_id'] ?: null;
        $stream_id = (int)$_POST['stream_id'] ?: null;
        
        $live_handler = new Hybrid_News_Live_Live();
        
        $data = array(
            'short_text' => $short_text,
            'priority' => $priority,
            'post_id' => $post_id,
            'stream_id' => $stream_id,
            'is_active' => 1
        );
        
        if ($highlight_id) {
            $result = $live_handler->update_highlight($highlight_id, $data);
        } else {
            $result = $live_handler->add_highlight($data);
        }
        
        if ($result) {
            wp_send_json_success(array('message' => 'Highlight saved'));
        } else {
            wp_send_json_error(array('message' => 'Failed to save highlight'));
        }
    }

    /**
     * Render news item HTML
     */
    private function render_news_item($post) {
        ob_start();
        ?>
        <article class="news-item" data-post-id="<?php echo $post->id; ?>">
            <?php if ($post->featured_image): ?>
                <div class="news-image">
                    <img src="<?php echo esc_url($post->featured_image); ?>" alt="<?php echo esc_attr($post->title); ?>">
                    <?php if ($post->is_breaking): ?>
                        <span class="breaking-badge">Breaking</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="news-content">
                <div class="news-meta">
                    <span class="news-category" style="color: <?php echo $post->category_color; ?>">
                        <?php echo $post->category_name; ?>
                    </span>
                    <span class="news-date"><?php echo date('M j, Y H:i', strtotime($post->publish_time)); ?></span>
                </div>
                
                <h3 class="news-title">
                    <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                        <?php echo esc_html($post->title); ?>
                    </a>
                </h3>
                
                <?php if ($post->excerpt): ?>
                    <p class="news-excerpt"><?php echo esc_html($post->excerpt); ?></p>
                <?php endif; ?>
                
                <div class="news-stats">
                    <span class="views"><?php echo number_format($post->view_count); ?> views</span>
                </div>
            </div>
        </article>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Get categories for calendar filter
     */
    public function get_categories() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        global $wpdb;
        
        $categories = $wpdb->get_results("
            SELECT t.term_id as id, t.name, tm.meta_value as color 
            FROM {$wpdb->terms} t
            INNER JOIN {$wpdb->term_taxonomy} tt ON t.term_id = tt.term_id
            LEFT JOIN {$wpdb->termmeta} tm ON t.term_id = tm.term_id AND tm.meta_key = 'category_color'
            WHERE tt.taxonomy = 'hybrid_news_category'
            AND tt.count > 0
            ORDER BY t.name ASC
        ");
        
        wp_send_json_success($categories);
    }
    
    /**
     * Get news by specific date (excluding breaking news)
     */
    public function get_news_by_date() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $date = sanitize_text_field($_POST['date']);
        $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
        $exclude_breaking = isset($_POST['exclude_breaking']) ? (bool)$_POST['exclude_breaking'] : false;
        
        if (empty($date)) {
            wp_send_json_error(array('message' => 'Date is required'));
            return;
        }
        
        global $wpdb;
        
        // Build query
        $where_conditions = array();
        $where_conditions[] = "DATE(p.publish_time) = %s";
        $query_params = array($date);
        
        // Exclude breaking news
        if ($exclude_breaking) {
            $where_conditions[] = "p.is_breaking = 0";
        }
        
        // Filter by category
        if ($category_id > 0) {
            $where_conditions[] = "pc.category_id = %d";
            $query_params[] = $category_id;
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        $query = "
            SELECT 
                p.id,
                p.title,
                p.slug,
                p.excerpt,
                p.content,
                p.featured_image,
                p.publish_time,
                p.view_count,
                p.is_breaking,
                c.name as category_name,
                cm.meta_value as category_color
            FROM {$wpdb->prefix}hybrid_news_posts p
            LEFT JOIN {$wpdb->prefix}hybrid_news_post_categories pc ON p.id = pc.post_id
            LEFT JOIN {$wpdb->terms} c ON pc.category_id = c.term_id
            LEFT JOIN {$wpdb->termmeta} cm ON c.term_id = cm.term_id AND cm.meta_key = 'category_color'
            WHERE p.status = 'published' AND $where_clause
            ORDER BY p.publish_time DESC
            LIMIT 50
        ";
        
        $news_items = $wpdb->get_results($wpdb->prepare($query, $query_params));
        
        if (empty($news_items)) {
            wp_send_json_error(array('message' => 'No news found for this date'));
            return;
        }
        
        // Format the results
        $formatted_news = array();
        foreach ($news_items as $item) {
            $formatted_news[] = array(
                'id' => $item->id,
                'title' => $item->title,
                'slug' => $item->slug,
                'excerpt' => $item->excerpt,
                'featured_image' => $item->featured_image,
                'publish_time' => $item->publish_time,
                'view_count' => $item->view_count,
                'category_name' => $item->category_name,
                'category_color' => $item->category_color
            );
        }
        
        wp_send_json_success($formatted_news);
    }
    
    /**
     * Handle chat messages
     */
    public function send_chat_message() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $stream_id = (int)$_POST['stream_id'];
        $message = sanitize_text_field($_POST['message']);
        $user_id = get_current_user_id();
        $username = $user_id ? get_userdata($user_id)->display_name : 'Anonymous';
        
        if (!$stream_id || !$message) {
            wp_send_json_error(array('message' => 'Missing required fields'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $result = $wpdb->insert("{$table_prefix}chat_messages", array(
            'stream_id' => $stream_id,
            'user_id' => $user_id,
            'username' => $username,
            'message' => $message,
            'created_at' => current_time('mysql')
        ));
        
        if ($result) {
            wp_send_json_success(array('message' => 'Message sent'));
        } else {
            wp_send_json_error(array('message' => 'Failed to send message'));
        }
    }
    
    public function load_chat_messages() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $stream_id = (int)$_POST['stream_id'];
        
        if (!$stream_id) {
            wp_send_json_error(array('message' => 'Invalid stream ID'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $messages = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$table_prefix}chat_messages WHERE stream_id = %d ORDER BY created_at DESC LIMIT 50",
            $stream_id
        ));
        
        $html = '';
        foreach (array_reverse($messages) as $msg) {
            $html .= '<div class="chat-message">';
            $html .= '<span class="username">' . esc_html($msg->username) . ':</span> ';
            $html .= '<span class="message">' . esc_html($msg->message) . '</span>';
            $html .= '<span class="time">' . date('H:i', strtotime($msg->created_at)) . '</span>';
            $html .= '</div>';
        }
        
        wp_send_json_success(array('html' => $html));
    }
    
    public function load_weather() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $location = sanitize_text_field($_POST['location']);
        $units = sanitize_text_field($_POST['units']) ?: 'metric';
        
        // This would integrate with weather API
        // For now, return sample data
        $weather_data = array(
            'temperature' => '25',
            'condition' => 'Partly Cloudy',
            'forecast' => array(
                array('day' => 'Today', 'temp' => '25'),
                array('day' => 'Tomorrow', 'temp' => '27'),
                array('day' => 'Day After', 'temp' => '23')
            )
        );
        
        wp_send_json_success($weather_data);
    }
    
    public function load_social_feed() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $platform = sanitize_text_field($_POST['platform']);
        $count = (int)$_POST['count'] ?: 5;
        
        // This would integrate with social media APIs
        // For now, return sample data
        $html = '<div class="social-posts">';
        for ($i = 1; $i <= $count; $i++) {
            $html .= '<div class="social-post">';
            $html .= '<p>Sample ' . $platform . ' post #' . $i . '</p>';
            $html .= '<span class="post-time">2 hours ago</span>';
            $html .= '</div>';
        }
        $html .= '</div>';
        
        wp_send_json_success(array('html' => $html));
    }
    
    public function load_poll() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $poll_id = (int)$_POST['poll_id'];
        
        if (!$poll_id) {
            wp_send_json_error(array('message' => 'Invalid poll ID'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $poll = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$table_prefix}polls WHERE id = %d",
            $poll_id
        ));
        
        if (!$poll) {
            wp_send_json_error(array('message' => 'Poll not found'));
        }
        
        $options = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$table_prefix}poll_options WHERE poll_id = %d ORDER BY id",
            $poll_id
        ));
        
        $total_votes = array_sum(array_column($options, 'votes'));
        
        $html = '<div class="poll-container">';
        $html .= '<h4>' . esc_html($poll->question) . '</h4>';
        $html .= '<form class="poll-form">';
        
        foreach ($options as $option) {
            $percentage = $total_votes > 0 ? round(($option->votes / $total_votes) * 100) : 0;
            $html .= '<label class="poll-option">';
            $html .= '<input type="radio" name="poll_option" value="' . $option->id . '">';
            $html .= '<span>' . esc_html($option->option_text) . '</span>';
            $html .= '<span class="vote-count">(' . $option->votes . ' votes - ' . $percentage . '%)</span>';
            $html .= '</label>';
        }
        
        $html .= '<button type="submit">Vote</button>';
        $html .= '</form>';
        $html .= '</div>';
        
        wp_send_json_success(array('html' => $html));
    }
    
    public function submit_poll_vote() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $poll_id = (int)$_POST['poll_id'];
        $option_id = (int)$_POST['option_id'];
        
        if (!$poll_id || !$option_id) {
            wp_send_json_error(array('message' => 'Missing required fields'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        // Check if user already voted
        $user_ip = $_SERVER['REMOTE_ADDR'];
        $existing_vote = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$table_prefix}poll_votes WHERE poll_id = %d AND ip_address = %s",
            $poll_id, $user_ip
        ));
        
        if ($existing_vote) {
            wp_send_json_error(array('message' => 'You have already voted in this poll'));
        }
        
        // Record vote
        $wpdb->insert("{$table_prefix}poll_votes", array(
            'poll_id' => $poll_id,
            'option_id' => $option_id,
            'ip_address' => $user_ip,
            'user_id' => get_current_user_id()
        ));
        
        // Update vote count
        $wpdb->query($wpdb->prepare(
            "UPDATE {$table_prefix}poll_options SET votes = votes + 1 WHERE id = %d",
            $option_id
        ));
        
        wp_send_json_success(array('message' => 'Vote recorded successfully'));
    }
    
    public function load_news_stats() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $period = sanitize_text_field($_POST['period']) ?: 'week';
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $date_filter = '';
        switch ($period) {
            case 'today':
                $date_filter = "AND DATE(publish_time) = CURDATE()";
                break;
            case 'week':
                $date_filter = "AND publish_time >= DATE_SUB(NOW(), INTERVAL 1 WEEK)";
                break;
            case 'month':
                $date_filter = "AND publish_time >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
                break;
        }
        
        $stats = array(
            'total_posts' => $wpdb->get_var("SELECT COUNT(*) FROM {$table_prefix}posts WHERE status = 'published' $date_filter"),
            'total_views' => $wpdb->get_var("SELECT SUM(view_count) FROM {$table_prefix}posts WHERE status = 'published' $date_filter"),
            'total_comments' => $wpdb->get_var("SELECT COUNT(*) FROM {$table_prefix}comments WHERE status = 'approved' $date_filter"),
            'breaking_news' => $wpdb->get_var("SELECT COUNT(*) FROM {$table_prefix}posts WHERE status = 'published' AND is_breaking = 1 $date_filter")
        );
        
        wp_send_json_success(array('metrics' => $stats));
    }
    
    public function like_post() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $post_id = (int)$_POST['post_id'];
        
        if (!$post_id) {
            wp_send_json_error(array('message' => 'Invalid post ID'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        // Check if already liked
        $user_ip = $_SERVER['REMOTE_ADDR'];
        $existing_like = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$table_prefix}post_likes WHERE post_id = %d AND ip_address = %s",
            $post_id, $user_ip
        ));
        
        if ($existing_like) {
            wp_send_json_error(array('message' => 'Already liked'));
        }
        
        // Record like
        $wpdb->insert("{$table_prefix}post_likes", array(
            'post_id' => $post_id,
            'ip_address' => $user_ip,
            'user_id' => get_current_user_id()
        ));
        
        // Update like count
        $wpdb->query($wpdb->prepare(
            "UPDATE {$table_prefix}posts SET like_count = like_count + 1 WHERE id = %d",
            $post_id
        ));
        
        $like_count = $wpdb->get_var($wpdb->prepare(
            "SELECT like_count FROM {$table_prefix}posts WHERE id = %d",
            $post_id
        ));
        
        wp_send_json_success(array('like_count' => $like_count));
    }
    
    public function load_comments() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $post_id = (int)$_POST['post_id'];
        
        if (!$post_id) {
            wp_send_json_error(array('message' => 'Invalid post ID'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $comments = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$table_prefix}comments WHERE post_id = %d AND status = 'approved' ORDER BY created_at DESC",
            $post_id
        ));
        
        $html = '<div class="comments-list">';
        foreach ($comments as $comment) {
            $html .= '<div class="comment">';
            $html .= '<div class="comment-author">' . esc_html($comment->author_name) . '</div>';
            $html .= '<div class="comment-text">' . esc_html($comment->comment_text) . '</div>';
            $html .= '<div class="comment-date">' . date('M j, Y H:i', strtotime($comment->created_at)) . '</div>';
            $html .= '</div>';
        }
        $html .= '</div>';
        
        wp_send_json_success(array('html' => $html));
    }

    /**
     * Load live updates for events
     */
    public function load_live_updates() {
        check_ajax_referer('hybrid_news_nonce', 'nonce');
        
        $event_id = (int)$_POST['event_id'];
        
        if (!$event_id) {
            wp_send_json_error(array('message' => 'Invalid event ID'));
        }
        
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $updates = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$table_prefix}highlights WHERE stream_id = %d AND is_active = 1 ORDER BY created_at DESC LIMIT 10",
            $event_id
        ));
        
        $html = '<div class="live-updates-list">';
        foreach ($updates as $update) {
            $html .= '<div class="update-item">';
            $html .= '<div class="update-time">' . date('H:i', strtotime($update->created_at)) . '</div>';
            $html .= '<div class="update-content">';
            $html .= '<h4>' . esc_html($update->title) . '</h4>';
            $html .= '<p>' . esc_html($update->content) . '</p>';
            $html .= '</div>';
            $html .= '</div>';
        }
        $html .= '</div>';
        
        wp_send_json_success(array(
            'html' => $html,
            'count' => count($updates)
        ));
    }
}
