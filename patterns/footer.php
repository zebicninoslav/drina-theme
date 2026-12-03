<?php
/**
 * Title: Footer
 * Slug: drina/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Drina
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">
<!-- wp:site-title {"level":0,"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}}} /-->
<!-- wp:paragraph {"style":{"color":{"text":"#C9CEC9"}}} -->
<p class="has-text-color" style="color:#C9CEC9"><?php esc_html_e( 'Handmade gear for slow mornings on the river. Made in small batches, tested where it matters, and shipped with care.', 'drina' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:social-links {"iconColor":"base","iconColorValue":"#F5F2EB","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"1rem"}}}} -->
<ul class="wp-block-social-links has-icon-color is-style-logos-only">
<!-- wp:social-link {"url":"#","service":"instagram"} /-->
<!-- wp:social-link {"url":"#","service":"youtube"} /-->
<!-- wp:social-link {"url":"#","service":"facebook"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":6,"textColor":"base"} -->
<h6 class="wp-block-heading has-base-color has-text-color"><?php esc_html_e( 'Shop', 'drina' ); ?></h6>
<!-- /wp:heading -->
<!-- wp:list {"style":{"typography":{"lineHeight":"2"},"spacing":{"padding":{"left":"0"}}},"className":"is-style-default"} -->
<ul style="padding-left:0;line-height:2" class="wp-block-list is-style-default">
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Handmade lures', 'drina' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Rods & reels', 'drina' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Field gear', 'drina' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Gift cards', 'drina' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":6,"textColor":"base"} -->
<h6 class="wp-block-heading has-base-color has-text-color"><?php esc_html_e( 'Help', 'drina' ); ?></h6>
<!-- /wp:heading -->
<!-- wp:list {"style":{"typography":{"lineHeight":"2"},"spacing":{"padding":{"left":"0"}}},"className":"is-style-default"} -->
<ul style="padding-left:0;line-height:2" class="wp-block-list is-style-default">
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Shipping', 'drina' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Returns', 'drina' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Care guide', 'drina' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Contact', 'drina' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":6,"textColor":"base"} -->
<h6 class="wp-block-heading has-base-color has-text-color"><?php esc_html_e( 'Visit', 'drina' ); ?></h6>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"color":{"text":"#C9CEC9"},"typography":{"lineHeight":"1.8"}}} -->
<p class="has-text-color" style="color:#C9CEC9;line-height:1.8"><?php echo wp_kses_post( __( 'Workshop open Fri–Sat<br>10:00 – 16:00<br>By the river, always.', 'drina' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:separator {"align":"wide","style":{"color":{"background":"#2E3A34"},"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|30"}}},"className":"is-style-wide"} -->
<hr class="wp-block-separator alignwide has-text-color has-alpha-channel-opacity has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--30);background-color:#2E3A34;color:#2E3A34"/>
<!-- /wp:separator -->

<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"style":{"color":{"text":"#8D958F"}},"fontSize":"small"} -->
<p class="has-text-color has-small-font-size" style="color:#8D958F">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"color":{"text":"#8D958F"}},"fontSize":"small"} -->
<p class="has-text-color has-small-font-size" style="color:#8D958F"><?php esc_html_e( 'Designed with Drina', 'drina' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
