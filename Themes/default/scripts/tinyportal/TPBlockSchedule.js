(() => {
	const schedule = document.getElementById('tp_block_publication');
	if (!schedule) {
		return;
	}

	const modes = schedule.querySelectorAll('input[name="tp_block_pub_mode"]');
	const fields = schedule.querySelectorAll('[data-tp-publication]');
	const updateVisibility = () => {
		const mode = schedule.querySelector('input[name="tp_block_pub_mode"]:checked').value;
		for (const field of fields) {
			const active = field.dataset.tpPublication === mode;
			field.hidden = !active;
			for (const input of field.querySelectorAll('input, select')) {
				input.disabled = !active;
				input.required = active && mode === 'yearly';
			}
		}
	};

	const monthLengths = [31, 31, 29, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
	for (const bound of schedule.querySelectorAll('[data-tp-yearly-bound]')) {
		const month = bound.querySelector('[data-tp-yearly-part="month"]');
		const day = bound.querySelector('[data-tp-yearly-part="day"]');
		const updateDays = () => {
			const lastDay = monthLengths[Number(month.value)];
			if (Number(day.value) > lastDay) {
				day.value = '';
			}
			for (const option of day.options) {
				option.disabled = Number(option.value) > lastDay;
			}
		};
		month.addEventListener('change', updateDays);
		updateDays();
	}

	for (const mode of modes) {
		mode.addEventListener('change', updateVisibility);
	}
	updateVisibility();
})();
