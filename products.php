<?php
/**
 * Title: Featured products
 * Slug: drina/products
 * Categories: drina, drina-shop
 * Keywords: products, shop, woocommerce, featured
 * Viewport Width: 1400
 *
 * Shows the newest WooCommerce products (Product Collection block) when the
 * store is active, and a styled preview grid otherwise, so the homepage never
 * looks empty.
 *
 * @package Drina
 */

$drina_demo_products = array(
	array( 'product-glider-river.jpg', __( 'Glider 12 · River', 'drina' ), '€34' ),
	array( 'product-jerk-copper.jpg', __( 'Jerkbait 10 · Copper', 'drina' ), '€29' ),
	array( 'product-glider-night.jpg', __( 'Glider 14 · Night', 'drina' ), '€38' ),
	array( 'product-jerk-mist.jpg', __( 'Jerkbait 8 · Mist', 'drina' ), '€27' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"560px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)">
<!-- wp:paragraph {"className":"is-style-drina-eyebrow"} -->
<p class="is-style-drina-eyebrow"><?php esc_html_e( 'Fresh from the workshop', 'drina' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'New this season', 'drina' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<!-- wp:woocommerce/product-collection {"queryId":30,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[]},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"collection":"woocommerce/product-collection/new-arrivals","align":"wide"} -->
<div class="wp-block-woocommerce-product-collection alignwide">
<!-- wp:woocommerce/product-template -->
<!-- wp:woocommerce/product-image {"isDescendentOfQueryLoop":true,"style":{"border":{"radius":"var:custom|radius|medium"}}} /-->
<!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0.25rem"}}},"fontSize":"medium","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->
<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"fontSize":"small"} /-->
<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"fontSize":"small"} /-->
<!-- /wp:woocommerce/product-template -->
</div>
<!-- /wp:woocommerce/product-collection -->
<?php else : ?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide">
	<?php foreach ( $drina_demo_products as $drina_product ) : ?>
<!-- wp:column {"className":"drina-card"} -->
<div class="wp-block-column drina-card">
<!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","className":"drina-card-media"} -->
<figure class="wp-block-image size-large drina-card-media"><img src="<?php echo drina_image( $drina_product[0] ); ?>" alt="<?php echo esc_attr( $drina_product[1] ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html( $drina_product[1] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"contrast-2","style":{"spacing":{"margin":{"top":"0.25rem"}}}} -->
<p class="has-contrast-2-color has-text-color" style="margin-top:0.25rem"><?php echo esc_html( $drina_product[2] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
	<?php endforeach; ?>
</div>
<!-- /wp:columns -->
<?php endif; ?>
</div>
<!-- /wp:group -->
