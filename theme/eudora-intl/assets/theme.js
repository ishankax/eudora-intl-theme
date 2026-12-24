/* Eudora Intl — minimal front-end interactions (no dependencies). */
(function () {
	'use strict';

	var toggle = document.querySelector('.e-navtoggle');
	var nav = document.getElementById('site-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.getAttribute('data-open') === 'true';
			nav.setAttribute('data-open', String(!open));
			toggle.setAttribute('aria-expanded', String(!open));
		});
		// Close the menu when a link is tapped (mobile).
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a') && window.matchMedia('(max-width: 720px)').matches) {
				nav.setAttribute('data-open', 'false');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	// Add a subtle shadow to the header once the page is scrolled.
	var header = document.querySelector('.e-header');
	if (header) {
		var onScroll = function () {
			if (window.scrollY > 8) {
				header.style.boxShadow = '0 6px 24px rgba(16,25,46,.08)';
			} else {
				header.style.boxShadow = 'none';
			}
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Scroll-reveal: mark cards, features and pricing as reveal items, then observe.
	if (!reduceMotion && 'IntersectionObserver' in window) {
		var groups = document.querySelectorAll('.e-grid, .e-posts, .e-pricing, .e-steps, .e-svc-stats');
		groups.forEach(function (group) {
			Array.prototype.forEach.call(group.children, function (child) {
				child.classList.add('e-reveal-item');
			});
		});
		var targets = document.querySelectorAll('.e-reveal-item, .e-reveal, .e-section__head, .e-cta');
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-in');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
		targets.forEach(function (t) {
			if (!t.classList.contains('e-reveal-item') && !t.classList.contains('e-reveal')) {
				t.classList.add('e-reveal');
			}
			io.observe(t);
		});
	}

	// Animated counters for hero + service stats (numbers like 10, 99.9, 24 etc.).
	function animateCount(el) {
		var raw = el.getAttribute('data-count');
		var suffix = el.getAttribute('data-suffix') || '';
		var prefix = el.getAttribute('data-prefix') || '';
		var target = parseFloat(raw);
		var decimals = (raw.split('.')[1] || '').length;
		var start = null;
		var dur = 1100;
		function step(ts) {
			if (!start) start = ts;
			var p = Math.min((ts - start) / dur, 1);
			var eased = 1 - Math.pow(1 - p, 3);
			var val = (target * eased).toFixed(decimals);
			el.textContent = prefix + val + suffix;
			if (p < 1) requestAnimationFrame(step);
			else el.textContent = prefix + raw + suffix;
		}
		requestAnimationFrame(step);
	}

	if (!reduceMotion && 'IntersectionObserver' in window) {
		// Parse the hero .e-stat__n numbers into animatable counters.
		document.querySelectorAll('.e-stat__n').forEach(function (el) {
			var m = el.textContent.trim().match(/^([^\d]*)([\d.]+)(.*)$/);
			if (m) {
				el.setAttribute('data-prefix', m[1]);
				el.setAttribute('data-count', m[2]);
				el.setAttribute('data-suffix', m[3]);
				el.textContent = m[1] + '0' + m[3];
			}
		});
		var cio = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting && entry.target.hasAttribute('data-count')) {
					animateCount(entry.target);
					cio.unobserve(entry.target);
				}
			});
		}, { threshold: 0.5 });
		// Stat-grid numbers are handled separately further down (they need zeroing first).
		document.querySelectorAll('[data-count]:not(.e-statgrid__n)').forEach(function (el) { cio.observe(el); });

		// Animate CSS bar charts when they scroll into view.
		var bio = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.querySelectorAll('.e-chart__bar').forEach(function (bar) {
						bar.style.width = (bar.getAttribute('data-w') || '0') + '%';
					});
					bio.unobserve(entry.target);
				}
			});
		}, { threshold: 0.3 });
		document.querySelectorAll('.e-chart').forEach(function (c) { bio.observe(c); });
	} else {
		// Reduced motion: show bars and counters at their final values immediately.
		document.querySelectorAll('.e-chart__bar').forEach(function (bar) {
			bar.style.width = (bar.getAttribute('data-w') || '0') + '%';
		});
	}

	/* ------------------------------------------------------------------
	   Single-post reading experience
	   ------------------------------------------------------------------ */
	var article = document.querySelector('.e-article .entry-content');

	// Give every H2/H3 a stable id so the TOC can link to it.
	function slugify(text) {
		return text.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 68);
	}
	if (article) {
		var used = {};
		article.querySelectorAll('h2, h3').forEach(function (h) {
			if (h.id) { return; }
			var base = 's-' + slugify(h.textContent || '');
			var id = base;
			var n = 2;
			while (used[id] || document.getElementById(id)) { id = base + '-' + n; n++; }
			used[id] = true;
			h.id = id;
		});
	}

	// Reading-progress bar (single posts only).
	if (article && !reduceMotion) {
		var wrap = document.createElement('div');
		wrap.className = 'e-progress';
		wrap.setAttribute('aria-hidden', 'true');
		var bar = document.createElement('div');
		bar.className = 'e-progress__bar';
		wrap.appendChild(bar);
		document.body.appendChild(wrap);
		var ticking = false;
		var updateProgress = function () {
			var rect = article.getBoundingClientRect();
			var total = rect.height - window.innerHeight * 0.45;
			var done = -rect.top + window.innerHeight * 0.25;
			var pct = total > 0 ? Math.max(0, Math.min(1, done / total)) : 0;
			bar.style.width = (pct * 100).toFixed(2) + '%';
			ticking = false;
		};
		var onProgressScroll = function () {
			if (!ticking) { ticking = true; requestAnimationFrame(updateProgress); }
		};
		updateProgress();
		window.addEventListener('scroll', onProgressScroll, { passive: true });
		window.addEventListener('resize', onProgressScroll, { passive: true });
	}

	// TOC: smooth scrolling + active-section highlight.
	var tocLinks = document.querySelectorAll('.e-toc__list a[href^="#"]');
	if (tocLinks.length) {
		tocLinks.forEach(function (link) {
			link.addEventListener('click', function (e) {
				var target = document.getElementById(decodeURIComponent(link.hash.slice(1)));
				if (!target) { return; }
				e.preventDefault();
				target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
				// Move focus for keyboard and screen-reader users.
				if (!target.hasAttribute('tabindex')) { target.setAttribute('tabindex', '-1'); }
				target.focus({ preventScroll: true });
				if (history.replaceState) { history.replaceState(null, '', link.hash); }
			});
		});

		if ('IntersectionObserver' in window) {
			var byId = {};
			tocLinks.forEach(function (link) {
				byId[decodeURIComponent(link.hash.slice(1))] = link;
			});
			var watched = Object.keys(byId)
				.map(function (id) { return document.getElementById(id); })
				.filter(Boolean);
			var setActive = function (id) {
				tocLinks.forEach(function (link) {
					var on = decodeURIComponent(link.hash.slice(1)) === id;
					link.classList.toggle('is-active', on);
					if (link.parentNode) { link.parentNode.classList.toggle('is-active', on); }
				});
			};
			var visible = {};
			var tio = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					visible[entry.target.id] = entry.isIntersecting;
				});
				// Highlight the last heading that has scrolled past the top offset.
				var current = null;
				watched.forEach(function (h) {
					if (h.getBoundingClientRect().top <= 140) { current = h.id; }
				});
				if (!current) {
					current = watched.find(function (h) { return visible[h.id]; });
					current = current ? current.id : null;
				}
				if (current) { setActive(current); }
			}, { rootMargin: '-120px 0px -70% 0px', threshold: [0, 1] });
			watched.forEach(function (h) { tio.observe(h); });
		}
	}

	// Staggered reveal for content figures, tables, charts and cards inside articles.
	if (article && !reduceMotion && 'IntersectionObserver' in window) {
		var contentTargets = article.querySelectorAll(
			'figure, .e-table-wrap, .e-chart, .e-callout, .e-takeaways, .e-pullquote, ' +
			'.e-statgrid, .e-cmp, .e-faq__item, .e-sources, .e-toc'
		);
		var cio2 = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-in');
					cio2.unobserve(entry.target);
				}
			});
		}, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });
		Array.prototype.forEach.call(contentTargets, function (el, i) {
			el.classList.add('e-content-anim');
			// Stagger within a group of siblings without pushing later items too far out.
			el.style.transitionDelay = (Math.min(i % 4, 3) * 0.07) + 's';
			cio2.observe(el);
		});
	}

	// Stat-grid counters (markup from richblocks.stat_grid).
	if (!reduceMotion && 'IntersectionObserver' in window) {
		var sio = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					animateCount(entry.target);
					sio.unobserve(entry.target);
				}
			});
		}, { threshold: 0.4 });
		document.querySelectorAll('.e-statgrid__n[data-count]').forEach(function (el) {
			var prefix = el.getAttribute('data-prefix') || '';
			var suffix = el.getAttribute('data-suffix') || '';
			el.textContent = prefix + '0' + suffix;
			sio.observe(el);
		});
	}
})();
