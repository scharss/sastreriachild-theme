/**
 * Sastrería — navegación móvil, filtros del catálogo y modal de bocetos.
 */
(function () {
	'use strict';

	function ready(fn) {
		if (document.readyState !== 'loading') {
			fn();
		} else {
			document.addEventListener('DOMContentLoaded', fn);
		}
	}

	ready(function () {
		/* ---------- Barra de administración de WordPress ----------
		 * En móvil la barra de WordPress tiene position:absolute y se va con el
		 * scroll; la nav fija debe subir con ella para no dejar un hueco arriba.
		 */
		var adminBar = document.getElementById('wpadminbar');
		if (adminBar) {
			var syncAdminOffset = function () {
				var offset = 0;
				var style = window.getComputedStyle(adminBar);
				if ('none' !== style.display && 'hidden' !== style.visibility) {
					var rect = adminBar.getBoundingClientRect();
					if (rect.bottom > 0) {
						offset = Math.max(0, Math.ceil(rect.bottom));
					}
				}
				document.documentElement.style.setProperty('--sas-admin-offset', offset + 'px');
			};
			syncAdminOffset();
			window.addEventListener('scroll', syncAdminOffset, { passive: true });
			window.addEventListener('resize', syncAdminOffset);
			window.addEventListener('orientationchange', syncAdminOffset);
			window.addEventListener('load', syncAdminOffset);
		}

		/* ---------- Menú lateral ---------- */
		var toggle = document.querySelector('.sas-nav__toggle');
		var drawer = document.getElementById('sas-drawer');

		function setDrawer(open) {
			if (!drawer || !toggle) {
				return;
			}
			drawer.classList.toggle('is-open', open);
			drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
			document.body.classList.toggle('sas-drawer-open', open);
		}

		if (toggle && drawer) {
			toggle.addEventListener('click', function () {
				setDrawer(!drawer.classList.contains('is-open'));
			});
			drawer.querySelectorAll('[data-sas-drawer-close]').forEach(function (el) {
				el.addEventListener('click', function () {
					setDrawer(false);
				});
			});
			drawer.querySelectorAll('a').forEach(function (link) {
				link.addEventListener('click', function () {
					setDrawer(false);
				});
			});
			document.addEventListener('keydown', function (event) {
				if ('Escape' === event.key && drawer.classList.contains('is-open')) {
					setDrawer(false);
				}
			});
		}

		/* ---------- Catálogo: filtros y búsqueda ---------- */
		var grid = document.getElementById('sas-cat-grid');
		if (!grid) {
			return;
		}
		var cards = Array.prototype.slice.call(grid.querySelectorAll('.sas-cat__card'));
		var filters = Array.prototype.slice.call(document.querySelectorAll('[data-sas-cat-filter]'));
		var search = document.getElementById('sas-cat-search');
		var count = document.getElementById('sas-cat-count');
		var empty = document.getElementById('sas-cat-empty');
		var state = { category: 'all', query: '' };

		function normalize(text) {
			text = String(text || '').toLowerCase();
			if (text.normalize) {
				text = text.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
			}
			return text;
		}

		function apply() {
			var visible = 0;
			cards.forEach(function (card) {
				var matchCategory = 'all' === state.category || card.getAttribute('data-categoria') === state.category;
				var matchQuery = !state.query || normalize(card.getAttribute('data-nombre')).indexOf(state.query) !== -1;
				var show = matchCategory && matchQuery;
				card.hidden = !show;
				if (show) {
					visible++;
				}
			});
			if (count) {
				count.textContent = 'Mostrando ' + visible + ' ' + (1 === visible ? 'diseño' : 'diseños');
			}
			if (empty) {
				empty.hidden = visible !== 0;
			}
		}

		filters.forEach(function (button) {
			button.addEventListener('click', function () {
				state.category = button.getAttribute('data-sas-cat-filter') || 'all';
				filters.forEach(function (item) {
					var active = item === button;
					item.classList.toggle('is-active', active);
					item.setAttribute('aria-pressed', active ? 'true' : 'false');
				});
				apply();
			});
		});

		if (search) {
			search.addEventListener('input', function () {
				state.query = normalize(search.value.trim());
				apply();
			});
		}

		/* ---------- Modal ---------- */
		var modal = document.getElementById('sas-catmodal');
		if (!modal) {
			return;
		}
		var modalImg = document.getElementById('sas-catmodal-img');
		var modalTitle = document.getElementById('sas-catmodal-title');
		var modalMeta = document.getElementById('sas-catmodal-meta');
		var modalViews = document.getElementById('sas-catmodal-views');
		var lastFocus = null;

		function closeModal() {
			modal.classList.remove('is-open');
			modal.setAttribute('aria-hidden', 'true');
			document.body.classList.remove('sas-catmodal-open');
			if (lastFocus) {
				lastFocus.focus();
			}
		}

		function setView(src, label, button) {
			modalImg.src = src;
			modalImg.alt = label;
			modalViews.querySelectorAll('button').forEach(function (item) {
				var active = item === button;
				item.classList.toggle('is-active', active);
				item.setAttribute('aria-pressed', active ? 'true' : 'false');
			});
		}

		function openModal(card) {
			lastFocus = document.activeElement;
			var name = card.getAttribute('data-nombre') || '';
			var front = card.getAttribute('data-front') || '';
			var back = card.getAttribute('data-back') || '';
			modalTitle.textContent = name;
			modalMeta.textContent = card.getAttribute('data-tallas') || '';
			modalViews.innerHTML = '';

			var frontButton = document.createElement('button');
			frontButton.type = 'button';
			frontButton.textContent = 'Frente';
			frontButton.setAttribute('aria-pressed', 'true');
			frontButton.addEventListener('click', function () {
				setView(front, 'Boceto de ' + name, frontButton);
			});
			modalViews.appendChild(frontButton);

			if (back) {
				var backButton = document.createElement('button');
				backButton.type = 'button';
				backButton.textContent = 'Espalda';
				backButton.setAttribute('aria-pressed', 'false');
				backButton.addEventListener('click', function () {
					setView(back, 'Boceto de la espalda de ' + name, backButton);
				});
				modalViews.appendChild(backButton);
			}

			setView(front, 'Boceto de ' + name, frontButton);
			modal.classList.add('is-open');
			modal.setAttribute('aria-hidden', 'false');
			document.body.classList.add('sas-catmodal-open');
			modal.querySelector('.sas-catmodal__close').focus();
		}

		grid.querySelectorAll('[data-sas-cat-open]').forEach(function (button) {
			button.addEventListener('click', function () {
				var card = button.closest('.sas-cat__card');
				if (card) {
					openModal(card);
				}
			});
		});

		modal.querySelectorAll('[data-sas-cat-close]').forEach(function (el) {
			el.addEventListener('click', closeModal);
		});
		document.addEventListener('keydown', function (event) {
			if ('Escape' === event.key && modal.classList.contains('is-open')) {
				closeModal();
			}
		});
	});
})();
