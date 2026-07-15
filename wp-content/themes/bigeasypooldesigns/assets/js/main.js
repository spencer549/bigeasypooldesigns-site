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
	});
})();
