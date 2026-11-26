/* Floors Today native templates: "Load More" on the product page grid. */
(function () {
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.ftn-more__btn');
		if (!btn || btn.disabled || !window.ftNative) return;
		var page = parseInt(btn.getAttribute('data-page'), 10) + 1;
		var max = parseInt(btn.getAttribute('data-max'), 10);
		var grid = document.getElementById('ftn-related-grid');
		var url = ftNative.ajaxUrl + '?action=ftn_related&term=' + encodeURIComponent(btn.getAttribute('data-term')) +
			'&per=' + encodeURIComponent(btn.getAttribute('data-per')) + '&page=' + page + '&seed=' + encodeURIComponent(btn.getAttribute('data-seed') || '0');
		btn.disabled = true;
		fetch(url, { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (res && res.success && res.data && res.data.html) {
					grid.insertAdjacentHTML('beforeend', res.data.html);
				}
				btn.setAttribute('data-page', String(page));
				if (!res || !res.success || !res.data.more || page >= max) {
					btn.parentNode.removeChild(btn);
				} else {
					btn.disabled = false;
				}
			})
			.catch(function () { btn.disabled = false; });
	});
})();

/* "Load more" under a post grid (blog posts): fetch the next page and add its cards. */
document.addEventListener('click', function (e) {
	var btn = e.target.closest('.e-loop__load-more .elementor-button');
	if (!btn) return;
	e.preventDefault();
	var widget = btn.closest('.elementor-widget-loop-grid');
	var anchor = widget && widget.querySelector('.e-load-more-anchor');
	var grid = widget && widget.querySelector('.elementor-loop-container');
	var next = anchor && anchor.getAttribute('data-next-page');
	if (!next || !grid || btn.getAttribute('aria-busy') === 'true') return;
	btn.setAttribute('aria-busy', 'true');
	fetch(next, { credentials: 'same-origin' }).then(function (r) { return r.text(); }).then(function (html) {
		var doc = new DOMParser().parseFromString(html, 'text/html');
		var id = widget.className.match(/elementor-element-([0-9a-f]+)/);
		var other = id ? doc.querySelector('.elementor-element-' + id[1]) : null;
		if (!other) return;
		other.querySelectorAll('.elementor-loop-container > .e-loop-item').forEach(function (item) { grid.appendChild(document.importNode(item, true)); });
		var a2 = other.querySelector('.e-load-more-anchor');
		var page = a2 ? parseInt(a2.getAttribute('data-page'), 10) : 0;
		var max = a2 ? parseInt(a2.getAttribute('data-max-page'), 10) : 0;
		anchor.setAttribute('data-page', page);
		anchor.setAttribute('data-next-page', a2 ? a2.getAttribute('data-next-page') : '');
		if (!a2 || page >= max) btn.closest('.e-loop__load-more').style.display = 'none';
	}).catch(function () {}).then(function () { btn.removeAttribute('aria-busy'); });
});
