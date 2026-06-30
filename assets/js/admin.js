document.addEventListener('DOMContentLoaded', function () {

	document.querySelectorAll('.form-table tr').forEach(function (row) {

		const checkbox = row.querySelector(
			'input[type="checkbox"][name^="cmt_settings"]'
		);

		const fields = row.querySelector('.cmt-settings-fields');

		if (!checkbox || !fields) {
			return;
		}

		function updateVisibility() {

			if (checkbox.checked) {
				fields.classList.remove('is-hidden');
			} else {
				fields.classList.add('is-hidden');
			}

		}

		updateVisibility();

		checkbox.addEventListener('change', updateVisibility);

	});

});