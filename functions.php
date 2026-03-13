<?php


function load_css(): void {
    wp_register_style('bootstrap', get_template_directory_uri() . '/css/bootstrap.min.css', array(), false, 'all');
    wp_enqueue_style('bootstrap');

	wp_register_style('main', get_template_directory_uri() . '/css/main.css', array(), false, 'all');
	wp_enqueue_style('main');
}

function load_js(): void {
    wp_register_script('bootstrap', get_template_directory_uri() . '/js/bootstrap.min.js', array('jquery'), false, true);
    wp_enqueue_script('bootstrap');
}

function my_sidebars() {
	register_sidebar(array(
		'name' => 'Page Sidebar',
		'id' => 'page-sidebar',
		'description' => 'Main sidebar for the site',
		'before_widget' => '<div class="widget">',
		'after_widget' => '</div>',
		'before_title' => '<h4 class="widget-title">',
		'after_title' => '</h4>',
	));

	register_sidebar(array(
		'name' => 'Blog Sidebar',
		'id' => 'blog-sidebar',
		'description' => 'Blog sidebar for the site',
		'before_widget' => '<div class="widget">',
		'after_widget' => '</div>',
		'before_title' => '<h4 class="widget-title">',
		'after_title' => '</h4>',
	));
}

function my_first_post_type() {
	register_post_type('cars', [
		'labels' => [
			'name' => 'Cars',
			'singular_name' => 'Car',
		],
		'public' => true,
		'has_archive' => true,
		'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
		'rewrite' => array('slug' => 'our-cars'),
		'menu_icon' => 'dashicons-car',
	]);
}

function my_taxonomy() {
	register_taxonomy('car_brands', 'cars', [
		'labels' => [
			'name' => 'Car Brands',
			'singular_name' => 'Car Brand',
		],
		'public' => true,
		'hierarchical' => true,
	]);
}


add_theme_support('widgets');
add_theme_support('menus');
add_theme_support('post-thumbnails');


add_action('wp_enqueue_scripts', 'load_css');
add_action('wp_enqueue_scripts', 'load_js');
add_action('widgets_init', 'my_sidebars');
add_action('init', 'my_first_post_type');
add_action('init', 'my_taxonomy');

register_nav_menus(array(
		'top-menu' => 'Top Menu Location',
		'mobile-menu' => 'Mobile Menu Location',
		'footer-menu' => 'Footer Menu Location',
	)
);

add_image_size('blog-large', 800, 400, true );
add_image_size('blog-small', 300, 200, true );

