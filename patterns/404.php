<?php
/**
 * Title: 404 content
 * Slug: drina/404
 * Categories: drina
 * Inserter: no
 *
 * @package Drina
 */

?>
<!-- wp:paragraph {"align":"center","className":"is-style-drina-eyebrow"} -->
<p class="has-text-align-center is-style-drina-eyebrow"><?php esc_html_e( 'Error 404', 'drina' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-text-align-center has-display-font-size"><?php esc_html_e( 'Lost the line.', 'drina' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"contrast-2","fontSize":"large"} -->
<p class="has-text-align-center has-contrast-2-color has-text-color has-large-font-size"><?php esc_html_e( 'The page you were looking for has drifted downstream. Try a search, or head back to the homepage.', 'drina' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search…","buttonText":"Search","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /-->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'drina' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
