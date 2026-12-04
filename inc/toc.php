<?php
/**
 * Automatic table of contents for blog posts.
 *
 * - Every h2/h3 in the post gets an id (existing ids are kept).
 * - Posts with 3+ sections get a highlighted TOC card before the first section
 *   (or where a hand-written TOC was). assets/post-toc.js clones it into the
 *   floating version and marks the section being read.
 * - Hand-written TOCs (a "Table of Contents" heading, lists made only of links to
 *   #anchors, the telex/floating-toc-link block) stay in the content but are hidden.
 *
 * @package juanmagarrido
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Minimum number of h2 sections for the TOC to appear. */
const JUANMAGARRIDO_TOC_MIN_SECTIONS = 3;

/** Plain text of a fragment of HTML. */
function juanmagarrido_toc_text( $html ) {
	return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) ) );
}

/**
 * Mark hand-written TOCs so they are hidden, and drop the old floating link block.
 */
function juanmagarrido_toc_mark_manual( $content, $block ) {
	if ( ! is_singular( 'post' ) ) {
		return $content;
	}
	$name = $block['blockName'] ?? '';

	if ( 'telex/floating-toc-link' === $name ) {
		return '';
	}

	if ( 'core/heading' === $name ) {
		$text = strtolower( juanmagarrido_toc_text( $content ) );
		if ( preg_match( '/^(table of contents|contents|índice|indice|tabla de contenidos?)$/u', $text ) ) {
			return juanmagarrido_toc_add_class( $content, 'jmg-manual-toc' );
		}
	}

	if ( 'core/list' === $name ) {
		preg_match_all( '/<a\s[^>]*href="([^"]*)"[^>]*>/i', $content, $m );
		$links = $m[0];
		$self  = untrailingslashit( get_permalink( get_queried_object_id() ) );
		// Links to a section of this same post: "#id", this post's URL + "#id", or an
		// entry of the old core TOC block (which may point at a previous domain).
		$anchors = array_filter(
			array_keys( $links ),
			static function ( $i ) use ( $m, $self ) {
				$href = $m[1][ $i ];
				if ( str_starts_with( $href, '#' ) || str_contains( $m[0][ $i ], 'wp-block-table-of-contents__entry' ) ) {
					return true;
				}
				$pos = strpos( $href, '#' );
				return false !== $pos && untrailingslashit( substr( $href, 0, $pos ) ) === $self;
			}
		);
		if ( count( $links ) >= 3 && count( $anchors ) === count( $links ) ) {
			return juanmagarrido_toc_add_class( $content, 'jmg-manual-toc' );
		}
	}

	return $content;
}
add_filter( 'render_block', 'juanmagarrido_toc_mark_manual', 10, 2 );

/** Add a class to the first tag of an HTML fragment. */
function juanmagarrido_toc_add_class( $html, $class ) {
	$p = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag() ) {
		$p->add_class( $class );
		return $p->get_updated_html();
	}
	return $html;
}

/**
 * Give every h2/h3 an id, build the TOC and insert it into the post content.
 */
function juanmagarrido_toc_render( $content, $block ) {
	if ( 'core/post-content' !== ( $block['blockName'] ?? '' ) || ! is_singular( 'post' ) ) {
		return $content;
	}
	if ( get_the_ID() !== get_queried_object_id() ) {
		return $content;
	}

	// Ids already in use, so generated ones never collide.
	preg_match_all( '/\sid="([^"]+)"/', $content, $m );
	$used    = array_fill_keys( $m[1], true );
	$entries = array();

	$content = preg_replace_callback(
		'/<h([23])(\s[^>]*)?>(.*?)<\/h\1>/is',
		static function ( $h ) use ( &$used, &$entries ) {
			$attrs = $h[2] ?? '';
			if ( str_contains( $attrs, 'jmg-manual-toc' ) ) {
				return $h[0];
			}
			$text = juanmagarrido_toc_text( $h[3] );
			if ( '' === $text ) {
				return $h[0];
			}
			if ( preg_match( '/\sid="([^"]+)"/', $attrs, $idm ) ) {
				$id = $idm[1];
			} else {
				$base = sanitize_title( $text );
				$base = '' !== $base ? $base : 'section';
				$id   = $base;
				for ( $i = 2; isset( $used[ $id ] ); $i++ ) {
					$id = $base . '-' . $i;
				}
				$used[ $id ] = true;
				$attrs      .= ' id="' . esc_attr( $id ) . '"';
			}
			$entries[] = array(
				'level' => (int) $h[1],
				'id'    => $id,
				'text'  => $text,
			);
			return '<h' . $h[1] . $attrs . '>' . $h[3] . '</h' . $h[1] . '>';
		},
		$content
	);

	$sections = count( array_filter( $entries, static fn( $e ) => 2 === $e['level'] ) );
	if ( $sections < JUANMAGARRIDO_TOC_MIN_SECTIONS ) {
		return $content;
	}

	// Build the nested list: h3 entries hang from the previous h2.
	$lang  = get_post_meta( get_queried_object_id(), '_jmg_lang', true );
	$label = 'es' === $lang ? 'En este artículo' : 'On this page';
	$n     = 0;
	$items = '';
	$open  = false; // An h2 <li> is open.
	$sub   = false; // Its nested <ol> is open.
	foreach ( $entries as $e ) {
		$link = '<a href="#' . esc_attr( $e['id'] ) . '">';
		if ( 2 === $e['level'] ) {
			$items .= ( $sub ? '</ol>' : '' ) . ( $open ? '</li>' : '' );
			$sub    = false;
			$open   = true;
			++$n;
			$items .= '<li class="jmg-toc__item is-h2">' . $link
				. '<span class="jmg-toc__num" aria-hidden="true">' . sprintf( '%02d', $n ) . '</span>'
				. '<span class="jmg-toc__label">' . esc_html( $e['text'] ) . '</span></a>';
		} else {
			if ( $open && ! $sub ) {
				$items .= '<ol class="jmg-toc__sub">';
				$sub    = true;
			}
			$items .= '<li class="jmg-toc__item is-h3">' . $link
				. '<span class="jmg-toc__label">' . esc_html( $e['text'] ) . '</span></a></li>';
		}
	}
	$items .= ( $sub ? '</ol>' : '' ) . ( $open ? '</li>' : '' );

	$toc = '<nav class="jmg-toc" aria-labelledby="jmg-toc-title" data-label="' . esc_attr( $label ) . '">'
		. '<p class="jmg-toc__title" id="jmg-toc-title">' . esc_html( $label ) . '</p>'
		. '<ol class="jmg-toc__list">' . $items . '</ol></nav>';

	// Where the hand-written TOC was, otherwise right before the first section.
	if ( preg_match( '/<(?:ul|ol|h[1-6])\b[^>]*jmg-manual-toc/', $content, $mm, PREG_OFFSET_CAPTURE ) ) {
		$at = $mm[0][1];
	} else {
		preg_match( '/<h[23]\b[^>]*\sid="' . preg_quote( $entries[0]['id'], '/' ) . '"/', $content, $mm, PREG_OFFSET_CAPTURE );
		$at = $mm ? $mm[0][1] : 0;
	}

	return substr( $content, 0, $at ) . $toc . substr( $content, $at );
}
add_filter( 'render_block', 'juanmagarrido_toc_render', 20, 2 );
