<?php
/**
 * Title: Featured products
 * Slug: drina/products
 * Categories: drina, drina-shop
 * Keywords: products, shop, woocommerce, featured
 * Viewport Width: 1400
 *
 * Shows live WooCommerce products when the store is active and a styled
 * preview grid otherwise, so the homepage never looks empty.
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
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:shortcode -->
[products limit="4" columns="4" orderby="date" order="DESC"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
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
