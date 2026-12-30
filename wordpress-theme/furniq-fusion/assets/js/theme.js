/* Menu, dialogs and forms. No dependencies. */
(function () {
	'use strict';
	var root = document.documentElement;
	var toggle = document.querySelector('.tool-menu');

	function setMenu(open) {
		root.classList.toggle('menu-open', open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	if (toggle) {
		toggle.addEventListener('click', function () {
			setMenu(!root.classList.contains('menu-open'));
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && root.classList.contains('menu-open')) {
				setMenu(false);
				toggle.focus();
			}
		});
		window.matchMedia('(min-width: 1000px)').addEventListener('change', function () { setMenu(false); });
	}

	document.addEventListener('click', function (e) {
		var opener = e.target.closest('[data-open]');
		if (opener) {
			document.getElementById(opener.getAttribute('data-open')).showModal();
			return;
		}
		var ask = e.target.closest('[data-enquire]');
		var dialog = document.getElementById('enquiry-dialog');
		if (ask && dialog && dialog.showModal) {
			e.preventDefault();
			dialog.querySelector('[name="form_fields[field_a0eac2e]"]').value = ask.getAttribute('data-enquire');
			dialog.querySelector('.form-status').textContent = '';
			dialog.showModal();
			return;
		}
		if (e.target.closest('[data-close]')) {
			e.target.closest('dialog').close();
			return;
		}
		// A click on the backdrop lands on the dialog itself.
		if (e.target.nodeName === 'DIALOG') {
			var box = e.target.getBoundingClientRect();
			if (e.clientX < box.left || e.clientX > box.right || e.clientY < box.top || e.clientY > box.bottom) {
				e.target.close();
			}
		}
	});

	document.querySelectorAll('[data-furniq-form]').forEach(function (form) {
		var status = form.querySelector('.form-status');
		var button = form.querySelector('[type="submit"]');
		function say(text, bad) {
			status.textContent = text;
			status.classList.toggle('is-error', !!bad);
		}
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			button.disabled = true;
			say('');
			var body = new FormData(form);
			fetch(form.getAttribute('action'), { method: 'POST', body: body, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (r) {
					say(r.data.message, !r.success);
					if (r.success) {
						form.reset();
						document.dispatchEvent(new CustomEvent('furniq:sent', {
							detail: { form: form.dataset.furniqForm, product: body.get('form_fields[field_a0eac2e]') || '' }
						}));
					}
				})
				.catch(function () {
					say('Your message could not be sent. Please try again or message us on WhatsApp.', true);
				})
				.finally(function () { button.disabled = false; });
		});
	});
})();
