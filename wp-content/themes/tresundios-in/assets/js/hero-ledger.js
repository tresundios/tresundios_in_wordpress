/* Home hero reel (GSAP): a ledger page turns through five illustrative accounts, 12s each, looping (~60s).
   Each page plays the offer in order — 01 Brand (mark draws, name sets, palette stamps),
   02 Visibility (channels are written in, statuses switch on), 03 Enquiries (messages arrive),
   then the total line — and the page turns forward to the next account.
   Controls: account tabs with progress, pause/play (WCAG 2.2.2). Pauses off-screen and in hidden tabs.
   Reduced motion: no autoplay; tabs switch pages instantly in their final state. */
( function () {
	'use strict';

	var CONFIG = {
		enabled: true,
		page: 12, // seconds per account (5 accounts = 60s loop)
		ringTurn: 90, // seconds per full turn of the background ring
		ease: 'expo.out', // entrances
		move: 'power3.inOut', // on-screen moves (page turn)
		turn: 0.55,
		travel: 28 // px the page moves on a turn
	};

	var root = document.documentElement;
	var hero = document.querySelector( '[data-lg-hero]' );
	var reveal = function () { root.classList.remove( 'lg-intro' ); };
	var gsap = window.gsap;
	if ( ! hero ) { reveal(); return; }

	var pages = [].slice.call( hero.querySelectorAll( '[data-lg-page]' ) );
	var controls = hero.querySelector( '[data-lg-controls]' );
	var tabs = [].slice.call( hero.querySelectorAll( '[data-lg-go]' ) );
	var bars = tabs.map( function ( t ) { return t.querySelector( '.lg-progress' ); } );
	var pauseBtn = hero.querySelector( '[data-lg-pause]' );
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	function setActive( i ) {
		pages.forEach( function ( p, k ) { p.classList.toggle( 'is-active', k === i ); } );
		tabs.forEach( function ( t, k ) { t.setAttribute( 'aria-pressed', k === i ? 'true' : 'false' ); } );
	}

	// Without GSAP or with reduced motion: static pages in their final state, tabs switch instantly.
	if ( ! CONFIG.enabled || ! gsap || reduce.matches ) {
		reveal();
		if ( controls && pages.length > 1 ) {
			controls.hidden = false;
			if ( pauseBtn ) pauseBtn.hidden = true;
			tabs.forEach( function ( t, i ) { t.addEventListener( 'click', function () { setActive( i ); } ); } );
		}
		return;
	}

	var P = CONFIG.page;
	var shapes = gsap.utils.selector( hero );
	var dot = shapes( '[data-lg-shape="dot"]' ), square = shapes( '[data-lg-shape="square"]' );
	var master = gsap.timeline( { repeat: -1, defaults: { ease: CONFIG.ease } } );

	pages.forEach( function ( page, i ) {
		var at = i * P;
		var q = gsap.utils.selector( page );
		var labels = q( '[data-lg-part="label"]' );

		// Page turns in from the right (forward); the previous page is already leaving to the left.
		master.fromTo( page, { autoAlpha: 0, x: CONFIG.travel }, { autoAlpha: 1, x: 0, duration: CONFIG.turn, ease: CONFIG.move }, at );

		// Shapes answer the turn: the red dot zooms in, the square turns a quarter.
		master.fromTo( dot, { scale: 0.55 }, { scale: 1, duration: 0.9, ease: 'back.out(1.6)' }, at + 0.05 );
		master.fromTo( square, { rotation: i * 90 }, { rotation: ( i + 1 ) * 90, duration: 0.9, ease: CONFIG.move }, at );

		// Head is written left to right.
		master.from( q( '[data-lg-part="head"]' ), { clipPath: 'inset(0 100% 0 0)', duration: 0.6, ease: 'power2.out' }, at + 0.25 );

		// 01 Brand — the lead of every page. The mark draws (cause), the name sets (effect), the palette stamps in.
		master.from( labels[ 0 ], { opacity: 0, duration: 0.4 }, at + 0.5 );
		master.fromTo( q( '[data-lg-part="mark"] > *' ), { strokeDasharray: 200, strokeDashoffset: 200 }, { strokeDashoffset: 0, duration: 1.3, ease: 'power2.inOut', stagger: 0.18 }, at + 0.6 );
		master.from( q( '[data-lg-part="tile"]' ), { scale: 0.82, rotation: -8, duration: 0.9 }, at + 0.55 );
		// Brand burst: the sparks spin out from the tile as the mark completes.
		master.from( q( '[data-lg-part="spark"]' ), { x: 0, y: 0, scale: 0.2, rotation: -180, opacity: 0, duration: 0.9, stagger: 0.07 }, at + 1.45 );
		master.from( q( '[data-lg-part="name"]' ), { y: 14, opacity: 0, duration: 0.8 }, at + 1.5 );
		master.from( q( '[data-lg-part="tagline"]' ), { y: 8, opacity: 0, duration: 0.7 }, at + 1.75 );
		master.from( q( '[data-lg-part="swatch"]' ), { scale: 0.85, opacity: 0, duration: 0.5, stagger: { each: 0.14, ease: 'power1.in' } }, at + 2.2 );

		// 02 Visibility — each channel is written in; its status switches on as the row lands. Gaps shorten.
		master.from( labels[ 1 ], { opacity: 0, duration: 0.4 }, at + 3.5 );
		q( '[data-lg-part="channel"]' ).forEach( function ( row, k ) {
			var t = at + 3.7 + [ 0, 0.75, 1.4 ][ k ];
			master.from( row.querySelectorAll( 'svg, span' ), { clipPath: 'inset(0 100% 0 0)', duration: 0.6, ease: 'power2.out' }, t );
			master.from( row.querySelector( 'em' ), { opacity: 0, scale: 0.92, duration: 0.4 }, t + 0.5 );
		} );

		// 03 Enquiries — two messages arrive a beat apart.
		master.from( labels[ 2 ], { opacity: 0, duration: 0.4 }, at + 6.2 );
		master.from( q( '[data-lg-part="msg"]' ), { y: 12, opacity: 0, duration: 0.6, stagger: 1.0 }, at + 6.5 );

		// Total line lands; the page holds, then turns as the next one arrives.
		master.from( q( '[data-lg-part="total"]' ), { opacity: 0, duration: 0.5 }, at + 8.6 );
		master.from( q( '.lg-free' ), { clipPath: 'inset(0 100% 0 0)', duration: 0.7, ease: 'power2.inOut' }, at + 8.8 );
		master.to( page, { autoAlpha: 0, x: -CONFIG.travel, duration: CONFIG.turn, ease: CONFIG.move }, at + P - 0.25 );
	} );

	// Active page and progress line follow the playhead (robust to seeking from the tabs).
	var current = -1;
	function follow() {
		var t = master.time(), i = Math.min( pages.length - 1, Math.floor( t / P ) );
		if ( i !== current ) { current = i; setActive( i ); }
		bars.forEach( function ( b, k ) { gsap.set( b, { scaleX: k === i ? Math.min( 1, ( t - i * P ) / P ) : 0 } ); } );
	}
	master.eventCallback( 'onUpdate', follow );

	// Ambient loops: the ring turns slowly; the triangle spins the other way and drifts up and down.
	var tri = shapes( '[data-lg-shape="tri"]' );
	var ambient = [
		gsap.to( shapes( '[data-lg-shape="ring"]' ), { rotation: 360, duration: CONFIG.ringTurn, ease: 'none', repeat: -1 } ),
		gsap.to( tri, { rotation: -360, duration: 24, ease: 'none', repeat: -1 } ),
		gsap.to( tri, { y: -18, duration: 6, ease: 'sine.inOut', repeat: -1, yoyo: true } )
	];

	controls.hidden = false;
	reveal();

	var userPaused = false, visible = true;
	function sync() {
		var stop = userPaused || ! visible || document.hidden;
		[ master ].concat( ambient ).forEach( function ( t ) { if ( stop ) t.pause(); else t.resume(); } );
	}
	pauseBtn.addEventListener( 'click', function () {
		userPaused = ! userPaused;
		pauseBtn.setAttribute( 'aria-pressed', userPaused ? 'true' : 'false' );
		pauseBtn.setAttribute( 'aria-label', userPaused ? 'Play animation' : 'Pause animation' );
		sync();
	} );
	tabs.forEach( function ( t, i ) {
		t.addEventListener( 'click', function () { master.seek( i * P + CONFIG.turn + 0.01 ); follow(); sync(); } ); // seek suppresses onUpdate
	} );
	document.addEventListener( 'visibilitychange', sync );
	if ( 'IntersectionObserver' in window ) {
		new IntersectionObserver( function ( en ) { visible = en[ 0 ].isIntersecting; sync(); } ).observe( hero );
	}
} )();
