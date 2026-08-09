<?php
/**
 * Plugin Name: Global Sites Platform
 * Description: Shared functionality for the Global Sites WordPress Multisite network.
 * Version: 1.0.0
 * Author: Ghazy Taha
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once plugin_dir_path( __FILE__ )
    . 'admin/class-settings-page.php';

require_once plugin_dir_path( __FILE__ )
    . 'includes/class-rest-api.php';


new Global_Sites_Settings_Page();

new Global_Sites_REST_API();