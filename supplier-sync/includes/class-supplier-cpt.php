<?php
class SupplierSync_Supplier_CPT {

    public function register() {
        register_post_type( 'supplier', [
            'labels' => [
                'name'          => __( 'Suppliers' ),
                'singular_name' => __( 'Supplier' ),
            ],
            'public'      => true,
            'show_ui'     => true,
            'menu_icon'   => 'dashicons-admin-users',
            'supports'    => [ 'title' ],
            'show_in_menu'=> true,
        ]);

        // Add custom admin columns
        add_filter( 'manage_supplier_posts_columns', [ $this, 'add_columns' ] );
        add_action( 'manage_supplier_posts_custom_column', [ $this, 'render_columns' ], 10, 2 );
    }

    /**
     * Add custom columns to the Suppliers list table
     */
    public function add_columns( $columns ) {
        // Remove default date column
        unset( $columns['date'] );

        // Add new columns
        $columns['email']    = __( 'Email' );
        $columns['phone']    = __( 'Phone' );
        $columns['category'] = __( 'Category' );

        return $columns;
    }

    /**
     * Display data in custom columns
     */
    public function render_columns( $column, $post_id ) {
        switch ( $column ) {
            case 'email':
                echo esc_html( get_post_meta( $post_id, 'email', true ) );
                break;

            case 'phone':
                echo esc_html( get_post_meta( $post_id, 'phone_number', true ) );
                break;

            case 'category':
                echo esc_html( get_post_meta( $post_id, 'supplier_category', true ) );
                break;
        }
    }
}
