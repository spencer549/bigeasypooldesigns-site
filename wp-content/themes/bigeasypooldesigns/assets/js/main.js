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

		/* GHL lead popup: Plan My Pool links that point at the contact form
		   open the popup instead (inner pages only; the contact page has the
		   form on-page and same-page #startform anchors stay anchors). The
		   iframe src is set on first open so GHL never loads for visitors
		   who don't ask for it. */
		var modal = document.getElementById('bpd-lead-modal');
		if (modal) {
			var frame = modal.querySelector('iframe');
			var openModal = function () {
				if (frame && !frame.getAttribute('src')) {
					frame.setAttribute('src', frame.getAttribute('data-src'));
				}
				modal.hidden = false;
				document.body.style.overflow = 'hidden';
			};
			var closeModal = function () {
				modal.hidden = true;
				document.body.style.overflow = '';
			};
			document.addEventListener('click', function (e) {
				var link = e.target.closest ? e.target.closest('a[href*="/contact/#startform"]') : null;
				if (link) {
					e.preventDefault();
					openModal();
					return;
				}
				if (e.target.closest && e.target.closest('[data-bpd-modal-close]')) {
					closeModal();
				}
			});
			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && !modal.hidden) {
					closeModal();
				}
			});
		}
	});
})();
