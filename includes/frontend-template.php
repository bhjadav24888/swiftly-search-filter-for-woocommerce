<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="swsf-filter-container container my-4">
  <div class="row">
    <!-- Sidebar Filters -->
    <div class="col-md-3 border-end pe-3">
      <h4 class="mb-4"><?php esc_html_e( 'Filter By', 'swiftly-search-filter-for-woocommerce' ); ?></h4>
      
      <!-- Price Range Slider -->
      <div class="mb-4">
        <label class="form-label"><strong><?php esc_html_e( 'Price Range:', 'swiftly-search-filter-for-woocommerce' ); ?></strong></label>
        <div id="swsf-price-range" class="mb-2"></div>
        <p><span id="swsf-price-range-value" class="fw-bold"></span></p>
        <input type="hidden" id="swsf-price-min" value="0">
        <input type="hidden" id="swsf-price-max" value="5000">
      </div>

      <!-- Rating Filter -->
      <div class="mb-4">
        <label class="form-label"><strong><?php esc_html_e( 'Rating:', 'swiftly-search-filter-for-woocommerce' ); ?></strong></label>
        <div class="form-check">
          <input class="form-check-input swsf-filter-control" type="checkbox" name="rating[]" value="5" id="swsf-rating5">
          <label class="form-check-label" for="swsf-rating5">
            <?php for($swsf_i=0; $swsf_i<5; $swsf_i++) echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ffc107" viewBox="0 0 16 16" style="margin-right:2px;"><path d="M3.612 15.443c-.387.197-.838-.23-.677-.641L4.173 10.9l-2.91-2.113c-.346-.25-.106-.796.315-.796h3.69l1.192-3.667c.126-.39.67-.39.796 0l1.192 3.667h3.69c.422 0 .661.545.315.796L11.827 10.9l1.238 3.9c.162.41-.289.837-.677.641L8 12.569l-4.388 2.874z"/></svg>'; ?>
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input swsf-filter-control" type="checkbox" name="rating[]" value="4" id="swsf-rating4">
          <label class="form-check-label" for="swsf-rating4">
            <?php for($swsf_i=0; $swsf_i<4; $swsf_i++) echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ffc107" viewBox="0 0 16 16" style="margin-right:2px;"><path d="M3.612 15.443c-.387.197-.838-.23-.677-.641L4.173 10.9l-2.91-2.113c-.346-.25-.106-.796.315-.796h3.69l1.192-3.667c.126-.39.67-.39.796 0l1.192 3.667h3.69c.422 0 .661.545.315.796L11.827 10.9l1.238 3.9c.162.41-.289.837-.677.641L8 12.569l-4.388 2.874z"/></svg>'; ?>
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input swsf-filter-control" type="checkbox" name="rating[]" value="3" id="swsf-rating3">
          <label class="form-check-label" for="swsf-rating3">
            <?php for($swsf_i=0; $swsf_i<3; $swsf_i++) echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ffc107" viewBox="0 0 16 16" style="margin-right:2px;"><path d="M3.612 15.443c-.387.197-.838-.23-.677-.641L4.173 10.9l-2.91-2.113c-.346-.25-.106-.796.315-.796h3.69l1.192-3.667c.126-.39.67-.39.796 0l1.192 3.667h3.69c.422 0 .661.545.315.796L11.827 10.9l1.238 3.9c.162.41-.289.837-.677.641L8 12.569l-4.388 2.874z"/></svg>'; ?>
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input swsf-filter-control" type="checkbox" name="rating[]" value="2" id="swsf-rating2">
          <label class="form-check-label" for="swsf-rating2">
            <?php for($swsf_i=0; $swsf_i<2; $swsf_i++) echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ffc107" viewBox="0 0 16 16" style="margin-right:2px;"><path d="M3.612 15.443c-.387.197-.838-.23-.677-.641L4.173 10.9l-2.91-2.113c-.346-.25-.106-.796.315-.796h3.69l1.192-3.667c.126-.39.67-.39.796 0l1.192 3.667h3.69c.422 0 .661.545.315.796L11.827 10.9l1.238 3.9c.162.41-.289.837-.677.641L8 12.569l-4.388 2.874z"/></svg>'; ?>
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input swsf-filter-control" type="checkbox" name="rating[]" value="1" id="swsf-rating1">
          <label class="form-check-label" for="swsf-rating1">
            <?php echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ffc107" viewBox="0 0 16 16" style="margin-right:2px;"><path d="M3.612 15.443c-.387.197-.838-.23-.677-.641L4.173 10.9l-2.91-2.113c-.346-.25-.106-.796.315-.796h3.69l1.192-3.667c.126-.39.67-.39.796 0l1.192 3.667h3.69c.422 0 .661.545.315.796L11.827 10.9l1.238 3.9c.162.41-.289.837-.677.641L8 12.569l-4.388 2.874z"/></svg>'; ?>
          </label>
        </div>
      </div>

      <!-- Stock Filter -->
      <div class="mb-4">
        <label class="form-label"><strong><?php esc_html_e( 'Stock Availability:', 'swiftly-search-filter-for-woocommerce' ); ?></strong></label>
        <div class="form-check">
          <input class="form-check-input swsf-filter-control" type="checkbox" name="stock[]" value="in" id="swsf-stockIn">
          <label class="form-check-label badge bg-success" for="swsf-stockIn"><?php esc_html_e( 'In Stock', 'swiftly-search-filter-for-woocommerce' ); ?></label>
        </div>
        <div class="form-check">
          <input class="form-check-input swsf-filter-control" type="checkbox" name="stock[]" value="out" id="swsf-stockOut">
          <label class="form-check-label badge bg-danger" for="swsf-stockOut"><?php esc_html_e( 'Out of Stock', 'swiftly-search-filter-for-woocommerce' ); ?></label>
        </div>
      </div>

      <!-- Security Nonce -->
	  <input type="hidden" id="swsf-nonce" value="<?php echo esc_attr( wp_create_nonce( 'swsf_filter_action' ) ); ?>">
      
      <!-- Filter Button -->
      <button id="swsf-filter-btn" class="btn btn-primary w-100"><?php esc_html_e( 'Apply Filters', 'swiftly-search-filter-for-woocommerce' ); ?></button>
    </div>

    <!-- Product Listing Area -->
    <div class="col-md-9 ps-4">
	  <div class="d-flex justify-content-between align-items-center mb-3">
		<h3 class="m-0"><?php esc_html_e( 'Products', 'swiftly-search-filter-for-woocommerce' ); ?></h3>
		<div class="input-group w-50">
		  <input type="text" id="swsf-keyword" class="form-control me-2" placeholder="<?php esc_attr_e( 'Search products...', 'swiftly-search-filter-for-woocommerce' ); ?>">
		  <button id="swsf-search-btn" class="btn btn-secondary"><?php esc_html_e( 'Search', 'swiftly-search-filter-for-woocommerce' ); ?></button>
		</div>
	</div>  
    <hr>
      <!-- Product Grid -->
      <div id="swsf-product-list" class="row">
        <!-- AJAX-loaded product cards go here -->
      </div>
    </div>
  </div>
</div>
