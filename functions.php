<?php
/**
 * # CinemaPress Theme
 *
 * This WordPress theme is designed for usage with the CinemaPress plugin
 * which introduces the posts types that are picked up on by this theme.
 * The theme has originally been designed and developed as a mobile first
 * layout and for high readability standards.
 *
 * @package Cinema_Press_Theme
 * @author Jan Eike Suchard <jan@suchard.cloud>
 * @copyright 2024-2026 Unikino GEGENLICHT
 * @license EUPL-1.2-or-later
 */

/**
 * List of constants for the theme
 *
 * These constants control the output format for the date and time.
 */

require_once "vendor/autoload.php";
require_once 'inc/color-converter.php';
require_once "customizer.php";

use CinemaPress\post_types\Movie;
use CinemaPress\post_types\Screening;

const CINEMA_PRESS__TITLE_SEPARATOR = " | ";
add_action( 'init', function () {
	/* translators: date in US notation */
	define( "CINEMA_PRESS__DATE_FORMAT", __( "m/d/Y", "cinema-press-theme" ) );

	/* translators: time in 12hrs format */
	define( "CINEMA_PRESS__TIME_FORMAT", __( "g:i a", "cinema-press-theme" ) );

	define( "CINEMA_PRESS__DATETIME_FORMAT", CINEMA_PRESS__DATE_FORMAT . CINEMA_PRESS__TITLE_SEPARATOR . CINEMA_PRESS__TIME_FORMAT );
} );

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'cinema-press-theme', get_template_directory() . '/i18n' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'widgets' );
	//  add_theme_support( 'wp-block-styles' );
	add_theme_support( 'widgets-block-editor' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	$header_args = array(
		'default-image'      => get_theme_file_uri( 'static/img/header.png' ),
		'default-text-color' => 'ffffff',
		'width'              => 150,
		'height'             => 30,
		'flex-height'        => true,
		'flex-width'         => true,
	);
	add_theme_support( 'custom-header', $header_args );
	add_theme_support( 'menus' );
	register_nav_menus( array(
		'header'        => __( 'Header Menu', 'cinema-press-theme' ),
		'footer'        => __( 'Footer Link Menu', 'cinema-press-theme' ),
		'footer_bottom' => __( 'Footer Bottom Menu', 'cinema-press-theme' ),
	) );
} );

add_action( 'init', function () {
	add_image_size( 'desktop', 800, 450, true );
	add_image_size( 'mobile', 300, 400, true );
	add_image_size( 'teamie', 250, 333, true );
} );

add_action( 'wp_enqueue_scripts', function () {
	//wp_enqueue_style( 'bulma-root', get_theme_file_uri( 'static/css/root.min.css' ), ver: md5_file( get_theme_file_path( 'static/css/root.min.css' ) ) );
	wp_enqueue_style( 'base-bulma', get_theme_file_uri( 'static/css/bulma.min.css' ), ver: md5_file( get_theme_file_path( 'static/css/bulma.min.css' ) ) );
	wp_enqueue_style( 'base-fa', get_theme_file_uri( 'static/css/fa.min.css' ), ver: md5_file( get_theme_file_path( 'static/css/fa.min.css' ) ) );
	wp_dequeue_style( 'dashicons' );
	wp_enqueue_script( 'theme-navigation', get_theme_file_uri( 'static/js/navigation.min.js' ), ver: md5_file( get_theme_file_path( 'static/js/navigation.min.js' ) ), args: [
		"strategy"  => "defer",
		"in_footer" => true
	] );
} );

add_filter( 'post_thumbnail_html', function ( $html, $post_id, $attr ) {
	$post = get_post( $post_id );
	switch ( get_post_type( $post ) ) {
		case 'screening':
			if ( has_post_thumbnail() ):
				return '<figure class="image">
                            <picture>
                                <source class="is-16by9" media="(min-width: 576px)"
                                        srcset="' . wp_get_attachment_image_url( get_post_thumbnail_id( $post ), 'desktop' ) . '" />
                                <img src="' . wp_get_attachment_image_url( get_post_thumbnail_id(), 'mobile' ) . '" fetchpriority="high" decoding="async"/>
                            </picture>
                        </figure>';
			else:
				return '<figure class="image">
                            <picture>
                                <source class="is-16by9" media="(min-width: 576px)"
                                        srcset="' . get_theme_file_uri( 'static/img/fallback.jpeg' ) . '"/>
                                <img class="is-3by4" src="' . get_theme_file_uri( 'static/img/fallback-mobile.jpeg' ) . '" fetchpriority="high" decoding="async"/>
                            </picture>
                        </figure>';
			endif;
		case 'team_member':
			return '<picture class="image is-3by4 is-bordered team-member">
                                 <source srcset="' . get_the_post_thumbnail_url( $post, 'teamie' ) . '"/>
                                <img src="' . get_theme_file_uri( 'static/img/team-fallback.svg' ) . '" fetchpriority="auto"/>
                            </picture>';
		case 'movie':
			return '<figure class="image">
						<picture style="aspect-ratio: 800/310;">
							<source srcset="' . ( rwmb_meta( 'logo_dark', post_id: $post->ID )['full_url'] ?? "" ) . '" media="(prefers-color-scheme: dark)">
							<source srcset="' . ( rwmb_meta( 'logo', post_id: $post->ID )['full_url'] ?? "" ) . '">
							<img src="' . get_theme_file_uri( 'static/img/movie-fallback.png' ) . '" fetchpriority="high" decoding="async"/>
						</picture>
					</figure>';
		case 'cooperation_partner':
			return '<figure class="image">
						<picture style="max-height: 10rem">
							<source srcset="' . ( rwmb_meta( 'logo_dark', post_id: $post->ID )['full_url'] ?? "" ) . '" media="(prefers-color-scheme: dark)">
							<source srcset="' . ( rwmb_meta( 'logo', post_id: $post->ID )['full_url'] ?? "" ) . '"/>
							<img src="' . get_theme_file_uri( 'static/img/cooperation-fallback.svg' ) . '" fetchpriority="auto"  style="height: 10rem; object-fit: contain;"/>
						</picture>
					</figure>';
		case 'sponsor':
			return '<figure class="image">
						<picture style="max-height: 10rem">
							<source srcset="' . ( rwmb_meta( 'logo_dark', post_id: $post->ID )['full_url'] ?? "" ) . '" media="(prefers-color-scheme: dark)">
							<source srcset="' . ( rwmb_meta( 'logo', post_id: $post->ID )['full_url'] ?? "" ) . '"/>
							<img src="' . get_theme_file_uri( 'static/img/sponsor-fallback.svg' ) . '" fetchpriority="auto"  style="height: 10rem; object-fit: contain;"/>
						</picture>
					</figure>';

	}
	if ( has_post_thumbnail() ):
		$html = '<figure class="image">
                            <picture>
                                <source class="is-16by9" media="(min-width: 576px)"
                                        srcset="' . wp_get_attachment_image_url( get_post_thumbnail_id(), 'desktop' ) . '"/>
                                <img src="' . wp_get_attachment_image_url( get_post_thumbnail_id(), 'mobile' ) . '" fetchpriority="auto"/>
                            </picture>
                        </figure>';
	else:
		$html = '<figure class="image">
                            <picture>
                                <source class="is-16by9" media="(min-width: 576px)"
                                        srcset="' . get_theme_file_uri( 'static/img/fallback.jpeg' ) . '"/>
                                <img class="is-3by4" src="' . get_theme_file_uri( 'static/img/fallback-mobile.jpeg' ) . '" fetchpriority="auto"/>
                            </picture>
                        </figure>';
	endif;

	return $html;
}, 10, 3 );

add_action( 'widgets_init',
	function () {
		/* Register the 'primary' sidebar. */
		register_sidebar(
			array(
				'id'            => 'footer',
				'name'          => __( 'Footer Widgets' ),
				'description'   => __( 'A short description of the sidebar.' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);
		/* Repeat register_sidebar() code for additional sidebars. */
	}
);

add_action( "customize_register", "configure_customizer" );

add_action( 'wp_head', function () {
	echo '<style id="page-root-styles">' . file_get_contents( get_theme_file_path( 'static/css/root.min.css' ) ) . '</style>';

	$light_text_color = get_theme_mod( 'text_color_light', "#000000" );
	$primary_color    = get_theme_mod( 'primary_color_light', "#ffdd00" );

	$dark_text_color    = get_theme_mod( 'text_color_dark', "#ffdd00" );
	$dark_primary_color = get_theme_mod( 'primary_color_dark', "#000000" );

	$primary_color_hsl = hex2hsl( $primary_color );
	$text_color_hsl    = hex2hsl( $light_text_color );

	$dark_primary_color_hsl = hex2hsl( $dark_primary_color );
	$dark_text_color_hsl    = hex2hsl( $dark_text_color );

	$light_h = round( $primary_color_hsl[0] * 360 ) . "deg";
	$light_s = $primary_color_hsl[1] * 100 . "%";
	$light_l = $primary_color_hsl[2] * 100 . "%";

	$light_text_h = round( $text_color_hsl[0] * 360 ) . "deg";
	$light_text_s = $text_color_hsl[1] * 100 . "%";
	$light_text_l = $text_color_hsl[2] * 100 . "%";

	$dark_h = round( $dark_primary_color_hsl[0] * 360 ) . "deg";
	$dark_s = $dark_primary_color_hsl[1] * 100 . "%";
	$dark_l = $dark_primary_color_hsl[2] * 100 . "%";

	$dark_text_h = round( $dark_text_color_hsl[0] * 360 ) . "deg";
	$dark_text_s = $dark_text_color_hsl[1] * 100 . "%";
	$dark_text_l = $dark_text_color_hsl[2] * 100 . "%";

	echo "<style id='light-branding'>
		:root {
			--h: $light_h;
			--s: $light_s;
			--l: $light_l;

			--h-text : $light_text_h;
			--s-text : $light_text_s;
			--l-text : $light_text_l;
		}
	</style>";

	echo "<style id='dark-branding' media='(prefers-color-scheme: dark)'>
		:root {
			--h: $dark_h;
			--s: $dark_s;
			--l: $dark_l;

			--h-text : $dark_text_h;
			--s-text : $dark_text_s;
			--l-text : $dark_text_l;
		}
	</style>";

	echo '<style id="base-style">' . file_get_contents( get_theme_file_path( 'style.min.css' ) ) . '</style>';
	echo "<style id='base-font'>@font-face {
  font-family: 'Readex Pro';
  font-style: normal;
  font-weight: 100 900;
  font-display: swap;
  src: url('" . get_theme_file_uri( "static/webfonts/readex/readexpro.woff2" ) . "')
}</style>";
	echo '<style>:root{--text-font: ' . get_theme_mod( 'text_font_family', "InterVariable" ) . " ; --heading-font: '" . get_theme_mod( 'heading_font_family', 'Readex Pro' ) . "' ;}</style>";
} );


add_filter( 'show_admin_bar', '__return_false' );

add_action( 'send_headers', function () {
	header( 'X-CinemaPress-Theme-Version: ' . wp_get_theme()->get( 'Version' ) );
} );

add_filter( 'pre_get_document_title', function ( $title ) {
	$sep = apply_filters( 'document_title_separator', '-' );

	if ( is_front_page() ) {
		return get_bloginfo( 'name' ) . " $sep " . get_bloginfo( 'description' );
	}

	if ( is_singular( 'screening' ) ) {
		$movie       = Screening::movie( get_post() );
		$movie_title = Movie::title( $movie->ID );
		$start_time  = Screening::screening_start( get_post(), CINEMA_PRESS__DATE_FORMAT );

		return sprintf( __( '%1$s on %2$s', 'cinema-press-theme' ), $movie_title, $start_time ) . " $sep " . get_bloginfo( 'name' );
	}

	if ( is_singular( 'team_member' ) ) {
		return sprintf( __( 'Our teamie %1$s', 'cinema-press-theme' ), get_the_title( get_post() ) ) . " $sep " . get_bloginfo( 'name' );
	}

	if ( is_singular( 'cooperation_partner' ) ) {
		return sprintf( __( 'Our cooperations with %1$s', 'cinema-press-theme' ), get_the_title( get_post() ) ) . " $sep " . get_bloginfo( 'name' );
	}

	if ( is_singular( 'sponsor' ) ) {
		return sprintf( __( 'Our sponsor: %1$s', 'cinemas-press-theme' ), get_the_title( get_post() ) ) . " $sep " . get_bloginfo( 'name' );
	}

	if ( is_post_type_archive( '' ) ) {
		return "";
	}
} );


if ( ! function_exists( 'cinema_press__check_theme_updates' ) ) {
	function cinema_press__check_theme_updates( $update, $theme_data, $theme_file ) {
		static $response = false;

		if ( empty( $theme_data['UpdateURI'] ) || ! empty( $update ) ) {
			return $update;
		}

		if ( $response === false ) {
			$response = wp_remote_get( $theme_data['UpdateURI'] );
		}

		if ( empty( $response['body'] ) ) {
			return $update;
		}

		$custom_theme_data = json_decode( $response['body'], true );

		if ( ! empty( $custom_theme_data[ $theme_file ] ) ) {
			return $custom_theme_data[ $theme_file ];
		} else {
			return $update;
		}
	}
}

add_filter( 'update_themes_cinema-press.net', 'cinema_press__check_theme_updates', 10, 3 );