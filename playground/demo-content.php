<?php
/**
 * Demo content for the WordPress Playground live demo.
 *
 * Run once by blueprint.json. Creates a menu-free, ready-to-browse store:
 * journal posts with featured images and (if WooCommerce is active)
 * four demo products. Not loaded by the theme itself.
 *
 * @package Drina
 */

require_once '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

/**
 * Copy a bundled theme image into the media library.
 *
 * @param string $file File name in assets/images.
 * @return int Attachment ID, or 0 on failure.
 */
function drina_demo_attach( $file ) {
	$source  = get_template_directory() . '/assets/images/' . $file;
	$uploads = wp_upload_dir();
	$target  = trailingslashit( $uploads['path'] ) . $file;

	if ( ! file_exists( $source ) || ! copy( $source, $target ) ) {
		return 0;
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => sanitize_title( pathinfo( $file, PATHINFO_FILENAME ) ),
			'post_status'    => 'inherit',
		),
		$target
	);
	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $target ) );

	return (int) $attachment_id;
}

// Site basics.
update_option( 'blogname', 'Drina' );
update_option( 'blogdescription', 'Handmade gear for quiet water' );

// Remove the default "Hello world!" post.
$drina_hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
if ( $drina_hello ) {
	wp_delete_post( $drina_hello->ID, true );
}

// Journal posts.
$drina_posts = array(
	array( 'A slow glide: notes on cadence for pike', 'journal-ripples.jpg', '-20 days' ),
	array( 'Why we through-wire every single lure', 'journal-lure.jpg', '-10 days' ),
	array( 'Reading the river after the first frost', 'journal-river.jpg', '-2 days' ),
);
foreach ( $drina_posts as $drina_post ) {
	$drina_id = wp_insert_post(
		array(
			'post_title'   => $drina_post[0],
			'post_status'  => 'publish',
			'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( $drina_post[2] ) ),
			'post_content' => "<!-- wp:paragraph -->\n<p>Early mornings on the river teach patience. This is a short field note from the workshop, written between batches and fishing trips.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>The best lure is the one you trust enough to keep casting.</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>Every piece we make is tested on real water before it reaches the shop. That process shapes everything, from the wood we choose to the way we finish the paint.</p>\n<!-- /wp:paragraph -->",
		)
	);
	$drina_img = drina_demo_attach( $drina_post[1] );
	if ( $drina_id && $drina_img ) {
		set_post_thumbnail( $drina_id, $drina_img );
	}
}

// About page.
wp_insert_post(
	array(
		'post_title'   => 'About',
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_content' => '<!-- wp:pattern {"slug":"drina/story"} /--><!-- wp:pattern {"slug":"drina/faq"} /-->',
	)
);

// WooCommerce demo products.
if ( class_exists( 'WC_Product_Simple' ) ) {
	$drina_products = array(
		array( 'Glider 12 · River', 'product-glider-river.jpg', '34', '' ),
		array( 'Jerkbait 10 · Copper', 'product-jerk-copper.jpg', '29', '24' ),
		array( 'Glider 14 · Night', 'product-glider-night.jpg', '38', '' ),
		array( 'Jerkbait 8 · Mist', 'product-jerk-mist.jpg', '27', '' ),
	);
	foreach ( $drina_products as $drina_item ) {
		$drina_product = new WC_Product_Simple();
		$drina_product->set_name( $drina_item[0] );
		$drina_product->set_status( 'publish' );
		$drina_product->set_regular_price( $drina_item[2] );
		if ( $drina_item[3] ) {
			$drina_product->set_sale_price( $drina_item[3] );
		}
		$drina_product->set_short_description( 'Hand-carved from linden, through-wired and finished with two coats of lacquer. River-tested before listing.' );
		$drina_product->set_description( 'A slow, wide glide that triggers following fish. Made by hand in small batches, so every piece is slightly unique.' );
		$drina_product->set_manage_stock( true );
		$drina_product->set_stock_quantity( 8 );
		$drina_img = drina_demo_attach( $drina_item[1] );
		if ( $drina_img ) {
			$drina_product->set_image_id( $drina_img );
		}
		$drina_product->save();
	}
	update_option( 'woocommerce_currency', 'EUR' );
	update_option( 'woocommerce_coming_soon', 'no' );
}

// Pretty permalinks.
update_option( 'permalink_structure', '/%postname%/' );
flush_rewrite_rules();
