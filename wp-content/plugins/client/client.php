<?php
/*
Plugin Name: Client
Description: Restrict options in user profiles for clients.
Version: 2.4
Author: Eric Thomson
*/


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Hook to remove specific options from the profile page for non-admin users
add_action('personal_options', 'remove_client_options');

function remove_client_options($profileuser) {
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            <?php if (!current_user_can('administrator')): ?>
                // Hide the "Visual Editor" option
                $('tr.user-rich-editing-wrap').hide();
                // Hide the "Keyboard Shortcuts" option
                $('tr.user-comment-shortcuts-wrap').hide();
                // Hide the "Application Passwords" section
                $('#application-passwords-section').hide();
            <?php endif; ?>
            
            <?php if (!current_user_can('administrator') && !current_user_can('editor')): ?>
                // Hide the "Show Toolbar when viewing site" option
                $('tr.show-admin-bar').hide();
            <?php endif; ?>
        });
    </script>
    <?php
}

// Hook to remove the "Tools" menu item and ACF menu item for non-admin users
add_action('admin_menu', 'remove_tools_and_acf_menu_for_non_admins', 99);

function remove_tools_and_acf_menu_for_non_admins() {
    if (!current_user_can('administrator')) {
        remove_menu_page('tools.php');
        remove_menu_page('edit.php?post_type=acf-field-group'); // ACF menu item
    }
}

// Hook to remove the "Add New" Page submenu item for Editors
add_action('admin_menu', 'remove_add_new_page_submenu', 99);

function remove_add_new_page_submenu() {
    if (current_user_can('editor') && !current_user_can('administrator')) {
        remove_submenu_page('edit.php?post_type=page', 'post-new.php?post_type=page');
    }
}

// Hook to remove the "Add New" Page option from the admin bar for Editors
add_action('admin_bar_menu', 'remove_admin_bar_add_new_page', 999);

function remove_admin_bar_add_new_page($wp_admin_bar) {
    if (current_user_can('editor') && !current_user_can('administrator')) {
        $wp_admin_bar->remove_node('new-page');
    }
}


/*
Plugin Name: EWWW Bulk Permissions
Version: .1
*/

add_filter( 'ewww_image_optimizer_bulk_permissions', 'ewww_modify_bulk_permissions' );
function ewww_modify_bulk_permissions( $permissions ) {
return 'edit_others_posts';
}

/* Forminator full access for Editor role  */
if ( ! class_exists( 'WPMUDEV_Forminator_Editor_Access' ) ) {

	/**
	 * Main class of the plugin.
	 */
	class WPMUDEV_Forminator_Editor_Access {

		/**
		 * Stores the main instance of the class.
		 *
		 * @var Property
		 */
		private static $instance = null;

		/**
		 * Returns the main instance of the class.
		 *
		 * @return WPMUDEV_Forminator_Editor_Access
		 */
		public static function get_instance() {

			if ( is_null( self::$instance ) ) {
				self::$instance = new WPMUDEV_Forminator_Editor_Access();
			}

			return self::$instance;
		}

		/**
		 * Constructor of the class.
		 */
		private function __construct() {

			$this->init();
		}

		/**
		 * Loads the functions of the class in the apropriete hooks.
		 */
		public function init() {

			add_filter( 'forminator_admin_cap', array( $this, 'wpmudev_allows_editors_access_forminator_admin_pages' ) );
			add_filter( 'user_has_cap', array( $this, 'wpmudev_allows_editors_save_forminator_admin_pages' ), 10, 4 );
		}

		/**
		 * Changes the minimum capabilitie necessary to see the admin pages to one that editors has.
		 *
		 * @param  string $cap The current cap necessary to access admin pages of forminator.
		 *
		 * @return string $cap The modify cap necessary to access admin pages of forminator.
		 */
		public function wpmudev_allows_editors_access_forminator_admin_pages( $cap ) {

			if ( ! current_user_can( $cap ) ) {
				return 'edit_others_posts';
			}

			return $cap;
		}

		/**
		 * Dynamically filter a user's capabilities.
		 *
		 * @since 2.0.0
		 * @since 3.7.0 Added the `$user` parameter.
		 *
		 * @param bool[]   $allcaps Array of key/value pairs where keys represent a capability name and boolean values
		 *                          represent whether the user has that capability.
		 * @param string[] $caps    Required primitive capabilities for the requested capability.
		 * @param array    $args {
		 *     Arguments that accompany the requested capability check.
		 *
		 *     @type string    $0 Requested capability.
		 *     @type int       $1 Concerned user ID.
		 *     @type mixed  ...$2 Optional second and further parameters, typically object ID.
		 * }
		 * @param WP_User  $user    The user object.
		 */
		public function wpmudev_allows_editors_save_forminator_admin_pages( $allcaps, $caps, $args, $user ) {

			if ( ! isset( $_POST['forminator_export'] ) ) { // phpcs:ignore
				$is_export_action = false;
			} else {
				$is_export_action = true;
			}

			if ( ! isset( $_REQUEST['action'] ) || isset( $_REQUEST['action'] ) && strpos( $_REQUEST['action'], 'forminator' ) === false ) { // phpcs:ignore
				$is_allowed_ajax_actions = false;
			} else {
				$is_allowed_ajax_actions = true;
			}

			if ( ( $is_export_action || $is_allowed_ajax_actions ) && array_key_exists( 'edit_others_posts', $allcaps ) && ! array_key_exists( 'manage_options', $allcaps ) ) {
				$allcaps = array_merge( $allcaps, array( 'manage_options' => true ) );
			}

			return $allcaps;
		}
	}

	add_action(
		'plugins_loaded',
		function() {
			return WPMUDEV_Forminator_Editor_Access::get_instance();
		}
	);

}