document.addEventListener('DOMContentLoaded', function () {

	const links = document.querySelectorAll('.cmt-toc a');

	if (!links.length) {
		return;
	}

	const map = new Map();

	links.forEach(function (link) {

		const id = link.getAttribute('href').substring(1);

		const heading = document.getElementById(id);

		if (heading) {
			map.set(heading, link.parentElement);
		}

	});

	const observer = new IntersectionObserver(function (entries) {

		entries.forEach(function (entry) {

			if (!entry.isIntersecting) {
				return;
			}

			document
				.querySelectorAll('.cmt-toc-item.is-active')
				.forEach(function (item) {
					item.classList.remove('is-active');
				});

			const item = map.get(entry.target);

			if (item) {
				item.classList.add('is-active');
			}

		});

	}, {
		rootMargin: '0px 0px -70% 0px',
		threshold: 0
	});

	map.forEach(function (item, heading) {
		observer.observe(heading);
	});

});