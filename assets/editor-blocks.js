/**
 * Editor side of the juanmagarrido/theme-toggle block.
 * Server-rendered on the front end (inc/chrome.php); this just gives the block
 * a static preview in the editor. No build step.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var sun =
		'<span class="themetoggle__sun"><svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M8 3.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zM7.25.75h1.5v2h-1.5v-2zm0 12.5h1.5v2h-1.5v-2zM.75 7.25h2v1.5h-2v-1.5zm12.5 0h2v1.5h-2v-1.5zM2.4 2.4l1.4-1.4 1.42 1.42-1.4 1.4L2.4 2.4zm8.38 8.38 1.42-1.42 1.4 1.4-1.42 1.42-1.4-1.4zM2.4 13.6l1.42-1.42 1.4 1.4-1.42 1.42L2.4 13.6zm8.38-8.38 1.4-1.4 1.42 1.42-1.4 1.4-1.42-1.42z"/></svg></span>';
	var moon =
		'<span class="themetoggle__moon"><svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M6.2 1.15A6.5 6.5 0 1 0 14.4 10 5.2 5.2 0 0 1 6.2 1.15z"/></svg></span>';

	wp.blocks.registerBlockType( 'juanmagarrido/theme-toggle', {
		apiVersion: 3,
		title: 'Dark mode toggle',
		category: 'design',
		icon: 'lightbulb',
		edit: function () {
			var props = wp.blockEditor.useBlockProps( {
				style: { display: 'inline-flex' },
			} );
			return el(
				'div',
				props,
				el( 'button', {
					type: 'button',
					className: 'themetoggle',
					'aria-label': 'Dark mode toggle (preview)',
					dangerouslySetInnerHTML: { __html: sun + moon },
				} )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
