(function () {
	'use strict';

	var dirty = false;

	function each(collection, callback) {
		Array.prototype.forEach.call(collection, callback);
	}

	function markDirty() {
		dirty = true;

		var indicator = document.getElementById('tvs-dirty');

		if (indicator) {
			indicator.hidden = false;
		}
	}

	function closestRow(element) {
		while (element && element !== document) {
			if (element.classList && element.classList.contains('tvs-row')) {
				return element;
			}

			element = element.parentNode;
		}

		return null;
	}

	function renumber(list) {
		var rows = list.querySelectorAll('.tvs-row');
		var count = rows.length;
		var manualLabel = list.getAttribute('data-lang-manual') || 'manual';

		each(rows, function (row, index) {
			var input = row.querySelector('.tvs-priority-input');
			var manualDisplay = row.querySelector('.tvs-manual-display');
			var effective = row.querySelector('.tvs-effective');
			var source = row.querySelector('.tvs-source');
			var notOrdered = row.querySelector('.tvs-not-ordered');
			var rank = row.querySelector('.tvs-rank');
			var priority = count - index;

			if (input) {
				input.value = priority;
			}

			if (manualDisplay) {
				manualDisplay.textContent = priority;
			}

			if (effective) {
				effective.textContent = priority;
			}

			if (source) {
				source.textContent = manualLabel;
				source.className = 'tvs-source tvs-source-manual';
			}

			if (notOrdered) {
				notOrdered.style.display = 'none';
			}

			if (rank) {
				rank.textContent = index + 1;
			}
		});
	}

	function moveRow(list, row, direction) {
		if (!row) {
			return;
		}

		if (direction < 0 && row.previousElementSibling) {
			list.insertBefore(row, row.previousElementSibling);
		}
		else if (direction > 0 && row.nextElementSibling) {
			list.insertBefore(row.nextElementSibling, row);
		}

		renumber(list);
		markDirty();
	}

	function initList(list) {
		if (window.Sortable) {
			new window.Sortable(list, {
				group: 'tvs-' + (list.getAttribute('data-event') || ''),
				handle: '.tvs-handle',
				animation: 150,
				ghostClass: 'tvs-ghost',
				onEnd: function () {
					renumber(list);
					markDirty();
				}
			});

			list.className += ' tvs-sortable';
		}

		each(list.querySelectorAll('.tvs-up'), function (button) {
			button.addEventListener('click', function () {
				moveRow(list, closestRow(button), -1);
			});
		});

		each(list.querySelectorAll('.tvs-down'), function (button) {
			button.addEventListener('click', function () {
				moveRow(list, closestRow(button), 1);
			});
		});

		list.addEventListener('input', function (event) {
			if (event.target.classList && event.target.classList.contains('tvs-priority-input')) {
				var row = closestRow(event.target);
				var manualDisplay = row ? row.querySelector('.tvs-manual-display') : null;
				var source = row ? row.querySelector('.tvs-source') : null;
				var manualLabel = list.getAttribute('data-lang-manual') || 'manual';

				if (manualDisplay) {
					manualDisplay.textContent = event.target.value;
				}

				if (source && event.target.value !== '') {
					source.textContent = manualLabel;
					source.className = 'tvs-source tvs-source-manual';
				}

				markDirty();
			}
		});
	}

	function init() {
		each(document.querySelectorAll('.tvs-list'), initList);

		each(document.querySelectorAll('[data-confirm]'), function (button) {
			button.addEventListener('click', function (event) {
				if (!window.confirm(button.getAttribute('data-confirm'))) {
					event.preventDefault();
				}
			});
		});

		var form = document.getElementById('tvs-form');

		if (form) {
			form.addEventListener('submit', function () {
				dirty = false;
			});
		}

		window.addEventListener('beforeunload', function (event) {
			if (dirty) {
				event.preventDefault();
				event.returnValue = '';
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	}
	else {
		init();
	}
})();
