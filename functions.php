<?php
/**
 * Тема «Вершина».
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VRSH_VER', '1.1.1' );
define( 'VRSH_PHONE', '+38 063 563 00 30' );
define( 'VRSH_PHONE_TEL', '+380635630030' );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	register_nav_menus( array( 'primary' => 'Головне меню' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'vershyna', $uri . '/assets/css/main.css', array(), VRSH_VER );
	wp_enqueue_script( 'vershyna', $uri . '/assets/js/app.js', array(), VRSH_VER, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'vershyna', 'VRSH', array( 'ajax' => admin_url( 'admin-ajax.php' ) ) );
} );

/* Шрифти лежать у темі: попередньо завантажуємо кириличні файли */
add_action( 'wp_head', function () {
	$uri = get_template_directory_uri() . '/assets/fonts/';
	foreach ( array( 'unbounded-cyrillic', 'onest-cyrillic' ) as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $uri . $f . '.woff2' ) );
	}
}, 2 );

/* Клас сторінки для стилів: pg-home, pg-about ... */
add_filter( 'body_class', function ( $classes ) {
	$map = array(
		'pro-shkolu' => 'pg-about',
		'vstup'      => 'pg-admission',
		'vchyteli'   => 'pg-teachers',
		'novyny'     => 'pg-news',
		'kontakty'   => 'pg-contacts',
	);
	if ( is_front_page() ) {
		$classes[] = 'pg-home';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $map[ $slug ] ) ) {
			$classes[] = $map[ $slug ];
		}
	}
	return $classes;
} );

/* Elementor: тема сама малює шапку й футер, сторінки на всю ширину */
add_action( 'elementor/theme/register_locations', function ( $manager ) {
	if ( method_exists( $manager, 'register_core_location' ) ) {
		$manager->register_core_location( 'header' );
		$manager->register_core_location( 'footer' );
	}
} );

/* Пункти меню: якщо меню не створене в адмінці, показуємо стандартний набір */
function vrsh_nav_items() {
	$items = array(
		array( 'Головна', home_url( '/' ) ),
		array( 'Про школу', home_url( '/pro-shkolu/' ) ),
		array( 'Вступ', home_url( '/vstup/' ) ),
		array( 'Вчителі', home_url( '/vchyteli/' ) ),
		array( 'Новини', home_url( '/novyny/' ) ),
		array( 'Контакти', home_url( '/kontakty/' ) ),
	);
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		$menu = wp_get_nav_menu_items( $locations['primary'] );
		if ( $menu ) {
			$items = array();
			foreach ( $menu as $m ) {
				if ( 0 === (int) $m->menu_item_parent ) {
					$items[] = array( $m->title, $m->url );
				}
			}
		}
	}
	$current = trailingslashit( home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) ) );
	foreach ( $items as &$it ) {
		$it[2] = ( trailingslashit( $it[1] ) === $current );
	}
	return $items;
}

/* Перемикач мов: з'явиться, коли буде встановлено плагін перекладу */
function vrsh_lang_switch() {
	if ( shortcode_exists( 'language-switcher' ) ) {
		echo '<div class="lang-switch lang-switch--trp">' . do_shortcode( '[language-switcher]' ) . '</div>';
	}
}

/* ===================== Заявки з форм ===================== */
add_action( 'init', function () {
	register_post_type( 'vrsh_lead', array(
		'labels'       => array(
			'name'          => 'Заявки',
			'singular_name' => 'Заявка',
			'menu_name'     => 'Заявки з сайту',
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-email-alt',
		'supports'     => array( 'title', 'editor' ),
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
} );

function vrsh_handle_lead() {
	$hp = isset( $_POST['hp'] ) ? sanitize_text_field( wp_unslash( $_POST['hp'] ) ) : '';
	if ( '' !== $hp ) {
		wp_send_json_success(); // бот
	}
	$raw    = isset( $_POST['fields'] ) ? json_decode( wp_unslash( $_POST['fields'] ), true ) : array();
	$page   = isset( $_POST['page'] ) ? sanitize_text_field( wp_unslash( $_POST['page'] ) ) : '';
	$lines  = array();
	$name   = '';
	$phone  = '';
	if ( is_array( $raw ) ) {
		foreach ( array_slice( $raw, 0, 12 ) as $pair ) {
			if ( ! is_array( $pair ) || count( $pair ) < 2 ) {
				continue;
			}
			$label = sanitize_text_field( (string) $pair[0] );
			$value = sanitize_textarea_field( (string) $pair[1] );
			if ( '' === $value ) {
				continue;
			}
			$lines[] = $label . ': ' . $value;
			if ( '' === $name && false !== mb_stripos( $label, "ім" ) ) {
				$name = $value;
			}
			if ( '' === $phone && false !== mb_stripos( $label, 'телефон' ) ) {
				$phone = $value;
			}
		}
	}
	if ( '' === $phone ) {
		wp_send_json_error( array( 'message' => 'phone' ), 400 );
	}
	$body = implode( "\n", $lines ) . "\n\nСторінка: " . $page;
	$id   = wp_insert_post( array(
		'post_type'    => 'vrsh_lead',
		'post_status'  => 'private',
		'post_title'   => trim( ( $name ? $name : 'Без імені' ) . ' · ' . $phone ),
		'post_content' => $body,
	) );
	$to = apply_filters( 'vrsh_lead_email', get_option( 'admin_email' ) );
	wp_mail( $to, 'Нова заявка з сайту «Вершина»', $body );
	if ( ! $id || is_wp_error( $id ) ) {
		wp_send_json_error( array(), 500 );
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_vrsh_lead', 'vrsh_handle_lead' );
add_action( 'wp_ajax_nopriv_vrsh_lead', 'vrsh_handle_lead' );

/* Іконка сайту з логотипа, поки в налаштуваннях не задано власну */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" type="image/webp" href="%s">' . "\n", esc_url( get_template_directory_uri() . '/assets/img/logo-mark.webp' ) );
	}
}, 3 );
