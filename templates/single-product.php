<?php 
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>

<div class="container my-5">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); 
    $swsf_product_id = get_the_ID();
    $swsf_product    = wc_get_product( $swsf_product_id );

    if ( ! $swsf_product ) continue;

    $swsf_price_html  = $swsf_product->get_price_html();
    $swsf_rating      = $swsf_product->get_average_rating();
    $swsf_stock_status = $swsf_product->get_stock_status();
  ?>
  <div class="row">
    <div class="col-md-6">
      <?php if ( has_post_thumbnail() ) : ?>
        <img src="<?php the_post_thumbnail_url('large'); ?>" class="img-fluid rounded shadow">
      <?php else : ?>
        <img class="card-img-top img-fluid rounded" src="<?php echo esc_url(plugin_dir_url(__DIR__) . 'assets/img/placeholder.png'); ?>" alt="<?php esc_attr_e('No image', 'swiftly-search-filter-for-woocommerce'); ?>" />
      <?php endif; ?>
    </div>

    <div class="col-md-6">
      <h1 class="mb-3"><?php the_title(); ?></h1>
      <div class="mb-4"><?php the_content(); ?></div>

      <div class="swsf-single-price mb-3">
        <h4 class="text-primary fw-bold"><?php echo wp_kses_post( $swsf_price_html ); ?></h4>
      </div>

      <p class="mb-2"><strong>Rating:</strong> 
      <?php 
      for ($swsf_j = 1; $swsf_j <= 5; $swsf_j++) {
          if ($swsf_j <= $swsf_rating) {
              echo '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#ffc107" viewBox="0 0 16 16" style="margin-right:2px;"><path d="M3.612 15.443c-.387.197-.838-.23-.677-.641L4.173 10.9l-2.91-2.113c-.346-.25-.106-.796.315-.796h3.69l1.192-3.667c.126-.39.67-.39.796 0l1.192 3.667h3.69c.422 0 .661.545.315.796L11.827 10.9l1.238 3.9c.162.41-.289.837-.677.641L8 12.569l-4.388 2.874z"/></svg>';
          } else {
              echo '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#ccc" viewBox="0 0 16 16" style="margin-right:2px;"><path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 3.522-3.356c.33-.314.16-.888-.282-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73zm4.905-2.767-3.686 1.894.694-3.957a.565.565 0 0 0-.163-.505L1.71 6.745l4.052-.576a.525.525 0 0 0 .393-.288L8 2.223l1.845 3.658a.525.525 0 0 0 .393.288l4.052.575-2.906 2.77a.565.565 0 0 0-.163.506l.694 3.957-3.686-1.894a.503.503 0 0 0-.461 0z"/></svg>';
          }
      }
      ?>
      <span class="ms-1 small text-muted">(<?php echo number_format($swsf_rating, 1); ?>)</span>
	</p>
	  <p><strong>Status:</strong> 
        <?php if ($swsf_stock_status === 'instock') : ?>
          <span class="badge bg-success">In Stock</span>
        <?php else : ?>
          <span class="badge bg-danger">Out of Stock</span>
        <?php endif; ?>
      </p>

      <a href="javascript:window.history.back();" class="btn btn-secondary mt-3">Back to Products</a>
    </div>
  </div>

  <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>
