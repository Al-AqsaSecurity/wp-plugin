<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_i18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'hybrid-news-live',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}

	/**
	 * Get the current locale.
	 *
	 * @since    1.0.0
	 * @return   string    The current locale.
	 */
	public function get_locale() {
		return get_locale();
	}

	/**
	 * Check if the current language is RTL (Right-to-Left).
	 *
	 * @since    1.0.0
	 * @return   bool    True if RTL, false otherwise.
	 */
	public function is_rtl() {
		return is_rtl();
	}

	/**
	 * Get available languages for the plugin.
	 *
	 * @since    1.0.0
	 * @return   array    Array of available language codes and names.
	 */
	public function get_available_languages() {
		$languages = array(
			'en_US' => __( 'English (US)', 'hybrid-news-live' ),
			'bn_BD' => __( 'Bengali (Bangladesh)', 'hybrid-news-live' ),
			'hi_IN' => __( 'Hindi (India)', 'hybrid-news-live' ),
			'ur_PK' => __( 'Urdu (Pakistan)', 'hybrid-news-live' ),
			'ar'    => __( 'Arabic', 'hybrid-news-live' ),
			'es_ES' => __( 'Spanish (Spain)', 'hybrid-news-live' ),
			'fr_FR' => __( 'French (France)', 'hybrid-news-live' ),
			'de_DE' => __( 'German (Germany)', 'hybrid-news-live' ),
			'it_IT' => __( 'Italian (Italy)', 'hybrid-news-live' ),
			'pt_BR' => __( 'Portuguese (Brazil)', 'hybrid-news-live' ),
			'ru_RU' => __( 'Russian (Russia)', 'hybrid-news-live' ),
			'zh_CN' => __( 'Chinese (Simplified)', 'hybrid-news-live' ),
			'ja'    => __( 'Japanese', 'hybrid-news-live' ),
			'ko_KR' => __( 'Korean', 'hybrid-news-live' ),
		);

		return apply_filters( 'hybrid_news_live_available_languages', $languages );
	}

	/**
	 * Get the default language for the plugin.
	 *
	 * @since    1.0.0
	 * @return   string    The default language code.
	 */
	public function get_default_language() {
		return apply_filters( 'hybrid_news_live_default_language', 'en_US' );
	}

	/**
	 * Get the current language name.
	 *
	 * @since    1.0.0
	 * @return   string    The current language name.
	 */
	public function get_current_language_name() {
		$current_locale = $this->get_locale();
		$languages = $this->get_available_languages();
		
		return isset( $languages[ $current_locale ] ) ? $languages[ $current_locale ] : $languages['en_US'];
	}

	/**
	 * Format date according to current locale.
	 *
	 * @since    1.0.0
	 * @param    string    $date       The date to format.
	 * @param    string    $format     Optional. The date format. Default 'F j, Y g:i A'.
	 * @return   string                The formatted date.
	 */
	public function format_date( $date, $format = null ) {
		if ( $format === null ) {
			$format = get_option( 'date_format' ) . ' ' . get_option( 'time_format' );
		}

		$timestamp = is_numeric( $date ) ? $date : strtotime( $date );
		
		// Use WordPress date_i18n for proper localization
		return date_i18n( $format, $timestamp );
	}

	/**
	 * Format number according to current locale.
	 *
	 * @since    1.0.0
	 * @param    int|float    $number    The number to format.
	 * @return   string                  The formatted number.
	 */
	public function format_number( $number ) {
		return number_format_i18n( $number );
	}

	/**
	 * Get localized strings for JavaScript.
	 *
	 * @since    1.0.0
	 * @return   array    Array of localized strings.
	 */
	public function get_js_strings() {
		return array(
			'loading'           => __( 'Loading...', 'hybrid-news-live' ),
			'error'             => __( 'Error', 'hybrid-news-live' ),
			'success'           => __( 'Success', 'hybrid-news-live' ),
			'confirm'           => __( 'Are you sure?', 'hybrid-news-live' ),
			'cancel'            => __( 'Cancel', 'hybrid-news-live' ),
			'ok'                => __( 'OK', 'hybrid-news-live' ),
			'save'              => __( 'Save', 'hybrid-news-live' ),
			'delete'            => __( 'Delete', 'hybrid-news-live' ),
			'edit'              => __( 'Edit', 'hybrid-news-live' ),
			'view'              => __( 'View', 'hybrid-news-live' ),
			'close'             => __( 'Close', 'hybrid-news-live' ),
			'next'              => __( 'Next', 'hybrid-news-live' ),
			'previous'          => __( 'Previous', 'hybrid-news-live' ),
			'search'            => __( 'Search', 'hybrid-news-live' ),
			'no_results'        => __( 'No results found.', 'hybrid-news-live' ),
			'required_field'    => __( 'This field is required.', 'hybrid-news-live' ),
			'invalid_email'     => __( 'Please enter a valid email address.', 'hybrid-news-live' ),
			'min_length'        => __( 'This field must be at least %d characters long.', 'hybrid-news-live' ),
			'max_length'        => __( 'This field cannot exceed %d characters.', 'hybrid-news-live' ),
			'upload_error'      => __( 'File upload error. Please try again.', 'hybrid-news-live' ),
			'network_error'     => __( 'Network error. Please check your connection.', 'hybrid-news-live' ),
			'timeout_error'     => __( 'Request timeout. Please try again.', 'hybrid-news-live' ),
			'permission_error'  => __( 'You do not have permission to perform this action.', 'hybrid-news-live' ),
			'login_required'    => __( 'Please log in to continue.', 'hybrid-news-live' ),
			'live_streaming'    => __( 'Live Streaming', 'hybrid-news-live' ),
			'breaking_news'     => __( 'Breaking News', 'hybrid-news-live' ),
			'featured_post'     => __( 'Featured Post', 'hybrid-news-live' ),
			'posted_by'         => __( 'Posted by %s', 'hybrid-news-live' ),
			'posted_on'         => __( 'Posted on %s', 'hybrid-news-live' ),
			'views'             => __( 'Views', 'hybrid-news-live' ),
			'likes'             => __( 'Likes', 'hybrid-news-live' ),
			'shares'            => __( 'Shares', 'hybrid-news-live' ),
			'comments'          => __( 'Comments', 'hybrid-news-live' ),
			'read_more'         => __( 'Read More', 'hybrid-news-live' ),
			'share_on'          => __( 'Share on %s', 'hybrid-news-live' ),
			'copy_link'         => __( 'Copy Link', 'hybrid-news-live' ),
			'link_copied'       => __( 'Link copied to clipboard!', 'hybrid-news-live' ),
			'subscribe'         => __( 'Subscribe', 'hybrid-news-live' ),
			'unsubscribe'       => __( 'Unsubscribe', 'hybrid-news-live' ),
			'newsletter_signup' => __( 'Sign up for our newsletter', 'hybrid-news-live' ),
			'email_placeholder' => __( 'Enter your email address', 'hybrid-news-live' ),
			'name_placeholder'  => __( 'Enter your name', 'hybrid-news-live' ),
			'message_placeholder' => __( 'Enter your message', 'hybrid-news-live' ),
			'submit_news'       => __( 'Submit News', 'hybrid-news-live' ),
			'news_submitted'    => __( 'Your news has been submitted for review.', 'hybrid-news-live' ),
			'comment_posted'    => __( 'Your comment has been posted.', 'hybrid-news-live' ),
			'like_added'        => __( 'You liked this post.', 'hybrid-news-live' ),
			'subscribed'        => __( 'You have been subscribed to our newsletter.', 'hybrid-news-live' ),
			'search_placeholder' => __( 'Search news, live streams, jobs...', 'hybrid-news-live' ),
			'filter_by'         => __( 'Filter by', 'hybrid-news-live' ),
			'sort_by'           => __( 'Sort by', 'hybrid-news-live' ),
			'date_range'        => __( 'Date Range', 'hybrid-news-live' ),
			'category'          => __( 'Category', 'hybrid-news-live' ),
			'location'          => __( 'Location', 'hybrid-news-live' ),
			'all_categories'    => __( 'All Categories', 'hybrid-news-live' ),
			'all_locations'     => __( 'All Locations', 'hybrid-news-live' ),
			'today'             => __( 'Today', 'hybrid-news-live' ),
			'yesterday'         => __( 'Yesterday', 'hybrid-news-live' ),
			'this_week'         => __( 'This Week', 'hybrid-news-live' ),
			'this_month'        => __( 'This Month', 'hybrid-news-live' ),
			'newest_first'      => __( 'Newest First', 'hybrid-news-live' ),
			'oldest_first'      => __( 'Oldest First', 'hybrid-news-live' ),
			'most_viewed'       => __( 'Most Viewed', 'hybrid-news-live' ),
			'most_liked'        => __( 'Most Liked', 'hybrid-news-live' ),
		);
	}

	/**
	 * Get direction for current language (ltr or rtl).
	 *
	 * @since    1.0.0
	 * @return   string    The text direction ('ltr' or 'rtl').
	 */
	public function get_text_direction() {
		return $this->is_rtl() ? 'rtl' : 'ltr';
	}

	/**
	 * Get language-specific CSS class.
	 *
	 * @since    1.0.0
	 * @return   string    CSS class for current language.
	 */
	public function get_language_css_class() {
		$locale = $this->get_locale();
		$direction = $this->get_text_direction();
		
		return 'lang-' . str_replace( '_', '-', strtolower( $locale ) ) . ' dir-' . $direction;
	}

	/**
	 * Translate text with context.
	 *
	 * @since    1.0.0
	 * @param    string    $text       The text to translate.
	 * @param    string    $context    The context for translation.
	 * @return   string                The translated text.
	 */
	public function translate_with_context( $text, $context ) {
		return _x( $text, $context, 'hybrid-news-live' );
	}

	/**
	 * Translate plural text.
	 *
	 * @since    1.0.0
	 * @param    string    $single     Singular form.
	 * @param    string    $plural     Plural form.
	 * @param    int       $number     The number to determine singular/plural.
	 * @return   string                The translated text.
	 */
	public function translate_plural( $single, $plural, $number ) {
		return _n( $single, $plural, $number, 'hybrid-news-live' );
	}

	/**
	 * Get date format for current locale.
	 *
	 * @since    1.0.0
	 * @return   string    The date format.
	 */
	public function get_date_format() {
		return get_option( 'date_format', 'F j, Y' );
	}

	/**
	 * Get time format for current locale.
	 *
	 * @since    1.0.0
	 * @return   string    The time format.
	 */
	public function get_time_format() {
		return get_option( 'time_format', 'g:i A' );
	}

	/**
	 * Get currency symbol for current locale.
	 *
	 * @since    1.0.0
	 * @return   string    The currency symbol.
	 */
	public function get_currency_symbol() {
		$locale = $this->get_locale();
		
		$currency_symbols = array(
			'en_US' => '$',
			'bn_BD' => '৳',
			'hi_IN' => '₹',
			'ur_PK' => '₨',
			'ar'    => 'ر.س',
			'es_ES' => '€',
			'fr_FR' => '€',
			'de_DE' => '€',
			'it_IT' => '€',
			'pt_BR' => 'R$',
			'ru_RU' => '₽',
			'zh_CN' => '¥',
			'ja'    => '¥',
			'ko_KR' => '₩',
		);

		return isset( $currency_symbols[ $locale ] ) ? $currency_symbols[ $locale ] : '$';
	}

	/**
	 * Format currency according to current locale.
	 *
	 * @since    1.0.0
	 * @param    float     $amount     The amount to format.
	 * @param    string    $currency   Optional. Currency code. Default null (auto-detect).
	 * @return   string                The formatted currency.
	 */
	public function format_currency( $amount, $currency = null ) {
		if ( $currency === null ) {
			$currency = $this->get_currency_symbol();
		}

		$formatted_number = $this->format_number( $amount );
		
		// For RTL languages, put currency after the number
		if ( $this->is_rtl() ) {
			return $formatted_number . ' ' . $currency;
		} else {
			return $currency . $formatted_number;
		}
	}

	/**
	 * Get relative time string.
	 *
	 * @since    1.0.0
	 * @param    string|int    $time    The time to format.
	 * @return   string                 The relative time string.
	 */
	public function get_relative_time( $time ) {
		$timestamp = is_numeric( $time ) ? $time : strtotime( $time );
		$diff = time() - $timestamp;

		if ( $diff < 60 ) {
			return __( 'just now', 'hybrid-news-live' );
		} elseif ( $diff < 3600 ) {
			$minutes = floor( $diff / 60 );
			return sprintf( 
				$this->translate_plural( '%d minute ago', '%d minutes ago', $minutes ), 
				$minutes 
			);
		} elseif ( $diff < 86400 ) {
			$hours = floor( $diff / 3600 );
			return sprintf( 
				$this->translate_plural( '%d hour ago', '%d hours ago', $hours ), 
				$hours 
			);
		} elseif ( $diff < 604800 ) {
			$days = floor( $diff / 86400 );
			return sprintf( 
				$this->translate_plural( '%d day ago', '%d days ago', $days ), 
				$days 
			);
		} else {
			return $this->format_date( $timestamp );
		}
	}

	/**
	 * Get localized month names.
	 *
	 * @since    1.0.0
	 * @return   array    Array of month names.
	 */
	public function get_month_names() {
		return array(
			1  => __( 'January', 'hybrid-news-live' ),
			2  => __( 'February', 'hybrid-news-live' ),
			3  => __( 'March', 'hybrid-news-live' ),
			4  => __( 'April', 'hybrid-news-live' ),
			5  => __( 'May', 'hybrid-news-live' ),
			6  => __( 'June', 'hybrid-news-live' ),
			7  => __( 'July', 'hybrid-news-live' ),
			8  => __( 'August', 'hybrid-news-live' ),
			9  => __( 'September', 'hybrid-news-live' ),
			10 => __( 'October', 'hybrid-news-live' ),
			11 => __( 'November', 'hybrid-news-live' ),
			12 => __( 'December', 'hybrid-news-live' ),
		);
	}

	/**
	 * Get localized day names.
	 *
	 * @since    1.0.0
	 * @return   array    Array of day names.
	 */
	public function get_day_names() {
		return array(
			0 => __( 'Sunday', 'hybrid-news-live' ),
			1 => __( 'Monday', 'hybrid-news-live' ),
			2 => __( 'Tuesday', 'hybrid-news-live' ),
			3 => __( 'Wednesday', 'hybrid-news-live' ),
			4 => __( 'Thursday', 'hybrid-news-live' ),
			5 => __( 'Friday', 'hybrid-news-live' ),
			6 => __( 'Saturday', 'hybrid-news-live' ),
		);
	}
}
