jQuery(document).ready(function ($) {
    var currentPage = 1;

    /**
     * Load products via AJAX based on current filter states.
     */
    function loadProducts(page = 1) {
        currentPage = page;

        var data = {
            action: 'swsf_filter_products',
            nonce: $('#swsf-nonce').val(),
            keyword: $('#swsf-keyword').val(),
            price_min: $('#swsf-price-min').val(),
            price_max: $('#swsf-price-max').val(),
            rating: $('input[name="rating[]"]:checked').map(function () { return this.value; }).get(),
            stock: $('input[name="stock[]"]:checked').map(function () { return this.value; }).get(),
            page: page
        };

        // Show loading state
        $('#swsf-product-list').html('<div class="col-12 text-center py-5"><div class="spinner-border text-secondary" role="status"><span class="visually-hidden">Loading...</span></div></div>');

        $.post(swsf_ajax_obj.ajax_url, data, function (response) {
            $('#swsf-product-list').html(response);

            // Scroll to top of list
            if (page > 1) {
                $('html, body').animate({
                    scrollTop: $("#swsf-product-list").offset().top - 100
                }, 500);
            }
        }).fail(function () {
            $('#swsf-product-list').html('<div class="col-12 text-center py-5"><p class="text-danger">An error occurred while loading products. Please try again.</p></div>');
        });
    }

    /**
     * Initialize the price range slider.
     */
    $("#swsf-price-range").slider({
        range: true,
        min: 0,
        max: 5000,
        values: [0, 5000],
        slide: function (event, ui) {
            $("#swsf-price-range-value").text("$" + ui.values[0] + " - $" + ui.values[1]);
            $("#swsf-price-min").val(ui.values[0]);
            $("#swsf-price-max").val(ui.values[1]);
        },
        stop: function () {
            // Optional: Trigger load on slider stop if desired
            // loadProducts(1);
        }
    });

    // Default text for price range
    $("#swsf-price-range-value").text("$0 - $5000");

    /**
     * Event handler for the filter button.
     */
    $('#swsf-filter-btn').on('click', function (e) {
        e.preventDefault();
        loadProducts(1);
    });

    /**
     * Event handler for the search button.
     */
    $('#swsf-search-btn').on('click', function (e) {
        e.preventDefault();
        loadProducts(1);
    });

    /**
     * Support for pressing Enter in the search box.
     */
    $('#swsf-keyword').on('keypress', function (e) {
        if (e.which == 13) {
            loadProducts(1);
        }
    });

    /**
     * Handle pagination clicks.
     */
    $(document).on('click', '.swsf-pagination-link', function (e) {
        e.preventDefault();
        var nextPage = $(this).data('page');
        loadProducts(nextPage);
    });

    // Initial load on page ready
    loadProducts(1);
});
