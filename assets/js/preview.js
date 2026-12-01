(function () {
	'use strict';

	var PRESETS = {
		'pure-atelier': {
			bg: '#ffffff',
			surface: '#ffffff',
			accent: '#64748b',
			accentHover: '#475569',
			heading: '#1c1917',
			body: '#292524',
			muted: '#57534e',
			borderless: false,
			ambient: false,
			radius: 8,
			opacity: 100,
			blur: 0
		},
		'warm-linen': {
			bg: '#f7f4ef',
			surface: '#ffffff',
			accent: '#57534e',
			accentHover: '#292524',
			heading: '#1c1917',
			body: '#292524',
			muted: '#57534e',
			borderless: true,
			ambient: false,
			radius: 4,
			opacity: 100,
			blur: 0
		},
		'liquid-glass': {
			bg: '#edf0f5',
			surface: '#ffffff',
			accent: '#475569',
			accentHover: '#334155',
			heading: '#0f172a',
			body: '#334155',
			muted: '#475569',
			borderless: true,
			ambient: true,
			radius: 6,
			opacity: 24,
			blur: 18
		},
		'noir-atelier': {
			bg: '#0e0e10',
			surface: '#1c1917',
			accent: '#a8a29e',
			accentHover: '#d6d3d1',
			heading: '#fafaf9',
			body: '#e7e5e4',
			muted: '#a8a29e',
			borderless: false,
			ambient: true,
			radius: 8,
			opacity: 72,
			blur: 16
		}
	};

	function hexToRgb(hex) {
		var clean = String(hex || '#ffffff').replace('#', '');
		if (clean.length === 3) {
			clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
		}
		var r = parseInt(clean.slice(0, 2), 16) || 255;
		var g = parseInt(clean.slice(2, 4), 16) || 255;
		var b = parseInt(clean.slice(4, 6), 16) || 255;
		return [r, g, b];
	}

	function isDark(hex) {
		var rgb = hexToRgb(hex).map(function (ch) {
			var c = ch / 255;
			return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
		});
		return (0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2]) < 0.22;
	}

	var state = Object.assign({}, PRESETS['pure-atelier'], {
		preset: 'pure-atelier',
		sidebar: 'none',
		view: 'storefront'
	});

	function applyTokens() {
		var root = document.documentElement;
		var surfRgb = hexToRgb(state.surface).join(', ');
		var headRgb = hexToRgb(state.heading).join(', ');
		var accRgb = hexToRgb(state.accent).join(', ');
		var bgRgb = hexToRgb(state.bg).join(', ');
		var alpha = (Number(state.opacity) / 100).toFixed(2);
		var dark = isDark(state.bg);

		root.style.setProperty('--ms-bg', state.bg);
		root.style.setProperty('--ms-bg-rgb', bgRgb);
		root.style.setProperty('--ms-surface-solid', state.surface);
		root.style.setProperty('--ms-surface-rgb', surfRgb);
		root.style.setProperty('--ms-surface-alpha', alpha);
		root.style.setProperty('--ms-surface', 'rgba(' + surfRgb + ',' + alpha + ')');
		root.style.setProperty('--ms-accent', state.accent);
		root.style.setProperty('--ms-accent-rgb', accRgb);
		root.style.setProperty('--ms-accent-hover', state.accentHover);
		root.style.setProperty('--ms-accent-fg', isDark(state.accent) ? '#ffffff' : '#111827');
		root.style.setProperty('--ms-heading', state.heading);
		root.style.setProperty('--ms-heading-rgb', headRgb);
		root.style.setProperty('--ms-body', state.body);
		root.style.setProperty('--ms-muted', state.muted);
		root.style.setProperty('--ms-border', 'rgba(' + headRgb + ',' + (dark ? '0.16' : '0.11') + ')');
		root.style.setProperty('--ms-subtle', 'rgba(' + headRgb + ',' + (dark ? '0.07' : '0.04') + ')');
		root.style.setProperty('--ms-radius', state.radius + 'px');
		root.style.setProperty('--ms-blur', state.blur + 'px');

		document.body.classList.toggle('ms-borderless', Boolean(state.borderless));
		document.body.classList.toggle('ms-ambient-glow', Boolean(state.ambient));
		document.body.classList.toggle('ms-dark', dark);
		document.body.classList.toggle('ms-header-overlay', state.view === 'storefront');
		document.body.classList.remove('ms-sidebar-none', 'ms-sidebar-left', 'ms-sidebar-right');
		document.body.classList.add('ms-sidebar-' + state.sidebar);

		var journalGrid = document.getElementById('ms-demo-journal-grid');
		var journalSide = document.getElementById('ms-demo-journal-sidebar');
		if (journalGrid && journalSide) {
			journalGrid.classList.toggle('has-sidebar', state.sidebar !== 'none');
			journalSide.hidden = state.sidebar === 'none';
		}
	}

	function setView(viewName) {
		state.view = viewName;
		var views = document.querySelectorAll('[data-preview-view]');
		Array.prototype.forEach.call(views, function (node) {
			node.hidden = node.getAttribute('data-preview-view') !== viewName;
		});
		var btns = document.querySelectorAll('[data-switch-view]');
		Array.prototype.forEach.call(btns, function (btn) {
			btn.classList.toggle('is-active', btn.getAttribute('data-switch-view') === viewName);
		});
		applyTokens();
		window.scrollTo({ top: 0, behavior: 'auto' });
	}

	var presetSelect = document.getElementById('pv-preset');
	var sidebarSelect = document.getElementById('pv-sidebar');
	var borderlessCheck = document.getElementById('pv-borderless');
	var ambientCheck = document.getElementById('pv-ambient');
	var radiusInput = document.getElementById('pv-radius');
	var opacityInput = document.getElementById('pv-opacity');
	var blurInput = document.getElementById('pv-blur');
	var accentInput = document.getElementById('pv-accent');

	function syncControls() {
		if (borderlessCheck) borderlessCheck.checked = Boolean(state.borderless);
		if (ambientCheck) ambientCheck.checked = Boolean(state.ambient);
		if (radiusInput) radiusInput.value = state.radius;
		if (opacityInput) opacityInput.value = state.opacity;
		if (blurInput) blurInput.value = state.blur;
		if (accentInput) accentInput.value = state.accent;
	}

	if (presetSelect) {
		presetSelect.addEventListener('change', function () {
			var key = presetSelect.value;
			if (PRESETS[key]) {
				Object.assign(state, PRESETS[key], { preset: key });
				syncControls();
				applyTokens();
			}
		});
	}

	if (sidebarSelect) {
		sidebarSelect.addEventListener('change', function () {
			state.sidebar = sidebarSelect.value;
			applyTokens();
		});
	}

	if (borderlessCheck) {
		borderlessCheck.addEventListener('change', function () {
			state.borderless = borderlessCheck.checked;
			applyTokens();
		});
	}

	if (ambientCheck) {
		ambientCheck.addEventListener('change', function () {
			state.ambient = ambientCheck.checked;
			applyTokens();
		});
	}

	if (radiusInput) {
		radiusInput.addEventListener('input', function () {
			state.radius = Number(radiusInput.value);
			applyTokens();
		});
	}

	if (opacityInput) {
		opacityInput.addEventListener('input', function () {
			state.opacity = Number(opacityInput.value);
			applyTokens();
		});
	}

	if (blurInput) {
		blurInput.addEventListener('input', function () {
			state.blur = Number(blurInput.value);
			applyTokens();
		});
	}

	if (accentInput) {
		accentInput.addEventListener('input', function () {
			state.accent = accentInput.value;
			state.accentHover = accentInput.value;
			applyTokens();
		});
	}

	Array.prototype.forEach.call(document.querySelectorAll('[data-switch-view]'), function (btn) {
		btn.addEventListener('click', function () {
			setView(btn.getAttribute('data-switch-view'));
		});
	});

	// Interactive gallery thumbnail switching in Single Product preview
	var mainImg = document.getElementById('ms-demo-pdp-img');
	var thumbs = document.querySelectorAll('[data-demo-thumb]');
	Array.prototype.forEach.call(thumbs, function (btn) {
		btn.addEventListener('click', function () {
			var src = btn.getAttribute('data-demo-thumb');
			if (mainImg && src) {
				mainImg.src = src;
			}
			Array.prototype.forEach.call(thumbs, function (t) {
				t.classList.toggle('is-active', t === btn);
			});
		});
	});

	// Interactive quantity stepper demo
	var qtyVal = document.getElementById('ms-demo-qty-val');
	var qtyMinus = document.getElementById('ms-demo-qty-minus');
	var qtyPlus = document.getElementById('ms-demo-qty-plus');
	if (qtyVal && qtyMinus && qtyPlus) {
		qtyMinus.addEventListener('click', function () {
			var n = Math.max(1, Number(qtyVal.textContent) - 1);
			qtyVal.textContent = String(n);
		});
		qtyPlus.addEventListener('click', function () {
			var n = Math.min(20, Number(qtyVal.textContent) + 1);
			qtyVal.textContent = String(n);
		});
	}

	syncControls();
	setView('storefront');
})();
