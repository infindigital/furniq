<?php
/**
 * Small helpers used by every template.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Editable fields and Customizer sections (inc/fields.php).
 *
 * @param string $key fields|sections.
 * @return array
 */
function furniq_data( $key ) {
	static $data = null;
	if ( null === $data ) {
		$data = require FURNIQ_DIR . '/inc/fields.php';
	}
	return isset( $data[ $key ] ) ? $data[ $key ] : array();
}

/**
 * Field definition.
 *
 * @param string $id Field id.
 * @return array|null
 */
function furniq_field( $id ) {
	$fields = furniq_data( 'fields' );
	return isset( $fields[ $id ] ) ? $fields[ $id ] : null;
}

/**
 * The default value of a field, resolved (image paths become URLs, link tokens become permalinks).
 *
 * @param string $id Field id.
 * @return string
 */
function furniq_default( $id ) {
	$f = furniq_field( $id );
	if ( ! $f ) {
		return '';
	}
	$d = $f['default'];
	if ( 'image' === $f['type'] && '' !== $d && ! preg_match( '#^https?://#', $d ) ) {
		return FURNIQ_URI . '/assets/' . str_replace( '%2F', '/', rawurlencode( $d ) );
	}
	if ( 'url' === $f['type'] ) {
		return furniq_resolve_link( $d );
	}
	return $d;
}

/**
 * Current value of a field: the Customizer value, or the original content.
 *
 * @param string $id Field id.
 * @return string
 */
function furniq_mod( $id ) {
	$value = get_theme_mod( 'furniq_' . $id, null );
	if ( null === $value || '' === $value ) {
		return furniq_default( $id );
	}
	return $value;
}

/**
 * Echo a field, escaped for its type.
 *
 * @param string $id Field id.
 */
function furniq_e( $id ) {
	$f     = furniq_field( $id );
	$type  = $f ? $f['type'] : 'text';
	$value = furniq_mod( $id );
	switch ( $type ) {
		case 'html':
			echo wp_kses_post( $value );
			break;
		case 'url':
		case 'image':
			echo esc_url( $value );
			break;
		case 'number':
			echo esc_attr( is_numeric( $value ) ? $value : '0' );
			break;
		default:
			echo esc_html( $value );
	}
}

/**
 * Turn a stored link token into a URL.
 * Tokens: home, shop, page:<slug>, term:<taxonomy>:<slug>, product:<slug>, or any URL.
 *
 * @param string $token Link token.
 * @return string
 */
function furniq_resolve_link( $token ) {
	if ( 'home' === $token ) {
		return home_url( '/' );
	}
	if ( 'shop' === $token ) {
		return furniq_shop_url();
	}
	if ( 0 === strpos( $token, 'page:' ) ) {
		return furniq_page_url( substr( $token, 5 ) );
	}
	if ( 0 === strpos( $token, 'term:' ) ) {
		$parts = explode( ':', $token );
		return furniq_term_url( $parts[1], $parts[2] );
	}
	if ( 0 === strpos( $token, 'product:' ) ) {
		return furniq_product_url( substr( $token, 8 ) );
	}
	if ( '#' === $token ) {
		return '#';
	}
	return $token;
}

/**
 * URL of one of the site pages (about, blog, faq, contact) – looked up by slug.
 *
 * @param string $slug Page slug.
 * @return string
 */
function furniq_page_url( $slug ) {
	if ( 'blog' === $slug && get_option( 'page_for_posts' ) ) {
		return get_permalink( (int) get_option( 'page_for_posts' ) );
	}
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Shop page URL.
 *
 * @return string
 */
function furniq_shop_url() {
	if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ) {
		return get_permalink( wc_get_page_id( 'shop' ) );
	}
	if ( post_type_exists( 'product' ) ) {
		return get_post_type_archive_link( 'product' );
	}
	return home_url( '/shop/' );
}

/**
 * Cart / checkout URL.
 *
 * @param string $page cart|checkout.
 * @return string
 */
function furniq_wc_url( $page ) {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( $page );
	}
	return home_url( '/' . $page . '/' );
}

/**
 * Link to a taxonomy term by slug (falls back to the shop).
 *
 * @param string $taxonomy Taxonomy.
 * @param string $slug     Term slug.
 * @return string
 */
function furniq_term_url( $taxonomy, $slug ) {
	if ( taxonomy_exists( $taxonomy ) ) {
		$link = get_term_link( $slug, $taxonomy );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return 'product_cat' === $taxonomy || 'product_tag' === $taxonomy ? furniq_shop_url() : home_url( '/' );
}

/**
 * Link to a product by slug.
 *
 * @param string $slug Product slug.
 * @return string
 */
function furniq_product_url( $slug ) {
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	return $p ? get_permalink( $p ) : furniq_shop_url();
}

/**
 * Header logo: the WordPress Site Logo, or the original Furniq Fusion logo.
 *
 * @return string
 */
function furniq_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, 'full' );
		if ( $src ) {
			return $src;
		}
	}
	return FURNIQ_URI . '/assets/img/logo.png';
}

/**
 * WhatsApp chat link built from the Customizer number and message.
 *
 * @return string
 */
function furniq_whatsapp_url() {
	$number = preg_replace( '/\D+/', '', furniq_mod( 'whatsapp_number' ) );
	return 'https://api.whatsapp.com/send?phone=' . $number . '&text=' . rawurlencode( furniq_mod( 'whatsapp_message' ) );
}

/**
 * "Whatsapp Us" button on product pages: custom link, or a chat that names the product.
 *
 * @return string
 */
function furniq_product_whatsapp_url() {
	$custom = get_theme_mod( 'furniq_product_whatsapp_link', null );
	if ( null === $custom ) {
		$custom = furniq_default( 'product_whatsapp_link' );
	}
	if ( '' !== $custom ) {
		return $custom;
	}
	$number  = preg_replace( '/\D+/', '', furniq_mod( 'whatsapp_number' ) );
	$message = furniq_mod( 'whatsapp_message' );
	if ( is_singular( 'product' ) ) {
		$message .= get_the_title() . ' – ' . get_permalink();
	}
	return 'https://api.whatsapp.com/send?phone=' . $number . '&text=' . rawurlencode( $message );
}

/**
 * Which design the current request uses.
 *
 * @return string home|about|blog|faq|contact|archive|product|generic
 */
function furniq_context() {
	static $ctx = null;
	if ( null !== $ctx ) {
		return $ctx;
	}
	$ctx = 'generic';
	if ( function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_taxonomy() ) ) {
		$ctx = 'archive';
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$ctx = 'product';
	} elseif ( is_front_page() && ! is_home() ) {
		$ctx = 'home';
	} elseif ( is_home() ) {
		$ctx = 'blog';
	} elseif ( is_page() ) {
		$tpl  = get_page_template_slug();
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		foreach ( array( 'about', 'faq', 'contact' ) as $design ) {
			if ( 'page-templates/' . $design . '.php' === $tpl ) {
				$ctx = $design;
			}
			// Pages kept from the original Elementor site (Elementor template, Elementor not needed).
			if ( $slug === $design && ( '' === $tpl || 0 === strpos( $tpl, 'elementor_' ) ) ) {
				$ctx = $design;
			}
		}
		if ( 'blog' === $slug && ( '' === $tpl || 0 === strpos( $tpl, 'elementor_' ) ) ) {
			$ctx = 'blog';
		}
	}
	return $ctx;
}

/**
 * Print an <img> for an image field. Theme photos carry their real size; photos
 * picked from the media library also get WordPress' responsive sizes.
 *
 * @param string $id    Field id.
 * @param string $alt   Alternative text.
 * @param string $sizes The sizes attribute.
 * @param bool   $eager Load straight away (for the first screen).
 */
function furniq_img( $id, $alt = '', $sizes = '100vw', $eager = false ) {
	$url  = furniq_mod( $id );
	$attr = $eager ? ' fetchpriority="high"' : ' loading="lazy"';
	$base = FURNIQ_URI . '/assets/';
	if ( 0 === strpos( $url, $base ) ) {
		$file = FURNIQ_DIR . '/assets/' . rawurldecode( substr( $url, strlen( $base ) ) );
		$size = file_exists( $file ) ? getimagesize( $file ) : false;
		if ( $size ) {
			$attr .= ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
		}
	} else {
		$att = attachment_url_to_postid( $url );
		if ( $att ) {
			echo wp_get_attachment_image(
				$att,
				'full',
				false,
				array(
					'alt'           => $alt,
					'sizes'         => $sizes,
					'loading'       => $eager ? 'eager' : 'lazy',
					'fetchpriority' => $eager ? 'high' : 'auto',
				)
			);
			return;
		}
	}
	echo '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"' . $attr . ' decoding="async">'; // phpcs:ignore WordPress.Security.EscapeOutput -- built from integers above.
}

/**
 * Line icon.
 *
 * @param string $name Icon name.
 */
function furniq_icon( $name ) {
	$paths = array(
		'arrow'     => '<path d="M4 12h16M14 6l6 6-6 6"/>',
		'search'    => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
		'bag'       => '<path d="M5 8h14l1 12.5H4L5 8Z"/><path d="M8.5 10.5V7a3.5 3.5 0 0 1 7 0v3.5"/>',
		'menu'      => '<path d="M4 8h16M4 16h16"/>',
		'close'     => '<path d="m6 6 12 12M18 6 6 18"/>',
		'chat'      => '<path d="M20.5 11.5a8.3 8.3 0 0 1-12.3 7.3L3.5 20.5l1.7-4.7a8.3 8.3 0 1 1 15.3-4.3Z"/>',
		'craft'     => '<path d="M4 9 9 4l11 11-5 5L4 9Z"/><path d="m7.5 12.5 2-2M10.5 15.5l3-3M13.5 18.5l2-2"/>',
		'chair'     => '<path d="M7 3.5h10v9H7zM5.5 12.5h13V16h-13zM7 16l-1 4.5M17 16l1 4.5"/>',
		'custom'    => '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
		'service'   => '<path d="M2.5 6h11.5v11H2.5zM14 10h4l3.5 3.5V17H14z"/><circle cx="7" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/>',
		'facebook'  => '<path d="M14.5 21v-8h2.800l.4-3.200h-3.200V7.900c0-.9.3-1.600 1.600-1.600h1.700V3.5A20 20 0 0 0 15.3 3.400c-2.5 0-4.100 1.5-4.100 4.200v2.200H8.400V13h2.800v8" />',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="4"/><path d="M17 7h.01"/>',
		'twitter'   => '<path d="m4 4 16 16M20 4 4 20"/>',
		'linkedin'  => '<path d="M5 9.5V20M5 5v.01M10 20V9.5M10 14c0-2.5 1.5-4.5 4.5-4.5S19 11.5 19 14v6"/>',
	);
	if ( isset( $paths[ $name ] ) ) {
		echo '<svg class="icon" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static markup.
	}
}

/**
 * Heading band at the top of inner pages.
 *
 * @param string $title Heading.
 * @param string $text  Short text (may contain basic HTML).
 * @param string $photo Image field id, or empty for a band without a photo.
 */
function furniq_page_head( $title, $text = '', $photo = '' ) {
	get_template_part( 'parts/page-head', null, compact( 'title', 'text', 'photo' ) );
}

/**
 * Title shown in the banner of plain pages, posts, archives and search.
 *
 * @return string
 */
function furniq_banner_title() {
	if ( is_singular() ) {
		return single_post_title( '', false );
	}
	if ( is_search() ) {
		/* translators: %s: search terms */
		return sprintf( __( 'Search results for “%s”', 'furniq-fusion' ), get_search_query() );
	}
	if ( is_404() ) {
		return __( 'Page not found', 'furniq-fusion' );
	}
	if ( is_archive() ) {
		if ( is_category() || is_tag() || is_tax() ) {
			return single_term_title( '', false );
		}
		return wp_strip_all_tags( get_the_archive_title() );
	}
	return get_bloginfo( 'name' );
}
