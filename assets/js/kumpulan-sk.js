(function () {
  var filterButtons = Array.prototype.slice.call(document.querySelectorAll('[data-sk-filter]'));
  var searchInput = document.getElementById('sk-search');
  var perPageSelect = document.getElementById('sk-per-page');
  var paginationInfo = document.getElementById('sk-pagination-info');
  var pageIndicator = document.getElementById('sk-page-indicator');
  var btnPrev = document.getElementById('sk-prev-page');
  var btnNext = document.getElementById('sk-next-page');
  var emptyRow = document.getElementById('sk-empty-row');
  var allRows = Array.prototype.slice.call(document.querySelectorAll('[data-sk-row]'));

  var activeCategory = 'semua';
  var currentPage = 1;
  var perPage = perPageSelect ? parseInt(perPageSelect.value, 10) : 5;

  function renderTable() {
    var q = searchInput ? searchInput.value.trim().toLowerCase() : '';
    var matched = allRows.filter(function (row) {
      var cat = row.getAttribute('data-sk-category') || '';
      var catMatch = activeCategory === 'semua' || cat === activeCategory;
      var textMatch = !q || row.textContent.toLowerCase().indexOf(q) !== -1;
      return catMatch && textMatch;
    });

    var total = matched.length;
    var totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    var startIdx = (currentPage - 1) * perPage;
    var endIdx = startIdx + perPage;

    allRows.forEach(function (row) { row.classList.add('hidden'); });
    matched.slice(startIdx, endIdx).forEach(function (row) { row.classList.remove('hidden'); });

    if (emptyRow) {
      if (total === 0) emptyRow.classList.remove('hidden');
      else emptyRow.classList.add('hidden');
    }

    if (paginationInfo) {
      if (total === 0) {
        paginationInfo.textContent = 'Menampilkan 0 dari 0 data';
      } else {
        var from = startIdx + 1;
        var to = Math.min(endIdx, total);
        paginationInfo.textContent = 'Menampilkan ' + from + '–' + to + ' dari ' + total + ' data';
      }
    }
    if (pageIndicator) pageIndicator.textContent = String(currentPage);
    if (btnPrev) btnPrev.disabled = currentPage <= 1;
    if (btnNext) btnNext.disabled = currentPage >= totalPages;
  }

  filterButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      activeCategory = btn.getAttribute('data-sk-filter') || 'semua';
      currentPage = 1;
      filterButtons.forEach(function (b) {
        var selected = b === btn;
        b.setAttribute('aria-selected', selected ? 'true' : 'false');
        b.className = selected
          ? 'tab-compact-active'
          : 'tab-compact';
      });
      renderTable();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', function () {
      currentPage = 1;
      renderTable();
    });
  }
  if (perPageSelect) {
    perPageSelect.addEventListener('change', function () {
      perPage = parseInt(perPageSelect.value, 10) || 5;
      currentPage = 1;
      renderTable();
    });
  }
  if (btnPrev) {
    btnPrev.addEventListener('click', function () {
      if (currentPage > 1) {
        currentPage -= 1;
        renderTable();
      }
    });
  }
  if (btnNext) {
    btnNext.addEventListener('click', function () {
      currentPage += 1;
      renderTable();
    });
  }
})();
