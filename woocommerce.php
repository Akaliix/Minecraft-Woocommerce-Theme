<?php
get_header(); ?>

<div class="container">
    <div class="woocommerce-page">
        <?php 
        // For shop page, use our custom template content instead of woocommerce_content()
        if (is_shop()) {
            // Load our custom archive-product.php template content
            if (woocommerce_product_loop()) {
                ?>
                <header class="woocommerce-products-header">
                    <h1 class="woocommerce-products-header__title page-title"><?php echo esc_html__('Our Store', 'minecraft-theme'); ?></h1>
                    <?php
                    // Get shop page content if any
                    $shop_page = get_post(wc_get_page_id('shop'));
                    if ($shop_page && $shop_page->post_content) {
                        echo '<div class="woocommerce-archive-description page-description">';
                        echo apply_filters('the_content', $shop_page->post_content);
                        echo '</div>';
                    }
                    ?>
                </header>
                
                <?php
                /**
                 * Hook: woocommerce_before_shop_loop.
                 */
                do_action('woocommerce_before_shop_loop');
                
                woocommerce_product_loop_start();
                
                while (have_posts()) {
                    the_post();
                    do_action('woocommerce_shop_loop');
                    wc_get_template_part('content', 'product');
                }
                
                woocommerce_product_loop_end();
                
                /**
                 * Hook: woocommerce_after_shop_loop.
                 */
                do_action('woocommerce_after_shop_loop');
                
            } else {
                /**
                 * Hook: woocommerce_no_products_found.
                 */
                do_action('woocommerce_no_products_found');
            }
        } else {
            // For all other WooCommerce pages, use default content
            woocommerce_content();
        }
        ?>
    </div>
</div>

<?php get_footer(); ?>
