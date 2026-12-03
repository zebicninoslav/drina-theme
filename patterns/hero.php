<?php
/**
 * Title: Hero: river at dusk
 * Slug: drina/hero
 * Categories: drina, featured, banner
 * Keywords: hero, cover, banner, intro
 * Viewport Width: 1400
 *
 * @package Drina
 */

?>
<!-- wp:cover {"url":"<?php echo drina_image( 'hero-river.jpg' ); ?>","dimRatio":100,"gradient":"river-fade","minHeight":88,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}},"border":{"radius":"0px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left" style="border-radius:0px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60);min-height:88vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo drina_image( 'hero-river.jpg' ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-river-fade-gradient-background"></span><div class="wp-block-cover__inner-container">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"level":1,"textColor":"base","fontSize":"display"} -->
<h1 class="wp-block-heading has-base-color has-text-color has-display-font-size"><?php echo wp_kses_post( __( 'Gear made for <em>quiet water</em> and early light.', 'drina' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"color":{"text":"#D9DED9"}},"fontSize":"large"} -->
<p class="has-text-color has-large-font-size" style="color:#D9DED9"><?php esc_html_e( 'Hand-carved lures and honest field gear, built one piece at a time and tested on the river before they ever reach you.', 'drina' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">
<!-- wp:button {"backgroundColor":"base","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-base-background-color has-text-color has-background wp-element-button" href="#shop"><?php esc_html_e( 'Shop the collection', 'drina' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"textColor":"base","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color wp-element-button" href="#story"><?php esc_html_e( 'Our story', 'drina' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
