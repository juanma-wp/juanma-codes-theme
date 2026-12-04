<?php
/**
 * Header and footer support.
 *
 * The header and footer are ordinary template parts (parts/header.html and
 * parts/footer.html) built from core blocks, so they are fully editable in the
 * Site Editor. This file only adds the small pieces core blocks cannot do:
 *
 * - the dark-mode toggle block (juanmagarrido/theme-toggle),
 * - aria-current on the primary navigation for custom (relative) links,
 * - the {{year}} token in the copyright line,
 * - marquee: aria-hidden and the duplicated track that makes the loop seamless,
 * - editor-only tweaks (freeze the marquee animation while editing).
 *
 * @package juanmagarrido
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme toggle button markup (also mirrored in assets/editor-blocks.js).
 */
function juanmagarrido_theme_toggle_markup() {
	return '<button type="button" class="themetoggle" aria-label="' . esc_attr__( 'Switch to dark theme', 'juanmagarrido' ) . '" aria-pressed="false">'
		. '<span class="themetoggle__sun"><svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M8 3.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zM7.25.75h1.5v2h-1.5v-2zm0 12.5h1.5v2h-1.5v-2zM.75 7.25h2v1.5h-2v-1.5zm12.5 0h2v1.5h-2v-1.5zM2.4 2.4l1.4-1.4 1.42 1.42-1.4 1.4L2.4 2.4zm8.38 8.38 1.42-1.42 1.4 1.4-1.42 1.42-1.4-1.4zM2.4 13.6l1.42-1.42 1.4 1.4-1.42 1.42L2.4 13.6zm8.38-8.38 1.4-1.4 1.42 1.42-1.4 1.4-1.42-1.42z"/></svg></span>'
		. '<span class="themetoggle__moon"><svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M6.2 1.15A6.5 6.5 0 1 0 14.4 10 5.2 5.2 0 0 1 6.2 1.15z"/></svg></span>'
		. '</button>';
}

/**
 * Register the theme toggle block. It has a tiny editor script so it shows up
 * (and can be moved or removed) in the Site Editor like any other block.
 */
add_action(
	'init',
	function () {
		wp_register_script(
			'juanmagarrido-editor-blocks',
			get_theme_file_uri( 'assets/editor-blocks.js' ),
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-i18n' ),
			(string) filemtime( get_theme_file_path( 'assets/editor-blocks.js' ) ),
			true
		);
		register_block_type(
			'juanmagarrido/theme-toggle',
			array(
				'api_version'     => 3,
				'title'           => __( 'Dark mode toggle', 'juanmagarrido' ),
				'description'     => __( 'Button that switches between the light and dark theme.', 'juanmagarrido' ),
				'category'        => 'design',
				'icon'            => 'lightbulb',
				'keywords'        => array( 'dark', 'theme', 'mode', 'toggle' ),
				'editor_script'   => 'juanmagarrido-editor-blocks',
				'render_callback' => 'juanmagarrido_theme_toggle_markup',
				'supports'        => array(
					'html'     => false,
					'multiple' => false,
					'reusable' => false,
				),
			)
		);
	}
);

/**
 * Path of the page being viewed, as a comparable "/slug/" string, or '' when
 * the Blog link should not be highlighted for it.
 *
 * @return string
 */
function juanmagarrido_current_nav_path() {
	if ( is_page() ) {
		return '/' . trim( get_page_uri( get_queried_object_id() ), '/' ) . '/';
	}
	if ( is_singular( 'post' ) ) {
		return '/articles/'; // Blog posts keep "Blog" highlighted.
	}
	return '';
}

/**
 * Mark the current primary-navigation item (aria-current="page").
 *
 * Core only does this for links that point at a post by ID; these links are
 * plain relative URLs (so a themes-only push works on any environment).
 */
add_filter(
	'render_block_core/navigation-link',
	function ( $content, $block ) {
		if ( ! is_string( $content ) || '' === $content || false !== strpos( $content, 'aria-current' ) ) {
			return $content;
		}
		$url = isset( $block['attrs']['url'] ) ? (string) $block['attrs']['url'] : '';
		if ( '' === $url ) {
			return $content;
		}
		$path    = wp_parse_url( $url, PHP_URL_PATH );
		$current = juanmagarrido_current_nav_path();
		if ( ! $path || '' === $current || trailingslashit( $path ) !== $current ) {
			return $content;
		}
		$content = preg_replace( '/<a\b/', '<a aria-current="page"', $content, 1 );
		return preg_replace( '/class="wp-block-navigation-item /', 'class="current-menu-item wp-block-navigation-item ', $content, 1 );
	},
	10,
	2
);

/**
 * Footer: {{year}} token, marquee accessibility and seamless loop.
 */
add_filter(
	'render_block',
	function ( $content, $block ) {
		if ( ! is_string( $content ) || '' === $content ) {
			return $content;
		}
		$name = isset( $block['blockName'] ) ? $block['blockName'] : '';

		if ( 'core/paragraph' === $name && false !== strpos( $content, '{{year}}' ) ) {
			return str_replace( '{{year}}', gmdate( 'Y' ), $content );
		}

		if ( 'core/group' === $name && ! empty( $block['attrs']['className'] ) ) {
			$classes = explode( ' ', $block['attrs']['className'] );

			// The scrolling topics strip is decorative.
			if ( in_array( 'marquee', $classes, true ) ) {
				return preg_replace( '/<div\b/', '<div aria-hidden="true"', $content, 1 );
			}

			// Repeat the topics once so translateX(-50%) loops without a jump.
			if ( in_array( 'marquee-track', $classes, true )
				&& preg_match( '/^\s*(<div\b[^>]*>)(.*)(<\/div>)\s*$/s', $content, $m )
			) {
				return $m[1] . $m[2] . $m[2] . $m[3];
			}
		}

		return $content;
	},
	10,
	2
);

/**
 * Site Editor: do not animate the marquee while it is being edited.
 */
add_filter(
	'block_editor_settings_all',
	function ( $settings ) {
		$settings['styles'][] = array(
			'css' => '.marquee-track{animation:none!important}.marquee-track > *{white-space:nowrap!important}',
		);
		return $settings;
	}
);
