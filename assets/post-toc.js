/**
 * Post table of contents (markup from inc/toc.php).
 * - Clones the TOC card into a floating copy that appears once the card has scrolled away:
 *   a column to the right of the text on wide screens, a corner button + panel elsewhere.
 * - Marks the section being read (bold) in both copies.
 */
( function () {
	const toc = document.querySelector( '.jmg-toc' );
	const body = toc && toc.closest( '.post-body' );
	if ( ! toc || ! body ) {
		return;
	}

	const label = toc.dataset.label || 'On this page';
	const links = Array.from( toc.querySelectorAll( 'a[href^="#"]' ) );
	const targets = links
		.map( ( a ) => document.getElementById( decodeURIComponent( a.getAttribute( 'href' ).slice( 1 ) ) ) )
		.filter( Boolean );
	if ( ! targets.length ) {
		return;
	}

	// Floating copy.
	const float = document.createElement( 'aside' );
	float.className = 'jmg-toc-float';
	float.setAttribute( 'aria-label', label );
	float.innerHTML =
		'<button type="button" class="jmg-toc-float__toggle" aria-expanded="false" aria-controls="jmg-toc-panel">' +
		'<span class="jmg-toc-float__kicker"></span><span class="jmg-toc-float__current"></span></button>' +
		'<div class="jmg-toc-float__panel" id="jmg-toc-panel"><p class="jmg-toc__title"></p></div>';
	float.querySelector( '.jmg-toc-float__kicker' ).textContent = label;
	float.querySelector( '.jmg-toc__title' ).textContent = label;
	const panel = float.querySelector( '.jmg-toc-float__panel' );
	panel.appendChild( toc.querySelector( '.jmg-toc__list' ).cloneNode( true ) );
	body.appendChild( float );

	const toggle = float.querySelector( '.jmg-toc-float__toggle' );
	const current = float.querySelector( '.jmg-toc-float__current' );
	const allLinks = Array.from( document.querySelectorAll( '.jmg-toc a[href^="#"], .jmg-toc-float a[href^="#"]' ) );

	const setOpen = ( open ) => {
		float.classList.toggle( 'is-open', open );
		toggle.setAttribute( 'aria-expanded', String( open ) );
	};
	toggle.addEventListener( 'click', () => setOpen( ! float.classList.contains( 'is-open' ) ) );
	panel.addEventListener( 'click', ( e ) => {
		if ( e.target.closest( 'a' ) ) {
			setOpen( false );
		}
	} );
	document.addEventListener( 'keydown', ( e ) => {
		if ( 'Escape' === e.key && float.classList.contains( 'is-open' ) ) {
			setOpen( false );
			toggle.focus();
		}
	} );
	document.addEventListener( 'click', ( e ) => {
		if ( float.classList.contains( 'is-open' ) && ! float.contains( e.target ) ) {
			setOpen( false );
		}
	} );

	// Reading line: just below the header while it is on screen, else near the top.
	const offset = () => {
		const header = document.querySelector( '.site-header' );
		return Math.max( 0, header ? header.getBoundingClientRect().bottom : 0 ) + 24;
	};

	let active = null;
	const update = () => {
		const top = offset();

		// Show the floating copy between the end of the card and the end of the text.
		const shown = toc.getBoundingClientRect().bottom < top && body.getBoundingClientRect().bottom > top + 160;
		float.classList.toggle( 'is-shown', shown );
		if ( ! shown ) {
			setOpen( false );
		}

		// Current section: the last heading above the reading line (the last one at the very bottom).
		let index = -1;
		targets.forEach( ( el, i ) => {
			if ( el.getBoundingClientRect().top <= top + 8 ) {
				index = i;
			}
		} );
		const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
		if ( atBottom && targets[ targets.length - 1 ].getBoundingClientRect().top < window.innerHeight ) {
			index = targets.length - 1;
		}
		const id = index >= 0 ? targets[ index ].id : null;
		if ( id === active ) {
			return;
		}
		active = id;

		allLinks.forEach( ( a ) => {
			const on = null !== id && a.getAttribute( 'href' ) === '#' + id;
			a.classList.toggle( 'is-active', on );
			if ( on ) {
				a.setAttribute( 'aria-current', 'location' );
			} else {
				a.removeAttribute( 'aria-current' );
			}
		} );
		// The h2 that contains the current h3 stays marked too.
		document.querySelectorAll( '.jmg-toc__item.is-h2' ).forEach( ( li ) => {
			li.classList.toggle( 'has-active', null !== id && !! li.querySelector( 'a.is-active' ) );
		} );

		const activeFloat = panel.querySelector( 'a.is-active' );
		current.textContent = activeFloat ? activeFloat.querySelector( '.jmg-toc__label' ).textContent : '';

		// Keep the current entry visible inside a long floating list.
		if ( activeFloat ) {
			const p = panel.getBoundingClientRect();
			const r = activeFloat.getBoundingClientRect();
			if ( r.top < p.top + 40 || r.bottom > p.bottom - 16 ) {
				panel.scrollTop += r.top - p.top - p.height / 3;
			}
		}
	};

	let ticking = false;
	const onScroll = () => {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( () => {
				ticking = false;
				update();
			} );
		}
	};
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onScroll );
	update();
} )();
