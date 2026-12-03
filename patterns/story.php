<?php
/**
 * Title: Story: the workshop
 * Slug: drina/story
 * Categories: drina, about, media
 * Keywords: about, story, workshop, split
 * Viewport Width: 1400
 *
 * @package Drina
 */

?>
<!-- wp:group {"align":"full","anchor":"story","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div id="story" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%">
<!-- wp:image {"aspectRatio":"6/7","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|radius|large"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo drina_image( 'story-workshop.jpg' ); ?>" alt="<?php esc_attr_e( 'A hand-carved lure on the workbench', 'drina' ); ?>" style="border-radius:var(--wp--custom--radius--large);aspect-ratio:6/7;object-fit:cover"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:paragraph {"className":"is-style-drina-eyebrow"} -->
<p class="is-style-drina-eyebrow"><?php esc_html_e( 'The workshop', 'drina' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php echo wp_kses_post( __( 'Carved from linden, <em>finished by hand</em>.', 'drina' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php esc_html_e( 'It starts with a block of wood and a sketch. Days later, after shaping, sealing, weighting and five layers of finish, a lure is ready for the water. Nothing is rushed and nothing is copied.', 'drina' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-drina-checks"} -->
<ul class="wp-block-list is-style-drina-checks">
<!-- wp:list-item -->
<li><?php esc_html_e( 'Through-wired bodies, eye to tail', 'drina' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Sealed and impregnated before painting', 'drina' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Airbrushed colours, two coats of lacquer', 'drina' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Read the full story', 'drina' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
