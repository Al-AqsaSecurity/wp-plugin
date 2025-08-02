<?php

/**
 * Register all actions and filters for the plugin
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 */

/**
 * Register all actions and filters for the plugin.
 *
 * Maintain a list of all hooks that are registered throughout
 * the plugin, and register them with the WordPress API. Call the
 * run function to execute the list of actions and filters.
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/includes
 * @author     Your Name <email@example.com>
 */
class Hybrid_News_Live_Loader {

	/**
	 * The array of actions registered with WordPress.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      array    $actions    The actions registered with WordPress to fire when the plugin loads.
	 */
	protected $actions;

	/**
	 * The array of filters registered with WordPress.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      array    $filters    The filters registered with WordPress to fire when the plugin loads.
	 */
	protected $filters;

	/**
	 * The array of shortcodes registered with WordPress.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      array    $shortcodes    The shortcodes registered with WordPress to fire when the plugin loads.
	 */
	protected $shortcodes;

	/**
	 * Initialize the collections used to maintain the actions and filters.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {

		$this->actions = array();
		$this->filters = array();
		$this->shortcodes = array();

	}

	/**
	 * Add a new action to the collection to be registered with WordPress.
	 *
	 * @since    1.0.0
	 * @param    string               $hook             The name of the WordPress action that is being registered.
	 * @param    object               $component        A reference to the instance of the object on which the action is defined.
	 * @param    string               $callback         The name of the function definition on the $component.
	 * @param    int                  $priority         Optional. The priority at which the function should be fired. Default is 10.
	 * @param    int                  $accepted_args    Optional. The number of arguments that should be passed to the $callback. Default is 1.
	 */
	public function add_action( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->actions = $this->add( $this->actions, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Add a new filter to the collection to be registered with WordPress.
	 *
	 * @since    1.0.0
	 * @param    string               $hook             The name of the WordPress filter that is being registered.
	 * @param    object               $component        A reference to the instance of the object on which the filter is defined.
	 * @param    string               $callback         The name of the function definition on the $component.
	 * @param    int                  $priority         Optional. The priority at which the function should be fired. Default is 10.
	 * @param    int                  $accepted_args    Optional. The number of arguments that should be passed to the $callback. Default is 1.
	 */
	public function add_filter( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->filters = $this->add( $this->filters, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Add a new shortcode to the collection to be registered with WordPress.
	 *
	 * @since    1.0.0
	 * @param    string               $tag              The name of the shortcode tag.
	 * @param    object               $component        A reference to the instance of the object on which the shortcode is defined.
	 * @param    string               $callback         The name of the function definition on the $component.
	 */
	public function add_shortcode( $tag, $component, $callback ) {
		$this->shortcodes = $this->add( $this->shortcodes, $tag, $component, $callback, 10, 2 );
	}

	/**
	 * A utility function that is used to register the actions and hooks into a single
	 * collection.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    array                $hooks            The collection of hooks that is being registered (that is, actions or filters).
	 * @param    string               $hook             The name of the WordPress filter that is being registered.
	 * @param    object               $component        A reference to the instance of the object on which the filter is defined.
	 * @param    string               $callback         The name of the function definition on the $component.
	 * @param    int                  $priority         The priority at which the function should be fired.
	 * @param    int                  $accepted_args    The number of arguments that should be passed to the $callback.
	 * @return   array                                  The collection of actions and filters registered with WordPress.
	 */
	private function add( $hooks, $hook, $component, $callback, $priority, $accepted_args ) {

		$hooks[] = array(
			'hook'          => $hook,
			'component'     => $component,
			'callback'      => $callback,
			'priority'      => $priority,
			'accepted_args' => $accepted_args
		);

		return $hooks;

	}

	/**
	 * Register the filters and actions with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {

		foreach ( $this->filters as $hook ) {
			add_filter( $hook['hook'], array( $hook['component'], $hook['callback'] ), $hook['priority'], $hook['accepted_args'] );
		}

		foreach ( $this->actions as $hook ) {
			add_action( $hook['hook'], array( $hook['component'], $hook['callback'] ), $hook['priority'], $hook['accepted_args'] );
		}

		foreach ( $this->shortcodes as $hook ) {
			add_shortcode( $hook['hook'], array( $hook['component'], $hook['callback'] ) );
		}

	}

	/**
	 * Remove a specific action from the collection.
	 *
	 * @since    1.0.0
	 * @param    string               $hook             The name of the WordPress action that is being removed.
	 * @param    object               $component        A reference to the instance of the object on which the action is defined.
	 * @param    string               $callback         The name of the function definition on the $component.
	 * @param    int                  $priority         Optional. The priority at which the function should be fired. Default is 10.
	 */
	public function remove_action( $hook, $component, $callback, $priority = 10 ) {
		$this->actions = $this->remove( $this->actions, $hook, $component, $callback, $priority );
		remove_action( $hook, array( $component, $callback ), $priority );
	}

	/**
	 * Remove a specific filter from the collection.
	 *
	 * @since    1.0.0
	 * @param    string               $hook             The name of the WordPress filter that is being removed.
	 * @param    object               $component        A reference to the instance of the object on which the filter is defined.
	 * @param    string               $callback         The name of the function definition on the $component.
	 * @param    int                  $priority         Optional. The priority at which the function should be fired. Default is 10.
	 */
	public function remove_filter( $hook, $component, $callback, $priority = 10 ) {
		$this->filters = $this->remove( $this->filters, $hook, $component, $callback, $priority );
		remove_filter( $hook, array( $component, $callback ), $priority );
	}

	/**
	 * Remove a specific shortcode from the collection.
	 *
	 * @since    1.0.0
	 * @param    string               $tag              The name of the shortcode tag.
	 * @param    object               $component        A reference to the instance of the object on which the shortcode is defined.
	 * @param    string               $callback         The name of the function definition on the $component.
	 */
	public function remove_shortcode( $tag, $component, $callback ) {
		$this->shortcodes = $this->remove( $this->shortcodes, $tag, $component, $callback, 10 );
		remove_shortcode( $tag );
	}

	/**
	 * A utility function that is used to remove hooks from a collection.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    array                $hooks            The collection of hooks that is being modified.
	 * @param    string               $hook             The name of the WordPress filter that is being removed.
	 * @param    object               $component        A reference to the instance of the object on which the filter is defined.
	 * @param    string               $callback         The name of the function definition on the $component.
	 * @param    int                  $priority         The priority at which the function should be fired.
	 * @return   array                                  The collection of actions and filters registered with WordPress.
	 */
	private function remove( $hooks, $hook, $component, $callback, $priority ) {

		foreach ( $hooks as $key => $registered_hook ) {
			if ( $registered_hook['hook'] === $hook && 
				 $registered_hook['component'] === $component && 
				 $registered_hook['callback'] === $callback && 
				 $registered_hook['priority'] === $priority ) {
				unset( $hooks[$key] );
				break;
			}
		}

		return $hooks;

	}

	/**
	 * Get all registered actions.
	 *
	 * @since    1.0.0
	 * @return   array    The collection of actions registered with WordPress.
	 */
	public function get_actions() {
		return $this->actions;
	}

	/**
	 * Get all registered filters.
	 *
	 * @since    1.0.0
	 * @return   array    The collection of filters registered with WordPress.
	 */
	public function get_filters() {
		return $this->filters;
	}

	/**
	 * Get all registered shortcodes.
	 *
	 * @since    1.0.0
	 * @return   array    The collection of shortcodes registered with WordPress.
	 */
	public function get_shortcodes() {
		return $this->shortcodes;
	}

	/**
	 * Check if a specific action is registered.
	 *
	 * @since    1.0.0
	 * @param    string               $hook             The name of the WordPress action.
	 * @param    object               $component        A reference to the instance of the object.
	 * @param    string               $callback         The name of the function definition.
	 * @param    int                  $priority         Optional. The priority. Default is 10.
	 * @return   bool                                   True if the action is registered, false otherwise.
	 */
	public function has_action( $hook, $component, $callback, $priority = 10 ) {
		return $this->has_hook( $this->actions, $hook, $component, $callback, $priority );
	}

	/**
	 * Check if a specific filter is registered.
	 *
	 * @since    1.0.0
	 * @param    string               $hook             The name of the WordPress filter.
	 * @param    object               $component        A reference to the instance of the object.
	 * @param    string               $callback         The name of the function definition.
	 * @param    int                  $priority         Optional. The priority. Default is 10.
	 * @return   bool                                   True if the filter is registered, false otherwise.
	 */
	public function has_filter( $hook, $component, $callback, $priority = 10 ) {
		return $this->has_hook( $this->filters, $hook, $component, $callback, $priority );
	}

	/**
	 * Check if a specific shortcode is registered.
	 *
	 * @since    1.0.0
	 * @param    string               $tag              The name of the shortcode tag.
	 * @param    object               $component        A reference to the instance of the object.
	 * @param    string               $callback         The name of the function definition.
	 * @return   bool                                   True if the shortcode is registered, false otherwise.
	 */
	public function has_shortcode( $tag, $component, $callback ) {
		return $this->has_hook( $this->shortcodes, $tag, $component, $callback, 10 );
	}

	/**
	 * Check if a specific hook is registered.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    array                $hooks            The collection of hooks to check.
	 * @param    string               $hook             The name of the WordPress hook.
	 * @param    object               $component        A reference to the instance of the object.
	 * @param    string               $callback         The name of the function definition.
	 * @param    int                  $priority         The priority.
	 * @return   bool                                   True if the hook is registered, false otherwise.
	 */
	private function has_hook( $hooks, $hook, $component, $callback, $priority ) {

		foreach ( $hooks as $registered_hook ) {
			if ( $registered_hook['hook'] === $hook && 
				 $registered_hook['component'] === $component && 
				 $registered_hook['callback'] === $callback && 
				 $registered_hook['priority'] === $priority ) {
				return true;
			}
		}

		return false;

	}

	/**
	 * Get the count of registered hooks.
	 *
	 * @since    1.0.0
	 * @return   array                An array with counts of actions, filters, and shortcodes.
	 */
	public function get_hook_counts() {
		return array(
			'actions'    => count( $this->actions ),
			'filters'    => count( $this->filters ),
			'shortcodes' => count( $this->shortcodes ),
			'total'      => count( $this->actions ) + count( $this->filters ) + count( $this->shortcodes )
		);
	}

	/**
	 * Clear all registered hooks.
	 *
	 * @since    1.0.0
	 */
	public function clear_all_hooks() {
		$this->actions = array();
		$this->filters = array();
		$this->shortcodes = array();
	}

	/**
	 * Get hooks by tag/hook name.
	 *
	 * @since    1.0.0
	 * @param    string               $hook_name        The name of the hook to search for.
	 * @return   array                                  An array of matching hooks.
	 */
	public function get_hooks_by_name( $hook_name ) {
		$matching_hooks = array();

		foreach ( $this->actions as $hook ) {
			if ( $hook['hook'] === $hook_name ) {
				$matching_hooks['actions'][] = $hook;
			}
		}

		foreach ( $this->filters as $hook ) {
			if ( $hook['hook'] === $hook_name ) {
				$matching_hooks['filters'][] = $hook;
			}
		}

		foreach ( $this->shortcodes as $hook ) {
			if ( $hook['hook'] === $hook_name ) {
				$matching_hooks['shortcodes'][] = $hook;
			}
		}

		return $matching_hooks;
	}

	/**
	 * Debug function to output all registered hooks.
	 *
	 * @since    1.0.0
	 * @param    bool                 $return           Whether to return the output instead of echoing it.
	 * @return   string|void                            The debug output if $return is true.
	 */
	public function debug_hooks( $return = false ) {
		$output = "\n=== Hybrid News Live - Registered Hooks Debug ===\n\n";
		
		$output .= "ACTIONS (" . count( $this->actions ) . "):\n";
		foreach ( $this->actions as $hook ) {
			$component_class = is_object( $hook['component'] ) ? get_class( $hook['component'] ) : 'Unknown';
			$output .= "  {$hook['hook']} -> {$component_class}::{$hook['callback']} (Priority: {$hook['priority']}, Args: {$hook['accepted_args']})\n";
		}

		$output .= "\nFILTERS (" . count( $this->filters ) . "):\n";
		foreach ( $this->filters as $hook ) {
			$component_class = is_object( $hook['component'] ) ? get_class( $hook['component'] ) : 'Unknown';
			$output .= "  {$hook['hook']} -> {$component_class}::{$hook['callback']} (Priority: {$hook['priority']}, Args: {$hook['accepted_args']})\n";
		}

		$output .= "\nSHORTCODES (" . count( $this->shortcodes ) . "):\n";
		foreach ( $this->shortcodes as $hook ) {
			$component_class = is_object( $hook['component'] ) ? get_class( $hook['component'] ) : 'Unknown';
			$output .= "  [{$hook['hook']}] -> {$component_class}::{$hook['callback']}\n";
		}

		$output .= "\n=== End Debug ===\n";

		if ( $return ) {
			return $output;
		} else {
			echo $output;
		}
	}
}
