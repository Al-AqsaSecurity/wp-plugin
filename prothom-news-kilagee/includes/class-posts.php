<?php
/**
 * Posts management functionality
 *
 * @package HybridNewsLive
 */

class Hybrid_News_Live_Posts {

    public function __construct() {
        add_action('init', array($this, 'init'));
    }

    public function init() {
        // Initialize posts functionality
    }

    /**
     * Get news posts
     */
    public function get_posts($args = array()) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $defaults = array(
            'limit' => 10,
            'offset' => 0,
            'category_id' => null,
            'lang' => null,
            'status' => 'published',
            'is_breaking' => null,
            'is_featured' => null,
            'order_by' => 'publish_time',
            'order' => 'DESC',
            'search' => null
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where_conditions = array();
        $where_values = array();
        
        // Status condition
        if ($args['status']) {
            $where_conditions[] = "status = %s";
            $where_values[] = $args['status'];
        }
        
        // Category condition
        if ($args['category_id']) {
            $where_conditions[] = "category_id = %d";
            $where_values[] = $args['category_id'];
        }
        
        // Language condition
        if ($args['lang']) {
            $where_conditions[] = "lang = %s";
            $where_values[] = $args['lang'];
        }
        
        // Breaking news condition
        if ($args['is_breaking'] !== null) {
            $where_conditions[] = "is_breaking = %d";
            $where_values[] = $args['is_breaking'];
        }
        
        // Featured condition
        if ($args['is_featured'] !== null) {
            $where_conditions[] = "is_featured = %d";
            $where_values[] = $args['is_featured'];
        }
        
        // Search condition
        if ($args['search']) {
            $where_conditions[] = "(title LIKE %s OR content LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        $sql = "SELECT p.*, c.name as category_name, c.color as category_color
                FROM {$table_prefix}posts p 
                LEFT JOIN {$table_prefix}categories c ON p.category_id = c.id 
                {$where_clause}
                ORDER BY {$args['order_by']} {$args['order']}
                LIMIT %d OFFSET %d";
        
        $where_values[] = $args['limit'];
        $where_values[] = $args['offset'];
        
        if (!empty($where_values)) {
            return $wpdb->get_results($wpdb->prepare($sql, $where_values));
        } else {
            return $wpdb->get_results($sql);
        }
    }

    /**
     * Get single post by ID or slug
     */
    public function get_post($identifier, $by = 'id') {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        if ($by === 'slug') {
            $sql = $wpdb->prepare(
                "SELECT p.*, c.name as category_name, c.color as category_color, c.slug as category_slug
                 FROM {$table_prefix}posts p 
                 LEFT JOIN {$table_prefix}categories c ON p.category_id = c.id 
                 WHERE p.slug = %s AND p.status = 'published'",
                $identifier
            );
        } else {
            $sql = $wpdb->prepare(
                "SELECT p.*, c.name as category_name, c.color as category_color, c.slug as category_slug
                 FROM {$table_prefix}posts p 
                 LEFT JOIN {$table_prefix}categories c ON p.category_id = c.id 
                 WHERE p.id = %d",
                $identifier
            );
        }
        
        return $wpdb->get_row($sql);
    }

    /**
     * Get post media
     */
    public function get_post_media($post_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$table_prefix}media WHERE post_id = %d ORDER BY id",
            $post_id
        ));
    }

    /**
     * Get related posts
     */
    public function get_related_posts($post_id, $limit = 5) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $post = $this->get_post($post_id);
        if (!$post || !isset($post->category_id)) return array();
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT p.*, c.name as category_name 
             FROM {$table_prefix}posts p 
             LEFT JOIN {$table_prefix}categories c ON p.category_id = c.id 
             WHERE p.category_id = %d AND p.id != %d AND p.status = 'published'
             ORDER BY p.publish_time DESC 
             LIMIT %d",
            $post->category_id, $post_id, $limit
        ));
    }

    /**
     * Get trending posts
     */
    public function get_trending_posts($limit = 10, $days = 7) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $date_limit = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT p.*, c.name as category_name, c.color as category_color
             FROM {$table_prefix}posts p 
             LEFT JOIN {$table_prefix}categories c ON p.category_id = c.id 
             WHERE p.status = 'published' AND p.publish_time >= %s
             ORDER BY p.view_count DESC, p.publish_time DESC
             LIMIT %d",
            $date_limit, $limit
        ));
    }

    /**
     * Get breaking news posts
     */
    public function get_breaking_news($limit = 5) {
        return $this->get_posts(array(
            'limit' => $limit,
            'is_breaking' => 1,
            'order_by' => 'publish_time',
            'order' => 'DESC'
        ));
    }

    /**
     * Get featured posts
     */
    public function get_featured_posts($limit = 8) {
        return $this->get_posts(array(
            'limit' => $limit,
            'is_featured' => 1,
            'order_by' => 'publish_time',
            'order' => 'DESC'
        ));
    }

    /**
     * Get posts by category
     */
    public function get_posts_by_category($category_slug, $limit = 10, $offset = 0) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $category = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM {$table_prefix}categories WHERE slug = %s",
            $category_slug
        ));
        
        if (!$category) return array();
        
        return $this->get_posts(array(
            'limit' => $limit,
            'offset' => $offset,
            'category_id' => $category->id
        ));
    }

    /**
     * Increment view count
     */
    public function increment_view_count($post_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->query($wpdb->prepare(
            "UPDATE {$table_prefix}posts SET view_count = view_count + 1 WHERE id = %d",
            $post_id
        ));
    }

    /**
     * Create new post
     */
    public function create_post($data) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $defaults = array(
            'title' => '',
            'slug' => '',
            'content' => '',
            'excerpt' => '',
            'lang' => 'en',
            'category_id' => null,
            'tags' => '',
            'featured_image' => '',
            'status' => 'published',
            'is_breaking' => 0,
            'is_featured' => 0,
            'author_id' => get_current_user_id(),
            'publish_time' => current_time('mysql')
        );
        
        $data = wp_parse_args($data, $defaults);
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = $this->generate_unique_slug($data['title']);
        }
        
        $result = $wpdb->insert("{$table_prefix}posts", $data);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }

    /**
     * Update post
     */
    public function update_post($post_id, $data) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->update("{$table_prefix}posts", $data, array('id' => $post_id));
    }

    /**
     * Delete post
     */
    public function delete_post($post_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        // Delete related media
        $wpdb->delete("{$table_prefix}media", array('post_id' => $post_id));
        
        // Delete related comments
        $wpdb->delete("{$table_prefix}comments", array('post_id' => $post_id));
        
        // Delete related highlights
        $wpdb->delete("{$table_prefix}highlights", array('post_id' => $post_id));
        
        // Delete the post
        return $wpdb->delete("{$table_prefix}posts", array('id' => $post_id));
    }

    /**
     * Generate unique slug
     */
    private function generate_unique_slug($title) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $base_slug = sanitize_title($title);
        $slug = $base_slug;
        $counter = 1;
        
        while ($this->slug_exists($slug)) {
            $slug = $base_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }

    /**
     * Check if slug exists
     */
    private function slug_exists($slug) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$table_prefix}posts WHERE slug = %s",
            $slug
        ));
        
        return !empty($exists);
    }

    /**
     * Track view for a post
     */
    public function track_view($post_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        // Update view count
        $wpdb->query($wpdb->prepare(
            "UPDATE {$table_prefix}posts SET view_count = view_count + 1 WHERE id = %d",
            $post_id
        ));
        
        return true;
    }

    /**
     * Get post statistics
     */
    public function get_post_stats($post_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $post = $this->get_post($post_id);
        if (!$post) return false;
        
        $comments_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$table_prefix}comments WHERE post_id = %d AND status = 'approved'",
            $post_id
        ));
        
        return array(
            'views' => $post->view_count,
            'comments' => $comments_count,
            'shares' => 0 // TODO: Implement share tracking
        );
    }

    /**
     * Search posts
     */
    public function search_posts($query, $limit = 20) {
        return $this->get_posts(array(
            'search' => $query,
            'limit' => $limit
        ));
    }

    /**
     * Get posts count
     */
    public function get_posts_count($args = array()) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $where_conditions = array();
        $where_values = array();
        
        if (isset($args['status'])) {
            $where_conditions[] = "status = %s";
            $where_values[] = $args['status'];
        }
        
        if (isset($args['category_id'])) {
            $where_conditions[] = "category_id = %d";
            $where_values[] = $args['category_id'];
        }
        
        if (isset($args['is_breaking'])) {
            $where_conditions[] = "is_breaking = %d";
            $where_values[] = $args['is_breaking'];
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        $sql = "SELECT COUNT(*) FROM {$table_prefix}posts {$where_clause}";
        
        if (!empty($where_values)) {
            return $wpdb->get_var($wpdb->prepare($sql, $where_values));
        } else {
            return $wpdb->get_var($sql);
        }
    }

    /**
     * Get categories
     */
    public function get_categories() {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->get_results(
            "SELECT * FROM {$table_prefix}categories WHERE is_active = 1 ORDER BY sort_order, name"
        );
    }

    /**
     * Get category by slug
     */
    public function get_category_by_slug($slug) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$table_prefix}categories WHERE slug = %s AND is_active = 1",
            $slug
        ));
    }
}
