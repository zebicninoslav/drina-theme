<?php
/**
 * Title: Features: four promises
 * Slug: drina/features
 * Categories: drina, text
 * Keywords: features, benefits, usp
 * Viewport Width: 1400
 *
 * @package Drina
 */

$drina_features = array(
	array( '01', __( 'Made by hand', 'drina' ), __( 'Every piece is shaped, sanded and finished by hand. No two are exactly alike.', 'drina' ) ),
	array( '02', __( 'River-tested', 'drina' ), __( 'Each design swims on real water before it is listed in the shop.', 'drina' ) ),
	array( '03', __( 'Ships next day', 'drina' ), __( 'In-stock items leave the workshop the next working day, tracked.', 'drina' ) ),
	array( '04', __( 'Built to last', 'drina' ), __( 'Through-wired bodies and marine-grade finishes, made for seasons of use.', 'drina' ) ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"border":{"bottom":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide">
<?php foreach ( $drina_features as $drina_feature ) : ?>
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"textColor":"accent","style":{"typography":{"fontWeight":"600","letterSpacing":"0.1em"}},"fontSize":"small"} -->
<p class="has-accent-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.1em"><?php echo esc_html( $drina_feature[0] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $drina_feature[1] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"contrast-2"} -->
<p class="has-contrast-2-color has-text-color"><?php echo esc_html( $drina_feature[2] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
