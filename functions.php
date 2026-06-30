<?php
/**
 * OZ Personal — theme bootstrap.
 *
 * @package OZ_Personal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OZ_VERSION', '1.0.0' );
define( 'OZ_DIR', get_template_directory() );
define( 'OZ_URI', get_template_directory_uri() );

require OZ_DIR . '/inc/template-tags.php';
require OZ_DIR . '/inc/customizer.php';
require OZ_DIR . '/inc/breadcrumbs.php';
require OZ_DIR . '/inc/seo.php';

// Content types (Projects, Portfolio, Services, …) live in the companion plugin
// "OZ Personal Companion" so content stays portable across themes. The theme
// degrades gracefully (empty sections) when the plugin is inactive.

/**
 * Theme setup.
 */
function oz_setup() {
	load_theme_textdomain( 'oz-personal', OZ_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 80,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	add_image_size( 'oz-card', 1600, 900, true ); // 16:9 article/portfolio covers.
	add_image_size( 'oz-cover', 1600, 800, true ); // 16:8 hero/article cover.

	register_nav_menus( array(
		'primary' => __( 'Primary menu', 'oz-personal' ),
	) );
}
add_action( 'after_setup_theme', 'oz_setup' );

/**
 * Content width.
 */
function oz_content_width() {
	$GLOBALS['content_width'] = 672; // max-w-2xl-ish readable column.
}
add_action( 'after_setup_theme', 'oz_content_width', 0 );

/**
 * Enqueue styles and scripts.
 *
 * theme.css (tokens + @font-face) loads first; the compiled Tailwind build
 * second so utilities resolve against the tokens.
 */
function oz_assets() {
	wp_enqueue_style( 'oz-tokens', OZ_URI . '/assets/css/theme.css', array(), OZ_VERSION );

	// Output the Customizer accent AFTER theme.css so it overrides the default
	// :root accent (an inline style printed earlier in <head> would lose the
	// cascade to theme.css, which loads later).
	wp_add_inline_style( 'oz-tokens', sprintf(
		':root{--c-accent:%s;--c-accent-strong:%s}',
		oz_hex_to_channels( oz_accent_default( 'accent' ) ),
		oz_hex_to_channels( oz_accent_default( 'accentStrong' ) )
	) );

	$tailwind = OZ_DIR . '/assets/css/tailwind.css';
	if ( file_exists( $tailwind ) ) {
		wp_enqueue_style( 'oz-tailwind', OZ_URI . '/assets/css/tailwind.css', array( 'oz-tokens' ), OZ_VERSION );
	}

	// Keep style.css (theme header) in the queue for child-theme friendliness.
	wp_enqueue_style( 'oz-style', get_stylesheet_uri(), array( 'oz-tokens' ), OZ_VERSION );

	wp_enqueue_script( 'oz-app', OZ_URI . '/assets/js/app.js', array(), OZ_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'oz_assets' );

/**
 * Add the prototype's <html> classes.
 */
function oz_html_classes( $output ) {
	return trim( $output . ' class="h-full antialiased"' );
}
add_filter( 'language_attributes', 'oz_html_classes' );

/**
 * Body classes mirroring the prototype's <body> utilities.
 */
function oz_body_classes( $classes ) {
	$classes[] = 'flex';
	$classes[] = 'h-full';
	$classes[] = 'flex-col';
	$classes[] = 'bg-zinc-50';
	$classes[] = 'text-zinc-700';
	$classes[] = 'dark:bg-black';
	$classes[] = 'dark:text-zinc-400';
	return $classes;
}
add_filter( 'body_class', 'oz_body_classes' );

/**
 * Print the accent (from the Customizer) and the anti-flash colour-mode script
 * as early as possible in <head>, before first paint.
 */
function oz_head_boot() {
	$accent = oz_accent_default( 'accent' );
	$mode   = get_theme_mod( 'oz_default_mode', 'system' );
	$mode_v = (string) get_option( 'oz_mode_version', '0' );
	?>
	<meta name="theme-color" content="<?php echo esc_attr( $accent ); ?>">
	<?php if ( ! has_site_icon() ) : // Respect the core Site Icon when one is set. ?>
		<link rel="icon" href="<?php echo esc_url( OZ_URI . '/assets/img/favicon.svg' ); ?>" type="image/svg+xml">
	<?php endif; ?>
	<script>
	(function () {
		// Colour mode. The Customizer default carries a version; when the admin
		// re-saves a different default the version changes, which resets any
		// saved visitor choice so everyone picks up the new default. After that,
		// a visitor's toggle persists until the next admin change.
		var root = document.documentElement;
		var adminMode = <?php echo wp_json_encode( $mode ); ?>;
		var adminVer  = <?php echo wp_json_encode( $mode_v ); ?>;
		try {
			if ( localStorage.getItem("site:mode-v") !== adminVer ) {
				localStorage.setItem("site:color-mode", adminMode);
				localStorage.setItem("site:mode-v", adminVer);
			}
			var m = localStorage.getItem("site:color-mode") || adminMode;
			var dark = m === "dark" || (m === "system" && matchMedia("(prefers-color-scheme: dark)").matches);
			root.classList.toggle("dark", dark);
		} catch (e) {
			var d = adminMode === "dark" || (adminMode === "system" && matchMedia("(prefers-color-scheme: dark)").matches);
			root.classList.toggle("dark", d);
		}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'oz_head_boot', 1 );

/**
 * Trim excerpt + custom "more".
 */
function oz_excerpt_length() {
	return 26;
}
add_filter( 'excerpt_length', 'oz_excerpt_length' );

function oz_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'oz_excerpt_more' );

/**
 * Add slug ids to <h2> headings in single-post content so the auto-TOC can
 * link to them. Also wraps <table> in a scrollable container.
 */
function oz_content_heading_ids( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$used = array();
	$content = preg_replace_callback(
		'/<h2(?![^>]*\bid=)([^>]*)>(.*?)<\/h2>/is',
		function ( $m ) use ( &$used ) {
			$slug = sanitize_title( wp_strip_all_tags( $m[2] ) );
			if ( '' === $slug ) {
				$slug = 'section';
			}
			$base = $slug;
			$n    = 2;
			while ( isset( $used[ $slug ] ) ) {
				$slug = $base . '-' . $n;
				$n++;
			}
			$used[ $slug ] = true;
			return '<h2 id="' . esc_attr( $slug ) . '"' . $m[1] . '>' . $m[2] . '</h2>';
		},
		$content
	);
	$content = preg_replace( '/<table/i', '<div class="table-wrap overflow-x-auto"><table', $content );
	$content = preg_replace( '/<\/table>/i', '</table></div>', $content );
	return $content;
}
add_filter( 'the_content', 'oz_content_heading_ids', 9 );

/**
 * Flush rewrite rules on theme activation (the companion plugin registers the
 * CPTs on init; this just refreshes the rules if the plugin is active).
 */
function oz_activate() {
	if ( function_exists( 'oz_register_post_types' ) ) {
		oz_register_post_types();
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'oz_activate' );
