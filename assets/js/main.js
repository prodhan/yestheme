/* YES Theme main.js — single deferred script, no dependencies.
   Modules: nav toggle, condensing header. (Modal, accordion, counters,
   reviews hydration, TOC arrive in later phases.) */
(function () {
	'use strict';

	/* Mobile nav toggle */
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('site-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('is-open')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.focus();
			}
		});
	}

	/* Callback modal: native <dialog>, openers fall back to their href without JS */
	var modal = document.getElementById('modal-callback');
	if (modal && typeof modal.showModal === 'function') {
		document.addEventListener('click', function (e) {
			var opener = e.target.closest('[data-modal-open="callback"], .js-callback');
			if (opener) {
				e.preventDefault();
				modal.showModal();
				document.body.classList.add('modal-open');
				return;
			}
			if (e.target.closest('[data-modal-close]')) {
				modal.close();
				return;
			}
			/* Click on the backdrop (the dialog itself, not its content) closes */
			if (e.target === modal) {
				modal.close();
			}
		});
		modal.addEventListener('close', function () {
			document.body.classList.remove('modal-open');
		});
	}

	/* Stat counters: animate .stat-number from 0 to its written value when
	   scrolled into view. The final text stays the source of truth (no data
	   attributes), so editors just type "€500M+" and it works. */
	var statNumbers = document.querySelectorAll('.stat-number');
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (statNumbers.length && 'IntersectionObserver' in window && !reduceMotion) {
		var animateStat = function (el) {
			var match = el.textContent.match(/^([^0-9]*)([0-9][0-9,]*)(.*)$/);
			if (!match) {
				return;
			}
			var prefix = match[1];
			var target = parseInt(match[2].replace(/,/g, ''), 10);
			var suffix = match[3];
			var useCommas = match[2].indexOf(',') !== -1;
			var start = null;
			var duration = 1200;
			var frame = function (ts) {
				if (!start) {
					start = ts;
				}
				var progress = Math.min((ts - start) / duration, 1);
				var eased = 1 - Math.pow(1 - progress, 3);
				var value = Math.round(target * eased);
				el.textContent = prefix + (useCommas ? value.toLocaleString('en-IE') : value) + suffix;
				if (progress < 1) {
					requestAnimationFrame(frame);
				}
			};
			requestAnimationFrame(frame);
		};
		var statObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					statObserver.unobserve(entry.target);
					animateStat(entry.target);
				}
			});
		}, { threshold: 0.4 });
		statNumbers.forEach(function (el) {
			statObserver.observe(el);
		});
	}

	/* Map facade: the Google Maps iframe is only injected on explicit click,
	   keeping third-party code entirely off the critical path. */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.map-load');
		if (!btn) {
			return;
		}
		var facade = btn.closest('.map-facade');
		var src = facade && facade.getAttribute('data-map-src');
		if (!src) {
			return;
		}
		var iframe = document.createElement('iframe');
		iframe.src = src;
		iframe.title = facade.getAttribute('data-map-title') || 'Map';
		iframe.loading = 'lazy';
		iframe.referrerPolicy = 'no-referrer-when-downgrade';
		iframe.setAttribute('allowfullscreen', '');
		facade.replaceChildren(iframe);
		facade.classList.add('is-loaded');
	});

	/* Reading progress bar (single posts; the TOC is server-rendered) */
	var progress = document.querySelector('.progress-bar span');
	var article = document.querySelector('.single-post-article');
	if (progress && article) {
		var updateProgress = function () {
			var rect = article.getBoundingClientRect();
			var total = rect.height - window.innerHeight;
			var done = total > 0 ? Math.min(Math.max(-rect.top / total, 0), 1) : 0;
			progress.style.width = (done * 100) + '%';
		};
		window.addEventListener('scroll', updateProgress, { passive: true });
		updateProgress();
	}

	/* Condense sticky header after scrolling past it */
	var header = document.querySelector('.site-header');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-condensed', window.scrollY > 80);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}
})();
