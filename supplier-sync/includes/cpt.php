<?php
class SupplierSync_CPT {
    public function column_content( $column, $post_id ) {
        switch ( $column ) {
            case 'email':
                echo esc_html( get_field( 'email', $post_id ) );
                break;
            case 'phone':
                echo esc_html( get_field( 'phone_number', $post_id ) );
                break;
            case 'category':
                echo esc_html( get_field( 'supplier_category', $post_id ) );
                break;
        }
    }


    public function register_acf_fields() {
        if ( ! function_exists( 'acf_add_local_field_group' ) ) return;


        acf_add_local_field_group([
            'key' => 'group_supplier_fields',
            'title' => 'Supplier Details',
            'fields' => [
                [
                    'key' => 'field_email',
                    'label' => 'Email',
                    'name' => 'email',
                    'type' => 'email',
                ],
                [
                    'key' => 'field_phone',
                    'label' => 'Phone Number',
                    'name' => 'phone_number',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_category',
                    'label' => 'Supplier Category',
                    'name' => 'supplier_category',
                    'type' => 'select',
                    'choices' => [
                        'Local' => 'Local',
                        'Interstate' => 'Interstate',
                        'International' => 'International',
                    ],
                ],
            ],
            'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'supplier' ] ] ],
        ]);
    }
}