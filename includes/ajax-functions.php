<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_ajax_swsf_filter_products', 'swsf_filter_products_callback' );
add_action( 'wp_ajax_nopriv_swsf_filter_products', 'swsf_filter_products_callback' );

/**
 * AJAX Callback for filtering products.
 */
function swsf_filter_products_callback() {

    /* 🔐 NONCE CHECK */
    if (
        ! isset( $_POST['nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'swsf_filter_action' )
    ) {
        wp_send_json_error( esc_html__( 'Security check failed', 'swiftly-search-filter-for-woocommerce' ) );
    }

    /* ✅ SAFE INPUT */
    $paged = isset( $_POST['page'] ) ? absint( wp_unslash( $_POST['page'] ) ) : 1;
    $keyword = isset( $_POST['keyword'] ) ? sanitize_text_field( wp_unslash( $_POST['keyword'] ) ) : '';

    $price_min = isset( $_POST['price_min'] ) ? floatval( wp_unslash( $_POST['price_min'] ) ) : 0;
    $price_max = isset( $_POST['price_max'] ) ? floatval( wp_unslash( $_POST['price_max'] ) ) : 0;

    $rating = isset( $_POST['rating'] ) ? array_map( 'absint', wp_unslash( $_POST['rating'] ) ) : [];
    $stock  = isset( $_POST['stock'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['stock'] ) ) : [];

    /* 🧠 QUERY ARGUMENTS */
    $args = [
        'post_type'      => 'product',
        'posts_per_page' => 6,
        'paged'          => $paged,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    if ( $keyword ) {
        $args['s'] = $keyword;
    }

    $meta_query = [];
    
    // Price Range Filter - Only apply if it's not the default 0-500 range
    if ( $price_min > 0 || $price_max < 500 ) {
        $meta_query[] = [
            'key'     => '_price',
            'value'   => [ $price_min, $price_max ],
            'type'    => 'NUMERIC',
            'compare' => 'BETWEEN',
        ];
    }

    // Rating Filter
    if ( ! empty( $rating ) ) {
        $rating_range = ['relation' => 'OR'];
        foreach ( $rating as $r ) {
            $rating_range[] = [
                'key'     => '_wc_average_rating',
                'value'   => [ $r, $r + 0.99 ],
                'type'    => 'DECIMAL',
                'compare' => 'BETWEEN',
            ];
        }
        $meta_query[] = $rating_range;
    }

    // Stock Status Filter
    if ( ! empty( $stock ) ) {
        $stock_values = [];
        foreach($stock as $s) {
            $stock_values[] = ($s === 'in') ? 'instock' : 'outofstock';
        }
        $meta_query[] = [
            'key'     => '_stock_status',
            'value'   => $stock_values,
            'compare' => 'IN',
        ];
    }

    if ( ! empty( $meta_query ) ) {
        if ( count( $meta_query ) > 1 ) {
            $meta_query['relation'] = 'AND';
        }
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
        $args['meta_query'] = $meta_query;
    }

    $query = new WP_Query( $args );

    ob_start();

    if ( $query->have_posts() ) :
        while ( $query->have_posts() ) :
            $query->the_post();
            include SWSF_PATH . 'includes/product-card.php';
        endwhile;

        /* PAGINATION */
        if ( $query->max_num_pages > 1 ) :
            ?>
            <nav aria-label="Pagination">
                <ul class="pagination justify-content-center mt-4">
                    <?php for ( $swsf_i = 1; $swsf_i <= $query->max_num_pages; $swsf_i++ ) : ?>
                        <li class="page-item <?php echo ( $swsf_i === $paged ) ? 'active' : ''; ?>">
                            <a href="#" class="page-link swsf-pagination-link" data-page="<?php echo esc_attr( $swsf_i ); ?>">
                                <?php echo esc_html( $swsf_i ); ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php
        endif;

    else :
        echo '<p>' . esc_html__( 'No products found matching your criteria.', 'swiftly-search-filter-for-woocommerce' ) . '</p>';
    endif;

	wp_reset_postdata();

	$output = ob_get_clean();

	echo wp_kses_post( $output );

	wp_die();
}
