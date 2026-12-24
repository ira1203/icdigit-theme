/* ICDigit 2026: motion and interaction. The page is complete and readable without this file. */
( () => {
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' );
	const mouse = matchMedia( '(hover: hover) and (pointer: fine)' );
	const root = document.documentElement;
	const store = {
		get( k ) { try { return sessionStorage.getItem( k ); } catch { return null; } },
		set( k, v ) { try { sessionStorage.setItem( k, v ); } catch {} },
	};
	let timers = [];
	let watcher;

	function hero() {
		const el = document.querySelector( '.hero' );
		if ( ! el || calm.matches ) return;
		el.querySelectorAll( '.wall-col' ).forEach( ( col ) => {
			const kids = [ ...col.children ];
			for ( let i = 0; i < 3; i++ ) kids.forEach( ( k ) => {
				const c = k.cloneNode( true );
				c.setAttribute( 'aria-hidden', 'true' );
				c.querySelectorAll( 'img' ).forEach( ( x ) => { x.alt = ''; x.removeAttribute( 'fetchpriority' ); } );
				col.append( c );
			} );
		} );
		root.classList.add( 'js' );

		const slot = el.querySelector( 'h1 strong' );
		const list = el.querySelector( '.hero-words' );
		if ( slot && list ) {
			const h1 = slot.closest( 'h1' );
			h1.setAttribute( 'aria-label', h1.innerText.replace( /\s+/g, ' ' ) );
			const words = list.textContent.split( ',' ).map( ( w ) => w.trim() ).filter( Boolean );
			slot.replaceChildren( ...words.map( ( w, i ) => {
				const s = document.createElement( 'span' );
				s.textContent = w;
				if ( i ) s.className = 'wait';
				return s;
			} ) );
			let at = 0;
			if ( words.length > 1 ) timers.push( setInterval( () => {
				if ( el.classList.contains( 'is-paused' ) || document.hidden ) return;
				const spans = slot.children;
				const next = ( at + 1 ) % spans.length;
				spans[ next ].style.transition = 'none';
				spans[ next ].className = 'wait';
				spans[ next ].offsetWidth;
				spans[ next ].style.transition = '';
				spans[ at ].className = 'gone';
				spans[ next ].className = '';
				at = next;
			}, 2600 ) );
		}

		const wall = el.querySelector( '.hero-wall' );
		const plane = el.querySelector( '.wall-plane' );
		if ( wall && plane ) {
			const icon = ( d ) => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' + d + '"/></svg>';
			const btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'pause';
			const paint = ( off ) => {
				btn.innerHTML = icon( off ? 'M7 4v16l13-8z' : 'M6 4h4v16H6zM14 4h4v16h-4z' );
				btn.setAttribute( 'aria-label', off ? 'הפעלת התנועה' : 'עצירת התנועה' );
			};
			paint( false );
			btn.addEventListener( 'click', () => paint( el.classList.toggle( 'is-paused' ) ) );
			el.append( btn );
			if ( mouse.matches ) el.addEventListener( 'pointermove', ( e ) => {
				if ( el.classList.contains( 'is-paused' ) ) return;
				const r = el.getBoundingClientRect();
				plane.style.setProperty( '--ry', ( ( e.clientX - r.left ) / r.width - 0.5 ) * 9 + 'deg' );
				plane.style.setProperty( '--rx', ( 0.5 - ( e.clientY - r.top ) / r.height ) * 7 + 'deg' );
			} );
		}
	}

	function reveal() {
		if ( calm.matches || ! ( 'IntersectionObserver' in window ) ) return;
		const items = document.querySelectorAll( '.section > h2, .section > .lede, .head, .split > *, .svc, .works .wp-block-post, .values > *, .plan, .quote-side > *, .quote-wall > *, .strip > *, .demo, .foot-cols > *' );
		watcher = new IntersectionObserver( ( seen ) => seen.forEach( ( s ) => {
			if ( ! s.isIntersecting ) return;
			s.target.classList.add( 'in' );
			watcher.unobserve( s.target );
			setTimeout( () => s.target.classList.remove( 'rv', 'in' ), 1700 );
		} ), { rootMargin: '0px 0px -8% 0px' } );
		items.forEach( ( el ) => {
			if ( el.getBoundingClientRect().top < innerHeight ) return;
			const row = [ ...el.parentElement.children ].indexOf( el );
			el.style.setProperty( '--d', ( row % 3 ) * 0.09 + 's' );
			el.classList.add( 'rv' );
			watcher.observe( el );
		} );
	}

	/* The large quote lights up word by word as it scrolls into view. */
	function quote() {
		if ( calm.matches ) return;
		document.querySelectorAll( '.quote-lead > p' ).forEach( ( p ) => {
			if ( p.children.length ) return;
			const parts = p.textContent.split( /(\s+)/ ).map( ( t ) => {
				if ( ! t.trim() ) return t;
				const s = document.createElement( 'span' );
				s.className = 'w';
				s.textContent = t;
				return s;
			} );
			p.replaceChildren( ...parts );
		} );
	}

	/* Arrows for the phone carousel, in browsers without ::scroll-button(). */
	function phones() {
		if ( window.CSS && CSS.supports( 'selector(::scroll-button(*))' ) ) return;
		document.querySelectorAll( '.phones' ).forEach( ( el ) => {
			const nav = document.createElement( 'div' );
			nav.className = 'phones-nav';
			[ [ '→', 'לכרטיסים הקודמים', 1 ], [ '←', 'לכרטיסים הבאים', -1 ] ].forEach( ( [ sign, label, dir ] ) => {
				const b = document.createElement( 'button' );
				b.type = 'button';
				b.textContent = sign;
				b.setAttribute( 'aria-label', label );
				b.addEventListener( 'click', () => el.scrollBy( { left: dir * el.clientWidth * 0.8, behavior: calm.matches ? 'auto' : 'smooth' } ) );
				nav.append( b );
			} );
			el.after( nav );
		} );
	}

	function onScroll() {
		root.classList.toggle( 'is-scrolled', scrollY > 80 );
		document.querySelectorAll( '.quote-lead' ).forEach( ( q ) => {
			const words = q.querySelectorAll( '.w' );
			if ( ! words.length ) return;
			const r = q.getBoundingClientRect();
			const done = ( innerHeight * 0.92 - r.top ) / ( innerHeight * 0.4 );
			words.forEach( ( w, i ) => { if ( i / words.length < done ) w.classList.add( 'lit' ); } );
		} );
	}

	function cards() {
		const shots = document.querySelectorAll( '.works .wp-block-post-featured-image' );
		if ( ! shots.length || ! mouse.matches || calm.matches ) return;
		shots.forEach( ( s ) => {
			s.addEventListener( 'pointermove', ( e ) => {
				const r = s.getBoundingClientRect();
				s.style.setProperty( '--ty', ( ( e.clientX - r.left ) / r.width - 0.5 ) * 10 + 'deg' );
				s.style.setProperty( '--tx', ( 0.5 - ( e.clientY - r.top ) / r.height ) * 10 + 'deg' );
			} );
			s.addEventListener( 'pointerleave', () => {
				s.style.removeProperty( '--tx' );
				s.style.removeProperty( '--ty' );
			} );
		} );
	}


	function demo() {
		const el = document.querySelector( '.demo' );
		if ( ! el ) return;
		const val = ( n ) => el.querySelector( `[name=icd-${ n }]:checked` );
		const name = el.querySelector( '#icd-name' );
		const view = el.querySelector( '.mk-view' );
		const sites = [ ...el.querySelectorAll( '[data-site]' ) ];
		let picked = false;
		const draw = () => {
			const title = name.value.trim() || 'העסק שלך';
			[ 'device', 'look', 'color' ].forEach( ( n ) => { el.dataset[ n ] = val( n ).value; } );
			sites.forEach( ( s ) => { s.hidden = s.dataset.site !== val( 'type' ).value; } );
			el.querySelectorAll( '[data-k=name]' ).forEach( ( n ) => { n.textContent = title; } );
			el.querySelectorAll( '[data-k=mark]' ).forEach( ( n ) => { n.textContent = [ ...title ][ 0 ]; } );
		};
		el.addEventListener( 'input', ( e ) => {
			if ( e.target.name === 'icd-color' ) picked = true;
			if ( e.target.name === 'icd-type' ) {
				view.scrollTop = 0;
				/* Each field opens with its own colour, until the visitor picks one. */
				if ( ! picked ) {
					const site = sites.find( ( s ) => s.dataset.site === e.target.value );
					el.querySelector( `[name=icd-color][value=${ site.dataset.color }]` ).checked = true;
				}
			}
			draw();
		} );
		el.querySelector( '[data-demo-go]' ).addEventListener( 'click', () => {
			const label = ( n ) => val( n ).getAttribute( 'aria-label' ) || val( n ).nextElementSibling.textContent;
			store.set( 'icd-demo', `שלום, אשמח לקבל הצעת מחיר לאתר ל${ name.value.trim() || 'עסק שלי' }.\nתחום: ${ label( 'type' ) }\nצבע: ${ label( 'color' ) }\nסגנון: ${ label( 'look' ) }` );
		} );
		draw();
	}

	function prefill() {
		const text = store.get( 'icd-demo' );
		if ( ! text ) return;
		document.querySelectorAll( '.wpcf7 textarea[name=your-message]' ).forEach( ( t ) => {
			if ( ! t.value ) { t.value = text; t.defaultValue = text; }
		} );
	}

	/* Cookie notice: once per visit, closed only by its button. The accessibility widget stays usable. */
	function notice() {
		const el = document.querySelector( '.cookie-notice' );
		const page = document.querySelector( '.wp-site-blocks' );
		if ( ! el || ! page || /(^|; )icd_notice=1/.test( document.cookie ) ) return;
		const reading = 'reading' in el.dataset;
		el.hidden = false;
		if ( ! reading ) page.inert = true;
		const button = el.querySelector( 'button' );
		if ( ! button ) return;
		if ( ! reading ) el.firstElementChild.focus( { preventScroll: true } );
		button.addEventListener( 'click', () => {
			document.cookie = 'icd_notice=1; path=/; SameSite=Lax' + ( location.protocol === 'https:' ? '; Secure' : '' );
			el.hidden = true;
			page.inert = false;
		} );
	}

	function start() {
		timers.forEach( clearInterval );
		timers = [];
		if ( watcher ) watcher.disconnect();
		[ hero, demo, phones, prefill, quote, reveal, cards, onScroll ].forEach( ( f ) => f() );
	}
	addEventListener( 'scroll', onScroll, { passive: true } );
	window.icdStart = start;
	start();
	notice();
} )();
