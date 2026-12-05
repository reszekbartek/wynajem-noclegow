<?php
/** Uproszczenia wyników wyszukiwania MotoPress. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$disable_recommendation = function( $enabled ) {
	return ! is_admin() && function_exists( 'mphb_is_search_results_page' ) && mphb_is_search_results_page()
		? false
		: $enabled;
};
add_filter( 'option_mphb_enable_recommendation', $disable_recommendation );
add_filter( 'default_option_mphb_enable_recommendation', $disable_recommendation );

add_filter( 'the_title', function( $title, $post_id ) {
	if ( ! is_admin() && is_main_query() && in_the_loop() && (int) $post_id === (int) get_queried_object_id() ) {
		$translations = array(
			'Search Results'      => 'Wyniki wyszukiwania',
			'Search Availability' => 'Sprawdź dostępność',
			'Booking Confirmation' => 'Potwierdzenie rezerwacji',
		);
		return $translations[ $title ] ?? $title;
	}
	return $title;
}, 10, 2 );

add_action( 'wp', function() {
	if ( function_exists( 'mphb_is_checkout_page' ) && mphb_is_checkout_page() ) {
		remove_action( 'mphb_sc_checkout_before_form', array( '\MPHB\Views\Shortcodes\CheckoutView', 'renderLoginForm' ), 10 );
	}
}, 20 );

add_action( 'wp_enqueue_scripts', function() {
	if ( ! function_exists( 'mphb_is_search_results_page' ) || ! mphb_is_search_results_page() ) {
		return;
	}
	wp_enqueue_style( 'motyw-rezerwacja', get_theme_file_uri( 'assets/css/rezerwacja.css' ), array( 'motyw' ), filemtime( get_theme_file_path( 'assets/css/rezerwacja.css' ) ) );
	wp_enqueue_style( 'motyw-galeria', get_theme_file_uri( 'assets/css/noclegi.css' ), array( 'motyw-rezerwacja' ), filemtime( get_theme_file_path( 'assets/css/noclegi.css' ) ) );
	wp_enqueue_script( 'motyw-rezerwacja', get_theme_file_uri( 'assets/js/rezerwacja.js' ), array(), filemtime( get_theme_file_path( 'assets/js/rezerwacja.js' ) ), true );
	wp_enqueue_script( 'motyw-galeria', get_theme_file_uri( 'assets/js/galeria.js' ), array(), filemtime( get_theme_file_path( 'assets/js/galeria.js' ) ), true );
} );

add_filter( 'mphb_loop_room_type_gallery_main_slider_image_link', function( $link ) {
	return ! is_admin() && function_exists( 'mphb_is_search_results_page' ) && mphb_is_search_results_page() ? 'file' : $link;
} );

add_action( 'pre_get_posts', function( $query ) {
	if ( is_admin() || $query->is_main_query() || ! function_exists( 'mphb_is_search_results_page' ) || ! mphb_is_search_results_page() ) {
		return;
	}
	if ( 'mphb_room_type' !== $query->get( 'post_type' ) || -1 !== (int) $query->get( 'posts_per_page' ) ) {
		return;
	}
	$requested = isset( $_GET['mphb_room_type_id'] ) ? absint( wp_unslash( $_GET['mphb_room_type_id'] ) ) : 0;
	if ( ! $requested ) {
		return;
	}
	$available = array_map( 'absint', (array) $query->get( 'post__in' ) );
	$query->set( 'post__in', in_array( $requested, $available, true ) ? array( $requested ) : array( 0 ) );
}, 20 );
