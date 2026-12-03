<?php
/**
 * Title: Shop by category
 * Slug: drina/categories
 * Categories: drina, drina-shop, gallery
 * Keywords: categories, collections, grid
 * Viewport Width: 1400
 *
 * @package Drina
 */

$drina_categories = array(
	array( 'category-lures.jpg', __( 'Handmade lures', 'drina' ), __( 'Gliders, jerkbaits and divers', 'drina' ) ),
	array( 'category-rods.jpg', __( 'Rods & reels', 'drina' ), __( 'Balanced setups for river work', 'drina' ) ),
	array( 'category-gear.jpg', __( 'Field gear', 'drina' ), __( 'Boxes, bags and the small things', 'drina' ) ),
);
?>
<!-- wp:group {"align":"full","anchor":"shop","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div id="shop" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"560px","justifyContent":"left"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-drina-eyebrow"} -->
<p class="is-style-drina-eyebrow"><?php esc_html_e( 'Collections', 'drina' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Shop by what you fish', 'drina' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-drina-arrow"} -->
<div class="wp-block-button is-style-drina-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'View all products', 'drina' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)">
<?php foreach ( $drina_categories as $drina_category ) : ?>
<!-- wp:column {"className":"drina-card"} -->
<div class="wp-block-column drina-card">
<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","linkDestination":"custom","className":"drina-card-media"} -->
<figure class="wp-block-image size-large drina-card-media"><a href="#"><img src="<?php echo drina_image( $drina_category[0] ); ?>" alt="<?php echo esc_attr( $drina_category[1] ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></a></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h3 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html( $drina_category[1] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"contrast-2","style":{"spacing":{"margin":{"top":"0.25rem"}}}} -->
<p class="has-contrast-2-color has-text-color" style="margin-top:0.25rem"><?php echo esc_html( $drina_category[2] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
