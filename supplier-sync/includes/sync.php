<?php
class SupplierSync_Sync {


    public function __construct() {
        add_action( 'init', [ $this, 'schedule_sync' ] );
        add_action( 'supplier_sync_cron', [ $this, 'run_sync' ] );
    }


    public function schedule_sync() {
        if ( ! wp_next_scheduled( 'supplier_sync_cron' ) ) {
            wp_schedule_event( time(), get_option( 'supplier_sync_interval', 'daily' ), 'supplier_sync_cron' );
        }
    }


    public function run_sync() {
        // Path to the simulated API data (local JSON file)
        $json_file = SUPPLIER_SYNC_PATH . 'includes/supplier-data.json';

        // Fallback: if file not found, return
        if ( ! file_exists( $json_file ) ) {
            error_log( '[Supplier Sync] JSON data file not found.' );
            return;
        }

        // Decode JSON into PHP array
        $json_data = file_get_contents( $json_file );
        $data = json_decode( $json_data, true );

        if ( ! is_array( $data ) ) {
            error_log( '[Supplier Sync] Invalid JSON format.' );
            return;
        }

        // Process each supplier
        foreach ( $data as $supplier ) {
            // Validate basic fields
            if ( empty( $supplier['name'] ) || empty( $supplier['email'] ) ) {
                continue;
            }

            // Try to find existing supplier by email
            $existing = get_posts([
                'post_type'  => 'supplier',
                'meta_key'   => 'email',
                'meta_value' => sanitize_email( $supplier['email'] ),
                'numberposts'=> 1
            ]);

            if ( ! $existing ) {
                // Create new supplier post
                $post_id = wp_insert_post([
                    'post_type'   => 'supplier',
                    'post_status' => 'publish',
                    'post_title'  => sanitize_text_field( $supplier['name'] ),
                ]);
            } else {
                $post_id = $existing[0]->ID;
            }

            // Update ACF fields (or fallback to meta if ACF not active)
            if ( function_exists( 'update_field' ) ) {
                update_field( 'email', sanitize_email( $supplier['email'] ), $post_id );
                update_field( 'phone_number', sanitize_text_field( $supplier['phone'] ), $post_id );
                update_field( 'supplier_category', sanitize_text_field( $supplier['category'] ), $post_id );
            } else {
                update_post_meta( $post_id, 'email', sanitize_email( $supplier['email'] ) );
                update_post_meta( $post_id, 'phone_number', sanitize_text_field( $supplier['phone'] ) );
                update_post_meta( $post_id, 'supplier_category', sanitize_text_field( $supplier['category'] ) );
            }
        }

        // Save last run time and log it
        update_option( 'supplier_sync_last_run', current_time( 'mysql' ) );
        error_log( '[Supplier Sync] Supplier data successfully synced at ' . current_time( 'mysql' ) );
    }

}