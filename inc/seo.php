<?php
/**
 * SEO: meta description, Open Graph, Twitter Card, canonical, JSON-LD.
 * Disabled automatically when a dedicated SEO plugin is active.
 *
 * @package OZ_Personal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function oz_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'The_SEO_Framework\\Load' );
}

function oz_seo_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		$desc = ! empty( $post->post_excerpt ) ? $post->post_excerpt : wp_strip_all_tags( $post->post_content );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	} else {
		$desc = get_bloginfo( 'description' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	return mb_substr( $desc, 0, 160 );
}

function oz_seo_head() {
	if ( oz_seo_plugin_active() ) {
		return;
	}

	$desc  = oz_seo_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( null, null ) );
	$type  = is_singular( 'post' ) ? 'article' : 'website';

	// Only advertise a real image — never the gradient placeholder.
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'full' );
	} elseif ( has_custom_logo() ) {
		$image = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' );
	} elseif ( has_site_icon() ) {
		$image = get_site_icon_url( 512 );
	}

	echo "\n<!-- OZ Personal SEO -->\n";
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );

	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_bloginfo( 'language' ) ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
	if ( is_singular( 'post' ) ) {
		printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( 'c' ) ) );
		printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( 'c' ) ) );
	}

	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $image ) {
		printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image ) );
	}

	oz_seo_jsonld();
	echo "<!-- /OZ Personal SEO -->\n";
}
add_action( 'wp_head', 'oz_seo_head', 5 );

function oz_seo_jsonld() {
	$graph   = array();
	$profile = oz_profile();

	$same_as = array();
	foreach ( oz_social_items() as $s ) {
		$same_as[] = $s['href'];
	}
	$person = array(
		'@type' => 'Person',
		'@id'   => home_url( '/#person' ),
		'name'  => $profile['name'],
		'url'   => home_url( '/' ),
	);
	if ( $same_as ) {
		$person['sameAs'] = $same_as;
	}
	$graph[] = $person;
	$graph[] = array(
		'@type'     => 'WebSite',
		'@id'       => home_url( '/#website' ),
		'url'       => home_url( '/' ),
		'name'      => $profile['name'],
		'publisher' => array( '@id' => home_url( '/#person' ) ),
	);

	if ( is_singular( 'post' ) ) {
		$article = array(
			'@type'            => 'Article',
			'headline'         => get_the_title(),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'author'           => array( '@id' => home_url( '/#person' ) ),
			'publisher'        => array( '@id' => home_url( '/#person' ) ),
			'mainEntityOfPage' => get_permalink(),
		);
		if ( has_post_thumbnail() ) {
			$article['image'] = get_the_post_thumbnail_url( null, 'full' );
		}
		$graph[] = $article;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
