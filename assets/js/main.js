(function () {
	'use strict';

	var header = document.getElementById('ms-header');
	var menuToggle = document.getElementById('ms-menu-toggle');
	var drawer = document.getElementById('ms-mobile-drawer');
	var drawerClose = document.getElementById('ms-drawer-close');
	var backdrop = document.getElementById('ms-drawer-backdrop');
	var searchToggle = document.getElementById('ms-search-toggle');
	var searchPopover = document.getElementById('ms-search-popover');
	var filterToggle = document.getElementById('ms-filter-toggle');
	var shopSidebar = document.getElementById('ms-shop-sidebar');

	function getFocusable(container) {
		if (!container) {
			return [];
		}
		var nodes = container.querySelectorAll(
			'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
		);
		return Array.prototype.slice.call(nodes).filter(function (el) {
			return el.offsetParent !== null;
		});
	}

	function updateHeaderScroll() {
		if (!header) {
			return;
		}
		if (window.scrollY > 24) {
			header.classList.add('is-scrolled');
		} else {
			header.classList.remove('is-scrolled');
		}
	}

	updateHeaderScroll();
	window.addEventListener('scroll', updateHeaderScroll, { passive: true });

	function closeSearch(restoreFocus) {
		if (!searchPopover || searchPopover.hidden) {
			return;
		}
		searchPopover.hidden = true;
		if (header) {
			header.classList.remove('is-search-open');
		}
		if (searchToggle) {
			searchToggle.setAttribute('aria-expanded', 'false');
			if (restoreFocus) {
				searchToggle.focus();
			}
		}
	}

	function openSearch() {
		if (!searchPopover) {
			return;
		}
		closeDrawer(false);
		searchPopover.hidden = false;
		if (header) {
			header.classList.add('is-search-open');
		}
		if (searchToggle) {
			searchToggle.setAttribute('aria-expanded', 'true');
		}
		var input = searchPopover.querySelector('input[type="search"]');
		if (input) {
			input.focus();
		}
	}

	function closeDrawer(restoreFocus) {
		if (!drawer || !drawer.classList.contains('is-open')) {
			return;
		}
		drawer.classList.remove('is-open');
		drawer.hidden = true;
		if (backdrop) {
			backdrop.hidden = true;
		}
		if (menuToggle) {
			menuToggle.setAttribute('aria-expanded', 'false');
			if (restoreFocus) {
				menuToggle.focus();
			}
		}
	}

	function openDrawer() {
		if (!drawer) {
			return;
		}
		closeSearch(false);
		drawer.hidden = false;
		if (backdrop) {
			backdrop.hidden = false;
		}
		window.requestAnimationFrame(function () {
			drawer.classList.add('is-open');
		});
		if (menuToggle) {
			menuToggle.setAttribute('aria-expanded', 'true');
		}
		var focusables = getFocusable(drawer);
		if (focusables.length > 0) {
			focusables[0].focus();
		}
	}

	if (searchToggle && searchPopover) {
		searchToggle.addEventListener('click', function () {
			if (searchPopover.hidden) {
				openSearch();
			} else {
				closeSearch(true);
			}
		});
	}

	if (menuToggle && drawer) {
		menuToggle.addEventListener('click', function () {
			if (drawer.classList.contains('is-open')) {
				closeDrawer(true);
			} else {
				openDrawer();
			}
		});
	}

	if (drawerClose) {
		drawerClose.addEventListener('click', function () {
			closeDrawer(true);
		});
	}

	if (backdrop) {
		backdrop.addEventListener('click', function () {
			closeDrawer(true);
		});
	}

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			if (drawer && drawer.classList.contains('is-open')) {
				closeDrawer(true);
				return;
			}
			if (searchPopover && !searchPopover.hidden) {
				closeSearch(true);
				return;
			}
		}

		if (event.key === 'Tab' && drawer && drawer.classList.contains('is-open')) {
			var focusables = getFocusable(drawer);
			if (focusables.length === 0) {
				return;
			}
			var first = focusables[0];
			var last = focusables[focusables.length - 1];

			if (event.shiftKey) {
				if (document.activeElement === first || document.activeElement === menuToggle) {
					event.preventDefault();
					last.focus();
				}
			} else if (document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		}
	});

	document.addEventListener('click', function (event) {
		if (
			searchPopover &&
			!searchPopover.hidden &&
			!searchPopover.contains(event.target) &&
			searchToggle &&
			!searchToggle.contains(event.target)
		) {
			closeSearch(false);
		}
	});

	if (filterToggle && shopSidebar) {
		filterToggle.addEventListener('click', function () {
			var isOpen = shopSidebar.classList.toggle('is-open');
			filterToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});
	}

	var carousels = document.querySelectorAll('[data-ms-carousel]');
	Array.prototype.forEach.call(carousels, function (shell) {
		var track = shell.querySelector('[data-ms-carousel-track]');
		var prev = shell.querySelector('[data-ms-carousel-prev]');
		var next = shell.querySelector('[data-ms-carousel-next]');
		if (!track) {
			return;
		}
		function scrollByStep(direction) {
			var step = Math.max(220, Math.round(track.clientWidth * 0.72));
			track.scrollBy({ left: direction * step, behavior: 'smooth' });
		}
		if (prev) {
			prev.addEventListener('click', function () {
				scrollByStep(-1);
			});
		}
		if (next) {
			next.addEventListener('click', function () {
				scrollByStep(1);
			});
		}
	});
})();
