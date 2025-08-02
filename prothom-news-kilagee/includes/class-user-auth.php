<?php

/**
 * The user authentication functionality of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 */

/**
 * The user authentication functionality of the plugin.
 *
 * Defines the plugin name, version, and handles user authentication and authorization.
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_User_Auth {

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
     * Initialize user authentication hooks
     */
    public function init() {
        // AJAX hooks for authentication
        add_action('wp_ajax_nopriv_hybrid_login', array($this, 'handle_login'));
        add_action('wp_ajax_nopriv_hybrid_register', array($this, 'handle_registration'));
        add_action('wp_ajax_hybrid_logout', array($this, 'handle_logout'));
        add_action('wp_ajax_nopriv_hybrid_forgot_password', array($this, 'handle_forgot_password'));
        
        // Profile management
        add_action('wp_ajax_update_profile', array($this, 'handle_profile_update'));
        add_action('wp_ajax_change_password', array($this, 'handle_password_change'));
        
        // User capability checks
        add_action('wp_ajax_check_user_capability', array($this, 'check_user_capability'));
    }

    /**
     * Handle user login
     */
    public function handle_login() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_login_nonce')) {
            wp_send_json_error('Security check failed');
            return;
        }

        try {
            $username = sanitize_user($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']) ? true : false;

            if (empty($username) || empty($password)) {
                wp_send_json_error('Username and password are required.');
                return;
            }

            // Attempt login
            $credentials = array(
                'user_login'    => $username,
                'user_password' => $password,
                'remember'      => $remember
            );

            $user = wp_signon($credentials, false);

            if (is_wp_error($user)) {
                wp_send_json_error($user->get_error_message());
                return;
            }

            // Login successful
            wp_set_current_user($user->ID);
            
            wp_send_json_success(array(
                'message' => 'Login successful',
                'user' => array(
                    'ID' => $user->ID,
                    'display_name' => $user->display_name,
                    'user_email' => $user->user_email,
                    'roles' => $user->roles
                ),
                'redirect_url' => $this->get_redirect_url($user)
            ));

        } catch (Exception $e) {
            error_log('Login error: ' . $e->getMessage());
            wp_send_json_error('An error occurred during login.');
        }
    }

    /**
     * Handle user registration
     */
    public function handle_registration() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_register_nonce')) {
            wp_send_json_error('Security check failed');
            return;
        }

        try {
            $username = sanitize_user($_POST['username'] ?? '');
            $email = sanitize_email($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $first_name = sanitize_text_field($_POST['first_name'] ?? '');
            $last_name = sanitize_text_field($_POST['last_name'] ?? '');

            // Validate required fields
            if (empty($username) || empty($email) || empty($password)) {
                wp_send_json_error('Username, email, and password are required.');
                return;
            }

            // Validate password confirmation
            if ($password !== $confirm_password) {
                wp_send_json_error('Passwords do not match.');
                return;
            }

            // Check password strength
            if (strlen($password) < 8) {
                wp_send_json_error('Password must be at least 8 characters long.');
                return;
            }

            // Check if username exists
            if (username_exists($username)) {
                wp_send_json_error('Username already exists.');
                return;
            }

            // Check if email exists
            if (email_exists($email)) {
                wp_send_json_error('Email already exists.');
                return;
            }

            // Create user
            $user_id = wp_create_user($username, $password, $email);

            if (is_wp_error($user_id)) {
                wp_send_json_error($user_id->get_error_message());
                return;
            }

            // Update user meta
            if (!empty($first_name)) {
                update_user_meta($user_id, 'first_name', $first_name);
            }
            if (!empty($last_name)) {
                update_user_meta($user_id, 'last_name', $last_name);
            }

            // Set display name
            $display_name = trim($first_name . ' ' . $last_name);
            if (empty($display_name)) {
                $display_name = $username;
            }

            wp_update_user(array(
                'ID' => $user_id,
                'display_name' => $display_name
            ));

            // Auto login after registration
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);

            wp_send_json_success(array(
                'message' => 'Registration successful',
                'user_id' => $user_id,
                'redirect_url' => home_url()
            ));

        } catch (Exception $e) {
            error_log('Registration error: ' . $e->getMessage());
            wp_send_json_error('An error occurred during registration.');
        }
    }

    /**
     * Handle user logout
     */
    public function handle_logout() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_logout_nonce')) {
            wp_send_json_error('Security check failed');
            return;
        }

        wp_logout();
        wp_send_json_success(array(
            'message' => 'Logout successful',
            'redirect_url' => home_url()
        ));
    }

    /**
     * Handle forgot password
     */
    public function handle_forgot_password() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_forgot_password_nonce')) {
            wp_send_json_error('Security check failed');
            return;
        }

        try {
            $user_login = sanitize_text_field($_POST['user_login'] ?? '');

            if (empty($user_login)) {
                wp_send_json_error('Username or email is required.');
                return;
            }

            // Check if user exists
            if (strpos($user_login, '@') !== false) {
                $user = get_user_by('email', $user_login);
            } else {
                $user = get_user_by('login', $user_login);
            }

            if (!$user) {
                wp_send_json_error('User not found.');
                return;
            }

            // Generate reset key
            $key = get_password_reset_key($user);
            if (is_wp_error($key)) {
                wp_send_json_error($key->get_error_message());
                return;
            }

            // Send reset email
            $this->send_password_reset_email($user, $key);

            wp_send_json_success('Password reset link has been sent to your email.');

        } catch (Exception $e) {
            error_log('Forgot password error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while processing your request.');
        }
    }

    /**
     * Handle profile update
     */
    public function handle_profile_update() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_profile_nonce')) {
            wp_send_json_error('Security check failed');
            return;
        }

        if (!is_user_logged_in()) {
            wp_send_json_error('You must be logged in to update your profile.');
            return;
        }

        try {
            $user_id = get_current_user_id();
            $first_name = sanitize_text_field($_POST['first_name'] ?? '');
            $last_name = sanitize_text_field($_POST['last_name'] ?? '');
            $email = sanitize_email($_POST['email'] ?? '');
            $bio = sanitize_textarea_field($_POST['bio'] ?? '');

            // Validate email
            if (empty($email) || !is_email($email)) {
                wp_send_json_error('Valid email is required.');
                return;
            }

            // Check if email is already used by another user
            $existing_user = get_user_by('email', $email);
            if ($existing_user && $existing_user->ID !== $user_id) {
                wp_send_json_error('Email is already used by another user.');
                return;
            }

            // Update user data
            $user_data = array(
                'ID' => $user_id,
                'user_email' => $email,
                'display_name' => trim($first_name . ' ' . $last_name)
            );

            $result = wp_update_user($user_data);
            if (is_wp_error($result)) {
                wp_send_json_error($result->get_error_message());
                return;
            }

            // Update user meta
            update_user_meta($user_id, 'first_name', $first_name);
            update_user_meta($user_id, 'last_name', $last_name);
            update_user_meta($user_id, 'description', $bio);

            wp_send_json_success('Profile updated successfully.');

        } catch (Exception $e) {
            error_log('Profile update error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while updating your profile.');
        }
    }

    /**
     * Handle password change
     */
    public function handle_password_change() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'hybrid_password_nonce')) {
            wp_send_json_error('Security check failed');
            return;
        }

        if (!is_user_logged_in()) {
            wp_send_json_error('You must be logged in to change your password.');
            return;
        }

        try {
            $user_id = get_current_user_id();
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Validate current password
            $user = get_userdata($user_id);
            if (!wp_check_password($current_password, $user->user_pass, $user_id)) {
                wp_send_json_error('Current password is incorrect.');
                return;
            }

            // Validate new password
            if (empty($new_password) || strlen($new_password) < 8) {
                wp_send_json_error('New password must be at least 8 characters long.');
                return;
            }

            // Confirm password match
            if ($new_password !== $confirm_password) {
                wp_send_json_error('New passwords do not match.');
                return;
            }

            // Update password
            wp_set_password($new_password, $user_id);

            wp_send_json_success('Password changed successfully.');

        } catch (Exception $e) {
            error_log('Password change error: ' . $e->getMessage());
            wp_send_json_error('An error occurred while changing your password.');
        }
    }

    /**
     * Check user capability
     */
    public function check_user_capability() {
        $capability = sanitize_text_field($_POST['capability'] ?? '');
        
        if (empty($capability)) {
            wp_send_json_error('Capability parameter is required.');
            return;
        }

        $has_capability = current_user_can($capability);
        
        wp_send_json_success(array(
            'has_capability' => $has_capability,
            'user_id' => get_current_user_id(),
            'is_logged_in' => is_user_logged_in()
        ));
    }

    /**
     * Get redirect URL based on user role
     */
    private function get_redirect_url($user) {
        if (in_array('administrator', $user->roles)) {
            return admin_url();
        } elseif (in_array('editor', $user->roles)) {
            return admin_url('edit.php');
        } else {
            return home_url();
        }
    }

    /**
     * Send password reset email
     */
    private function send_password_reset_email($user, $key) {
        $reset_url = network_site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user->user_login), 'login');
        
        $subject = 'Password Reset Request';
        $message = "Hello,\n\n";
        $message .= "You have requested a password reset for your account.\n\n";
        $message .= "To reset your password, click the following link:\n";
        $message .= $reset_url . "\n\n";
        $message .= "If you did not request this, please ignore this email.\n\n";
        $message .= "Best regards,\n";
        $message .= get_bloginfo('name');

        wp_mail($user->user_email, $subject, $message);
    }

    /**
     * Check if user can submit news
     */
    public function can_submit_news($user_id = null) {
        if ($user_id === null) {
            $user_id = get_current_user_id();
        }

        if (!$user_id) {
            return false;
        }

        return user_can($user_id, 'submit_news') || user_can($user_id, 'publish_posts');
    }

    /**
     * Check if user can moderate comments
     */
    public function can_moderate_comments($user_id = null) {
        if ($user_id === null) {
            $user_id = get_current_user_id();
        }

        if (!$user_id) {
            return false;
        }

        return user_can($user_id, 'moderate_comments') || user_can($user_id, 'edit_posts');
    }

    /**
     * Check if user can manage live streams
     */
    public function can_manage_streams($user_id = null) {
        if ($user_id === null) {
            $user_id = get_current_user_id();
        }

        if (!$user_id) {
            return false;
        }

        return user_can($user_id, 'manage_live_streams') || user_can($user_id, 'edit_posts');
    }
}
