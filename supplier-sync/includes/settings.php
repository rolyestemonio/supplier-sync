<?php
class SupplierSync_Settings {


    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
    }


    public function add_settings_page() {
        add_options_page( 'Supplier Sync', 'Supplier Sync', 'manage_options', 'supplier-sync', [ $this, 'render_settings_page' ] );
    }


    public function register_settings() {
        register_setting( 'supplier_sync_options', 'supplier_sync_api_url' );
        register_setting( 'supplier_sync_options', 'supplier_sync_interval' );


        add_settings_section( 'supplier_sync_main', 'Sync Settings', null, 'supplier-sync' );


        add_settings_field( 'supplier_sync_api_url', 'Sync API URL', function() {
            $val = esc_url( get_option( 'supplier_sync_api_url' ) );
            echo '<input type="text" name="supplier_sync_api_url" value="' . $val . '" class="regular-text">';
        }, 'supplier-sync', 'supplier_sync_main' );


        add_settings_field( 'supplier_sync_interval', 'Sync Interval', function() {
            $val = esc_attr( get_option( 'supplier_sync_interval', 'daily' ) );
            echo '<select name="supplier_sync_interval">';
            foreach ( [ 'hourly' => 'Hourly', 'twicedaily' => 'Twice Daily', 'daily' => 'Daily' ] as $k => $v ) {
                echo '<option value="' . $k . '"' . selected( $val, $k, false ) . '>' . $v . '</option>';
            }
            echo '</select>';
        }, 'supplier-sync', 'supplier_sync_main' );
    }


    public function render_settings_page() {
        echo '<div class="wrap"><h1>Supplier Sync Settings</h1><form method="post" action="options.php">';
        settings_fields( 'supplier_sync_options' );
        do_settings_sections( 'supplier-sync' );
        submit_button();
        echo '</form></div>';
    }
}