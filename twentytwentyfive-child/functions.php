<?php
/**
 * Twenty Twenty-Five Child Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Enqueue parent and child theme styles
function twentytwentyfive_child_enqueue_styles() {
    wp_enqueue_style( 'twentytwentyfive-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'twentytwentyfive-child-style', get_stylesheet_directory_uri() . '/style.css', array( 'twentytwentyfive-style' ), wp_get_theme()->get('Version') );
}
add_action( 'wp_enqueue_scripts', 'twentytwentyfive_child_enqueue_styles' );


// Supplier List Shortcode (Styled for Twenty Twenty-Five)
function supplier_sync_register_shortcode() {
    add_shortcode( 'supplier_list', 'supplier_sync_render_shortcode' );
}
add_action( 'init', 'supplier_sync_register_shortcode' );

function supplier_sync_render_shortcode( $atts ) {
    $atts = shortcode_atts( [ 'category' => '' ], $atts, 'supplier_list' );

    $args = [
        'post_type'      => 'supplier',
        'posts_per_page' => -1,
    ];

    if ( isset( $_GET['category'] ) && $_GET['category'] ) {
        $args['meta_query'][] = [
            'key'   => 'supplier_category',
            'value' => sanitize_text_field( $_GET['category'] ),
        ];
    }

    $query = new WP_Query( $args );

    ob_start();
    ?>
    <div class="wp-block-group supplier-list alignwide">
        <form method="get" class="wp-block-group" style="margin-bottom:1.5rem;">
            <label for="supplier-category" class="wp-block-heading has-small-font-size" style="margin-bottom:0.5rem;">
                Filter by Category:
            </label>
            <select id="supplier-category" name="category" onchange="this.form.submit()" class="wp-block-input">
                <option value="">All Categories</option>
                <?php foreach ( [ 'Local', 'Interstate', 'International' ] as $cat ) :
                    $selected = selected( $_GET['category'] ?? '', $cat, false ); ?>
                    <option value="<?php echo esc_attr( $cat ); ?>" <?php echo $selected; ?>>
                        <?php echo esc_html( $cat ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if ( $query->have_posts() ) : ?>
            <div class="wp-block-table alignwide">
                <table class="supplier-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Name', 'supplier-sync' ); ?></th>
                            <th><?php esc_html_e( 'Email', 'supplier-sync' ); ?></th>
                            <th><?php esc_html_e( 'Phone', 'supplier-sync' ); ?></th>
                            <th><?php esc_html_e( 'Category', 'supplier-sync' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ( $query->have_posts() ) : $query->the_post();
                            $email    = get_field( 'email' );
                            $phone    = get_field( 'phone_number' );
                            $category = get_field( 'supplier_category' );
                        ?>
                            <tr>
                                <td><?php echo esc_html( get_the_title() ); ?></td>
                                <td><?php echo esc_html( $email ); ?></td>
                                <td><?php echo esc_html( $phone ); ?></td>
                                <td><?php echo esc_html( $category ); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <p class="has-small-font-size"><?php esc_html_e( 'No suppliers found.', 'supplier-sync' ); ?></p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    </div>
    <?php
    return ob_get_clean();
}
