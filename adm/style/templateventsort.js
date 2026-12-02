(function () {
	'use strict';

	var dirty = false;

	function each(collection, callback) {
		Array.prototype.forEach.call(collection, callback);
	}

	function closestWithClass(element, className) {
		while (element && element !== document) {
			if (element.classList && element.classList.contains(className)) {
				return element;
			}

			element = element.parentNode;
		}

		return null;
	}

	function markDirty() {
		dirty = true;

		var indicator = document.getElementById('tvs-dirty');

		if (indicator) {
			indicator.hidden = false;
		}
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
				moveRow(list, closestWithClass(button, 'tvs-row'), -1);
			});
		});

		each(list.querySelectorAll('.tvs-down'), function (button) {
			button.addEventListener('click', function () {
				moveRow(list, closestWithClass(button, 'tvs-row'), 1);
			});
		});

		list.addEventListener('input', function (event) {
			if (event.target.classList && event.target.classList.contains('tvs-priority-input')) {
				var row = closestWithClass(event.target, 'tvs-row');
				var manualDisplay = row ? row.querySelector('.tvs-manual-display') : null;
				var source = row ? row.querySelector('.tvs-source') : null;
				var notOrdered = row ? row.querySelector('.tvs-not-ordered') : null;
				var manualLabel = list.getAttribute('data-lang-manual') || 'manual';

				if (manualDisplay) {
					manualDisplay.textContent = event.target.value;
				}

				if (source && event.target.value !== '') {
					source.textContent = manualLabel;
					source.className = 'tvs-source tvs-source-manual';
				}

				if (notOrdered && event.target.value !== '') {
					notOrdered.style.display = 'none';
				}

				markDirty();
			}
		});
	}

	function hasExtension(eventBlock, extName) {
		var rows = eventBlock.querySelectorAll('.tvs-row');

		for (var i = 0; i < rows.length; i++) {
			if (rows[i].getAttribute('data-ext') === extName) {
				return true;
			}
		}

		return false;
	}

	function initFilters() {
		var eventFilter = document.getElementById('tvs-filter-event');
		var extFilter = document.getElementById('tvs-filter-ext');
		var conflictsFilter = document.getElementById('tvs-filter-conflicts');
		var resetFilter = document.getElementById('tvs-filter-reset');
		var count = document.getElementById('tvs-filter-count');
		var emptyMessage = document.getElementById('tvs-filter-empty');
		var eventBlocks = document.querySelectorAll('.tvs-event');

		if (!eventFilter || !extFilter || !conflictsFilter) {
			return;
		}

		function applyFilters() {
			var eventNeedle = (eventFilter.value || '').toLowerCase();
			var extName = extFilter.value;
			var onlyConflicts = conflictsFilter.checked;
			var visible = 0;

			each(eventBlocks, function (eventBlock) {
				var eventName = (eventBlock.getAttribute('data-event') || '').toLowerCase();
				var rows = eventBlock.querySelectorAll('.tvs-row');
				var matchesEvent = !eventNeedle || eventName.indexOf(eventNeedle) !== -1;
				var matchesExtension = !extName || hasExtension(eventBlock, extName);
				var matchesConflicts = !onlyConflicts || rows.length > 1;

				eventBlock.hidden = !(matchesEvent && matchesExtension && matchesConflicts);

				if (!eventBlock.hidden) {
					visible++;
				}
			});

			if (count) {
				count.textContent = visible + ' / ' + eventBlocks.length;
			}

			if (emptyMessage) {
				emptyMessage.hidden = !(visible === 0 && eventBlocks.length > 0);
			}
		}

		eventFilter.addEventListener('input', applyFilters);
		extFilter.addEventListener('change', applyFilters);
		conflictsFilter.addEventListener('change', applyFilters);

		if (resetFilter) {
			resetFilter.addEventListener('click', function () {
				eventFilter.value = '';
				extFilter.value = '';
				conflictsFilter.checked = true;
				applyFilters();
			});
		}

		applyFilters();
	}

	function initCollapse() {
		each(document.querySelectorAll('.tvs-toggle'), function (button) {
			button.addEventListener('click', function () {
				var eventBlock = closestWithClass(button, 'tvs-event');

				if (!eventBlock) {
					return;
				}

				var collapsed = eventBlock.classList.toggle('tvs-collapsed');
				var icon = button.querySelector('.fa');

				button.setAttribute('aria-expanded', collapsed ? 'false' : 'true');

				if (icon) {
					icon.className = collapsed ? 'fa fa-chevron-down' : 'fa fa-chevron-up';
				}
			});
		});
	}

	function init() {
		each(document.querySelectorAll('.tvs-list'), initList);
		initCollapse();
		initFilters();

		document.body.className += ' tvs-js';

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
