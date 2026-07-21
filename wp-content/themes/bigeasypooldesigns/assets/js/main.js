(function () {
	document.addEventListener('DOMContentLoaded', function () {

		/* mobile nav toggle */
		var toggle = document.querySelector('.nav-toggle');
		var nav = document.querySelector('.nav-primary');
		if (toggle && nav) {
			toggle.addEventListener('click', function () {
				var open = nav.classList.toggle('is-open');
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}

		/* homepage: transparent header becomes solid petrol on scroll */
		var header = document.querySelector('.home .site-header');
		if (header) {
			var onScroll = function () {
				header.classList.toggle('is-scrolled', window.scrollY > 80);
			};
			window.addEventListener('scroll', onScroll, { passive: true });
			onScroll();
		}

		/* hero video: honor reduced motion */
		var heroVid = document.querySelector('.a-hero-video');
		if (heroVid && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			heroVid.removeAttribute('autoplay');
			heroVid.pause();
		}

		/* GHL lead popup (fleet pattern per bigeasypatios): Plan My Pool links
		   that point at the contact form open the popup instead. The iframe
		   src AND form_embed.js load on first open only; same-page #startform
		   anchors (homepage, contact) stay anchors. */
		var overlay = document.getElementById('bpd-lead-modal');
		if (overlay) {
			var frame = overlay.querySelector('iframe');
			var frameLoaded = false;
			/* When the GHL form redirects on submit to a same-origin page
			   (e.g. /thank-you/), bubble it up to the full window. */
			frame.addEventListener('load', function () {
				try {
					var loc = frame.contentWindow.location.href;
					if (loc && loc.indexOf('about:blank') === -1 && loc.indexOf(window.location.origin) === 0) {
						window.top.location.href = loc;
					}
				} catch (err) { /* still on the cross-origin GHL form */ }
			});
			var openModal = function (e) {
				if (e) { e.preventDefault(); }
				if (!frameLoaded) {
					frame.src = frame.getAttribute('data-src');
					var s = document.createElement('script');
					s.src = 'https://link.msgsndr.com/js/form_embed.js';
					document.body.appendChild(s);
					frameLoaded = true;
				}
				overlay.classList.add('is-open');
				overlay.setAttribute('aria-hidden', 'false');
				document.body.style.overflow = 'hidden';
			};
			var closeModal = function () {
				overlay.classList.remove('is-open');
				overlay.setAttribute('aria-hidden', 'true');
				document.body.style.overflow = '';
			};
			document.addEventListener('click', function (e) {
				var link = e.target.closest ? e.target.closest('a[href*="/contact/#startform"]') : null;
				if (link) {
					openModal(e);
				}
			});
			overlay.addEventListener('click', function (e) {
				if (e.target === overlay) { closeModal(); }
			});
			overlay.querySelector('.bpd-modal-close').addEventListener('click', closeModal);
			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
					closeModal();
				}
			});
		}
	});
})();
