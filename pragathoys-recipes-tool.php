<?php
/**
 * Plugin Name: Pragathoys Recipes Tool
 * Description: Adds a recipe dashboard for logged-in users, CRUD capabilities, search filters, and admin management for recipes.
 * Version: 1.0.0
 * Author: Pragathoys
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

define( 'PRAGATHOYS_RECIPES_PLUGIN_FILE', __FILE__ );
define( 'PRAGATHOYS_RECIPES_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PRAGATHOYS_RECIPES_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'PRAGATHOYS_RECIPES_VERSION', '1.0.0' );

require_once PRAGATHOYS_RECIPES_PLUGIN_DIR . 'includes/class-pragathoys-recipes.php';

register_activation_hook( __FILE__, array( 'Pragathoys_Recipes', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Pragathoys_Recipes', 'deactivate' ) );

Pragathoys_Recipes::instance();
add_action( 'init', function () {
	load_plugin_textdomain( 'pragathoys-recipes', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
} );
