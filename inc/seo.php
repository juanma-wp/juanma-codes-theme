<?php
/**
 * Document title, meta description, Open Graph / Twitter cards, and Person schema.
 *
 * @package juanmagarrido
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Short front-page title and a person-first description used in meta and social tags.
 */
function juanmagarrido_front_title() {
	return __( 'JuanMa Garrido – Developer Advocate at Automattic', 'juanmagarrido' );
}

function juanmagarrido_front_description() {
	return __( 'Developer Advocate at Automattic, working remotely from Murcia (Spain). I connect products with the developers and AI agents who build on them through documentation, tools, examples, articles and talks.', 'juanmagarrido' );
}

function juanmagarrido_portrait_url() {
	return get_theme_file_uri( 'assets/juanma-960.jpg' );
}

/**
 * Default social-share image (1200×630): used on every page that has no featured image.
 */
function juanmagarrido_og_default_url() {
	return get_theme_file_uri( 'assets/og-default.png' );
}

/**
 * Let this theme own the meta description so Jetpack SEO does not fall back
 * to the unused Home page placeholder paragraph.
 */
add_filter(
	'jetpack_seo_meta_tags_conflicted_themes',
	function ( $themes ) {
		$themes['juanmagarrido'] = true;
		return $themes;
	}
);

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( is_front_page() ) {
			return juanmagarrido_front_title();
		}
		return $title;
	},
	99
);

/**
 * Meta description, Open Graph, Twitter Card, and Person JSON-LD.
 */
add_action(
	'wp_head',
	function () {
		$is_front = is_front_page();
		$title    = $is_front ? juanmagarrido_front_title() : wp_get_document_title();
		$url      = $is_front ? home_url( '/' ) : ( is_singular() ? get_permalink() : home_url( add_query_arg( array() ) ) );
		$image    = juanmagarrido_og_default_url();
		$alt      = __( 'JuanMa Garrido, Developer Advocate at Automattic, next to a black-and-white portrait of him smiling.', 'juanmagarrido' );

		$description = '';
		if ( $is_front ) {
			$description = juanmagarrido_front_description();
		} elseif ( is_singular() ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post ) {
				if ( has_excerpt( $post ) ) {
					$description = wp_strip_all_tags( get_the_excerpt( $post ) );
				} else {
					$description = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 40 );
				}
				if ( has_post_thumbnail( $post ) ) {
					$thumb = get_the_post_thumbnail_url( $post, 'full' );
					if ( $thumb ) {
						$image = $thumb;
						$alt   = (string) get_post_meta( get_post_thumbnail_id( $post ), '_wp_attachment_image_alt', true );
					}
				}
			}
		} elseif ( is_page() ) {
			$description = juanmagarrido_front_description();
		}
		if ( '' === $description ) {
			$description = juanmagarrido_front_description();
		}

		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta property="og:type" content="' . esc_attr( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
		echo '<meta property="og:site_name" content="JuanMa Garrido">' . "\n";
		echo '<meta property="og:locale" content="en_US">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		echo '<meta property="og:image:alt" content="' . esc_attr( $alt ) . '">' . "\n";
		if ( $image === juanmagarrido_og_default_url() ) {
			echo '<meta property="og:image:type" content="image/png">' . "\n";
			echo '<meta property="og:image:width" content="1200">' . "\n";
			echo '<meta property="og:image:height" content="630">' . "\n";
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:site" content="@juanmaguitar">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
		echo '<meta name="twitter:image:alt" content="' . esc_attr( $alt ) . '">' . "\n";

		if ( ! $is_front ) {
			return;
		}

		$person = array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				array(
					'@type'    => 'Person',
					'@id'      => home_url( '/#person' ),
					'name'     => 'JuanMa Garrido',
					'url'      => home_url( '/' ),
					'image'    => juanmagarrido_portrait_url(),
					'jobTitle' => 'Developer Advocate',
					'worksFor' => array(
						'@type' => 'Organization',
						'name'  => 'Automattic',
						'url'   => 'https://automattic.com/',
					),
					'homeLocation' => array(
						'@type'          => 'Place',
						'address'        => array(
							'@type'           => 'PostalAddress',
							'addressLocality' => 'Murcia',
							'addressCountry'  => 'ES',
						),
					),
					'sameAs'   => array(
						'https://www.linkedin.com/in/juanmagarrido/',
						'https://github.com/juanma-wp',
						'https://github.com/juanmaguitar',
						'https://x.com/juanmaguitar',
						'https://wordpress.tv/speakers/juanma-garrido/',
						'https://www.youtube.com/@juanmacodes',
					),
				),
				array(
					'@type'       => 'WebSite',
					'@id'         => home_url( '/#website' ),
					'name'        => 'JuanMa Garrido',
					'url'         => home_url( '/' ),
					'description' => juanmagarrido_front_description(),
					'inLanguage'  => 'en-US',
					'publisher'   => array( '@id' => home_url( '/#person' ) ),
				),
			),
		);

		echo '<script type="application/ld+json">' . wp_json_encode( $person, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	},
	2
);
