(function () {
  var tabMasuk = document.getElementById('tab-masuk');
  var tabKeluar = document.getElementById('tab-keluar');
  var panelMasuk = document.getElementById('panel-masuk');
  var panelKeluar = document.getElementById('panel-keluar');
  var searchInput = document.getElementById('transaksi-search');
  var btnCatatLabel = document.getElementById('btn-catat-label');
  var btnCatatLink = document.getElementById('btn-catat-transaksi');
  var perPageSelect = document.getElementById('per-page-select');
  var paginationInfo = document.getElementById('pagination-info');
  var pageIndicator = document.getElementById('page-indicator');
  var btnPrevPage = document.getElementById('btn-prev-page');
  var btnNextPage = document.getElementById('btn-next-page');

  var activeTab = 'masuk';
  var currentPage = 1;
  var perPage = perPageSelect ? parseInt(perPageSelect.value, 10) : 5;

  function setActiveTab(tab) {
    activeTab = tab;
    currentPage = 1;
    var isMasuk = tab === 'masuk';

    tabMasuk.setAttribute('aria-selected', isMasuk ? 'true' : 'false');
    tabKeluar.setAttribute('aria-selected', !isMasuk ? 'true' : 'false');

    if (isMasuk) {
      tabMasuk.className = 'tab-active';
      tabKeluar.className = 'tab';
      panelMasuk.classList.remove('hidden');
      panelKeluar.classList.add('hidden');
      if (btnCatatLabel) btnCatatLabel.textContent = 'Catat Surat Masuk';
      if (btnCatatLink) btnCatatLink.setAttribute('href', 'tambah-surat.php?jenis=masuk');
    } else {
      tabKeluar.className = 'tab-active';
      tabMasuk.className = 'tab';
      panelKeluar.classList.remove('hidden');
      panelMasuk.classList.add('hidden');
      if (btnCatatLabel) btnCatatLabel.textContent = 'Catat Surat Keluar';
      if (btnCatatLink) btnCatatLink.setAttribute('href', 'tambah-surat.php?jenis=keluar');
    }

    renderRows();
  }

  function renderRows() {
    var q = searchInput ? searchInput.value.trim().toLowerCase() : '';
    var selector = activeTab === 'masuk' ? '[data-row-masuk]' : '[data-row-keluar]';
    var emptyEl = document.getElementById(activeTab === 'masuk' ? 'empty-masuk' : 'empty-keluar');
    var rows = Array.prototype.slice.call(document.querySelectorAll(selector));

    var matchedRows = rows.filter(function (row) {
      var text = row.textContent.toLowerCase();
      return !q || text.indexOf(q) !== -1;
    });

    var total = matchedRows.length;
    var totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    var startIdx = (currentPage - 1) * perPage;
    var endIdx = startIdx + perPage;

    rows.forEach(function (row) {
      row.classList.add('hidden');
    });

    matchedRows.slice(startIdx, endIdx).forEach(function (row) {
      row.classList.remove('hidden');
    });

    if (emptyEl) {
      if (total === 0) {
        emptyEl.classList.remove('hidden');
      } else {
        emptyEl.classList.add('hidden');
      }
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

    if (pageIndicator) {
      pageIndicator.textContent = String(currentPage);
    }
    if (btnPrevPage) {
      btnPrevPage.disabled = currentPage <= 1;
    }
    if (btnNextPage) {
      btnNextPage.disabled = currentPage >= totalPages;
    }
  }

  if (tabMasuk && tabKeluar) {
    tabMasuk.addEventListener('click', function () { setActiveTab('masuk'); });
    tabKeluar.addEventListener('click', function () { setActiveTab('keluar'); });
  }
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      currentPage = 1;
      renderRows();
    });
  }
  if (perPageSelect) {
    perPageSelect.addEventListener('change', function () {
      perPage = parseInt(perPageSelect.value, 10) || 5;
      currentPage = 1;
      renderRows();
    });
  }
  if (btnPrevPage) {
    btnPrevPage.addEventListener('click', function () {
      if (currentPage > 1) {
        currentPage -= 1;
        renderRows();
      }
    });
  }
  if (btnNextPage) {
    btnNextPage.addEventListener('click', function () {
      currentPage += 1;
      renderRows();
    });
  }
})();
