<?php

if ( ! defined( '_S_VERSION' ) ) {
	define( '_S_VERSION', '1.0.0' );
}

function borzz_setup() {
	load_theme_textdomain( 'borzz', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );

	add_theme_support( 'title-tag' );

	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'borzz' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'borzz_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'borzz_setup' );

function borzz_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'borzz_content_width', 640 );
}
add_action( 'after_setup_theme', 'borzz_content_width', 0 );

function borzz_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'borzz' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'borzz' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'borzz_widgets_init' );

function borzz_scripts() {
	wp_enqueue_style( 'borzz-style', get_stylesheet_uri(), array(), _S_VERSION );

	   wp_enqueue_style( 'main-css', get_stylesheet_directory_uri() . '/src/css/index.css', array(), filemtime( get_theme_file_path( '/src/css/index.css' ) )  );
	   wp_enqueue_style( 'product-css', get_stylesheet_directory_uri() . '/src/css/pages/product.css', array(), filemtime( get_theme_file_path( '/src/css/pages/product.css' ) )  );
	   wp_enqueue_style( 'news-css', get_stylesheet_directory_uri() . '/src/css/pages/news.css', array(), filemtime( get_theme_file_path( '/src/css/pages/news.css' ) )  );

    wp_enqueue_script( 'gsap', get_stylesheet_directory_uri() . '/src/js/vendor/gsap.min.js', array(), filemtime( get_theme_file_path( '/src/js/vendor/gsap.min.js' ) ), true );
    wp_enqueue_script( 'gsap-scrolltrigger', get_stylesheet_directory_uri() . '/src/js/vendor/gsap-scroll-trigger.min.js', array( 'gsap' ), filemtime( get_theme_file_path( '/src/js/vendor/gsap-scroll-trigger.min.js' ) ), true );
    wp_enqueue_script( 'index-js', get_stylesheet_directory_uri() . '/src/index.js', array( 'gsap', 'gsap-scrolltrigger' ), filemtime( get_theme_file_path( '/src/index.js' ) ), true );

    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
}
add_action( 'wp_enqueue_scripts', 'borzz_scripts' );
