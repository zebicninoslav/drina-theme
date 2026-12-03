<?php
/**
 * Title: FAQ
 * Slug: drina/faq
 * Categories: drina, text
 * Keywords: faq, questions, accordion, details
 * Viewport Width: 1200
 *
 * @package Drina
 */

$drina_faq = array(
	array( __( 'How long does shipping take?', 'drina' ), __( 'In-stock items ship the next working day. Made-to-order pieces take three to fifteen days depending on the batch.', 'drina' ) ),
	array( __( 'Do you ship internationally?', 'drina' ), __( 'Yes. We ship worldwide with tracked delivery. Duties may apply outside the EU.', 'drina' ) ),
	array( __( 'Can I return a lure?', 'drina' ), __( 'Unused items can be returned within 30 days. Contact us and we will sort it out quickly.', 'drina' ) ),
	array( __( 'How should I care for wooden lures?', 'drina' ), __( 'Rinse in fresh water after use, let them dry in the open and store them away from direct sunlight.', 'drina' ) ),
);
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Questions, answered', 'drina' ); ?></h2>
<!-- /wp:heading -->
<?php foreach ( $drina_faq as $drina_item ) : ?>
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html( $drina_item[0] ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html( $drina_item[1] ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
