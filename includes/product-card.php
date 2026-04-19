<?php
/**
 * Product Card Template for grid display.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$swsf_post_id = get_the_ID();
$swsf_product = wc_get_product($swsf_post_id);

if ($swsf_product) {
    $swsf_price   = $swsf_product->get_price();
    $swsf_price_html = $swsf_product->get_price_html();
    $swsf_rating  = $swsf_product->get_average_rating();
    $swsf_stock_status = $swsf_product->get_stock_status(); // instock, outofstock
} else {
    // Fallback if WC is not ready
    $swsf_price   = get_post_meta($swsf_post_id, '_price', true);
    $swsf_price_html = get_woocommerce_currency_symbol() . $swsf_price;
    $swsf_rating  = get_post_meta($swsf_post_id, '_wc_average_rating', true);
    $swsf_stock_status = get_post_meta($swsf_post_id, '_stock_status', true);
}
?>
<div class="col-md-4 mb-4">
    <div class="swsf-product-card card h-100 shadow-sm border-0 rounded-3">
        <div class="swsf-product-image position-relative">
            <?php if (has_post_thumbnail()) : ?>
                <a href="<?php echo esc_url(get_permalink()); ?>"><?php the_post_thumbnail('medium', ['class' => 'card-img-top rounded-top-3']); ?></a>
            <?php else : ?>
                <a href="<?php echo esc_url(get_permalink()); ?>">
                    <img class="card-img-top rounded-top-3" src="<?php echo esc_url(plugin_dir_url(__DIR__) . 'assets/img/placeholder.png'); ?>" alt="<?php esc_attr_e('No image available', 'swiftly-search-filter-for-woocommerce'); ?>" />
                </a>
            <?php endif; ?>
            
            <div class="position-absolute top-0 end-0 m-2">
                <?php if ($swsf_stock_status === 'instock') : ?>
                    <span class="badge bg-success shadow-sm"><?php esc_html_e('In Stock', 'swiftly-search-filter-for-woocommerce'); ?></span>
                <?php else : ?>
                    <span class="badge bg-danger shadow-sm"><?php esc_html_e('Out of Stock', 'swiftly-search-filter-for-woocommerce'); ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-body d-flex flex-column">
            <h6 class="card-title mb-1 text-truncate" title="<?php the_title(); ?>">
                <a href="<?php echo esc_url(get_permalink()); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a>
            </h6>
            
            <div class="swsf-product-rating mb-2">
                <span class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#ffc107" viewBox="0 0 16 16" class="me-1">
                        <path d="M3.612 15.443c-.387.197-.838-.23-.677-.641L4.173 10.9l-2.91-2.113c-.346-.25-.106-.796.315-.796h3.69l1.192-3.667c.126-.39.67-.39.796 0l1.192 3.667h3.69c.422 0 .661.545.315.796L11.827 10.9l1.238 3.9c.162.41-.289.837-.677.641L8 12.569l-4.388 2.874z"/>
                    </svg>
                    <span class="fw-bold text-dark small" style="font-size: 0.85rem;"><?php echo number_format(floatval($swsf_rating), 1); ?></span>
                </span>
            </div>

            <div class="swsf-product-price mt-auto">
                <div class="fw-bold text-primary h5 mb-0"><?php echo wp_kses_post($swsf_price_html); ?></div>
            </div>
        </div>
        
        <div class="card-footer bg-transparent border-0 pt-0 pb-3">
            <a href="<?php echo esc_url(get_permalink()); ?>" class="btn btn-outline-primary btn-sm w-100 rounded-pill"><?php esc_html_e('View Product', 'swiftly-search-filter-for-woocommerce'); ?></a>
        </div>
    </div>
</div>
