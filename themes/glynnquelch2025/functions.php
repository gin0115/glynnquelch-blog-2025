<?php
/**
 * Theme bootstrap
 *
 * @package GlynnQuelch2025
 * @author  Glynn Quelch
 * @since   1.0.0
 */

// Don't call the file directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'GQ2025_VERSION' ) ) {
	/**
	 * Theme version number.
	 *
	 * @since 1.0.0
	 */
	define( 'GQ2025_VERSION', '1.0.0' );
}

if ( ! defined( 'GQ2025_PATH' ) ) {
	/**
	 * Theme directory path.
	 *
	 * @since 1.0.0
	 */
	define( 'GQ2025_PATH', trailingslashit( get_stylesheet_directory() ) );
}

if ( ! defined( 'GQ2025_URL' ) ) {
	/**
	 * Theme directory URL.
	 *
	 * @since 1.0.0
	 */
	define( 'GQ2025_URL', trailingslashit( get_stylesheet_directory_uri() ) );
}

if ( ! defined( 'GQ2025_ASSETS_URL' ) ) {
	/**
	 * Theme assets URL.
	 *
	 * @since 1.0.0
	 */
	define( 'GQ2025_ASSETS_URL', GQ2025_URL . 'assets/' );
}

/**
 * Prints HTML with categories information for the current post.
 *
 * Override to allow custom post types.
 *
 * @param string $before Text to display before the categories.
 * @param string $after  Text to display after the categories.
 * @param array  $style  CSS classes to apply to the category links.
 *
 * @return void
 */
function yuki_post_categories( $before = '', $after = '', $style = array() ) {
	// Hide category for pages.
	if ( 'page' === get_post_type() || empty( get_the_category() ) ) {
		return;
	}
	global $wp_rewrite;
	$style = esc_attr( \LottaFramework\Utils::clsx( $style ) );
	$rel   = ( is_object( $wp_rewrite ) && $wp_rewrite->using_permalinks() ? 'rel="category tag"' : 'rel="category"' );
	echo $before;
	foreach ( get_the_category() as $category ) {
		echo '<a class="' . $style . '" href="' . esc_url( get_category_link( $category->term_id ) ) . '" ' . $rel . '>' . esc_html( $category->name ) . '</a>';
	}
	echo $after;
}

if ( ! function_exists( 'glynnquelch2025_image_url' ) ) {
	/**
	 * Get image URL from theme assets.
	 *
	 * @param string $image The image filename.
	 *
	 * @return string The complete image URL.
	 * @since 1.0.0
	 */
	function glynnquelch2025_image_url( string $image ): string {
		return GQ2025_ASSETS_URL . 'images/' . $image;
	}
}

/**
 * Enqueue child theme styles.
 *
 * @return void
 * @since 1.0.0
 */
function glynnquelch2025_enqueue_styles() {
	// Enqueue parent theme styles.
	wp_enqueue_style(
		'yuki-parent-style',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme()->parent()->get( 'Version' )
	);

	// Enqueue child theme styles.
	wp_enqueue_style(
		'glynnquelch2025-style',
		get_stylesheet_uri(),
		array( 'yuki-parent-style' ),
		GQ2025_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'glynnquelch2025_enqueue_styles' );

/**
 * Enqueue custom styles for sp-archive post type
 */
function glynnquelch2025_enqueue_sp_archive_styles() {
	if ( is_singular( 'sp-archive' ) || is_tax( 'sp-band' ) || is_tax( 'archive-type' ) ) {
		wp_enqueue_style(
			'glynnquelch2025-sp-archive',
			get_stylesheet_directory_uri() . '/css/sp-archive.css',
			array(),
			GQ2025_VERSION
		);
	}
}
add_action( 'wp_enqueue_scripts', 'glynnquelch2025_enqueue_sp_archive_styles' );

/**
 * Enqueue equalise grid JS and CSS
 * 
 * Provides row height equalization for grids with .equalise class.
 */
function glynnquelch2025_enqueue_equalise_grid() {
	wp_enqueue_style(
		'glynnquelch2025-equalise-grid',
		get_stylesheet_directory_uri() . '/css/equalise-grid.css',
		array(),
		GQ2025_VERSION
	);

	wp_enqueue_script(
		'glynnquelch2025-equalise-grid',
		get_stylesheet_directory_uri() . '/assets/js/equalise-grid.js',
		array(),
		GQ2025_VERSION,
		true // Load in footer
	);
}
add_action( 'wp_enqueue_scripts', 'glynnquelch2025_enqueue_equalise_grid' );

/**
 * Enqueue Gwolle Guestbook theme styles
 * 
 * Applies theme form styling to the Gwolle Guestbook plugin.
 */
function glynnquelch2025_enqueue_gwolle_styles() {
	wp_enqueue_style(
		'glynnquelch2025-gwolle-guestbook',
		get_stylesheet_directory_uri() . '/css/gwolle-guestbook.css',
		array(),
		GQ2025_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'glynnquelch2025_enqueue_gwolle_styles' );

/**
 * Links to the three PinkCrab sites, at the top of the footer (before Yuki's footer rows, priority 10).
 */
function glynnquelch2025_footer_sites() {
	$sites = array(
		array( 'https://pinkcrab.co.uk', 'PinkCrab', __( 'our UK WordPress developers', 'glynnquelch2025' ) ),
		array( 'https://receptionist.pinkcrab.co.uk/', 'PinkCrab Receptionist', __( 'our AI powered phone receptionist', 'glynnquelch2025' ) ),
		array( 'https://in-a-box.online', 'In a Box', __( 'our AI assistant for small business', 'glynnquelch2025' ) ),
	);
	?>
	<div class="gq-footer-sites container mx-auto px-gutter">
		<ul class="gq-footer-sites__list">
			<?php foreach ( $sites as list( $url, $name, $what ) ) : ?>
				<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a>, <?php echo esc_html( $what ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}
add_action( 'yuki_action_footer', 'glynnquelch2025_footer_sites', 5 );

// Require customizer options.
require_once GQ2025_PATH . 'customizer.php';
// Require starter content options.
require_once GQ2025_PATH . 'starter-content.php';

// Require additional classes and functions.
require_once GQ2025_PATH . 'inc/class-acf.php';
require_once GQ2025_PATH . 'inc/class-post-types.php';
require_once GQ2025_PATH . 'inc/class-media.php';
require_once GQ2025_PATH . 'inc/class-block-customizations.php';
