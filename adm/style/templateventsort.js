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
		var pagination = document.getElementById('tvs-pagination');
		var perPageInput = document.getElementById('tvs-per-page');
		var prevButton = document.getElementById('tvs-page-prev');
		var nextButton = document.getElementById('tvs-page-next');
		var pageNumbers = document.getElementById('tvs-page-numbers');
		var pageInfo = document.getElementById('tvs-page-info');
		var eventBlocks = Array.prototype.slice.call(document.querySelectorAll('.tvs-event'));
		var filteredEvents = [];
		var defaultPerPage = 20;
		var currentPage = 1;

		if (!eventFilter || !extFilter || !conflictsFilter) {
			return;
		}

		function getPerPage() {
			if (!perPageInput) {
				return defaultPerPage;
			}

			var value = parseInt(perPageInput.value, 10);

			if (isNaN(value) || value < 0) {
				return defaultPerPage;
			}

			return value;
		}

		function storePerPage(value) {
			try {
				window.localStorage.setItem('tvs_per_page', String(value));
			}
			catch (e) {
			}
		}

		function restorePerPage() {
			if (!perPageInput) {
				return;
			}

			var saved = null;

			try {
				saved = window.localStorage.getItem('tvs_per_page');
			}
			catch (e) {
			}

			if (saved !== null && saved !== '') {
				var value = parseInt(saved, 10);

				if (!isNaN(value) && value >= 0) {
					perPageInput.value = value;
				}
			}
		}

		function matchesFilters(eventBlock) {
			var eventNeedle = (eventFilter.value || '').toLowerCase();
			var eventName = (eventBlock.getAttribute('data-event') || '').toLowerCase();
			var rows = eventBlock.querySelectorAll('.tvs-row');

			if (eventNeedle && eventName.indexOf(eventNeedle) === -1) {
				return false;
			}

			if (extFilter.value && !hasExtension(eventBlock, extFilter.value)) {
				return false;
			}

			return !conflictsFilter.checked || rows.length > 1;
		}

		function addPageButton(page) {
			var button = document.createElement('input');

			button.type = 'button';
			button.className = 'button2 tvs-page-btn' + (page === currentPage ? ' tvs-page-current' : '');
			button.value = page;
			button.setAttribute('data-page', page);

			if (page === currentPage) {
				button.disabled = true;
			}

			pageNumbers.appendChild(button);
		}

		function addPageEllipsis() {
			var ellipsis = document.createElement('span');

			ellipsis.className = 'tvs-page-ellipsis';
			ellipsis.textContent = '…';
			pageNumbers.appendChild(ellipsis);
		}

		function renderPageNumbers(pages) {
			if (!pageNumbers) {
				return;
			}

			pageNumbers.innerHTML = '';

			if (pages <= 1) {
				return;
			}

			var pageSet = {};

			if (pages <= 7) {
				for (var page = 1; page <= pages; page++) {
					pageSet[page] = true;
				}
			}
			else {
				pageSet[1] = true;
				pageSet[pages] = true;
				pageSet[currentPage] = true;

				if (currentPage > 1) {
					pageSet[currentPage - 1] = true;
				}

				if (currentPage < pages) {
					pageSet[currentPage + 1] = true;
				}
			}

			var pageList = Object.keys(pageSet).map(Number).sort(function (a, b) {
				return a - b;
			});
			var previousPage = 0;

			each(pageList, function (page) {
				if (previousPage && page - previousPage > 1) {
					addPageEllipsis();
				}

				addPageButton(page);
				previousPage = page;
			});
		}

		function scrollToPagination() {
			if (pagination && pagination.scrollIntoView) {
				pagination.scrollIntoView({block: 'start'});
			}
		}

		function renderList() {
			var perPage = getPerPage();
			var filtered = [];

			each(eventBlocks, function (eventBlock) {
				if (matchesFilters(eventBlock)) {
					filtered.push(eventBlock);
				}
			});

			filteredEvents = filtered;

			var total = filtered.length;
			var pages = perPage === 0 ? 1 : Math.max(1, Math.ceil(total / perPage));

			if (currentPage > pages) {
				currentPage = pages;
			}

			if (currentPage < 1) {
				currentPage = 1;
			}

			var start = perPage === 0 ? 0 : (currentPage - 1) * perPage;
			var end = perPage === 0 ? total : Math.min(total, start + perPage);

			each(eventBlocks, function (eventBlock) {
				eventBlock.hidden = true;
			});

			for (var index = start; index < end; index++) {
				filtered[index].hidden = false;
			}

			if (count) {
				count.textContent = total + ' / ' + eventBlocks.length;
			}

			if (emptyMessage) {
				emptyMessage.hidden = !(total === 0 && eventBlocks.length > 0);
			}

			if (pagination) {
				pagination.hidden = eventBlocks.length === 0;
			}

			if (prevButton) {
				prevButton.disabled = (currentPage <= 1 || perPage === 0);
			}

			if (nextButton) {
				nextButton.disabled = (currentPage >= pages || perPage === 0);
			}

			if (pageInfo) {
				pageInfo.textContent = total === 0 ? '0 / 0' : (currentPage + ' / ' + pages);
			}

			renderPageNumbers(perPage === 0 ? 1 : pages);
		}

		function hasActiveSearch() {
			return (eventFilter.value || '').trim() !== '' || extFilter.value !== '';
		}

		function applySmartDefault() {
			var count = filteredEvents.length;

			if (count === 0) {
				return;
			}

			if (hasActiveSearch() && count <= 3) {
				each(filteredEvents, function (eventBlock) {
					setEventCollapsed(eventBlock, false);
				});

				return;
			}

			setAllCollapsed(count > 5);
		}

		eventFilter.addEventListener('input', function () {
			currentPage = 1;
			renderList();
			applySmartDefault();
		});

		extFilter.addEventListener('change', function () {
			currentPage = 1;
			renderList();
			applySmartDefault();
		});

		conflictsFilter.addEventListener('change', function () {
			currentPage = 1;
			renderList();
			applySmartDefault();
		});

		if (perPageInput) {
			perPageInput.addEventListener('change', function () {
				var value = getPerPage();

				perPageInput.value = value;
				storePerPage(value);
				currentPage = 1;
				renderList();
				applySmartDefault();
			});
		}

		if (prevButton) {
			prevButton.addEventListener('click', function () {
				if (currentPage > 1) {
					currentPage--;
					renderList();
					scrollToPagination();
				}
			});
		}

		if (nextButton) {
			nextButton.addEventListener('click', function () {
				currentPage++;
				renderList();
				scrollToPagination();
			});
		}

		if (pageNumbers) {
			pageNumbers.addEventListener('click', function (event) {
				var target = event.target;

				if (target && target.classList && target.classList.contains('tvs-page-btn') && !target.disabled) {
					currentPage = parseInt(target.getAttribute('data-page'), 10) || 1;
					renderList();
					scrollToPagination();
				}
			});
		}

		if (resetFilter) {
			resetFilter.addEventListener('click', function () {
				eventFilter.value = '';
				extFilter.value = '';
				conflictsFilter.checked = true;
				currentPage = 1;
				renderList();
				applySmartDefault();
			});
		}

		restorePerPage();
		renderList();
		applySmartDefault();
	}

	function setEventCollapsed(eventBlock, collapsed) {
		eventBlock.classList.toggle('tvs-collapsed', collapsed);

		var button = eventBlock.querySelector('.tvs-toggle');

		if (!button) {
			return;
		}

		var icon = button.querySelector('.fa');

		button.setAttribute('aria-expanded', collapsed ? 'false' : 'true');

		if (icon) {
			icon.className = collapsed ? 'fa fa-chevron-down' : 'fa fa-chevron-up';
		}
	}

	function setAllCollapsed(collapsed) {
		each(document.querySelectorAll('.tvs-event'), function (eventBlock) {
			setEventCollapsed(eventBlock, collapsed);
		});
	}

	function initCollapse() {
		each(document.querySelectorAll('.tvs-toggle'), function (button) {
			button.addEventListener('click', function () {
				var eventBlock = closestWithClass(button, 'tvs-event');

				if (eventBlock) {
					setEventCollapsed(eventBlock, !eventBlock.classList.contains('tvs-collapsed'));
				}
			});
		});
	}

	function initCollapseActions() {
		var collapseAll = document.getElementById('tvs-collapse-all');
		var expandAll = document.getElementById('tvs-expand-all');

		if (collapseAll) {
			collapseAll.addEventListener('click', function () {
				setAllCollapsed(true);
			});
		}

		if (expandAll) {
			expandAll.addEventListener('click', function () {
				setAllCollapsed(false);
			});
		}
	}

	function init() {
		each(document.querySelectorAll('.tvs-list'), initList);
		initCollapse();
		initCollapseActions();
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
