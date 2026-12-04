<?php
/**
 * JuanMa Garrido theme.
 *
 * @package juanmagarrido
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
		register_nav_menus(
			array(
				'primary' => __( 'Primary', 'juanmagarrido' ),
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'juanmagarrido-style',
			get_stylesheet_uri(),
			array(),
			(string) filemtime( get_stylesheet_directory() . '/style.css' )
		);
		// Decorative Permanent Marker face, only on the homepage (.late-add-text).
		if ( is_front_page() ) {
			wp_enqueue_style(
				'juanmagarrido-font-permanent-marker',
				get_theme_file_uri( 'assets/fonts/permanent-marker.css' ),
				array( 'juanmagarrido-style' ),
				(string) filemtime( get_theme_file_path( 'assets/fonts/permanent-marker.css' ) )
			);
		}
		// Blog posts: reading styles (Atkinson is applied here via --font-read).
		if ( is_singular( 'post' ) ) {
			wp_enqueue_style(
				'juanmagarrido-post',
				get_theme_file_uri( 'assets/post.css' ),
				array( 'juanmagarrido-style' ),
				(string) filemtime( get_theme_file_path( 'assets/post.css' ) )
			);
			// Table of contents: floating copy + current-section highlight (inc/toc.php).
			wp_enqueue_script(
				'juanmagarrido-post-toc',
				get_theme_file_uri( 'assets/post-toc.js' ),
				array(),
				(string) filemtime( get_theme_file_path( 'assets/post-toc.js' ) ),
				array( 'strategy' => 'defer', 'in_footer' => true )
			);
		}
		wp_enqueue_script(
			'juanmagarrido-theme',
			get_theme_file_uri( 'assets/theme-toggle.js' ),
			array(),
			(string) filemtime( get_theme_file_path( 'assets/theme-toggle.js' ) ),
			true
		);
	}
);

/**
 * Preload the LCP typefaces: Archivo Black (headings / desktop LCP)
 * and Space Grotesk (body and the homepage lead / mobile LCP).
 */
add_action(
	'wp_head',
	function () {
		$files = array(
			'archivo-black-latin-400-normal.woff2',
			'space-grotesk-latin-wght-normal.woff2',
		);
		foreach ( $files as $file ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( get_theme_file_uri( 'assets/fonts/' . $file ) )
			);
		}
	},
	1
);

add_action(
	'wp_head',
	function () {
		$uri = get_theme_file_uri( 'assets' );
		// The theme ships its own light/dark modes: tell browsers not to force-darken it
		// (Chrome Auto Dark, Brave Night Mode / Dark Reader).
		echo '<meta name="color-scheme" content="light dark">' . "\n";
		echo '<meta name="darkreader-lock">' . "\n";
		echo '<meta name="theme-color" content="#FFFDF5">' . "\n";
		// Fallback icons only: once a Site Icon is set (Settings → General), WordPress prints
		// its own icon tags and these would be duplicates.
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( $uri . '/favicon-32.png' ) . '" sizes="32x32" type="image/png">' . "\n";
			echo '<link rel="icon" href="' . esc_url( $uri . '/favicon.png' ) . '" sizes="192x192" type="image/png">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( $uri . '/favicon.png' ) . '">' . "\n";
		}
		echo "<script>\n";
		echo "try{var stored=localStorage.getItem('theme');var prefersDark=window.matchMedia('(prefers-color-scheme: dark)').matches;var dark=stored==='dark'||(!stored&&prefersDark);document.documentElement.classList.toggle('dark',dark);var tc=document.querySelector('meta[name=theme-color]');if(tc&&dark){tc.setAttribute('content','#141414');}}catch(e){}\n";
		echo "</script>\n";
	},
	1
);

/**
 * URL of the résumé PDF: media library attachment when present, otherwise the theme file.
 */
function juanmagarrido_resume_url() {
	$id = (int) get_option( 'juanmagarrido_resume_id', 0 );
	if ( $id && get_post( $id ) ) {
		$url = wp_get_attachment_url( $id );
		if ( $url ) {
			return $url;
		}
	}
	return get_theme_file_uri( 'assets/juanma-garrido-resume.pdf' );
}

/**
 * Sideload the bundled résumé into the media library once.
 */
function juanmagarrido_ensure_resume_attachment() {
	$id = (int) get_option( 'juanmagarrido_resume_id', 0 );
	if ( $id && get_post( $id ) ) {
		return $id;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_attached_file',
			'meta_value'     => 'juanma-garrido-resume.pdf',
			'meta_compare'   => 'LIKE',
		)
	);
	if ( $existing ) {
		update_option( 'juanmagarrido_resume_id', (int) $existing[0]->ID );
		return (int) $existing[0]->ID;
	}

	$file = get_theme_file_path( 'assets/juanma-garrido-resume.pdf' );
	if ( ! file_exists( $file ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( 'juanma-garrido-resume.pdf' );
	if ( ! $tmp || ! copy( $file, $tmp ) ) {
		return 0;
	}

	$file_array = array(
		'name'     => 'juanma-garrido-resume.pdf',
		'tmp_name' => $tmp,
	);
	$id         = media_handle_sideload(
		$file_array,
		0,
		'JuanMa Garrido résumé'
	);
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp );
		return 0;
	}
	update_option( 'juanmagarrido_resume_id', (int) $id );
	return (int) $id;
}

add_action(
	'init',
	function () {
		if ( ! is_admin() && ! wp_doing_cron() ) {
			return;
		}
		if ( get_option( 'juanmagarrido_resume_id' ) ) {
			return;
		}
		juanmagarrido_ensure_resume_attachment();
	},
	20
);

add_action(
	'after_switch_theme',
	'juanmagarrido_ensure_resume_attachment'
);



add_filter(
	'the_content',
	function ( $content ) {
		if ( false === strpos( $content, '{{RESUME_URL}}' ) ) {
			return $content;
		}
		return str_replace( '{{RESUME_URL}}', esc_url( juanmagarrido_resume_url() ), $content );
	}
);

add_action(
	'init',
	function () {
		register_block_pattern_category(
			'juanmagarrido',
			array( 'label' => __( 'JuanMa Garrido', 'juanmagarrido' ) )
		);
	}
);


require get_template_directory() . '/inc/chrome.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/toc.php';
require get_template_directory() . '/inc/audit-fixes.php';

/**
 * Block style for list cards on inner pages (talks, projects).
 */
add_action(
	'init',
	function () {
		register_block_style(
			'core/group',
			array(
				'name'  => 'talk-card',
				'label' => __( 'Talk card', 'juanmagarrido' ),
			)
		);
	}
);

/**
 * Renamed pages keep their old links working, including filtered ones such as
 * /experience/?show=talks: Experience became Timeline, Blog became Articles.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_404() ) {
			return;
		}
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$renamed = array(
			'experience' => '/timeline/',
			'timeline'   => '/about/',
			'blog'       => '/articles/',
		);
		if ( isset( $renamed[ $path ] ) ) {
			$query = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_QUERY ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			wp_safe_redirect( home_url( $renamed[ $path ] ) . ( $query ? '?' . $query : '' ), 301 );
			exit;
		}
	}
);

/**
 * Boxes with their own background in post content (callouts, tinted paragraphs and groups)
 * get a class saying how dark that background is, so their text, inline code and links stay
 * readable in both light and dark mode:
 * - `is-bg-light`: an opaque light color, keeps dark text in dark mode too.
 * - `is-bg-dark`: an opaque dark color, takes light text.
 * - translucent tints get no class: they sit on the page color and inherit its text color.
 */
add_filter(
	'render_block',
	function ( $html, $block ) {
		if ( ! is_singular( 'post' ) || false === strpos( $html, 'has-background' ) ) {
			return $html;
		}
		$p = new WP_HTML_Tag_Processor( $html );
		if ( ! $p->next_tag() || ! $p->has_class( 'has-background' ) ) {
			return $html;
		}
		$color = '';
		if ( preg_match( '/background-color:\s*(#[0-9a-f]{3,8})/i', (string) $p->get_attribute( 'style' ), $m ) ) {
			$color = $m[1];
		} else {
			static $palette = null;
			if ( null === $palette ) {
				$palette = array();
				foreach ( (array) wp_get_global_settings( array( 'color', 'palette' ) ) as $origin ) {
					foreach ( (array) $origin as $entry ) {
						if ( isset( $entry['slug'], $entry['color'] ) ) {
							$palette[ $entry['slug'] ] = $entry['color'];
						}
					}
				}
			}
			foreach ( $p->class_list() as $class ) {
				if ( preg_match( '/^has-(.+)-background-color$/', $class, $m ) && isset( $palette[ $m[1] ] ) ) {
					$color = $palette[ $m[1] ];
				}
			}
		}
		$hex = ltrim( $color, '#' );
		if ( 3 === strlen( $hex ) || 4 === strlen( $hex ) ) {
			$hex = implode( '', array_map( static fn( $c ) => $c . $c, str_split( $hex ) ) );
		}
		if ( ! preg_match( '/^[0-9a-f]{6}([0-9a-f]{2})?$/i', $hex ) || ( 8 === strlen( $hex ) && hexdec( substr( $hex, 6, 2 ) ) < 230 ) ) {
			return $html; // Unknown or translucent: inherit.
		}
		$lin = static function ( $v ) {
			$v /= 255;
			return $v <= 0.03928 ? $v / 12.92 : ( ( $v + 0.055 ) / 1.055 ) ** 2.4;
		};
		$lum = 0.2126 * $lin( hexdec( substr( $hex, 0, 2 ) ) ) + 0.7152 * $lin( hexdec( substr( $hex, 2, 2 ) ) ) + 0.0722 * $lin( hexdec( substr( $hex, 4, 2 ) ) );
		$p->add_class( $lum > 0.4 ? 'is-bg-light' : 'is-bg-dark' );
		return $p->get_updated_html();
	},
	10,
	2
);
