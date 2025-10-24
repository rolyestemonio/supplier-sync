<?php
/**
 * Plugin Name: Supplier Sync
 * Description: Sync supplier data and integrate custom WooCommerce shipping logic.
 * Version: 1.0.0
 * Author: Roly Estemonio
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Define constants
 */
define( 'SUPPLIER_SYNC_PATH', plugin_dir_path( __FILE__ ) );
define( 'SUPPLIER_SYNC_URL', plugin_dir_url( __FILE__ ) );

/**
 * Autoload classes
 */
spl_autoload_register( function ( $class ) {
    if ( strpos( $class, 'SupplierSync_' ) === 0 ) {
        $path = SUPPLIER_SYNC_PATH . 'includes/' . strtolower( str_replace( 'SupplierSync_', '', $class ) ) . '.php';
        if ( file_exists( $path ) ) {
            require_once $path;
        }
    }
});

/**
 * Load the CPT class manually (before autoloader initializes anything else)
 */
require_once SUPPLIER_SYNC_PATH . 'includes/class-supplier-cpt.php';
require_once SUPPLIER_SYNC_PATH . 'includes/sync.php';

/**
 * Initialize the Supplier CPT
 */
add_action( 'init', function() {
    $supplier_cpt = new SupplierSync_Supplier_CPT();
    $supplier_cpt->register();
});

/**
 * Initialize main plugin logic (if you have an init class)
 */
add_action( 'plugins_loaded', function() {
    if ( class_exists( 'SupplierSync_Init' ) ) {
        new SupplierSync_Init();
    }

    // Initialize supplier sync
    if ( class_exists( 'SupplierSync_Sync' ) ) {
        new SupplierSync_Sync();
    }
});

// Temporary manual sync trigger for testing
add_action( 'admin_init', function() {
    if ( isset( $_GET['run_supplier_sync'] ) ) {
        $sync = new SupplierSync_Sync();
        $sync->run_sync();
        wp_die( 'Supplier sync complete!' );
    }
});
