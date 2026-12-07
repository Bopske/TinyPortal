/**
 * @package TinyPortal
 * @version 3.1.0
 * @author @rjen - https://www.tinyportal.net
 */
(() => {
	const form = document.getElementById('tp-menu-item');
	if (!form) {
		return;
	}

	const menu = form.elements.tp_menu_menuid;
	const type = form.elements.tp_menu_type;
	const name = form.elements.tp_menu_name;
	const destinations = form.querySelectorAll('[data-menu-destination]');
	const placements = form.querySelectorAll('[data-menu-scope]');
	const blockTypes = type.querySelectorAll('[data-menu-block]');
	const options = document.getElementById('tp-menu-options');
	let suggestedName = '';

	function updateName() {
		const destination = {
			arti: form.elements.tp_menu_article,
			cats: form.elements.tp_menu_category,
			dlitem: form.elements.tp_menu_dlitem,
			dlcat: form.elements.tp_menu_dlcat,
		}[type.value];
		const suggestion = destination && destination.value ? destination.selectedOptions[0].textContent.trim() : '';

		if (!name.value.trim() || name.value === suggestedName) {
			name.value = suggestion;
		}

		suggestedName = suggestion;
	}

	function updateForm() {
		const scope = menu.value === '0' ? 'main' : 'block';

		for (const option of blockTypes) {
			option.hidden = option.disabled = scope === 'main';
		}
		if (type.selectedOptions[0].disabled) {
			type.value = 'link';
		}

		for (const row of destinations) {
			row.hidden = row.dataset.menuDestination !== type.value;
			const field = row.querySelector('input, select');
			if (field) {
				field.disabled = row.hidden;
				field.required = !row.hidden;
			}
		}

		for (const row of placements) {
			row.hidden = row.dataset.menuScope !== scope;
			const field = row.querySelector('input, select');
			if (field) {
				field.disabled = row.hidden;
			}
		}

		const isSpacer = type.value === 'spac';
		const hasLink = !isSpacer && type.value !== 'head';
		name.required = !isSpacer;
		options.hidden = !hasLink;
		form.elements.tp_menu_newlink.disabled = !hasLink;
		updateName();
	}

	const icon = form.elements.tp_menu_icon;
	const iconPreview = document.getElementById('tp-menu-icon-preview');
	icon.addEventListener('change', () => {
		const url = icon.selectedOptions[0].dataset.preview;
		iconPreview.hidden = !url;
		if (url) {
			iconPreview.src = url;
		} else {
			iconPreview.removeAttribute('src');
		}
	});


	form.addEventListener('change', updateForm);
	updateForm();
})();
