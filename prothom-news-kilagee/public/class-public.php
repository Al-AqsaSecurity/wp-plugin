<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for how to enqueue the public-facing
 * stylesheet and JavaScript. Also handles shortcodes and frontend displays.
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/public
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_Public {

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
	 * @param    string    $plugin_name       The name of the plugin.
	 * @param    string    $version           The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Initialize the public-facing functionality.
	 *
	 * @since    1.0.0
	 */
	public function init() {
		// Add any initialization logic here
		add_action('wp_ajax_hybrid_news_search', array($this, 'handle_public_ajax'));
		add_action('wp_ajax_nopriv_hybrid_news_search', array($this, 'handle_public_ajax'));
		add_filter('body_class', array($this, 'add_body_classes'));
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		wp_enqueue_style( 
			$this->plugin_name, 
			plugin_dir_url( __FILE__ ) . 'css/hybrid-news-live-public.css', 
			array(), 
			$this->version, 
			'all' 
		);

		// Enqueue Bootstrap CSS
		wp_enqueue_style(
			$this->plugin_name . '-bootstrap',
			'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
			array(),
			'5.3.0',
			'all'
		);

		// Enqueue Font Awesome for icons
		wp_enqueue_style(
			$this->plugin_name . '-fontawesome',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
			array(),
			'6.4.0',
			'all'
		);

		// Enqueue custom theme styles
		wp_enqueue_style(
			$this->plugin_name . '-theme',
			plugin_dir_url( __FILE__ ) . 'css/hybrid-news-live-theme.css',
			array( $this->plugin_name ),
			$this->version,
			'all'
		);

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		wp_enqueue_script( 
			$this->plugin_name, 
			plugin_dir_url( __FILE__ ) . 'js/hybrid-news-live-public.js', 
			array( 'jquery' ), 
			$this->version, 
			false 
		);

		// Enqueue Bootstrap JavaScript
		wp_enqueue_script(
			$this->plugin_name . '-bootstrap',
			'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js',
			array( 'jquery' ),
			'5.3.0',
			true
		);

		// Localize script for AJAX
		wp_localize_script( 
			$this->plugin_name, 
			'hybrid_news_live_ajax', 
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'hybrid_news_live_nonce' ),
				'strings'  => $this->get_localized_strings()
			)
		);

	}

	/**
	 * Register shortcodes.
	 *
	 * @since    1.0.0
	 */
	public function register_shortcodes() {
		add_shortcode( 'hybrid_news_calendar', array( $this, 'shortcode_news_calendar' ) );
		add_shortcode( 'hybrid_news_posts', array( $this, 'shortcode_news_posts' ) );
		add_shortcode( 'hybrid_news_live_streams', array( $this, 'shortcode_live_streams' ) );
		add_shortcode( 'hybrid_news_jobs', array( $this, 'shortcode_jobs' ) );
		add_shortcode( 'hybrid_news_submission_form', array( $this, 'shortcode_submission_form' ) );
		add_shortcode( 'hybrid_news_newsletter', array( $this, 'shortcode_newsletter' ) );
		add_shortcode( 'hybrid_news_search', array( $this, 'shortcode_search_form' ) );
		add_shortcode( 'hybrid_news_featured', array( $this, 'shortcode_featured_posts' ) );
		add_shortcode( 'hybrid_news_breaking', array( $this, 'shortcode_breaking_news' ) );
		add_shortcode( 'hybrid_news_categories', array( $this, 'shortcode_categories' ) );
	}

	/**
	 * News calendar shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The calendar HTML.
	 */
	public function shortcode_news_calendar( $atts ) {
		$atts = shortcode_atts( array(
			'month'     => date( 'n' ),
			'year'      => date( 'Y' ),
			'category'  => '',
			'limit'     => 100,
		), $atts, 'hybrid_news_calendar' );

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/calendar.php';
		return ob_get_clean();
	}

	/**
	 * News posts shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The posts HTML.
	 */
	public function shortcode_news_posts( $atts ) {
		$atts = shortcode_atts( array(
			'limit'         => 10,
			'category'      => '',
			'featured'      => '',
			'breaking'      => '',
			'layout'        => 'grid',
			'show_excerpt'  => 'true',
			'show_meta'     => 'true',
			'show_image'    => 'true',
			'order'         => 'DESC',
			'orderby'       => 'created_at',
		), $atts, 'hybrid_news_posts' );

		$posts = $this->get_news_posts( $atts );

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/posts.php';
		return ob_get_clean();
	}

	/**
	 * Live streams shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The streams HTML.
	 */
	public function shortcode_live_streams( $atts ) {
		$atts = shortcode_atts( array(
			'limit'      => 6,
			'status'     => 'live',
			'featured'   => '',
			'layout'     => 'grid',
		), $atts, 'hybrid_news_live_streams' );

		$streams = $this->get_live_streams( $atts );

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/live-streams.php';
		return ob_get_clean();
	}

	/**
	 * Jobs shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The jobs HTML.
	 */
	public function shortcode_jobs( $atts ) {
		$atts = shortcode_atts( array(
			'limit'      => 10,
			'location'   => '',
			'job_type'   => '',
			'company'    => '',
			'layout'     => 'list',
		), $atts, 'hybrid_news_jobs' );

		$jobs = $this->get_jobs( $atts );

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/jobs.php';
		return ob_get_clean();
	}

	/**
	 * Submission form shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The form HTML.
	 */
	public function shortcode_submission_form( $atts ) {
		$atts = shortcode_atts( array(
			'require_login' => 'false',
			'categories'    => '',
			'max_file_size' => '10MB',
		), $atts, 'hybrid_news_submission_form' );

		// Check if user needs to be logged in
		if ( $atts['require_login'] === 'true' && ! is_user_logged_in() ) {
			return '<p>' . __( 'You must be logged in to submit news.', 'hybrid-news-live' ) . ' <a href="' . wp_login_url( get_permalink() ) . '">' . __( 'Login here', 'hybrid-news-live' ) . '</a></p>';
		}

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/submission-form.php';
		return ob_get_clean();
	}

	/**
	 * Newsletter signup shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The newsletter form HTML.
	 */
	public function shortcode_newsletter( $atts ) {
		$atts = shortcode_atts( array(
			'title'       => __( 'Subscribe to our Newsletter', 'hybrid-news-live' ),
			'description' => __( 'Get the latest news delivered to your inbox.', 'hybrid-news-live' ),
			'layout'      => 'horizontal',
		), $atts, 'hybrid_news_newsletter' );

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/newsletter.php';
		return ob_get_clean();
	}

	/**
	 * Search form shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The search form HTML.
	 */
	public function shortcode_search_form( $atts ) {
		$atts = shortcode_atts( array(
			'placeholder' => __( 'Search news, streams, jobs...', 'hybrid-news-live' ),
			'categories'  => 'true',
			'locations'   => 'true',
			'date_filter' => 'true',
		), $atts, 'hybrid_news_search' );

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/search-form.php';
		return ob_get_clean();
	}

	/**
	 * Featured posts shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The featured posts HTML.
	 */
	public function shortcode_featured_posts( $atts ) {
		$atts = shortcode_atts( array(
			'limit'    => 5,
			'category' => '',
			'layout'   => 'carousel',
		), $atts, 'hybrid_news_featured' );

		$atts['featured'] = '1';
		$posts = $this->get_news_posts( $atts );

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/featured-posts.php';
		return ob_get_clean();
	}

	/**
	 * Breaking news shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The breaking news HTML.
	 */
	public function shortcode_breaking_news( $atts ) {
		$atts = shortcode_atts( array(
			'limit'   => 3,
			'layout'  => 'ticker',
			'speed'   => 'normal',
		), $atts, 'hybrid_news_breaking' );

		$atts['breaking'] = '1';
		$posts = $this->get_news_posts( $atts );

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/breaking-news.php';
		return ob_get_clean();
	}

	/**
	 * Categories shortcode.
	 *
	 * @since    1.0.0
	 * @param    array     $atts    Shortcode attributes.
	 * @return   string             The categories HTML.
	 */
	public function shortcode_categories( $atts ) {
		$atts = shortcode_atts( array(
			'layout'     => 'grid',
			'show_count' => 'true',
			'columns'    => '3',
		), $atts, 'hybrid_news_categories' );

		$categories = $this->get_categories();

		ob_start();
		include plugin_dir_path( __FILE__ ) . '../templates/public/categories.php';
		return ob_get_clean();
	}

	/**
	 * Get news posts based on parameters.
	 *
	 * @since    1.0.0
	 * @param    array     $args    Query arguments.
	 * @return   array              Array of post objects.
	 */
	private function get_news_posts( $args ) {
		global $wpdb;

		$table_prefix = $wpdb->prefix;
		$where_clauses = array( "status = 'published'" );
		$sql_params = array();

		// Category filter
		if ( ! empty( $args['category'] ) ) {
			$where_clauses[] = "category = %s";
			$sql_params[] = $args['category'];
		}

		// Featured filter
		if ( ! empty( $args['featured'] ) ) {
			$where_clauses[] = "is_featured = %d";
			$sql_params[] = intval( $args['featured'] );
		}

		// Breaking news filter
		if ( ! empty( $args['breaking'] ) ) {
			$where_clauses[] = "is_breaking = %d";
			$sql_params[] = intval( $args['breaking'] );
		}

		// Build query
		$where_sql = implode( ' AND ', $where_clauses );
		$order_by = sanitize_sql_orderby( $args['orderby'] ?? 'created_at' );
		$order = ( $args['order'] === 'ASC' ) ? 'ASC' : 'DESC';
		$limit = intval( $args['limit'] ?? 10 );

		$sql = "SELECT * FROM {$table_prefix}posts WHERE {$where_sql} ORDER BY {$order_by} {$order} LIMIT {$limit}";

		if ( ! empty( $sql_params ) ) {
			$prepared_sql = $wpdb->prepare( $sql, $sql_params );
			return $wpdb->get_results( $prepared_sql );
		} else {
			return $wpdb->get_results( $sql );
		}
	}

	/**
	 * Get live streams based on parameters.
	 *
	 * @since    1.0.0
	 * @param    array     $args    Query arguments.
	 * @return   array              Array of stream objects.
	 */
	private function get_live_streams( $args ) {
		global $wpdb;

		$table_prefix = $wpdb->prefix;
		$where_clauses = array();
		$sql_params = array();

		// Status filter
		if ( ! empty( $args['status'] ) ) {
			$where_clauses[] = "status = %s";
			$sql_params[] = $args['status'];
		}

		// Featured filter
		if ( ! empty( $args['featured'] ) ) {
			$where_clauses[] = "is_featured = %d";
			$sql_params[] = intval( $args['featured'] );
		}

		// Build query
		$where_sql = ! empty( $where_clauses ) ? 'WHERE ' . implode( ' AND ', $where_clauses ) : '';
		$limit = intval( $args['limit'] ?? 6 );

		$sql = "SELECT * FROM {$table_prefix}live_streams {$where_sql} ORDER BY start_time DESC LIMIT {$limit}";

		if ( ! empty( $sql_params ) ) {
			$prepared_sql = $wpdb->prepare( $sql, $sql_params );
			return $wpdb->get_results( $prepared_sql );
		} else {
			return $wpdb->get_results( $sql );
		}
	}

	/**
	 * Get jobs based on parameters.
	 *
	 * @since    1.0.0
	 * @param    array     $args    Query arguments.
	 * @return   array              Array of job objects.
	 */
	private function get_jobs( $args ) {
		global $wpdb;

		$table_prefix = $wpdb->prefix;
		$where_clauses = array( "status = 'active'" );
		$sql_params = array();

		// Location filter
		if ( ! empty( $args['location'] ) ) {
			$where_clauses[] = "location LIKE %s";
			$sql_params[] = '%' . $wpdb->esc_like( $args['location'] ) . '%';
		}

		// Job type filter
		if ( ! empty( $args['job_type'] ) ) {
			$where_clauses[] = "job_type = %s";
			$sql_params[] = $args['job_type'];
		}

		// Company filter
		if ( ! empty( $args['company'] ) ) {
			$where_clauses[] = "company LIKE %s";
			$sql_params[] = '%' . $wpdb->esc_like( $args['company'] ) . '%';
		}

		// Build query
		$where_sql = implode( ' AND ', $where_clauses );
		$limit = intval( $args['limit'] ?? 10 );

		$sql = "SELECT * FROM {$table_prefix}jobs WHERE {$where_sql} ORDER BY created_at DESC LIMIT {$limit}";

		if ( ! empty( $sql_params ) ) {
			$prepared_sql = $wpdb->prepare( $sql, $sql_params );
			return $wpdb->get_results( $prepared_sql );
		} else {
			return $wpdb->get_results( $sql );
		}
	}

	/**
	 * Get categories with post counts.
	 *
	 * @since    1.0.0
	 * @return   array    Array of categories.
	 */
	private function get_categories() {
		global $wpdb;

		$table_prefix = $wpdb->prefix;

		$sql = "SELECT category, COUNT(*) as post_count 
				FROM {$table_prefix}posts 
				WHERE status = 'published' AND category IS NOT NULL AND category != '' 
				GROUP BY category 
				ORDER BY post_count DESC";

		return $wpdb->get_results( $sql );
	}

	/**
	 * Handle AJAX requests for public actions.
	 *
	 * @since    1.0.0
	 */
	public function handle_public_ajax() {
		// Verify nonce
		if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'hybrid_news_live_nonce' ) ) {
			wp_die( __( 'Security check failed.', 'hybrid-news-live' ) );
		}

		$action = sanitize_text_field( $_POST['public_action'] ?? '' );

		switch ( $action ) {
			case 'load_more_posts':
				$this->ajax_load_more_posts();
				break;
			case 'like_post':
				$this->ajax_like_post();
				break;
			case 'submit_comment':
				$this->ajax_submit_comment();
				break;
			case 'subscribe_newsletter':
				$this->ajax_subscribe_newsletter();
				break;
			case 'search_content':
				$this->ajax_search_content();
				break;
			case 'get_calendar_posts':
				$this->ajax_get_calendar_posts();
				break;
			default:
				wp_send_json_error( __( 'Invalid action.', 'hybrid-news-live' ) );
		}
	}

	/**
	 * AJAX handler for loading more posts.
	 *
	 * @since    1.0.0
	 */
	private function ajax_load_more_posts() {
		$page = intval( $_POST['page'] ?? 1 );
		$limit = intval( $_POST['limit'] ?? 10 );
		$category = sanitize_text_field( $_POST['category'] ?? '' );
		$offset = ( $page - 1 ) * $limit;

		$args = array(
			'limit' => $limit,
			'category' => $category,
			'offset' => $offset
		);

		$posts = $this->get_news_posts( $args );

		if ( $posts ) {
			ob_start();
			foreach ( $posts as $post ) {
				include plugin_dir_path( __FILE__ ) . '../templates/public/post-card.php';
			}
			$html = ob_get_clean();

			wp_send_json_success( array(
				'html' => $html,
				'has_more' => count( $posts ) === $limit
			) );
		} else {
			wp_send_json_success( array(
				'html' => '',
				'has_more' => false
			) );
		}
	}

	/**
	 * AJAX handler for liking posts.
	 *
	 * @since    1.0.0
	 */
	private function ajax_like_post() {
		$post_id = intval( $_POST['post_id'] ?? 0 );

		if ( $post_id ) {
			global $wpdb;
			$table_prefix = $wpdb->prefix;

			// Increment like count
			$result = $wpdb->query( $wpdb->prepare(
				"UPDATE {$table_prefix}posts SET like_count = like_count + 1 WHERE id = %d",
				$post_id
			) );

			if ( $result !== false ) {
				// Get updated count
				$new_count = $wpdb->get_var( $wpdb->prepare(
					"SELECT like_count FROM {$table_prefix}posts WHERE id = %d",
					$post_id
				) );

				wp_send_json_success( array(
					'like_count' => intval( $new_count ),
					'message' => __( 'Post liked successfully!', 'hybrid-news-live' )
				) );
			} else {
				wp_send_json_error( __( 'Failed to like post.', 'hybrid-news-live' ) );
			}
		} else {
			wp_send_json_error( __( 'Invalid post ID.', 'hybrid-news-live' ) );
		}
	}

	/**
	 * AJAX handler for submitting comments.
	 *
	 * @since    1.0.0
	 */
	private function ajax_submit_comment() {
		$post_id = intval( $_POST['post_id'] ?? 0 );
		$content = sanitize_textarea_field( $_POST['content'] ?? '' );
		$author_name = sanitize_text_field( $_POST['author_name'] ?? '' );
		$author_email = sanitize_email( $_POST['author_email'] ?? '' );

		if ( $post_id && $content ) {
			global $wpdb;
			$table_prefix = $wpdb->prefix;

			$comment_data = array(
				'post_id' => $post_id,
				'content' => $content,
				'author_name' => $author_name,
				'author_email' => $author_email,
				'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
				'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
				'status' => 'approved', // or 'pending' based on settings
				'created_at' => current_time( 'mysql' )
			);

			// Add user ID if logged in
			if ( is_user_logged_in() ) {
				$comment_data['user_id'] = get_current_user_id();
			}

			$result = $wpdb->insert( $table_prefix . 'comments', $comment_data );

			if ( $result !== false ) {
				wp_send_json_success( __( 'Comment submitted successfully!', 'hybrid-news-live' ) );
			} else {
				wp_send_json_error( __( 'Failed to submit comment.', 'hybrid-news-live' ) );
			}
		} else {
			wp_send_json_error( __( 'Please fill in all required fields.', 'hybrid-news-live' ) );
		}
	}

	/**
	 * AJAX handler for newsletter subscription.
	 *
	 * @since    1.0.0
	 */
	private function ajax_subscribe_newsletter() {
		$email = sanitize_email( $_POST['email'] ?? '' );
		$name = sanitize_text_field( $_POST['name'] ?? '' );

		if ( $email && is_email( $email ) ) {
			global $wpdb;
			$table_prefix = $wpdb->prefix;

			// Check if email already exists
			$existing = $wpdb->get_var( $wpdb->prepare(
				"SELECT id FROM {$table_prefix}newsletter WHERE email = %s",
				$email
			) );

			if ( ! $existing ) {
				$result = $wpdb->insert(
					$table_prefix . 'newsletter',
					array(
						'email' => $email,
						'name' => $name,
						'status' => 'active',
						'subscribed_at' => current_time( 'mysql' )
					)
				);

				if ( $result !== false ) {
					wp_send_json_success( __( 'Successfully subscribed to newsletter!', 'hybrid-news-live' ) );
				} else {
					wp_send_json_error( __( 'Failed to subscribe. Please try again.', 'hybrid-news-live' ) );
				}
			} else {
				wp_send_json_error( __( 'This email is already subscribed.', 'hybrid-news-live' ) );
			}
		} else {
			wp_send_json_error( __( 'Please enter a valid email address.', 'hybrid-news-live' ) );
		}
	}

	/**
	 * AJAX handler for content search.
	 *
	 * @since    1.0.0
	 */
	private function ajax_search_content() {
		$query = sanitize_text_field( $_POST['query'] ?? '' );
		$category = sanitize_text_field( $_POST['category'] ?? '' );
		$content_type = sanitize_text_field( $_POST['content_type'] ?? 'posts' );

		if ( strlen( $query ) >= 3 ) {
			$results = array();

			switch ( $content_type ) {
				case 'posts':
					$results = $this->search_posts( $query, $category );
					break;
				case 'streams':
					$results = $this->search_streams( $query );
					break;
				case 'jobs':
					$results = $this->search_jobs( $query );
					break;
				case 'all':
					$results = array(
						'posts' => $this->search_posts( $query, $category ),
						'streams' => $this->search_streams( $query ),
						'jobs' => $this->search_jobs( $query )
					);
					break;
			}

			wp_send_json_success( $results );
		} else {
			wp_send_json_error( __( 'Search query must be at least 3 characters long.', 'hybrid-news-live' ) );
		}
	}

	/**
	 * AJAX handler for getting calendar posts.
	 *
	 * @since    1.0.0
	 */
	private function ajax_get_calendar_posts() {
		$year = intval( $_POST['year'] ?? date( 'Y' ) );
		$month = intval( $_POST['month'] ?? date( 'n' ) );
		$day = intval( $_POST['day'] ?? 0 );

		global $wpdb;
		$table_prefix = $wpdb->prefix;

		if ( $day > 0 ) {
			// Get posts for specific day
			$date = sprintf( '%04d-%02d-%02d', $year, $month, $day );
			$sql = $wpdb->prepare(
				"SELECT * FROM {$table_prefix}posts 
				WHERE DATE(publish_time) = %s AND status = 'published' 
				ORDER BY publish_time DESC",
				$date
			);
		} else {
			// Get posts for entire month
			$sql = $wpdb->prepare(
				"SELECT * FROM {$table_prefix}posts 
				WHERE YEAR(publish_time) = %d AND MONTH(publish_time) = %d AND status = 'published' 
				ORDER BY publish_time DESC",
				$year, $month
			);
		}

		$posts = $wpdb->get_results( $sql );

		if ( $posts ) {
			ob_start();
			include plugin_dir_path( __FILE__ ) . '../templates/public/calendar-posts.php';
			$html = ob_get_clean();

			wp_send_json_success( array(
				'html' => $html,
				'count' => count( $posts )
			) );
		} else {
			wp_send_json_success( array(
				'html' => '<p>' . __( 'No posts found for this date.', 'hybrid-news-live' ) . '</p>',
				'count' => 0
			) );
		}
	}

	/**
	 * Search posts.
	 *
	 * @since    1.0.0
	 * @param    string    $query       The search query.
	 * @param    string    $category    Optional category filter.
	 * @return   array                  Search results.
	 */
	private function search_posts( $query, $category = '' ) {
		global $wpdb;

		$table_prefix = $wpdb->prefix;
		$where_clauses = array( "status = 'published'" );
		$sql_params = array();

		// Add search condition
		$where_clauses[] = "(title LIKE %s OR content LIKE %s OR tags LIKE %s)";
		$search_term = '%' . $wpdb->esc_like( $query ) . '%';
		$sql_params[] = $search_term;
		$sql_params[] = $search_term;
		$sql_params[] = $search_term;

		// Add category filter
		if ( ! empty( $category ) ) {
			$where_clauses[] = "category = %s";
			$sql_params[] = $category;
		}

		$where_sql = implode( ' AND ', $where_clauses );
		$sql = "SELECT * FROM {$table_prefix}posts WHERE {$where_sql} ORDER BY created_at DESC LIMIT 20";

		return $wpdb->get_results( $wpdb->prepare( $sql, $sql_params ) );
	}

	/**
	 * Search live streams.
	 *
	 * @since    1.0.0
	 * @param    string    $query    The search query.
	 * @return   array               Search results.
	 */
	private function search_streams( $query ) {
		global $wpdb;

		$table_prefix = $wpdb->prefix;
		$search_term = '%' . $wpdb->esc_like( $query ) . '%';

		$sql = $wpdb->prepare(
			"SELECT * FROM {$table_prefix}live_streams 
			WHERE (title LIKE %s OR description LIKE %s OR creator_name LIKE %s) 
			ORDER BY start_time DESC LIMIT 20",
			$search_term, $search_term, $search_term
		);

		return $wpdb->get_results( $sql );
	}

	/**
	 * Search jobs.
	 *
	 * @since    1.0.0
	 * @param    string    $query    The search query.
	 * @return   array               Search results.
	 */
	private function search_jobs( $query ) {
		global $wpdb;

		$table_prefix = $wpdb->prefix;
		$search_term = '%' . $wpdb->esc_like( $query ) . '%';

		$sql = $wpdb->prepare(
			"SELECT * FROM {$table_prefix}jobs 
			WHERE (title LIKE %s OR company LIKE %s OR location LIKE %s OR details LIKE %s) 
			AND status = 'active' 
			ORDER BY created_at DESC LIMIT 20",
			$search_term, $search_term, $search_term, $search_term
		);

		return $wpdb->get_results( $sql );
	}

	/**
	 * Get localized strings for JavaScript.
	 *
	 * @since    1.0.0
	 * @return   array    Localized strings.
	 */
	private function get_localized_strings() {
		return array(
			'loading' => __( 'Loading...', 'hybrid-news-live' ),
			'error' => __( 'An error occurred. Please try again.', 'hybrid-news-live' ),
			'success' => __( 'Success!', 'hybrid-news-live' ),
			'no_more_posts' => __( 'No more posts to load.', 'hybrid-news-live' ),
			'like_success' => __( 'Post liked!', 'hybrid-news-live' ),
			'comment_success' => __( 'Comment submitted!', 'hybrid-news-live' ),
			'newsletter_success' => __( 'Successfully subscribed!', 'hybrid-news-live' ),
			'search_min_chars' => __( 'Please enter at least 3 characters to search.', 'hybrid-news-live' ),
			'required_fields' => __( 'Please fill in all required fields.', 'hybrid-news-live' ),
			'invalid_email' => __( 'Please enter a valid email address.', 'hybrid-news-live' ),
		);
	}

	/**
	 * Add body classes for plugin styling.
	 *
	 * @since    1.0.0
	 * @param    array    $classes    Existing body classes.
	 * @return   array                Modified body classes.
	 */
	public function add_body_classes( $classes ) {
		$classes[] = 'hybrid-news-live';
		
		// Add RTL class if needed
		if ( is_rtl() ) {
			$classes[] = 'hybrid-news-rtl';
		}

		return $classes;
	}

}
