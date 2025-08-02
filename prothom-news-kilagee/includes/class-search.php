<?php

/**
 * The search functionality of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 */

/**
 * The search functionality of the plugin.
 *
 * Defines advanced search capabilities for news posts, live streams, and other content.
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_Search {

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
     * Initialize search functionality
     */
    public function init() {
        // AJAX search endpoints
        add_action('wp_ajax_advanced_search', array($this, 'handle_advanced_search'));
        add_action('wp_ajax_nopriv_advanced_search', array($this, 'handle_advanced_search'));
        add_action('wp_ajax_search_suggestions', array($this, 'handle_search_suggestions'));
        add_action('wp_ajax_nopriv_search_suggestions', array($this, 'handle_search_suggestions'));
        add_action('wp_ajax_filter_posts', array($this, 'handle_filter_posts'));
        add_action('wp_ajax_nopriv_filter_posts', array($this, 'handle_filter_posts'));
    }

    /**
     * Handle advanced search with multiple criteria
     */
    public function handle_advanced_search() {
        try {
            global $wpdb;
            
            // Get search parameters
            $query = sanitize_text_field($_POST['query'] ?? '');
            $category = sanitize_text_field($_POST['category'] ?? '');
            $date_from = sanitize_text_field($_POST['date_from'] ?? '');
            $date_to = sanitize_text_field($_POST['date_to'] ?? '');
            $author = sanitize_text_field($_POST['author'] ?? '');
            $location = sanitize_text_field($_POST['location'] ?? '');
            $sort_by = sanitize_text_field($_POST['sort_by'] ?? 'created_at');
            $sort_order = sanitize_text_field($_POST['sort_order'] ?? 'DESC');
            $page = intval($_POST['page'] ?? 1);
            $per_page = intval($_POST['per_page'] ?? 12);
            $content_type = sanitize_text_field($_POST['content_type'] ?? 'posts');

            // Validate sort parameters
            $allowed_sort_by = array('created_at', 'title', 'view_count', 'like_count', 'publish_time');
            if (!in_array($sort_by, $allowed_sort_by)) {
                $sort_by = 'created_at';
            }

            $sort_order = in_array(strtoupper($sort_order), array('ASC', 'DESC')) ? strtoupper($sort_order) : 'DESC';

            $offset = ($page - 1) * $per_page;

            // Build search based on content type
            switch ($content_type) {
                case 'live_streams':
                    $results = $this->search_live_streams($query, $category, $date_from, $date_to, $sort_by, $sort_order, $per_page, $offset);
                    break;
                case 'jobs':
                    $results = $this->search_jobs($query, $location, $date_from, $date_to, $sort_by, $sort_order, $per_page, $offset);
                    break;
                default:
                    $results = $this->search_posts($query, $category, $date_from, $date_to, $author, $location, $sort_by, $sort_order, $per_page, $offset);
                    break;
            }

            wp_send_json_success($results);

        } catch (Exception $e) {
            error_log('Advanced search error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while searching.');
        }
    }

    /**
     * Search posts with advanced criteria
     */
    private function search_posts($query, $category, $date_from, $date_to, $author, $location, $sort_by, $sort_order, $per_page, $offset) {
        global $wpdb;
        
        $where_conditions = array("status = 'published'");
        $params = array();

        // Text search
        if (!empty($query)) {
            $where_conditions[] = "(title LIKE %s OR content LIKE %s OR tags LIKE %s)";
            $search_term = "%{$query}%";
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
        }

        // Category filter
        if (!empty($category)) {
            $where_conditions[] = "category = %s";
            $params[] = $category;
        }

        // Date range filter
        if (!empty($date_from)) {
            $where_conditions[] = "DATE(publish_time) >= %s";
            $params[] = $date_from;
        }
        if (!empty($date_to)) {
            $where_conditions[] = "DATE(publish_time) <= %s";
            $params[] = $date_to;
        }

        // Author filter
        if (!empty($author)) {
            $where_conditions[] = "author_name LIKE %s";
            $params[] = "%{$author}%";
        }

        // Location filter
        if (!empty($location)) {
            $where_conditions[] = "location LIKE %s";
            $params[] = "%{$location}%";
        }

        $where_clause = implode(' AND ', $where_conditions);

        // Get total count
        $count_query = "SELECT COUNT(*) FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE {$where_clause}";
        $total = $wpdb->get_var($wpdb->prepare($count_query, $params));

        // Get posts
        $posts_query = "SELECT * FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE {$where_clause} ORDER BY {$sort_by} {$sort_order} LIMIT %d OFFSET %d";
        $params[] = $per_page;
        $params[] = $offset;
        
        $posts = $wpdb->get_results($wpdb->prepare($posts_query, $params));

        // Enhance posts with additional data
        foreach ($posts as &$post) {
            // Get media for post
            $media = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "media WHERE post_id = %d",
                $post->id
            ));
            $post->media = $media;

            // Format dates
            $post->publish_time_formatted = $this->format_date($post->publish_time);
            $post->created_at_formatted = $this->format_date($post->created_at);
        }

        return array(
            'posts' => $posts,
            'total' => $total,
            'page' => intval($_POST['page'] ?? 1),
            'per_page' => $per_page,
            'total_pages' => ceil($total / $per_page),
            'content_type' => 'posts'
        );
    }

    /**
     * Search live streams
     */
    private function search_live_streams($query, $category, $date_from, $date_to, $sort_by, $sort_order, $per_page, $offset) {
        global $wpdb;
        
        $where_conditions = array("1=1");
        $params = array();

        // Text search
        if (!empty($query)) {
            $where_conditions[] = "(title LIKE %s OR description LIKE %s OR tags LIKE %s)";
            $search_term = "%{$query}%";
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
        }

        // Date range filter
        if (!empty($date_from)) {
            $where_conditions[] = "DATE(start_time) >= %s";
            $params[] = $date_from;
        }
        if (!empty($date_to)) {
            $where_conditions[] = "DATE(start_time) <= %s";
            $params[] = $date_to;
        }

        $where_clause = implode(' AND ', $where_conditions);

        // Adjust sort_by for live streams table
        $stream_sort_fields = array('created_at', 'title', 'viewer_count', 'start_time');
        if (!in_array($sort_by, $stream_sort_fields)) {
            $sort_by = 'start_time';
        }

        // Get total count
        $count_query = "SELECT COUNT(*) FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "live_streams WHERE {$where_clause}";
        $total = $wpdb->get_var($wpdb->prepare($count_query, $params));

        // Get streams
        $streams_query = "SELECT * FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "live_streams WHERE {$where_clause} ORDER BY {$sort_by} {$sort_order} LIMIT %d OFFSET %d";
        $params[] = $per_page;
        $params[] = $offset;
        
        $streams = $wpdb->get_results($wpdb->prepare($streams_query, $params));

        // Format dates for streams
        foreach ($streams as &$stream) {
            $stream->start_time_formatted = $this->format_date($stream->start_time);
            $stream->end_time_formatted = $this->format_date($stream->end_time);
        }

        return array(
            'streams' => $streams,
            'total' => $total,
            'page' => intval($_POST['page'] ?? 1),
            'per_page' => $per_page,
            'total_pages' => ceil($total / $per_page),
            'content_type' => 'live_streams'
        );
    }

    /**
     * Search jobs
     */
    private function search_jobs($query, $location, $date_from, $date_to, $sort_by, $sort_order, $per_page, $offset) {
        global $wpdb;
        
        $where_conditions = array("status = 'active'");
        $params = array();

        // Text search
        if (!empty($query)) {
            $where_conditions[] = "(title LIKE %s OR details LIKE %s OR company LIKE %s)";
            $search_term = "%{$query}%";
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
        }

        // Location filter
        if (!empty($location)) {
            $where_conditions[] = "location LIKE %s";
            $params[] = "%{$location}%";
        }

        // Date range filter (based on deadline)
        if (!empty($date_from)) {
            $where_conditions[] = "deadline >= %s";
            $params[] = $date_from;
        }
        if (!empty($date_to)) {
            $where_conditions[] = "deadline <= %s";
            $params[] = $date_to;
        }

        $where_clause = implode(' AND ', $where_conditions);

        // Adjust sort_by for jobs table
        $job_sort_fields = array('created_at', 'title', 'deadline', 'company');
        if (!in_array($sort_by, $job_sort_fields)) {
            $sort_by = 'created_at';
        }

        // Get total count
        $count_query = "SELECT COUNT(*) FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "jobs WHERE {$where_clause}";
        $total = $wpdb->get_var($wpdb->prepare($count_query, $params));

        // Get jobs
        $jobs_query = "SELECT * FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "jobs WHERE {$where_clause} ORDER BY {$sort_by} {$sort_order} LIMIT %d OFFSET %d";
        $params[] = $per_page;
        $params[] = $offset;
        
        $jobs = $wpdb->get_results($wpdb->prepare($jobs_query, $params));

        // Format dates for jobs
        foreach ($jobs as &$job) {
            $job->deadline_formatted = $this->format_date($job->deadline);
            $job->created_at_formatted = $this->format_date($job->created_at);
        }

        return array(
            'jobs' => $jobs,
            'total' => $total,
            'page' => intval($_POST['page'] ?? 1),
            'per_page' => $per_page,
            'total_pages' => ceil($total / $per_page),
            'content_type' => 'jobs'
        );
    }

    /**
     * Handle search suggestions (autocomplete)
     */
    public function handle_search_suggestions() {
        try {
            global $wpdb;
            
            $query = sanitize_text_field($_POST['query'] ?? '');
            $content_type = sanitize_text_field($_POST['content_type'] ?? 'posts');
            
            if (strlen($query) < 2) {
                wp_send_json_success(array('suggestions' => array()));
                return;
            }

            $suggestions = array();
            $search_term = "%{$query}%";

            switch ($content_type) {
                case 'live_streams':
                    $results = $wpdb->get_results($wpdb->prepare(
                        "SELECT title FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "live_streams WHERE title LIKE %s ORDER BY title LIMIT 10",
                        $search_term
                    ));
                    break;
                case 'jobs':
                    $results = $wpdb->get_results($wpdb->prepare(
                        "SELECT title FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "jobs WHERE title LIKE %s AND status = 'active' ORDER BY title LIMIT 10",
                        $search_term
                    ));
                    break;
                default:
                    $results = $wpdb->get_results($wpdb->prepare(
                        "SELECT title FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE title LIKE %s AND status = 'published' ORDER BY title LIMIT 10",
                        $search_term
                    ));
                    break;
            }

            foreach ($results as $result) {
                $suggestions[] = $result->title;
            }

            wp_send_json_success(array('suggestions' => $suggestions));

        } catch (Exception $e) {
            error_log('Search suggestions error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while getting suggestions.');
        }
    }

    /**
     * Handle filtering posts by category, date range, etc.
     */
    public function handle_filter_posts() {
        try {
            global $wpdb;
            
            $filters = array(
                'category' => sanitize_text_field($_POST['category'] ?? ''),
                'is_featured' => sanitize_text_field($_POST['is_featured'] ?? ''),
                'is_breaking' => sanitize_text_field($_POST['is_breaking'] ?? ''),
                'date_range' => sanitize_text_field($_POST['date_range'] ?? ''),
                'sort_by' => sanitize_text_field($_POST['sort_by'] ?? 'created_at'),
                'sort_order' => sanitize_text_field($_POST['sort_order'] ?? 'DESC')
            );
            
            $page = intval($_POST['page'] ?? 1);
            $per_page = intval($_POST['per_page'] ?? 12);
            $offset = ($page - 1) * $per_page;

            $where_conditions = array("status = 'published'");
            $params = array();

            // Apply filters
            if (!empty($filters['category'])) {
                $where_conditions[] = "category = %s";
                $params[] = $filters['category'];
            }

            if ($filters['is_featured'] === '1') {
                $where_conditions[] = "is_featured = 1";
            }

            if ($filters['is_breaking'] === '1') {
                $where_conditions[] = "is_breaking = 1";
            }

            // Date range filter
            if (!empty($filters['date_range'])) {
                switch ($filters['date_range']) {
                    case 'today':
                        $where_conditions[] = "DATE(publish_time) = CURDATE()";
                        break;
                    case 'yesterday':
                        $where_conditions[] = "DATE(publish_time) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
                        break;
                    case 'this_week':
                        $where_conditions[] = "YEARWEEK(publish_time) = YEARWEEK(NOW())";
                        break;
                    case 'this_month':
                        $where_conditions[] = "MONTH(publish_time) = MONTH(NOW()) AND YEAR(publish_time) = YEAR(NOW())";
                        break;
                }
            }

            $where_clause = implode(' AND ', $where_conditions);

            // Validate sort parameters
            $allowed_sort_by = array('created_at', 'title', 'view_count', 'like_count', 'publish_time');
            if (!in_array($filters['sort_by'], $allowed_sort_by)) {
                $filters['sort_by'] = 'created_at';
            }

            $sort_order = in_array(strtoupper($filters['sort_order']), array('ASC', 'DESC')) ? strtoupper($filters['sort_order']) : 'DESC';

            // Get total count
            $count_query = "SELECT COUNT(*) FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE {$where_clause}";
            $total = $wpdb->get_var($wpdb->prepare($count_query, $params));

            // Get posts
            $posts_query = "SELECT * FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE {$where_clause} ORDER BY {$filters['sort_by']} {$sort_order} LIMIT %d OFFSET %d";
            $params[] = $per_page;
            $params[] = $offset;
            
            $posts = $wpdb->get_results($wpdb->prepare($posts_query, $params));

            // Enhance posts with media
            foreach ($posts as &$post) {
                $media = $wpdb->get_results($wpdb->prepare(
                    "SELECT * FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "media WHERE post_id = %d",
                    $post->id
                ));
                $post->media = $media;
                $post->publish_time_formatted = $this->format_date($post->publish_time);
            }

            wp_send_json_success(array(
                'posts' => $posts,
                'total' => $total,
                'page' => $page,
                'per_page' => $per_page,
                'total_pages' => ceil($total / $per_page),
                'filters_applied' => $filters
            ));

        } catch (Exception $e) {
            error_log('Filter posts error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while filtering posts.');
        }
    }

    /**
     * Get available categories for filtering
     */
    public function get_categories() {
        global $wpdb;
        
        $categories = $wpdb->get_results(
            "SELECT DISTINCT category FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE status = 'published' AND category != '' ORDER BY category"
        );

        $category_list = array();
        foreach ($categories as $cat) {
            $category_list[] = $cat->category;
        }

        return $category_list;
    }

    /**
     * Get available locations for filtering
     */
    public function get_locations() {
        global $wpdb;
        
        $locations = $wpdb->get_results(
            "SELECT DISTINCT location FROM {$wpdb->prefix}" . HYBRID_NEWS_LIVE_DB_PREFIX . "posts WHERE status = 'published' AND location != '' ORDER BY location"
        );

        $location_list = array();
        foreach ($locations as $loc) {
            $location_list[] = $loc->location;
        }

        return $location_list;
    }

    /**
     * Format date for display
     */
    private function format_date($date) {
        if (empty($date)) {
            return '';
        }
        
        return date('F j, Y g:i A', strtotime($date));
    }

    /**
     * Get popular search terms
     */
    public function get_popular_searches() {
        // This could be implemented with a search tracking system
        // For now, return some common terms
        return array(
            'breaking news',
            'politics',
            'sports',
            'technology',
            'business',
            'health',
            'education',
            'entertainment'
        );
    }
}
