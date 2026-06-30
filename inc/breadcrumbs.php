<?php
/**
 * Breadcrumbs — trail markup + BreadcrumbList JSON-LD.
 *
 * Mirrors the prototype's BREADCRUMBS map. Home is prepended; the last crumb
 * is the current page (not linked).
 *
 * @package OZ_Personal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The primary-menu label for a given page/object, if it appears in the menu.
 * Lets breadcrumbs read "About" (the menu item) rather than a long page H1.
 *
 * @param int $object_id Page/object ID.
 * @return string Menu item title, or '' when not in the menu.
 */
function oz_menu_label_for( $object_id ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['primary'] ) ) {
		return '';
	}
	$items = wp_get_nav_menu_items( $locations['primary'] );
	if ( ! $items ) {
		return '';
	}
	foreach ( $items as $item ) {
		if ( 'post_type' === $item->type && (int) $item->object_id === (int) $object_id ) {
			return $item->title;
		}
	}
	return '';
}

/**
 * Menu label for a page if present, otherwise the supplied fallback.
 *
 * @param int    $object_id Page ID.
 * @param string $fallback  Default label (usually the title).
 * @return string
 */
function oz_crumb_label( $object_id, $fallback ) {
	$label = oz_menu_label_for( $object_id );
	return '' !== $label ? $label : $fallback;
}

/**
 * Build the breadcrumb trail for the current context.
 *
 * @return array List of { label, url? }. Empty on the front page.
 */
function oz_breadcrumb_items() {
	if ( is_front_page() ) {
		return array();
	}

	$items     = array( array( 'label' => __( 'Home', 'oz-personal' ), 'url' => home_url( '/' ) ) );
	$posts_url = get_permalink( (int) get_option( 'page_for_posts' ) );

	if ( is_home() ) {
		$items[] = array( 'label' => __( 'Articles', 'oz-personal' ) );
	} elseif ( is_singular( 'post' ) ) {
		$items[] = array( 'label' => __( 'Articles', 'oz-personal' ), 'url' => $posts_url ? $posts_url : home_url( '/' ) );
		$items[] = array( 'label' => get_the_title() );
	} elseif ( is_post_type_archive( 'oz_project' ) ) {
		$items[] = array( 'label' => __( 'Projects', 'oz-personal' ) );
	} elseif ( is_singular( 'oz_project' ) ) {
		$items[] = array( 'label' => __( 'Projects', 'oz-personal' ), 'url' => get_post_type_archive_link( 'oz_project' ) );
		$items[] = array( 'label' => get_the_title() );
	} elseif ( is_post_type_archive( 'oz_portfolio' ) ) {
		$items[] = array( 'label' => __( 'Portfolio', 'oz-personal' ) );
	} elseif ( is_singular( 'oz_portfolio' ) ) {
		$items[] = array( 'label' => __( 'Portfolio', 'oz-personal' ), 'url' => get_post_type_archive_link( 'oz_portfolio' ) );
		$items[] = array( 'label' => get_the_title() );
	} elseif ( is_post_type_archive( 'oz_service' ) ) {
		$items[] = array( 'label' => __( 'Services', 'oz-personal' ) );
	} elseif ( is_singular( 'oz_service' ) ) {
		$items[] = array( 'label' => __( 'Services', 'oz-personal' ), 'url' => get_post_type_archive_link( 'oz_service' ) );
		$items[] = array( 'label' => get_the_title() );
	} elseif ( is_post_type_archive( 'oz_testimonial' ) ) {
		$items[] = array( 'label' => __( 'Testimonials', 'oz-personal' ) );
	} elseif ( is_post_type_archive( 'oz_photo' ) ) {
		$items[] = array( 'label' => __( 'Gallery', 'oz-personal' ) );
	} elseif ( is_tax( 'oz_album' ) ) {
		$items[] = array( 'label' => __( 'Gallery', 'oz-personal' ), 'url' => get_post_type_archive_link( 'oz_photo' ) );
		$items[] = array( 'label' => single_term_title( '', false ) );
	} elseif ( is_singular( 'oz_photo' ) ) {
		$items[] = array( 'label' => __( 'Gallery', 'oz-personal' ), 'url' => get_post_type_archive_link( 'oz_photo' ) );
		$album = get_the_terms( get_the_ID(), 'oz_album' );
		if ( $album && ! is_wp_error( $album ) ) {
			$term    = array_shift( $album );
			$items[] = array( 'label' => $term->name, 'url' => get_term_link( $term ) );
		}
		$items[] = array( 'label' => get_the_title() );
	} elseif ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $anc ) {
			$items[] = array( 'label' => oz_crumb_label( $anc, get_the_title( $anc ) ), 'url' => get_permalink( $anc ) );
		}
		$items[] = array( 'label' => oz_crumb_label( get_the_ID(), get_the_title() ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$items[] = array( 'label' => single_term_title( '', false ) );
	} elseif ( is_search() ) {
		$items[] = array( 'label' => __( 'Search', 'oz-personal' ) );
	} elseif ( is_404() ) {
		$items[] = array( 'label' => __( 'Not found', 'oz-personal' ) );
	} elseif ( is_archive() ) {
		$items[] = array( 'label' => get_the_archive_title() );
	}

	return $items;
}

/**
 * Output the breadcrumb <ol> (matches the prototype markup).
 */
function oz_breadcrumbs() {
	$items = oz_breadcrumb_items();
	if ( empty( $items ) ) {
		return;
	}
	$sep = '<svg aria-hidden="true" class="h-4 w-4 flex-none text-zinc-300 dark:text-zinc-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>';
	echo '<ol class="flex items-center gap-1.5 overflow-x-auto whitespace-nowrap text-sm [-ms-overflow-style:none] [scrollbar-width:none]">';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $it ) {
		echo '<li class="flex shrink-0 items-center gap-1.5">';
		if ( $i > 0 ) {
			echo wp_kses( $sep, oz_kses_svg() );
		}
		if ( $i === $last || empty( $it['url'] ) ) {
			printf( '<span class="font-medium text-zinc-700 dark:text-zinc-300" aria-current="page">%s</span>', esc_html( $it['label'] ) );
		} else {
			printf( '<a href="%s" class="text-zinc-500 transition hover:text-accent dark:text-zinc-400">%s</a>', esc_url( $it['url'] ), esc_html( $it['label'] ) );
		}
		echo '</li>';
	}
	echo '</ol>';
}

/**
 * BreadcrumbList JSON-LD for the current context.
 */
function oz_breadcrumb_jsonld() {
	$items = oz_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	$list = array();
	foreach ( $items as $i => $it ) {
		$entry = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $it['label'],
		);
		if ( ! empty( $it['url'] ) ) {
			$entry['item'] = $it['url'];
		}
		$list[] = $entry;
	}
	$data = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $list,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'oz_breadcrumb_jsonld', 8 );
