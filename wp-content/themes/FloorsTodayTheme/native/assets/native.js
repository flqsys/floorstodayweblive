/* Floors Today native templates: "Load More" on the product page grid. */
(function () {
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.ftn-more__btn');
		if (!btn || btn.disabled || !window.ftNative) return;
		var page = parseInt(btn.getAttribute('data-page'), 10) + 1;
		var max = parseInt(btn.getAttribute('data-max'), 10);
		var grid = document.getElementById('ftn-related-grid');
		var url = ftNative.ajaxUrl + '?action=ftn_related&term=' + encodeURIComponent(btn.getAttribute('data-term')) +
			'&per=' + encodeURIComponent(btn.getAttribute('data-per')) + '&page=' + page;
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
