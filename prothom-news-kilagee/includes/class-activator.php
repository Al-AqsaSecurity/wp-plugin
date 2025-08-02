<?php

/**
 * Fired during plugin activation
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_Activator {

    /**
     * Short Description. (use period)
     *
     * Long Description.
     *
     * @since    1.0.0
     */
    public static function activate() {
        self::create_tables();
        self::create_custom_pages();
        self::setup_user_roles();
    }

    /**
     * Create database tables
     */
    private static function create_tables() {
        global $wpdb;
        
        $table_prefix = $wpdb->prefix;
        $charset_collate = $wpdb->get_charset_collate();

        // Posts table (with category column and integrated media fields)
        $sql_news_posts = "CREATE TABLE {$table_prefix}hybrid_news_posts (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            title varchar(500) NOT NULL,
            slug varchar(500) NOT NULL,
            content longtext,
            excerpt text,
            category varchar(100),
            category_id bigint(20),
            author_name varchar(255),
            location varchar(255),
            tags text,
            status varchar(20) DEFAULT 'published',
            is_featured tinyint(1) DEFAULT 0,
            is_breaking tinyint(1) DEFAULT 0,
            priority int(11) DEFAULT 0,
            view_count bigint(20) DEFAULT 0,
            like_count bigint(20) DEFAULT 0,
            share_count bigint(20) DEFAULT 0,
            featured_image varchar(500),
            media_url varchar(500),
            media_type varchar(50),
            media_placement varchar(20) DEFAULT 'top',
            source_url varchar(500),
            remark text,
            publish_time datetime,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY slug (slug),
            KEY category (category),
            KEY category_id (category_id),
            KEY status (status),
            KEY is_featured (is_featured),
            KEY is_breaking (is_breaking),
            KEY publish_time (publish_time),
            KEY view_count (view_count),
            KEY like_count (like_count)
        ) $charset_collate;";

        // Media table (integrated with posts)
        $sql_news_media = "CREATE TABLE {$table_prefix}hybrid_news_media (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            post_id bigint(20),
            file_url varchar(500) NOT NULL,
            file_type varchar(50),
            file_size bigint(20),
            alt_text varchar(255),
            caption text,
            upload_date datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY post_id (post_id),
            KEY file_type (file_type)
        ) $charset_collate;";

        // Categories table (referenced by posts and shortcodes)
        $sql_categories = "CREATE TABLE {$table_prefix}hybrid_news_categories (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            slug varchar(255) NOT NULL,
            description text,
            color varchar(7) DEFAULT '#000000',
            sort_order int(11) DEFAULT 0,
            is_active tinyint(1) DEFAULT 1,
            parent_id bigint(20) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY slug (slug),
            KEY is_active (is_active),
            KEY sort_order (sort_order),
            KEY parent_id (parent_id)
        ) $charset_collate;";

        // Live streams table (with creator_name and tags)
        $sql_live_streams = "CREATE TABLE {$table_prefix}hybrid_news_live_streams (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            title varchar(255) NOT NULL,
            description text,
            stream_url varchar(500),
            thumbnail varchar(500),
            creator_name varchar(255),
            tags text,
            status varchar(20) DEFAULT 'scheduled',
            is_featured tinyint(1) DEFAULT 0,
            viewer_count bigint(20) DEFAULT 0,
            start_time datetime,
            end_time datetime,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY status (status),
            KEY is_featured (is_featured),
            KEY start_time (start_time),
            KEY creator_name (creator_name)
        ) $charset_collate;";

        // Comments table (with engagement tracking)
        $sql_comments = "CREATE TABLE {$table_prefix}hybrid_news_comments (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            post_id bigint(20) NOT NULL,
            user_id bigint(20),
            author_name varchar(255),
            author_email varchar(255),
            content text NOT NULL,
            like_count bigint(20) DEFAULT 0,
            reply_to bigint(20) DEFAULT 0,
            status varchar(20) DEFAULT 'approved',
            ip_address varchar(45),
            user_agent text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY post_id (post_id),
            KEY user_id (user_id),
            KEY status (status),
            KEY reply_to (reply_to),
            KEY like_count (like_count)
        ) $charset_collate;";

        // Jobs table
        $sql_jobs = "CREATE TABLE {$table_prefix}hybrid_news_jobs (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            title varchar(255) NOT NULL,
            company varchar(255),
            location varchar(255),
            job_type varchar(50),
            salary_range varchar(100),
            deadline date,
            details text,
            requirements text,
            contact_info text,
            status varchar(20) DEFAULT 'active',
            posted_by varchar(100),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY status (status),
            KEY deadline (deadline),
            KEY location (location)
        ) $charset_collate;";

        // Campaigns table
        $sql_campaigns = "CREATE TABLE {$table_prefix}hybrid_news_campaigns (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            description text,
            image varchar(500),
            url varchar(500),
            start_date date,
            end_date date,
            status varchar(20) DEFAULT 'active',
            click_count bigint(20) DEFAULT 0,
            created_by varchar(100),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY status (status),
            KEY start_date (start_date),
            KEY end_date (end_date)
        ) $charset_collate;";

        // User submissions table
        $sql_submissions = "CREATE TABLE {$table_prefix}hybrid_news_user_submissions (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20),
            title varchar(255) NOT NULL,
            content text,
            media_url varchar(500),
            media_type varchar(20),
            category varchar(100),
            location varchar(255),
            contact_info varchar(255),
            approval_status varchar(20) DEFAULT 'pending',
            admin_notes text,
            submitted_at datetime DEFAULT CURRENT_TIMESTAMP,
            reviewed_at datetime,
            reviewed_by bigint(20),
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY approval_status (approval_status),
            KEY submitted_at (submitted_at),
            KEY category (category)
        ) $charset_collate;";

        // Newsletter subscribers table
        $sql_newsletter = "CREATE TABLE {$table_prefix}hybrid_news_newsletter (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            email varchar(255) NOT NULL,
            name varchar(255),
            status varchar(20) DEFAULT 'active',
            preferences text,
            subscribed_at datetime DEFAULT CURRENT_TIMESTAMP,
            unsubscribed_at datetime,
            PRIMARY KEY (id),
            UNIQUE KEY email (email),
            KEY status (status)
        ) $charset_collate;";

        // Highlights table (for live stream highlights)
        $sql_highlights = "CREATE TABLE {$table_prefix}hybrid_news_highlights (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            post_id bigint(20),
            stream_id bigint(20),
            title varchar(255) NOT NULL,
            content text,
            timestamp_start varchar(20),
            timestamp_end varchar(20),
            priority int(11) DEFAULT 1,
            is_active tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY post_id (post_id),
            KEY stream_id (stream_id),
            KEY is_active (is_active),
            KEY priority (priority)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        
        // Execute table creation queries (10 tables)
        dbDelta($sql_news_posts);
        dbDelta($sql_news_media);
        dbDelta($sql_categories);
        dbDelta($sql_live_streams);
        dbDelta($sql_comments);
        dbDelta($sql_jobs);
        dbDelta($sql_campaigns);
        dbDelta($sql_submissions);
        dbDelta($sql_newsletter);
        dbDelta($sql_highlights);
    }

    /**
     * Create custom pages for frontend functionality
     */
    private static function create_custom_pages() {
        // Create news submission page
        $submission_page = array(
            'post_title'    => 'Submit News',
            'post_content'  => '[hybrid_news_submission_form]',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_slug'     => 'submit-news'
        );
        
        // Create live streams page
        $streams_page = array(
            'post_title'    => 'Live Streams',
            'post_content'  => '[hybrid_news_live_streams]',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_slug'     => 'live-streams'
        );
        
        // Create jobs page
        $jobs_page = array(
            'post_title'    => 'Jobs',
            'post_content'  => '[hybrid_news_jobs]',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_slug'     => 'jobs'
        );

        if (!get_page_by_path('submit-news')) {
            wp_insert_post($submission_page);
        }
        if (!get_page_by_path('live-streams')) {
            wp_insert_post($streams_page);
        }
        if (!get_page_by_path('jobs')) {
            wp_insert_post($jobs_page);
        }
    }

    /**
     * Setup custom user roles and capabilities
     */
    private static function setup_user_roles() {
        // Add custom capabilities to existing roles
        $editor = get_role('editor');
        if ($editor) {
            $editor->add_cap('manage_news_submissions');
            $editor->add_cap('manage_live_streams');
            $editor->add_cap('moderate_comments');
        }

        $author = get_role('author');
        if ($author) {
            $author->add_cap('submit_news');
            $author->add_cap('create_live_streams');
        }

        // Add capabilities to subscribers
        $subscriber = get_role('subscriber');
        if ($subscriber) {
            $subscriber->add_cap('submit_news');
            $subscriber->add_cap('comment_on_news');
        }
    }
}
