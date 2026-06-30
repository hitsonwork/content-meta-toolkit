document.addEventListener('DOMContentLoaded', function () {
	console.log('CMT frontend.js loaded');
	/*
	|--------------------------------------------------------------------------
	| Copy Link
	|--------------------------------------------------------------------------
	*/

	document.querySelectorAll('.cmt-copy-link').forEach(function (button) {

		button.addEventListener('click', function () {

			navigator.clipboard.writeText(window.location.href);

			const original = button.innerHTML;

			button.innerHTML = '✅ Copied';

			setTimeout(function () {
				button.innerHTML = original;
			}, 2000);

		});

	});

	/*
	|--------------------------------------------------------------------------
	| View Counter
	|--------------------------------------------------------------------------
	*/

	if (typeof cmtData !== 'undefined' && cmtData.postId) {

		fetch(cmtData.ajaxUrl, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/x-www-form-urlencoded'
			},
			body: 'action=cmt_track_view&post_id=' + cmtData.postId
		});

	}

	/*
	|--------------------------------------------------------------------------
	| Reading Progress
	|--------------------------------------------------------------------------
	*/

	const progressBar = document.getElementById('cmt-progress-bar');

	if (progressBar) {

		window.addEventListener('scroll', function () {

			const scrollTop = document.documentElement.scrollTop;

			const scrollHeight =
			document.documentElement.scrollHeight -
			document.documentElement.clientHeight;

			progressBar.style.width =
			(scrollTop / scrollHeight) * 100 + '%';

		});

	}

	/*
	|--------------------------------------------------------------------------
	| Smooth Scroll
	|--------------------------------------------------------------------------
	*/

	const toc = document.querySelector('.cmt-toc-wrapper');

	if (toc && toc.dataset.smoothScroll === '1') {

		document.querySelectorAll('.cmt-toc a').forEach(function (link) {

			link.addEventListener('click', function (e) {

				const target = document.querySelector(
					this.getAttribute('href')
					);

				if (!target) {
					return;
				}

				e.preventDefault();

				target.scrollIntoView({
					behavior: 'smooth',
					block: 'start'
				});

				history.replaceState(
					null,
					'',
					this.getAttribute('href')
					);

			});

		});

	}

	/*
	|--------------------------------------------------------------------------
	| TOC Scroll Spy
	|--------------------------------------------------------------------------
	*/

	const tocLinks = document.querySelectorAll('.cmt-toc a');

	const headings = document.querySelectorAll('h2[id], h3[id], h4[id]');

	if (tocLinks.length && headings.length) {

		function updateActiveHeading() {

			let current = headings[0];

			const scrollPosition = window.scrollY + 120;

			headings.forEach(function (heading) {

				if (heading.offsetTop <= scrollPosition) {
					current = heading;
				}

			});

			tocLinks.forEach(function (link) {
				link.classList.remove('is-active');
			});

			const activeLink = document.querySelector(
				'.cmt-toc a[href="#' + current.id + '"]'
				);

			if (activeLink) {
				activeLink.classList.add('is-active');
			}
		}

		updateActiveHeading();

		window.addEventListener(
			'scroll',
			updateActiveHeading,
			{ passive: true }
			);

	}

	/*
	|--------------------------------------------------------------------------
	| TOC Toggle
	|--------------------------------------------------------------------------
	*/

	document.addEventListener('click', function (e) {

		const button = e.target.closest('.cmt-toc-toggle');

		if (!button) {
			return;
		}

		const body = button.closest('.cmt-toc').querySelector('.cmt-toc-body');

		const icon = button.querySelector('.cmt-toc-toggle-icon');

		body.classList.toggle('is-collapsed');

		const expanded = !body.classList.contains('is-collapsed');

		button.setAttribute('aria-expanded', expanded);

		icon.textContent = expanded ? '−' : '+';

	});
});