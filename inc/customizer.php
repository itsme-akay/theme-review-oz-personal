<?php
/**
 * Customizer — singleton content + theme options.
 *
 * @package OZ_Personal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a homepage block is enabled (default on).
 *
 * @param string $key Block key.
 * @return bool
 */
function oz_block_on( $key ) {
	return (bool) get_theme_mod( 'oz_block_' . $key, true );
}

/**
 * The services archive layout ("cards" | "plans").
 */
function oz_services_layout() {
	$v = get_theme_mod( 'oz_services_layout', 'cards' );
	return in_array( $v, array( 'cards', 'plans' ), true ) ? $v : 'cards';
}

function oz_sanitize_checkbox( $v ) { return (bool) $v; }
function oz_sanitize_key_choice( $v ) { return sanitize_key( $v ); }

/**
 * Choices for a "pick a gallery photo" select control:
 * 0 => placeholder, then attachment-backed photos labelled "Album — Title".
 *
 * @return array<int,string>
 */
function oz_gallery_photo_choices() {
	$choices = array( 0 => __( '— None —', 'oz-personal' ) );
	if ( ! post_type_exists( 'oz_photo' ) ) {
		return $choices;
	}
	$photos = get_posts( array(
		'post_type'      => 'oz_photo',
		'posts_per_page' => 100,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	) );
	foreach ( $photos as $photo ) {
		$album = get_the_terms( $photo->ID, 'oz_album' );
		$pre   = ( $album && ! is_wp_error( $album ) ) ? $album[0]->name . ' — ' : '';
		$choices[ $photo->ID ] = $pre . get_the_title( $photo );
	}
	return $choices;
}

/**
 * Register Customizer settings & controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function oz_customize_register( $wp_customize ) {

	$text  = 'sanitize_text_field';
	$area  = 'sanitize_textarea_field';
	$url   = 'esc_url_raw';

	// Helper to add a simple setting + control.
	$add = function ( $id, $args ) use ( $wp_customize ) {
		$wp_customize->add_setting( $id, array(
			'default'           => isset( $args['default'] ) ? $args['default'] : '',
			'sanitize_callback' => isset( $args['sanitize'] ) ? $args['sanitize'] : 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $args['label'],
			'section' => $args['section'],
			'type'    => isset( $args['type'] ) ? $args['type'] : 'text',
			'choices' => isset( $args['choices'] ) ? $args['choices'] : array(),
		) );
	};

	/* ---- Profile ------------------------------------------------------- */
	$wp_customize->add_section( 'oz_profile', array( 'title' => __( 'OZ: Profile', 'oz-personal' ), 'priority' => 25 ) );
	$add( 'oz_initials', array( 'label' => __( 'Initials (avatar)', 'oz-personal' ), 'section' => 'oz_profile', 'default' => 'JH' ) );
	$add( 'oz_role', array( 'label' => __( 'Role / subtitle', 'oz-personal' ), 'section' => 'oz_profile', 'default' => 'Designer, builder, and lifelong tinkerer' ) );
	$add( 'oz_tagline', array( 'label' => __( 'Tagline (hero H1)', 'oz-personal' ), 'section' => 'oz_profile', 'default' => 'I design and build calm software — and write about the craft behind it.' ) );
	$add( 'oz_hero_intro', array( 'label' => __( 'Hero intro paragraph', 'oz-personal' ), 'section' => 'oz_profile', 'type' => 'textarea', 'sanitize' => $area ) );
	$add( 'oz_email', array( 'label' => __( 'Email', 'oz-personal' ), 'section' => 'oz_profile', 'type' => 'email', 'sanitize' => 'sanitize_email', 'default' => 'hello@ozwebexpert.com' ) );
	$add( 'oz_copyright', array( 'label' => __( 'Footer copyright name', 'oz-personal' ), 'section' => 'oz_profile' ) );

	/* ---- Social -------------------------------------------------------- */
	$wp_customize->add_section( 'oz_social', array( 'title' => __( 'OZ: Social links', 'oz-personal' ), 'priority' => 26 ) );
	foreach ( array( 'x' => 'X / Twitter', 'github' => 'GitHub', 'linkedin' => 'LinkedIn', 'dribbble' => 'Dribbble' ) as $k => $label ) {
		$add( 'oz_social_' . $k, array( 'label' => $label, 'section' => 'oz_social', 'type' => 'url', 'sanitize' => $url ) );
	}

	/* ---- Newsletter ---------------------------------------------------- */
	$wp_customize->add_section( 'oz_newsletter', array( 'title' => __( 'OZ: Newsletter', 'oz-personal' ), 'priority' => 27 ) );
	$add( 'oz_news_title', array( 'label' => __( 'Title', 'oz-personal' ), 'section' => 'oz_newsletter', 'default' => 'Stay in the loop' ) );
	$add( 'oz_news_text', array( 'label' => __( 'Text', 'oz-personal' ), 'section' => 'oz_newsletter', 'type' => 'textarea', 'sanitize' => $area, 'default' => 'Occasional notes on design, code, and the systems behind good products. No spam — unsubscribe anytime.' ) );
	$add( 'oz_news_placeholder', array( 'label' => __( 'Input placeholder', 'oz-personal' ), 'section' => 'oz_newsletter', 'default' => 'you@example.com' ) );
	$add( 'oz_news_cta', array( 'label' => __( 'Button label', 'oz-personal' ), 'section' => 'oz_newsletter', 'default' => 'Join' ) );

	/* ---- Contact ------------------------------------------------------- */
	$wp_customize->add_section( 'oz_contact', array( 'title' => __( 'OZ: Contact page', 'oz-personal' ), 'priority' => 28 ) );
	$add( 'oz_contact_title', array( 'label' => __( 'Title', 'oz-personal' ), 'section' => 'oz_contact', 'default' => 'Let’s build something' ) );
	$add( 'oz_contact_text', array( 'label' => __( 'Intro text', 'oz-personal' ), 'section' => 'oz_contact', 'type' => 'textarea', 'sanitize' => $area, 'default' => 'Have a project, a question, or just want to say hello? Send a note and I’ll get back to you soon.' ) );
	$add( 'oz_contact_name_ph', array( 'label' => __( 'Name placeholder', 'oz-personal' ), 'section' => 'oz_contact', 'default' => 'Your name' ) );
	$add( 'oz_contact_email_ph', array( 'label' => __( 'Email placeholder', 'oz-personal' ), 'section' => 'oz_contact', 'default' => 'you@example.com' ) );
	$add( 'oz_contact_msg_ph', array( 'label' => __( 'Message placeholder', 'oz-personal' ), 'section' => 'oz_contact', 'default' => 'Tell me a little about it…' ) );
	$add( 'oz_contact_cta', array( 'label' => __( 'Button label', 'oz-personal' ), 'section' => 'oz_contact', 'default' => 'Send message' ) );

	/* ---- Appearance ---------------------------------------------------- */
	$wp_customize->add_section( 'oz_appearance', array( 'title' => __( 'OZ: Appearance', 'oz-personal' ), 'priority' => 24 ) );
	$preset_choices = array();
	foreach ( oz_accent_presets() as $key => $p ) {
		$preset_choices[ $key ] = $p['name'];
	}
	$add( 'oz_accent_preset', array( 'label' => __( 'Default accent', 'oz-personal' ), 'section' => 'oz_appearance', 'type' => 'select', 'choices' => $preset_choices, 'sanitize' => 'oz_sanitize_key_choice', 'default' => 'teal' ) );
	$add( 'oz_default_mode', array( 'label' => __( 'Default colour mode', 'oz-personal' ), 'section' => 'oz_appearance', 'type' => 'radio', 'choices' => array( 'light' => __( 'Light', 'oz-personal' ), 'dark' => __( 'Dark', 'oz-personal' ), 'system' => __( 'System', 'oz-personal' ) ), 'sanitize' => 'oz_sanitize_key_choice', 'default' => 'system' ) );
	$add( 'oz_services_layout', array( 'label' => __( 'Services layout', 'oz-personal' ), 'section' => 'oz_appearance', 'type' => 'radio', 'choices' => array( 'cards' => __( 'Cards', 'oz-personal' ), 'plans' => __( 'Plans (pricing)', 'oz-personal' ) ), 'sanitize' => 'oz_sanitize_key_choice', 'default' => 'cards' ) );

	$oz_header_choices = array();
	foreach ( oz_header_styles() as $key => $style ) {
		$oz_header_choices[ $key ] = $style['label'];
	}
	$add( 'oz_header_style', array( 'label' => __( 'Header menu style', 'oz-personal' ), 'section' => 'oz_appearance', 'type' => 'radio', 'choices' => $oz_header_choices, 'sanitize' => 'oz_sanitize_key_choice', 'default' => 'segmented' ) );

	/* ---- Gallery index ------------------------------------------------- */
	$wp_customize->add_section( 'oz_gallery', array( 'title' => __( 'OZ: Gallery', 'oz-personal' ), 'priority' => 27 ) );
	$add( 'oz_gallery_title', array( 'label' => __( 'Gallery heading', 'oz-personal' ), 'section' => 'oz_gallery', 'default' => __( 'Photo gallery', 'oz-personal' ) ) );
	$add( 'oz_gallery_intro', array( 'label' => __( 'Gallery intro', 'oz-personal' ), 'section' => 'oz_gallery', 'type' => 'textarea', 'sanitize' => $area ) );

	/* ---- Homepage photo strip ----------------------------------------- */
	$wp_customize->add_section( 'oz_photostrip', array(
		'title'       => __( 'OZ: Photo strip', 'oz-personal' ),
		'priority'    => 28,
		'description' => __( 'Up to 5 tiles for the tilted strip on the home page. Each tile can use a photo from your gallery, or an uploaded image. A gallery photo takes precedence; empty tiles show a gradient placeholder with the caption.', 'oz-personal' ),
	) );
	$oz_strip_defaults = array( 'Studio', 'Talk', 'Desk', 'Trail', 'Team' );
	$oz_photo_choices  = oz_gallery_photo_choices();
	for ( $i = 1; $i <= 5; $i++ ) {
		// 1) Gallery photo picker (only when the gallery exists).
		if ( count( $oz_photo_choices ) > 1 ) {
			$wp_customize->add_setting( 'oz_strip_photo_' . $i, array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			) );
			$wp_customize->add_control( 'oz_strip_photo_' . $i, array(
				'label'   => sprintf( __( 'Tile %d — gallery photo', 'oz-personal' ), $i ),
				'section' => 'oz_photostrip',
				'type'    => 'select',
				'choices' => $oz_photo_choices,
			) );
		}
		// 2) Uploaded image (fallback when no gallery photo chosen).
		$wp_customize->add_setting( 'oz_strip_img_' . $i, array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'oz_strip_img_' . $i, array(
			'label'     => sprintf( __( 'Tile %d — uploaded image', 'oz-personal' ), $i ),
			'section'   => 'oz_photostrip',
			'mime_type' => 'image',
		) ) );
		// 3) Caption.
		$wp_customize->add_setting( 'oz_strip_cap_' . $i, array(
			'default'           => $oz_strip_defaults[ $i - 1 ],
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( 'oz_strip_cap_' . $i, array(
			'label'   => sprintf( __( 'Tile %d — caption', 'oz-personal' ), $i ),
			'section' => 'oz_photostrip',
			'type'    => 'text',
		) );
	}

	/* ---- Homepage blocks ---------------------------------------------- */
	$wp_customize->add_section( 'oz_blocks', array( 'title' => __( 'OZ: Homepage sections', 'oz-personal' ), 'priority' => 29 ) );
	$blocks = array(
		'hero'               => __( 'Hero', 'oz-personal' ),
		'photoStrip'         => __( 'Photo strip', 'oz-personal' ),
		'articlesFeed'       => __( 'Articles feed', 'oz-personal' ),
		'newsletter'         => __( 'Newsletter', 'oz-personal' ),
		'workExperience'     => __( 'Work experience', 'oz-personal' ),
		'skills'             => __( 'Skills', 'oz-personal' ),
		'clients'            => __( 'Clients', 'oz-personal' ),
		'testimonialsTeaser' => __( 'Testimonials teaser', 'oz-personal' ),
	);
	foreach ( $blocks as $key => $label ) {
		$wp_customize->add_setting( 'oz_block_' . $key, array( 'default' => true, 'sanitize_callback' => 'oz_sanitize_checkbox', 'transport' => 'refresh' ) );
		$wp_customize->add_control( 'oz_block_' . $key, array( 'label' => $label, 'section' => 'oz_blocks', 'type' => 'checkbox' ) );
	}

	$wp_customize->get_setting( 'blogname' )->transport        = 'refresh';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'refresh';

	// Live-preview (postMessage) for appearance settings.
	$wp_customize->get_setting( 'oz_accent_preset' )->transport = 'postMessage';
	$wp_customize->get_setting( 'oz_default_mode' )->transport  = 'postMessage';
}
add_action( 'customize_register', 'oz_customize_register' );

/**
 * When the default colour mode changes in the Customizer, bump a version so the
 * front-end anti-flash script resets visitors' saved choice to the new default.
 */
function oz_bump_mode_version() {
	$mode = get_theme_mod( 'oz_default_mode', 'system' );
	if ( get_option( 'oz_mode_last' ) !== $mode ) {
		update_option( 'oz_mode_last', $mode );
		update_option( 'oz_mode_version', (string) time() );
	}
}
add_action( 'customize_save_after', 'oz_bump_mode_version' );

/**
 * Enqueue the Customizer live-preview script + pass the accent preset map.
 */
function oz_customize_preview_js() {
	wp_enqueue_script( 'oz-customize-preview', OZ_URI . '/assets/js/customizer-preview.js', array( 'customize-preview' ), OZ_VERSION, true );
	$map = array();
	foreach ( oz_accent_presets() as $key => $p ) {
		$map[ $key ] = array(
			'accent'       => oz_hex_to_channels( $p['accent'] ),
			'accentStrong' => oz_hex_to_channels( $p['accentStrong'] ),
		);
	}
	wp_localize_script( 'oz-customize-preview', 'OZ_PREVIEW', array( 'presets' => $map ) );
}
add_action( 'customize_preview_init', 'oz_customize_preview_js' );
