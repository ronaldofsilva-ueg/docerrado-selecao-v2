<?php

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'storefront-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme( 'storefront' )->get( 'Version' ) );
	wp_enqueue_style( 'docerrado-base', get_stylesheet_uri(), array( 'storefront-style' ), wp_get_theme()->get( 'Version' ) );
}, 20 );

add_action( 'wp_head', function () {
	printf( '<link rel="icon" href="%s" type="image/svg+xml">', esc_url( get_stylesheet_directory_uri() . '/assets/simbolo.svg' ) );
} );

function storefront_site_title_or_logo( $echo = true ) {
	$html = sprintf(
		'<a class="dc-logo" href="%s" rel="home"><img src="%s" alt="%s"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( get_stylesheet_directory_uri() . '/assets/logo.svg' ),
		esc_attr( get_bloginfo( 'name' ) )
	);
	if ( ! $echo ) {
		return $html;
	}
	echo $html;
}
