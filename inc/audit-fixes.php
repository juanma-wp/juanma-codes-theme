<?php
/**
 * Fixes from the Kosh QA audit (Dec 2026) that can live in the theme.
 *
 * The timeline block belongs to the juanmagarrido-timeline plugin, which is not
 * deployed together with the theme. These filters adjust its output from here so
 * a theme-only push is enough:
 *
 * - one skip link (the theme's own; core's duplicate is removed),
 * - timeline: no hidden duplicate "Timeline" h2, year labels are not headings,
 *   the highlights button changes its label with its state,
 * - Murcia role badge: a 128 px image instead of the 48 px one (retina),
 * - Blog archive: one name for the WordPress Developer Blog ("WP Developer Blog" was an
 *   abbreviation the archive applied; the Latest cards use the full name),
 * - Talks: repository names in the card notes link to their GitHub repos (the talks
 *   block strips the links stored in the entry text).
 *
 * @package juanmagarrido
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Core prints its own "Skip to content" link at the top of block templates. The theme
 * already has one in parts/header.html, so keep a single link. Unhooking this action is
 * core's documented way to switch the automatic skip link off.
 */
add_action(
	'after_setup_theme',
	function () {
		remove_action( 'wp_footer', 'the_block_template_skip_link' );
	}
);

/**
 * Timeline block markup tweaks.
 *
 * Runs on `render_block` (priority 10) so the Interactivity API still processes the
 * directives added here (core does that at priority 20).
 */
add_filter(
	'render_block',
	function ( $content, $block ) {
		if ( empty( $block['blockName'] ) || 'juanmagarrido/timeline' !== $block['blockName'] ) {
			return $content;
		}

		// 1. The page already has a visible "Timeline" h2: drop the hidden duplicate and
		// name the region directly.
		$content = preg_replace(
			'#\s*<h2 class="log-section-title sr-only" id="log-heading">[^<]*</h2>#',
			'',
			$content
		);
		$content = str_replace( 'aria-labelledby="log-heading"', 'aria-label="' . esc_attr__( 'Timeline', 'juanmagarrido' ) . '"', $content );

		// 2. Year labels: not headings (they sat under an h2 at twice its size). Each
		// year's list is named by its label instead, so it stays easy to navigate.
		$content = preg_replace_callback(
			'#<h3 class="log-year">([^<]+)</h3>(\s*)<ol class="log-list">#',
			static function ( $m ) {
				$id = 'log-year-' . sanitize_title( $m[1] );
				return '<p class="log-year" id="' . esc_attr( $id ) . '">' . $m[1] . '</p>' . $m[2]
					. '<ol class="log-list" aria-labelledby="' . esc_attr( $id ) . '">';
			},
			$content
		);

		// 3. Highlights button: the label says what the next press does. The button no
		// longer needs aria-pressed (the accessible name already carries the state), and
		// a class drives the "on" style.
		$content = preg_replace_callback(
			'#(<button\b[^>]*data-axis="milestones"[^>]*>)\s*Show highlights(\s*<span class="axis-count">)#',
			static function ( $m ) {
				$open = str_replace(
					'data-wp-bind--aria-pressed="state.pressed.milestones"',
					'data-wp-class--is-on="state.pressed.milestones"',
					$m[1]
				);
				return $open
					. '<span data-wp-bind--hidden="state.pressed.milestones">' . esc_html__( 'Show highlights', 'juanmagarrido' ) . '</span>'
					. '<span data-wp-bind--hidden="!state.pressed.milestones" hidden>' . esc_html__( 'Hide highlights', 'juanmagarrido' ) . '</span>'
					. $m[2];
			},
			$content
		);

		// 4. Murcia badge: 128 px source for a 40 px box, sharp on 2x and 3x screens.
		$content = preg_replace(
			'#src="[^"]*/juanmagarrido-timeline/assets/logos/carm\.png"#',
			'src="' . esc_url( get_theme_file_uri( 'assets/logos/carm.png' ) ) . '"',
			$content
		);

		return $content;
	},
	10,
	2
);

/**
 * Repositories named in the Talks cards. The talks block prints the entry text as plain
 * text, so links written in the entry are lost; this restores them. Add a repo here when
 * a talk mentions a new one. Filterable: `juanmagarrido_repo_links`.
 *
 * @return array<string,string> Repo name => URL.
 */
function juanmagarrido_repo_links() {
	return apply_filters(
		'juanmagarrido_repo_links',
		array(
			'wcv2025-extending-core-blocks-iapi' => 'https://github.com/juanma-wp/wcv2025-extending-core-blocks-iapi',
			'wc-logrono-2025-talk'               => 'https://github.com/juanma-wp/wc-logrono-2025-talk',
			'interactive-blocks-demos'           => 'https://github.com/juanma-wp/interactive-blocks-demos',
		)
	);
}

add_filter(
	'render_block',
	function ( $content, $block ) {
		if ( empty( $block['blockName'] ) || 'juanmagarrido/talks' !== $block['blockName'] ) {
			return $content;
		}
		$parts = preg_split( '/(<[^>]+>)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
		$depth = 0; // Inside <a>: leave text alone.
		foreach ( $parts as $i => $part ) {
			if ( '' !== $part && '<' === $part[0] ) {
				if ( preg_match( '#^<a\b#i', $part ) ) {
					++$depth;
				} elseif ( preg_match( '#^</a>#i', $part ) ) {
					$depth = max( 0, $depth - 1 );
				}
				continue;
			}
			if ( $depth > 0 || '' === trim( $part ) ) {
				continue;
			}
			foreach ( juanmagarrido_repo_links() as $repo => $url ) {
				if ( false !== strpos( $part, $repo ) ) {
					$part = preg_replace(
						'/(?<![\w\/-])' . preg_quote( $repo, '/' ) . '(?![\w-])/',
						'<a href="' . esc_url( $url ) . '">' . $repo . '</a>',
						$part
					);
				}
			}
			$parts[ $i ] = $part;
		}
		return implode( '', $parts );
	},
	10,
	2
);

/**
 * Blog archive rows abbreviate "WordPress Developer Blog" to "WP Developer Blog", while the
 * Latest cards print the full name. Use the full, official name everywhere.
 */
add_filter(
	'render_block',
	function ( $content, $block ) {
		if ( empty( $block['blockName'] ) || 'juanmagarrido/posts' !== $block['blockName'] ) {
			return $content;
		}
		return str_replace( '>WP Developer Blog<', '>WordPress Developer Blog<', $content );
	},
	10,
	2
);
