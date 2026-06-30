<?php
/**
 * Template helpers: icons, accent presets, profile, social links, reading time.
 *
 * @package OZ_Personal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline SVG icon set. Social icons are ported from the prototype's
 * config-loader ICONS; UI icons are used across templates.
 *
 * @param string $name Icon key.
 * @return string SVG inner markup (paths only).
 */
function oz_icon_path( $name ) {
	$icons = array(
		'x'        => '<path d="M13.6 10.6 20.5 3h-2L12.7 9.3 8.1 3H3l7.2 10.2L3 21h2l5.9-6.6L15.9 21H21l-7.4-10.4Zm-2 2.3-.7-1L5.6 4.4h2.3l4.4 6.1.7 1 5.6 7.8h-2.3l-4.7-6.4Z"/>',
		'github'   => '<path fill-rule="evenodd" d="M12 2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.34-3.37-1.34-.45-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.9 1.53 2.36 1.09 2.94.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.64 0 0 .84-.27 2.75 1.02a9.6 9.6 0 0 1 5 0c1.91-1.29 2.75-1.02 2.75-1.02.55 1.37.2 2.39.1 2.64.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.69-4.57 4.94.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10 10 0 0 0 12 2Z" clip-rule="evenodd"/>',
		'linkedin' => '<path d="M6.94 7.5A1.94 1.94 0 1 1 7 3.62a1.94 1.94 0 0 1-.06 3.88ZM5.5 9h2.88v9.5H5.5V9Zm5 0h2.76v1.3h.04c.39-.7 1.34-1.43 2.76-1.43 2.95 0 3.5 1.85 3.5 4.26v5.37h-2.88v-4.76c0-1.14-.02-2.6-1.6-2.6-1.6 0-1.84 1.24-1.84 2.52v4.84H10.5V9Z"/>',
		'dribbble' => '<path fill-rule="evenodd" d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm6.6 4.6a8.5 8.5 0 0 1 1.9 5.3c-.28-.06-3.1-.63-5.95-.27-.12-.3-.24-.58-.38-.87 3.15-1.28 4.2-3.13 4.43-4.16ZM12 3.5c2.1 0 4.02.79 5.48 2.08-.18.27-1.1 1.96-4.1 3.09a44 44 0 0 0-2.98-4.63c.52-.09 1.06-.14 1.6-.14ZM8.7 4.2a52 52 0 0 1 2.96 4.57c-3.74 1-7.04 1-7.4 1a8.52 8.52 0 0 1 4.44-5.57ZM3.5 12v-.22c.34.01 4.22.06 8.22-1.14.23.45.45.9.65 1.36-.1.03-.2.06-.3.1-4.13 1.33-6.32 4.97-6.5 5.28A8.47 8.47 0 0 1 3.5 12Zm4.92 7a8.5 8.5 0 0 1-2.07-1.43c.14-.29 1.6-3.1 6.12-4.68 1.17 3.04 1.65 5.6 1.78 6.33a8.46 8.46 0 0 1-5.83-.22Zm7.18-.6c-.09-.55-.53-2.99-1.62-5.99 2.68-.43 5.03.27 5.32.36a8.52 8.52 0 0 1-3.7 5.62Z" clip-rule="evenodd"/>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Allowed tags/attributes for inline SVG icons (for wp_kses).
 *
 * @return array
 */
function oz_kses_svg() {
	return array(
		'svg'      => array( 'class' => true, 'viewbox' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'aria-hidden' => true, 'focusable' => true, 'role' => true, 'width' => true, 'height' => true ),
		'path'     => array( 'd' => true, 'fill' => true, 'fill-rule' => true, 'clip-rule' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'fill-opacity' => true ),
		'circle'   => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true ),
		'rect'     => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'fill' => true, 'stroke' => true ),
		'g'        => array( 'fill' => true, 'stroke' => true, 'stroke-opacity' => true ),
		'line'     => array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true ),
		'polyline' => array( 'points' => true ),
	);
}

/**
 * Accent presets (key => {name, accent, accentStrong}). Ported from config.json.
 *
 * @return array
 */
function oz_accent_presets() {
	return array(
		'teal'   => array( 'name' => 'Teal', 'accent' => '#14b8a6', 'accentStrong' => '#0d9488' ),
		'indigo' => array( 'name' => 'Indigo', 'accent' => '#6366f1', 'accentStrong' => '#4f46e5' ),
		'rose'   => array( 'name' => 'Rose', 'accent' => '#f43f5e', 'accentStrong' => '#e11d48' ),
		'amber'  => array( 'name' => 'Amber', 'accent' => '#f59e0b', 'accentStrong' => '#d97706' ),
		'sky'    => array( 'name' => 'Sky', 'accent' => '#0ea5e9', 'accentStrong' => '#0284c7' ),
		'violet' => array( 'name' => 'Violet', 'accent' => '#8b5cf6', 'accentStrong' => '#7c3aed' ),
	);
}

/**
 * The default accent hex from the chosen preset.
 *
 * @param string $which 'accent'|'accentStrong'.
 * @return string HEX colour.
 */
function oz_accent_default( $which = 'accent' ) {
	$presets = oz_accent_presets();
	$key     = get_theme_mod( 'oz_accent_preset', 'teal' );
	$preset  = isset( $presets[ $key ] ) ? $presets[ $key ] : $presets['teal'];
	return 'accentStrong' === $which ? $preset['accentStrong'] : $preset['accent'];
}

/**
 * "#14b8a6" -> "20 184 166" (space-separated RGB channels).
 *
 * @param string $hex Hex colour.
 * @return string
 */
function oz_hex_to_channels( $hex ) {
	$h = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $h ) ) {
		$h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
	}
	$int = hexdec( $h );
	return ( ( $int >> 16 ) & 255 ) . ' ' . ( ( $int >> 8 ) & 255 ) . ' ' . ( $int & 255 );
}

/**
 * Desktop header menu styles. Each entry defines the <ul> wrapper classes, the
 * per-link classes, the active/inactive modifiers, and whether to draw the
 * gradient underline under the active item.
 *
 * @return array
 */
function oz_header_styles() {
	return array(
		'pill' => array(
			'label'    => __( 'Pill (floating)', 'oz-personal' ),
			'ul'       => 'flex rounded-full bg-white/90 px-3 text-sm font-medium text-zinc-700 shadow-lg shadow-zinc-800/5 ring-1 ring-zinc-900/5 backdrop-blur dark:bg-zinc-800/90 dark:text-zinc-200 dark:ring-white/10',
			'link'     => 'relative block px-3 py-2 transition',
			'active'   => 'text-accent',
			'inactive' => 'hover:text-accent',
			'underline'=> true,
		),
		'minimal' => array(
			'label'    => __( 'Minimal (text)', 'oz-personal' ),
			'ul'       => 'flex items-center gap-x-2 text-sm font-medium text-zinc-700 dark:text-zinc-200',
			'link'     => 'relative block px-2 py-2 transition',
			'active'   => 'text-accent',
			'inactive' => 'hover:text-accent',
			'underline'=> true,
		),
		'outlined' => array(
			'label'    => __( 'Outlined', 'oz-personal' ),
			'ul'       => 'flex rounded-full border border-zinc-200 px-3 text-sm font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-200',
			'link'     => 'relative block px-3 py-2 transition',
			'active'   => 'text-accent',
			'inactive' => 'hover:text-accent',
			'underline'=> true,
		),
		'segmented' => array(
			'label'    => __( 'Segmented (tabs)', 'oz-personal' ),
			'ul'       => 'flex items-center gap-1 rounded-full bg-zinc-100/80 p-1 text-sm font-medium text-zinc-600 ring-1 ring-zinc-900/5 backdrop-blur dark:bg-zinc-800/70 dark:text-zinc-300 dark:ring-white/10',
			'link'     => 'block rounded-full px-3.5 py-1.5 transition',
			'active'   => 'bg-white text-accent shadow-sm dark:bg-zinc-700 dark:text-white',
			'inactive' => 'hover:text-accent',
			'underline'=> false,
		),
	);
}

/**
 * The chosen desktop header menu style (falls back to "pill").
 *
 * @return array
 */
function oz_header_nav_style() {
	$styles = oz_header_styles();
	$key    = get_theme_mod( 'oz_header_style', 'segmented' );
	return isset( $styles[ $key ] ) ? $styles[ $key ] : $styles['segmented'];
}

/**
 * Site profile (singletons). Defaults mirror the prototype config.json.
 *
 * @return array
 */
function oz_profile() {
	$email = get_theme_mod( 'oz_email', 'hello@ozwebexpert.com' );
	return array(
		'name'      => get_bloginfo( 'name' ),
		'initials'  => get_theme_mod( 'oz_initials', 'JH' ),
		'role'      => get_theme_mod( 'oz_role', 'Designer, builder, and lifelong tinkerer' ),
		'tagline'   => get_theme_mod( 'oz_tagline', 'I design and build calm software — and write about the craft behind it.' ),
		'intro'     => get_theme_mod( 'oz_hero_intro', "I’m a designer and engineer who cares about the quiet details — the defaults, the empty states, the things people never notice when they’re done right. This is where I share what I make and what I’m learning along the way." ),
		'email'     => $email,
		'emailHref' => 'mailto:' . $email,
		'copyright' => get_theme_mod( 'oz_copyright', get_bloginfo( 'name' ) ),
	);
}

/**
 * Social links configured in the Customizer.
 *
 * @return array List of {network, href, label}.
 */
function oz_social_items() {
	$networks = array(
		'x'        => 'Follow on X',
		'github'   => 'Follow on GitHub',
		'linkedin' => 'Follow on LinkedIn',
		'dribbble' => 'Follow on Dribbble',
	);
	$out = array();
	foreach ( $networks as $key => $label ) {
		$url = get_theme_mod( 'oz_social_' . $key );
		if ( $url ) {
			$out[] = array( 'network' => $key, 'href' => $url, 'label' => $label );
		}
	}
	return $out;
}

/**
 * Render the social icon links (matches the prototype's hero/footer markup).
 *
 * @param array $args { wrapper_class, svg_class }.
 */
function oz_social_links( $args = array() ) {
	$args  = wp_parse_args( $args, array(
		'wrapper_class' => 'flex gap-6',
		'svg_class'     => 'h-6 w-6 fill-zinc-500 transition group-hover:fill-accent',
		'link_class'    => 'group -m-1 p-1',
	) );
	$items = oz_social_items();
	if ( empty( $items ) ) {
		return;
	}
	echo '<div class="' . esc_attr( $args['wrapper_class'] ) . '">';
	foreach ( $items as $s ) {
		printf(
			'<a href="%1$s" target="_blank" rel="noreferrer me" aria-label="%2$s" class="%3$s"><svg aria-hidden="true" class="%4$s" viewBox="0 0 24 24">%5$s</svg></a>',
			esc_url( $s['href'] ),
			esc_attr( $s['label'] ),
			esc_attr( $args['link_class'] ),
			esc_attr( $args['svg_class'] ),
			wp_kses( oz_icon_path( $s['network'] ), oz_kses_svg() )
		);
	}
	echo '</div>';
}

/**
 * Estimated reading time in minutes.
 *
 * @param int|null $post_id Post ID.
 * @return int
 */
function oz_reading_time( $post_id = null ) {
	$content = get_post_field( 'post_content', $post_id );
	$words   = max( 1, str_word_count( wp_strip_all_tags( $content ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Reading-time label, honouring an optional manual override meta (oz_read_time).
 *
 * @param int|null $post_id Post ID.
 * @return string e.g. "6 min read".
 */
function oz_read_time_label( $post_id = null ) {
	$manual = get_post_meta( $post_id ? $post_id : get_the_ID(), 'oz_read_time', true );
	if ( $manual ) {
		return $manual;
	}
	/* translators: %d: minutes */
	return sprintf( esc_html__( '%d min read', 'oz-personal' ), oz_reading_time( $post_id ) );
}

/**
 * The single category name for a post (first term) + link.
 *
 * @return array{name:string, url:string}|null
 */
function oz_primary_category() {
	$cats = get_the_category();
	if ( empty( $cats ) ) {
		return null;
	}
	return array( 'name' => $cats[0]->name, 'url' => get_category_link( $cats[0]->term_id ) );
}

/**
 * Styled comment renderer for wp_list_comments (style "ol").
 * Opens the list item; Walker_Comment closes it after any child replies.
 *
 * @param WP_Comment $comment Comment.
 * @param array      $args    Args.
 * @param int        $depth   Depth.
 */
function oz_comment_item( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'rounded-2xl border border-zinc-100 p-5 dark:border-zinc-700/40' ); ?>>
		<article class="flex gap-4">
			<div class="flex-none"><?php echo get_avatar( $comment, 44, '', '', array( 'class' => 'rounded-full' ) ); ?></div>
			<div class="min-w-0 flex-1">
				<div class="flex flex-wrap items-center gap-x-2 text-sm">
					<span class="font-semibold text-zinc-800 dark:text-zinc-100"><?php comment_author_link( $comment ); ?></span>
					<span class="text-zinc-300 dark:text-zinc-600" aria-hidden="true">·</span>
					<a href="<?php echo esc_url( get_comment_link( $comment ) ); ?>" class="text-zinc-400 transition hover:text-accent dark:text-zinc-500">
						<time datetime="<?php echo esc_attr( get_comment_time( 'c' ) ); ?>">
							<?php
							/* translators: 1: comment date, 2: comment time */
							echo esc_html( sprintf( __( '%1$s at %2$s', 'oz-personal' ), get_comment_date( '', $comment ), get_comment_time() ) );
							?>
						</time>
					</a>
				</div>
				<?php if ( '0' === $comment->comment_approved ) : ?>
					<p class="mt-1 text-xs italic text-zinc-400 dark:text-zinc-500"><?php esc_html_e( 'Your comment is awaiting moderation.', 'oz-personal' ); ?></p>
				<?php endif; ?>
				<div class="prose-body mt-2 text-sm text-zinc-600 dark:text-zinc-400"><?php comment_text(); ?></div>
				<div class="mt-3 text-sm">
					<?php
					comment_reply_link(
						array_merge( $args, array(
							'add_below'  => 'comment',
							'depth'      => $depth,
							'max_depth'  => $args['max_depth'],
							'reply_text' => __( 'Reply', 'oz-personal' ),
						) ),
						$comment
					);
					?>
				</div>
			</div>
		</article>
	<?php
	// No closing tag — Walker_Comment::end_el() appends it after child replies.
}

/**
 * Themed pagination for archives.
 */
function oz_posts_pagination() {
	$links = paginate_links( array( 'type' => 'array', 'prev_text' => '←', 'next_text' => '→' ) );
	if ( ! $links ) {
		return;
	}
	echo '<nav class="mt-16 flex flex-wrap justify-center gap-2" aria-label="' . esc_attr__( 'Pagination', 'oz-personal' ) . '">';
	foreach ( $links as $link ) {
		$is_current = false !== strpos( $link, 'current' );
		$cls = $is_current
			? 'inline-flex h-10 min-w-10 items-center justify-center rounded-full bg-accent px-3 text-sm font-semibold text-white'
			: 'inline-flex h-10 min-w-10 items-center justify-center rounded-full px-3 text-sm font-medium text-zinc-600 ring-1 ring-zinc-200 transition hover:text-accent hover:ring-accent dark:text-zinc-300 dark:ring-zinc-700';
		// Merge our classes into the existing class="page-numbers …" attribute.
		$link = str_replace( 'class="page-numbers', 'class="' . esc_attr( $cls ) . ' page-numbers', $link );
		echo wp_kses_post( $link );
	}
	echo '</nav>';
}

/**
 * URL of the page using a given page template (e.g. 'page-contact.php').
 * Falls back to home when no such page exists.
 *
 * @param string $template Template file name.
 * @return string
 */
function oz_page_url( $template ) {
	static $cache = array();
	if ( ! isset( $cache[ $template ] ) ) {
		$ids = get_posts( array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $template,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		) );
		$cache[ $template ] = $ids ? get_permalink( $ids[0] ) : home_url( '/' );
	}
	return $cache[ $template ];
}

/**
 * Get a post meta value with a fallback.
 */
function oz_meta( $key, $default = '', $post_id = null ) {
	$val = get_post_meta( $post_id ? $post_id : get_the_ID(), $key, true );
	return ( '' === $val || null === $val ) ? $default : $val;
}

/**
 * Albums (oz_album terms) that contain at least one photo.
 *
 * @return WP_Term[]
 */
function oz_gallery_albums() {
	if ( ! taxonomy_exists( 'oz_album' ) ) {
		return array();
	}
	$terms = get_terms( array(
		'taxonomy'   => 'oz_album',
		'hide_empty' => true,
		'orderby'    => 'name',
	) );
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Cover image (attachment ID) for an album. Uses the album's chosen cover
 * (term meta) when set; otherwise falls back to the featured image of its
 * first photo (by menu order, then newest).
 *
 * @param int $term_id Album term ID.
 * @return int Attachment ID, or 0.
 */
function oz_album_cover_id( $term_id ) {
	$chosen = (int) get_term_meta( $term_id, 'oz_album_cover', true );
	if ( $chosen ) {
		return $chosen;
	}
	if ( ! post_type_exists( 'oz_photo' ) ) {
		return 0;
	}
	$photos = get_posts( array(
		'post_type'      => 'oz_photo',
		'posts_per_page' => 1,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_key'       => '_thumbnail_id',
		'tax_query'      => array(
			array(
				'taxonomy' => 'oz_album',
				'field'    => 'term_id',
				'terms'    => $term_id,
			),
		),
	) );
	return $photos ? (int) get_post_thumbnail_id( $photos[0] ) : 0;
}

/**
 * Previous/next photo IDs within the photo's album, using the album's display
 * order (menu order, then newest). 0 when there is no neighbour.
 *
 * @param int|null $post_id Photo ID.
 * @return array{prev:int, next:int}
 */
function oz_album_adjacent( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$out     = array( 'prev' => 0, 'next' => 0 );

	if ( ! taxonomy_exists( 'oz_album' ) ) {
		return $out;
	}
	$terms = get_the_terms( $post_id, 'oz_album' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return $out;
	}
	$term = array_shift( $terms );

	$ids = get_posts( array(
		'post_type'      => 'oz_photo',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'tax_query'      => array(
			array(
				'taxonomy' => 'oz_album',
				'field'    => 'term_id',
				'terms'    => $term->term_id,
			),
		),
	) );

	$i = array_search( (int) $post_id, array_map( 'intval', $ids ), true );
	if ( false === $i ) {
		return $out;
	}
	if ( $i > 0 ) {
		$out['prev'] = (int) $ids[ $i - 1 ];
	}
	if ( $i < count( $ids ) - 1 ) {
		$out['next'] = (int) $ids[ $i + 1 ];
	}
	return $out;
}

/**
 * Parse a "list" textarea into trimmed lines.
 *
 * @param string $text Raw textarea value.
 * @return array
 */
function oz_lines( $text ) {
	$text = (string) $text;
	if ( '' === trim( $text ) ) {
		return array();
	}
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $text ) ), 'strlen' ) );
}

/**
 * Parse a "left | right" textarea into pairs.
 *
 * @param string $text Raw textarea value.
 * @return array
 */
function oz_pairs( $text ) {
	$out = array();
	foreach ( oz_lines( $text ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
	}
	return $out;
}
