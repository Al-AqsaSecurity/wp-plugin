<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for how to enqueue the admin-specific
 * stylesheet and JavaScript. Also manages admin pages, settings, and backend functionality.
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/admin
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_Admin {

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
	 * @param    string    $plugin_name       The name of this plugin.
	 * @param    string    $version           The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		wp_enqueue_style( 
			$this->plugin_name, 
			plugin_dir_url( __FILE__ ) . 'css/hybrid-news-live-admin.css', 
			array(), 
			$this->version, 
			'all' 
		);

		// Enqueue additional CSS for admin dashboard
		wp_enqueue_style( 
			$this->plugin_name . '-dashboard', 
			plugin_dir_url( __FILE__ ) . 'css/hybrid-news-live-dashboard.css', 
			array(), 
			$this->version, 
			'all' 
		);

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		wp_enqueue_script( 
			$this->plugin_name, 
			plugin_dir_url( __FILE__ ) . 'js/hybrid-news-live-admin.js', 
			array( 'jquery' ), 
			$this->version, 
			false 
		);

		// Enqueue chart libraries for analytics
		wp_enqueue_script( 
			$this->plugin_name . '-charts', 
			'https://cdn.jsdelivr.net/npm/chart.js', 
			array(), 
			'3.9.1', 
			false 
		);

		// Localize script for AJAX
		wp_localize_script( 
			$this->plugin_name, 
			'hybrid_news_live_admin_ajax', 
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'hybrid_news_live_admin_nonce' ),
				'strings'  => $this->get_localized_strings()
			)
		);

	}

	/**
	 * Add admin menu pages.
	 *
	 * @since    1.0.0
	 */
	public function add_admin_menu() {

		// Main menu page
		add_menu_page(
			__( 'Hybrid News Live', 'hybrid-news-live' ),
			__( 'Hybrid News', 'hybrid-news-live' ),
			'manage_options',
			'hybrid-news-live',
			array( $this, 'admin_dashboard_page' ),
			'dashicons-rss',
			30
		);

		// Dashboard submenu
		add_submenu_page(
			'hybrid-news-live',
			__( 'Dashboard', 'hybrid-news-live' ),
			__( 'Dashboard', 'hybrid-news-live' ),
			'manage_options',
			'hybrid-news-live',
			array( $this, 'admin_dashboard_page' )
		);

		// News management
		add_submenu_page(
			'hybrid-news-live',
			__( 'News Posts', 'hybrid-news-live' ),
			__( 'News Posts', 'hybrid-news-live' ),
			'edit_posts',
			'hybrid-news-posts',
			array( $this, 'admin_news_posts_page' )
		);

		// Live streams management
		add_submenu_page(
			'hybrid-news-live',
			__( 'Live Streams', 'hybrid-news-live' ),
			__( 'Live Streams', 'hybrid-news-live' ),
			'manage_options',
			'hybrid-news-streams',
			array( $this, 'admin_live_streams_page' )
		);

		// User submissions
		add_submenu_page(
			'hybrid-news-live',
			__( 'User Submissions', 'hybrid-news-live' ),
			__( 'Submissions', 'hybrid-news-live' ),
			'moderate_comments',
			'hybrid-news-submissions',
			array( $this, 'admin_submissions_page' )
		);

		// Comments management
		add_submenu_page(
			'hybrid-news-live',
			__( 'Comments', 'hybrid-news-live' ),
			__( 'Comments', 'hybrid-news-live' ),
			'moderate_comments',
			'hybrid-news-comments',
			array( $this, 'admin_comments_page' )
		);

		// Jobs management
		add_submenu_page(
			'hybrid-news-live',
			__( 'Jobs', 'hybrid-news-live' ),
			__( 'Jobs', 'hybrid-news-live' ),
			'edit_posts',
			'hybrid-news-jobs',
			array( $this, 'admin_jobs_page' )
		);

		// Campaigns management
		add_submenu_page(
			'hybrid-news-live',
			__( 'Campaigns', 'hybrid-news-live' ),
			__( 'Campaigns', 'hybrid-news-live' ),
			'manage_options',
			'hybrid-news-campaigns',
			array( $this, 'admin_campaigns_page' )
		);

		// Newsletter management
		add_submenu_page(
			'hybrid-news-live',
			__( 'Newsletter', 'hybrid-news-live' ),
			__( 'Newsletter', 'hybrid-news-live' ),
			'manage_options',
			'hybrid-news-newsletter',
			array( $this, 'admin_newsletter_page' )
		);

		// Analytics
		add_submenu_page(
			'hybrid-news-live',
			__( 'Analytics', 'hybrid-news-live' ),
			__( 'Analytics', 'hybrid-news-live' ),
			'manage_options',
			'hybrid-news-analytics',
			array( $this, 'admin_analytics_page' )
		);

		// Settings
		add_submenu_page(
			'hybrid-news-live',
			__( 'Settings', 'hybrid-news-live' ),
			__( 'Settings', 'hybrid-news-live' ),
			'manage_options',
			'hybrid-news-settings',
			array( $this, 'admin_settings_page' )
		);

	}

	/**
	 * Display the admin dashboard page.
	 *
	 * @since    1.0.0
	 */
	public function admin_dashboard_page() {
		global $wpdb;

		// Get statistics
		$stats = $this->get_dashboard_stats();

		include_once plugin_dir_path( __FILE__ ) . '../templates/admin/dashboard.php';
	}

	/**
	 * Display the news posts management page.
	 *
	 * @since    1.0.0
	 */
	public function admin_news_posts_page() {
		global $wpdb;

		$action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
		$post_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

		switch ( $action ) {
			case 'edit':
				$this->edit_news_post( $post_id );
				break;
			case 'delete':
				$this->delete_news_post( $post_id );
				break;
			case 'add':
				$this->add_news_post();
				break;
			default:
				$this->list_news_posts();
				break;
		}
	}

	/**
	 * Display the live streams management page.
	 *
	 * @since    1.0.0
	 */
	public function admin_live_streams_page() {
		global $wpdb;

		$action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
		$stream_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

		switch ( $action ) {
			case 'edit':
				$this->edit_live_stream( $stream_id );
				break;
			case 'delete':
				$this->delete_live_stream( $stream_id );
				break;
			case 'add':
				$this->add_live_stream();
				break;
			default:
				$this->list_live_streams();
				break;
		}
	}

	/**
	 * Display the user submissions page.
	 *
	 * @since    1.0.0
	 */
	public function admin_submissions_page() {
		global $wpdb;

		$action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
		$submission_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

		switch ( $action ) {
			case 'approve':
				$this->approve_submission( $submission_id );
				break;
			case 'reject':
				$this->reject_submission( $submission_id );
				break;
			case 'view':
				$this->view_submission( $submission_id );
				break;
			default:
				$this->list_submissions();
				break;
		}
	}

	/**
	 * Display the comments management page.
	 *
	 * @since    1.0.0
	 */
	public function admin_comments_page() {
		global $wpdb;

		$action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
		$comment_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

		switch ( $action ) {
			case 'approve':
				$this->approve_comment( $comment_id );
				break;
			case 'reject':
				$this->reject_comment( $comment_id );
				break;
			case 'delete':
				$this->delete_comment( $comment_id );
				break;
			default:
				$this->list_comments();
				break;
		}
	}

	/**
	 * Display the jobs management page.
	 *
	 * @since    1.0.0
	 */
	public function admin_jobs_page() {
		global $wpdb;

		$action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
		$job_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

		switch ( $action ) {
			case 'edit':
				$this->edit_job( $job_id );
				break;
			case 'delete':
				$this->delete_job( $job_id );
				break;
			case 'add':
				$this->add_job();
				break;
			default:
				$this->list_jobs();
				break;
		}
	}

	/**
	 * Display the campaigns management page.
	 *
	 * @since    1.0.0
	 */
	public function admin_campaigns_page() {
		global $wpdb;

		$action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
		$campaign_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

		switch ( $action ) {
			case 'edit':
				$this->edit_campaign( $campaign_id );
				break;
			case 'delete':
				$this->delete_campaign( $campaign_id );
				break;
			case 'add':
				$this->add_campaign();
				break;
			default:
				$this->list_campaigns();
				break;
		}
	}

	/**
	 * Display the newsletter management page.
	 *
	 * @since    1.0.0
	 */
	public function admin_newsletter_page() {
		global $wpdb;

		$action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';

		switch ( $action ) {
			case 'send':
				$this->send_newsletter();
				break;
			case 'export':
				$this->export_subscribers();
				break;
			default:
				$this->list_newsletter_subscribers();
				break;
		}
	}

	/**
	 * Display the analytics page.
	 *
	 * @since    1.0.0
	 */
	public function admin_analytics_page() {
		$analytics_data = $this->get_analytics_data();
		include_once plugin_dir_path( __FILE__ ) . '../templates/admin/analytics.php';
	}

	/**
	 * Display the settings page.
	 *
	 * @since    1.0.0
	 */
	public function admin_settings_page() {
		if ( isset( $_POST['submit'] ) && wp_verify_nonce( $_POST['hybrid_news_live_nonce'], 'hybrid_news_live_settings' ) ) {
			$this->save_settings();
		}

		$settings = $this->get_plugin_settings();
		include_once plugin_dir_path( __FILE__ ) . '../templates/admin/settings.php';
	}

	/**
	 * Get dashboard statistics.
	 *
	 * @since    1.0.0
	 * @return   array    Dashboard statistics.
	 */
	private function get_dashboard_stats() {
		global $wpdb;

		$table_prefix = $wpdb->prefix;

		$stats = array(
			'total_posts' => $wpdb->get_var( "SELECT COUNT(*) FROM {$table_prefix}posts WHERE status = 'published'" ),
			'total_streams' => $wpdb->get_var( "SELECT COUNT(*) FROM {$table_prefix}live_streams" ),
			'total_comments' => $wpdb->get_var( "SELECT COUNT(*) FROM {$table_prefix}comments WHERE status = 'approved'" ),
			'total_submissions' => $wpdb->get_var( "SELECT COUNT(*) FROM {$table_prefix}user_submissions WHERE approval_status = 'pending'" ),
			'total_jobs' => $wpdb->get_var( "SELECT COUNT(*) FROM {$table_prefix}jobs WHERE status = 'active'" ),
			'total_campaigns' => $wpdb->get_var( "SELECT COUNT(*) FROM {$table_prefix}campaigns WHERE status = 'active'" ),
			'total_subscribers' => $wpdb->get_var( "SELECT COUNT(*) FROM {$table_prefix}newsletter WHERE status = 'active'" ),
			'recent_posts' => $wpdb->get_results( "SELECT * FROM {$table_prefix}posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 5" ),
			'recent_comments' => $wpdb->get_results( "SELECT * FROM {$table_prefix}comments WHERE status = 'approved' ORDER BY created_at DESC LIMIT 5" ),
			'pending_submissions' => $wpdb->get_results( "SELECT * FROM {$table_prefix}user_submissions WHERE approval_status = 'pending' ORDER BY submitted_at DESC LIMIT 5" ),
		);

		return $stats;
	}

	/**
	 * Get analytics data for charts and reports.
	 *
	 * @since    1.0.0
	 * @return   array    Analytics data.
	 */
	private function get_analytics_data() {
		global $wpdb;

		$table_prefix = $wpdb->prefix;

		// Get data for the last 30 days
		$thirty_days_ago = date( 'Y-m-d', strtotime( '-30 days' ) );

		$analytics = array(
			'posts_by_day' => $wpdb->get_results( "
				SELECT DATE(created_at) as date, COUNT(*) as count 
				FROM {$table_prefix}posts 
				WHERE created_at >= '{$thirty_days_ago}' 
				GROUP BY DATE(created_at) 
				ORDER BY date
			" ),
			'views_by_day' => $wpdb->get_results( "
				SELECT DATE(created_at) as date, SUM(view_count) as views 
				FROM {$table_prefix}posts 
				WHERE created_at >= '{$thirty_days_ago}' 
				GROUP BY DATE(created_at) 
				ORDER BY date
			" ),
			'top_categories' => $wpdb->get_results( "
				SELECT category, COUNT(*) as count 
				FROM {$table_prefix}posts 
				WHERE category IS NOT NULL AND category != '' 
				GROUP BY category 
				ORDER BY count DESC 
				LIMIT 10
			" ),
			'most_viewed_posts' => $wpdb->get_results( "
				SELECT title, view_count, like_count, created_at 
				FROM {$table_prefix}posts 
				WHERE status = 'published' 
				ORDER BY view_count DESC 
				LIMIT 10
			" ),
			'most_liked_posts' => $wpdb->get_results( "
				SELECT title, view_count, like_count, created_at 
				FROM {$table_prefix}posts 
				WHERE status = 'published' 
				ORDER BY like_count DESC 
				LIMIT 10
			" ),
			'stream_analytics' => $wpdb->get_results( "
				SELECT title, viewer_count, start_time, end_time 
				FROM {$table_prefix}live_streams 
				ORDER BY viewer_count DESC 
				LIMIT 10
			" ),
		);

		return $analytics;
	}

	/**
	 * Get plugin settings.
	 *
	 * @since    1.0.0
	 * @return   array    Plugin settings.
	 */
	private function get_plugin_settings() {
		$default_settings = array(
			'enable_submissions' => true,
			'enable_comments' => true,
			'enable_likes' => true,
			'enable_newsletter' => true,
			'require_login' => false,
			'moderate_submissions' => true,
			'moderate_comments' => true,
			'enable_notifications' => true,
			'notification_email' => get_option( 'admin_email' ),
			'posts_per_page' => 10,
			'enable_caching' => true,
			'cache_duration' => 3600,
			'enable_seo' => true,
			'enable_social_sharing' => true,
			'google_analytics_id' => '',
			'facebook_app_id' => '',
			'twitter_handle' => '',
			'enable_rtl' => false,
			'default_language' => 'en_US',
			'date_format' => 'F j, Y',
			'time_format' => 'g:i A',
		);

		$saved_settings = get_option( 'hybrid_news_live_settings', array() );
		return wp_parse_args( $saved_settings, $default_settings );
	}

	/**
	 * Save plugin settings.
	 *
	 * @since    1.0.0
	 */
	private function save_settings() {
		$settings = array();

		// Sanitize and save each setting
		$settings['enable_submissions'] = isset( $_POST['enable_submissions'] ) ? true : false;
		$settings['enable_comments'] = isset( $_POST['enable_comments'] ) ? true : false;
		$settings['enable_likes'] = isset( $_POST['enable_likes'] ) ? true : false;
		$settings['enable_newsletter'] = isset( $_POST['enable_newsletter'] ) ? true : false;
		$settings['require_login'] = isset( $_POST['require_login'] ) ? true : false;
		$settings['moderate_submissions'] = isset( $_POST['moderate_submissions'] ) ? true : false;
		$settings['moderate_comments'] = isset( $_POST['moderate_comments'] ) ? true : false;
		$settings['enable_notifications'] = isset( $_POST['enable_notifications'] ) ? true : false;
		$settings['notification_email'] = sanitize_email( $_POST['notification_email'] ?? '' );
		$settings['posts_per_page'] = intval( $_POST['posts_per_page'] ?? 10 );
		$settings['enable_caching'] = isset( $_POST['enable_caching'] ) ? true : false;
		$settings['cache_duration'] = intval( $_POST['cache_duration'] ?? 3600 );
		$settings['enable_seo'] = isset( $_POST['enable_seo'] ) ? true : false;
		$settings['enable_social_sharing'] = isset( $_POST['enable_social_sharing'] ) ? true : false;
		$settings['google_analytics_id'] = sanitize_text_field( $_POST['google_analytics_id'] ?? '' );
		$settings['facebook_app_id'] = sanitize_text_field( $_POST['facebook_app_id'] ?? '' );
		$settings['twitter_handle'] = sanitize_text_field( $_POST['twitter_handle'] ?? '' );
		$settings['enable_rtl'] = isset( $_POST['enable_rtl'] ) ? true : false;
		$settings['default_language'] = sanitize_text_field( $_POST['default_language'] ?? 'en_US' );
		$settings['date_format'] = sanitize_text_field( $_POST['date_format'] ?? 'F j, Y' );
		$settings['time_format'] = sanitize_text_field( $_POST['time_format'] ?? 'g:i A' );

		update_option( 'hybrid_news_live_settings', $settings );

		// Add success message
		add_action( 'admin_notices', function() {
			echo '<div class="notice notice-success is-dismissible"><p>' . __( 'Settings saved successfully!', 'hybrid-news-live' ) . '</p></div>';
		});
	}

	/**
	 * Get localized strings for JavaScript.
	 *
	 * @since    1.0.0
	 * @return   array    Localized strings.
	 */
	private function get_localized_strings() {
		return array(
			'confirm_delete' => __( 'Are you sure you want to delete this item?', 'hybrid-news-live' ),
			'confirm_approve' => __( 'Are you sure you want to approve this item?', 'hybrid-news-live' ),
			'confirm_reject' => __( 'Are you sure you want to reject this item?', 'hybrid-news-live' ),
			'loading' => __( 'Loading...', 'hybrid-news-live' ),
			'error' => __( 'An error occurred. Please try again.', 'hybrid-news-live' ),
			'success' => __( 'Operation completed successfully.', 'hybrid-news-live' ),
			'no_items' => __( 'No items found.', 'hybrid-news-live' ),
			'search_placeholder' => __( 'Search...', 'hybrid-news-live' ),
		);
	}

	/**
	 * Handle AJAX requests for admin actions.
	 *
	 * @since    1.0.0
	 */
	public function handle_admin_ajax() {
		// Verify nonce
		if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'hybrid_news_live_admin_nonce' ) ) {
			wp_die( __( 'Security check failed.', 'hybrid-news-live' ) );
		}

		$action = sanitize_text_field( $_POST['admin_action'] ?? '' );

		switch ( $action ) {
			case 'quick_approve_submission':
				$this->ajax_quick_approve_submission();
				break;
			case 'quick_reject_submission':
				$this->ajax_quick_reject_submission();
				break;
			case 'bulk_action':
				$this->ajax_bulk_action();
				break;
			case 'get_analytics_data':
				$this->ajax_get_analytics_data();
				break;
			default:
				wp_send_json_error( __( 'Invalid action.', 'hybrid-news-live' ) );
		}
	}

	/**
	 * AJAX handler for quick approval of submissions.
	 *
	 * @since    1.0.0
	 */
	private function ajax_quick_approve_submission() {
		$submission_id = intval( $_POST['submission_id'] ?? 0 );
		
		if ( $submission_id && current_user_can( 'moderate_comments' ) ) {
			global $wpdb;
			$table_prefix = $wpdb->prefix;
			
			$result = $wpdb->update(
				$table_prefix . 'user_submissions',
				array(
					'approval_status' => 'approved',
					'reviewed_at' => current_time( 'mysql' ),
					'reviewed_by' => get_current_user_id()
				),
				array( 'id' => $submission_id ),
				array( '%s', '%s', '%d' ),
				array( '%d' )
			);

			if ( $result !== false ) {
				wp_send_json_success( __( 'Submission approved successfully.', 'hybrid-news-live' ) );
			} else {
				wp_send_json_error( __( 'Failed to approve submission.', 'hybrid-news-live' ) );
			}
		} else {
			wp_send_json_error( __( 'Permission denied.', 'hybrid-news-live' ) );
		}
	}

	/**
	 * AJAX handler for quick rejection of submissions.
	 *
	 * @since    1.0.0
	 */
	private function ajax_quick_reject_submission() {
		$submission_id = intval( $_POST['submission_id'] ?? 0 );
		$reason = sanitize_textarea_field( $_POST['reason'] ?? '' );
		
		if ( $submission_id && current_user_can( 'moderate_comments' ) ) {
			global $wpdb;
			$table_prefix = $wpdb->prefix;
			
			$result = $wpdb->update(
				$table_prefix . 'user_submissions',
				array(
					'approval_status' => 'rejected',
					'reviewed_at' => current_time( 'mysql' ),
					'reviewed_by' => get_current_user_id(),
					'admin_notes' => $reason
				),
				array( 'id' => $submission_id ),
				array( '%s', '%s', '%d', '%s' ),
				array( '%d' )
			);

			if ( $result !== false ) {
				wp_send_json_success( __( 'Submission rejected successfully.', 'hybrid-news-live' ) );
			} else {
				wp_send_json_error( __( 'Failed to reject submission.', 'hybrid-news-live' ) );
			}
		} else {
			wp_send_json_error( __( 'Permission denied.', 'hybrid-news-live' ) );
		}
	}

	/**
	 * AJAX handler for bulk actions.
	 *
	 * @since    1.0.0
	 */
	private function ajax_bulk_action() {
		$bulk_action = sanitize_text_field( $_POST['bulk_action'] ?? '' );
		$item_ids = array_map( 'intval', $_POST['item_ids'] ?? array() );

		if ( empty( $item_ids ) ) {
			wp_send_json_error( __( 'No items selected.', 'hybrid-news-live' ) );
		}

		$results = array();
		foreach ( $item_ids as $item_id ) {
			switch ( $bulk_action ) {
				case 'approve':
					$results[] = $this->bulk_approve_item( $item_id );
					break;
				case 'reject':
					$results[] = $this->bulk_reject_item( $item_id );
					break;
				case 'delete':
					$results[] = $this->bulk_delete_item( $item_id );
					break;
			}
		}

		$success_count = array_sum( $results );
		$message = sprintf( 
			__( '%d items processed successfully.', 'hybrid-news-live' ), 
			$success_count 
		);

		wp_send_json_success( $message );
	}

	/**
	 * AJAX handler for getting analytics data.
	 *
	 * @since    1.0.0
	 */
	private function ajax_get_analytics_data() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Permission denied.', 'hybrid-news-live' ) );
		}

		$analytics_data = $this->get_analytics_data();
		wp_send_json_success( $analytics_data );
	}

	/**
	 * Add admin notice for plugin activation.
	 *
	 * @since    1.0.0
	 */
	public function admin_notices() {
		if ( isset( $_GET['page'] ) && strpos( $_GET['page'], 'hybrid-news' ) === 0 ) {
			$screen = get_current_screen();
			if ( $screen && $screen->parent_base === 'hybrid-news-live' ) {
				// Add contextual help
				$this->add_contextual_help( $screen );
			}
		}
	}

	/**
	 * Add contextual help tabs.
	 *
	 * @since    1.0.0
	 * @param    object    $screen    The current screen object.
	 */
	private function add_contextual_help( $screen ) {
		$screen->add_help_tab( array(
			'id'      => 'hybrid-news-overview',
			'title'   => __( 'Overview', 'hybrid-news-live' ),
			'content' => $this->get_help_content( 'overview' ),
		) );

		$screen->add_help_tab( array(
			'id'      => 'hybrid-news-shortcodes',
			'title'   => __( 'Shortcodes', 'hybrid-news-live' ),
			'content' => $this->get_help_content( 'shortcodes' ),
		) );

		$screen->set_help_sidebar( $this->get_help_sidebar() );
	}

	/**
	 * Get help content for contextual help tabs.
	 *
	 * @since    1.0.0
	 * @param    string    $tab    The help tab identifier.
	 * @return   string            The help content.
	 */
	private function get_help_content( $tab ) {
		switch ( $tab ) {
			case 'overview':
				return '<p>' . __( 'Hybrid News Live is a comprehensive news portal plugin for WordPress. It provides functionality for managing news posts, live streams, user submissions, comments, jobs, campaigns, and newsletters.', 'hybrid-news-live' ) . '</p>';
			case 'shortcodes':
				return '<p>' . __( 'Available shortcodes:', 'hybrid-news-live' ) . '</p>' .
					   '<ul>' .
					   '<li><code>[hybrid_news_calendar]</code> - ' . __( 'Display news calendar', 'hybrid-news-live' ) . '</li>' .
					   '<li><code>[hybrid_news_posts]</code> - ' . __( 'Display news posts', 'hybrid-news-live' ) . '</li>' .
					   '<li><code>[hybrid_news_live_streams]</code> - ' . __( 'Display live streams', 'hybrid-news-live' ) . '</li>' .
					   '<li><code>[hybrid_news_jobs]</code> - ' . __( 'Display job listings', 'hybrid-news-live' ) . '</li>' .
					   '<li><code>[hybrid_news_submission_form]</code> - ' . __( 'Display news submission form', 'hybrid-news-live' ) . '</li>' .
					   '</ul>';
			default:
				return '';
		}
	}

	/**
	 * Get help sidebar content.
	 *
	 * @since    1.0.0
	 * @return   string    The help sidebar content.
	 */
	private function get_help_sidebar() {
		return '<p><strong>' . __( 'For more information:', 'hybrid-news-live' ) . '</strong></p>' .
			   '<p><a href="https://example.com/documentation" target="_blank">' . __( 'Documentation', 'hybrid-news-live' ) . '</a></p>' .
			   '<p><a href="https://example.com/support" target="_blank">' . __( 'Support Forum', 'hybrid-news-live' ) . '</a></p>';
	}

}
