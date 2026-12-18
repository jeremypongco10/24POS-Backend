/*
 * 24POS browser compatibility fixes.
 * Loaded in the <head> of every page, before the page's own scripts.
 * Plain ES5 so it runs in Chrome/Edge 109 (Windows 7) and current browsers.
 *
 * 1. PDF reports: the report pages open the PDF with window.open() only after
 *    an ajax call returns. Browsers treat that as an unwanted pop-up and block
 *    it silently. If that happens, show a notice with an "Open report" button
 *    (a real click, which browsers always allow).
 *
 * 2. Excel export: the export buttons build a data: link holding the whole
 *    table. Big tables can exceed browser limits for data: links, and Excel
 *    turns barcodes and codes with leading zeros into numbers (9.3E+12).
 *    Such downloads are converted to a file (Blob) download, with long
 *    numeric codes kept as text.
 *
 * 3. Light / dark theme: sets data-theme on <html> before the page draws,
 *    from the saved choice (or the Windows setting the first time). Any
 *    element with data-theme-toggle switches it; the main window and the
 *    page inside its frame stay in step.
 */
(function () {
	'use strict';

	var KEY = 'pos-theme';
	var root = document.documentElement;

	function saved() {
		try {
			var v = window.localStorage.getItem(KEY);
			if (v === 'dark' || v === 'light') { return v; }
		} catch (e) { /* storage blocked: fall back to system */ }
		return null;
	}

	function systemTheme() {
		return (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
	}

	function current() { return saved() || systemTheme(); }

	function applyTo(doc, theme) {
		try {
			doc.documentElement.setAttribute('data-theme', theme);
			var btns = doc.querySelectorAll('[data-theme-toggle]');
			for (var i = 0; i < btns.length; i++) {
				var label = theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
				btns[i].setAttribute('title', label);
				btns[i].setAttribute('aria-label', label);
			}
		} catch (e) { /* frame from another site: ignore */ }
	}

	function applyEverywhere(theme) {
		var top = window;
		try { if (window.parent && window.parent.document) { top = window.parent; } } catch (e) { top = window; }
		applyTo(top.document, theme);
		for (var i = 0; i < top.frames.length; i++) {
			try { applyTo(top.frames[i].document, theme); } catch (e) { /* ignore */ }
		}
		if (top !== window) { applyTo(document, theme); }
	}

	function setTheme(theme) {
		try { window.localStorage.setItem(KEY, theme); } catch (e) { /* not saved */ }
		applyEverywhere(theme);
	}

	window.posTheme = {
		get: current,
		set: setTheme,
		toggle: function () { setTheme(current() === 'dark' ? 'light' : 'dark'); }
	};

	root.setAttribute('data-theme', current());

	document.addEventListener('DOMContentLoaded', function () { applyTo(document, current()); });

	document.addEventListener('click', function (e) {
		var el = e.target;
		while (el && el !== document) {
			if (el.getAttribute && el.getAttribute('data-theme-toggle') !== null) {
				e.preventDefault();
				window.posTheme.toggle();
				return;
			}
			el = el.parentNode;
		}
	});

	// Another tab or window changed the theme.
	window.addEventListener('storage', function (e) {
		if (e.key === KEY) { applyTo(document, current()); }
	});

	// Follow Windows light/dark changes until the user picks one here.
	if (window.matchMedia) {
		var mq = window.matchMedia('(prefers-color-scheme: dark)');
		var onChange = function () { if (!saved()) { applyTo(document, current()); } };
		if (mq.addEventListener) { mq.addEventListener('change', onChange); } else if (mq.addListener) { mq.addListener(onChange); }
	}
})();

(function () {
	'use strict';

	// ---------- 1. Pop-up blocked -> "Open report" notice ----------

	var nativeOpen = window.open;

	function showOpenNotice(url) {
		var show = function () {
			var old = document.getElementById('pos-open-notice');
			if (old) { old.parentNode.removeChild(old); }

			var box = document.createElement('div');
			box.id = 'pos-open-notice';
			box.className = 'pos-toast';
			box.setAttribute('role', 'alert');

			var text = document.createElement('div');
			text.innerHTML = '<strong>Your report is ready</strong>' +
				'<small>Your browser blocked it from opening automatically.</small>';

			var link = document.createElement('a');
			link.className = 'btn btn-primary';
			link.href = url;
			link.target = '_blank';
			link.rel = 'noopener';
			link.textContent = 'Open report';
			link.onclick = function () {
				setTimeout(function () {
					if (box.parentNode) { box.parentNode.removeChild(box); }
				}, 100);
			};

			var close = document.createElement('button');
			close.type = 'button';
			close.className = 'pos-toast-close';
			close.setAttribute('aria-label', 'Close');
			close.innerHTML = '&times;';
			close.onclick = function () { box.parentNode.removeChild(box); };

			box.appendChild(text);
			box.appendChild(link);
			box.appendChild(close);
			document.body.appendChild(box);
		};
		if (document.body) { show(); } else { document.addEventListener('DOMContentLoaded', show); }
	}

	if (nativeOpen) {
		window.open = function (url) {
			var win = null;
			try {
				win = nativeOpen.apply(window, arguments);
			} catch (e) {
				win = null;
			}
			if (!win && url && typeof url === 'string' && url !== 'about:blank') {
				showOpenNotice(url);
			}
			return win;
		};
	}

	// ---------- 2. Excel export through a file download ----------

	var EXCEL_PREFIX = 'data:application/vnd.ms-excel';

	// Cells that look like codes (leading zero, or 12+ digits such as barcodes)
	// are marked as text so Excel keeps them exactly as shown; amounts with two
	// decimals keep a 0.00 money format. Cells that already set a format are
	// left alone.
	function keepCodesAsText(html) {
		var holder = document.createElement('div');
		holder.innerHTML = html;
		var cells = holder.querySelectorAll('td, th');
		for (var i = 0; i < cells.length; i++) {
			var cell = cells[i];
			var style = cell.getAttribute('style') || '';
			if (style.indexOf('mso-number-format') !== -1) { continue; }
			var value = (cell.textContent || '').replace(/^\s+|\s+$/g, '');
			var format = null;
			if (/^0\d+$/.test(value) || /^\d{12,}$/.test(value)) {
				format = "'\\@'";                       // keep as text
			} else if (/^\(?-?\d{1,3}(,\d{3})*\.\d{2}\)?$/.test(value) || /^-?\d+\.\d{2}$/.test(value)) {
				format = "'#,##0.00'";                  // money: keep 2 decimals
			}
			if (format) {
				cell.setAttribute('style', style + (style && !/;\s*$/.test(style) ? ';' : '') + 'mso-number-format:' + format);
			}
		}
		return holder.innerHTML;
	}

	function excelDocument(body) {
		return '<html xmlns:o="urn:schemas-microsoft-com:office:office" ' +
			'xmlns:x="urn:schemas-microsoft-com:office:excel" ' +
			'xmlns="http://www.w3.org/TR/REC-html40">' +
			'<head><meta charset="utf-8"></head><body>' + body + '</body></html>';
	}

	function downloadExcel(anchor) {
		var href = anchor.getAttribute('href') || '';
		var comma = href.indexOf(',');
		if (comma === -1) { return false; }
		var meta = href.substring(0, comma);
		var payload = href.substring(comma + 1).replace(/^\s+/, '');
		var html;
		try {
			html = meta.indexOf(';base64') !== -1
				? decodeURIComponent(escape(window.atob(payload)))
				: decodeURIComponent(payload);
		} catch (e) {
			return false;
		}
		if (!window.Blob || !window.URL || !URL.createObjectURL) { return false; }

		var blob = new Blob(['﻿', excelDocument(keepCodesAsText(html))],
			{ type: 'application/vnd.ms-excel;charset=utf-8' });
		var name = anchor.getAttribute('download') || 'export.xls';

		if (window.navigator && navigator.msSaveOrOpenBlob) {
			navigator.msSaveOrOpenBlob(blob, name);
			return true;
		}

		var url = URL.createObjectURL(blob);
		var temp = document.createElement('a');
		temp.href = url;
		temp.download = name;
		temp.style.display = 'none';
		document.body.appendChild(temp);
		nativeClick.call(temp);
		setTimeout(function () {
			URL.revokeObjectURL(url);
			if (temp.parentNode) { temp.parentNode.removeChild(temp); }
		}, 4000);
		return true;
	}

	var nativeClick = HTMLAnchorElement.prototype.click;
	HTMLAnchorElement.prototype.click = function () {
		var href = this.getAttribute('href') || '';
		if (href.indexOf(EXCEL_PREFIX) === 0) {
			try {
				if (downloadExcel(this)) { return; }
			} catch (e) {
				// fall through to the browser's normal behaviour
			}
		}
		return nativeClick.apply(this, arguments);
	};
})();
