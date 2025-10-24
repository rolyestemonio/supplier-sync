<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Plugin initializer — loads all core components
 */
class SupplierSync_Init {

    public function __construct() {
        // Load Custom Post Type
        require_once SUPPLIER_SYNC_PATH . 'includes/class-supplier-cpt.php';
        new SupplierSync_Supplier_CPT();

        // Load settings page
        if ( file_exists( SUPPLIER_SYNC_PATH . 'includes/settings.php' ) ) {
            require_once SUPPLIER_SYNC_PATH . 'includes/settings.php';
        }

        // Load sync handler
        if ( file_exists( SUPPLIER_SYNC_PATH . 'includes/sync.php' ) ) {
            require_once SUPPLIER_SYNC_PATH . 'includes/sync.php';
            new SupplierSync_Sync();
        }

        // Load WooCommerce shipping logic
        if ( file_exists( SUPPLIER_SYNC_PATH . 'includes/shipping.php' ) ) {
            require_once SUPPLIER_SYNC_PATH . 'includes/shipping.php';
        }

    }
}
