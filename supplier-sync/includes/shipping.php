<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Supplier Shipping Method
 */
if ( ! class_exists( 'WC_Supplier_Shipping_Method' ) ) {

    class WC_Supplier_Shipping_Method extends WC_Shipping_Method {

        public function __construct() {
            $this->id                 = 'supplier_shipping';
            $this->method_title       = __( 'Supplier Shipping', 'supplier-sync' );
            $this->method_description = __( 'Available when at least one product has "Requires Supplier Shipping" checked.', 'supplier-sync' );
            $this->enabled            = 'yes';
            $this->title              = __( 'Supplier Shipping', 'supplier-sync' );

            $this->init();
        }

        public function init() {
            // You could add custom settings here if needed
        }

        public function calculate_shipping( $package = [] ) {
            $rate = [
                'id'    => $this->id,
                'label' => $this->title,
                'cost'  => 10.00, // Example flat rate
            ];
            $this->add_rate( $rate );
        }
    }
}

/**
 * Register and conditionally enable Supplier Shipping
 */
add_action( 'woocommerce_shipping_init', function() {
    if ( class_exists( 'WC_Shipping_Method' ) && ! class_exists( 'WC_Supplier_Shipping_Method' ) ) {
        class WC_Supplier_Shipping_Method extends WC_Shipping_Method {};
    }
});

add_filter( 'woocommerce_shipping_methods', function( $methods ) {
    $show_method = false;

    if ( function_exists( 'WC' ) && WC()->cart ) {
        foreach ( WC()->cart->get_cart() as $item ) {
            $product_id = $item['data']->get_id();
            $requires_supplier_shipping = get_post_meta( $product_id, '_supplier_shipping', true );

            if ( $requires_supplier_shipping === 'yes' ) {
                $show_method = true;
                break;
            }
        }
    }

    if ( $show_method ) {
        $methods['supplier_shipping'] = 'WC_Supplier_Shipping_Method';
    }

    return $methods;
});

/**
 * Add a custom checkbox in Product Data tab
 */
add_action( 'woocommerce_product_options_general_product_data', function() {
    echo '<div class="options_group">';
    woocommerce_wp_checkbox( [
        'id'          => '_supplier_shipping',
        'label'       => __( 'Requires Supplier Shipping', 'supplier-sync' ),
        'description' => __( 'Enable if this product ships from a supplier.', 'supplier-sync' ),
    ] );
    echo '</div>';
});

/**
 * Save checkbox value
 */
add_action( 'woocommerce_process_product_meta', function( $post_id ) {
    $checkbox_value = isset( $_POST['_supplier_shipping'] ) ? 'yes' : 'no';
    update_post_meta( $post_id, '_supplier_shipping', $checkbox_value );
});
