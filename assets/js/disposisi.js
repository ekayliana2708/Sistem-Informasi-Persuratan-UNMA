(function () {
  var searchInput = document.getElementById('cari-disposisi');
  var statusFilter = document.getElementById('filter-status-disposisi');
  var rows = Array.prototype.slice.call(document.querySelectorAll('[data-disposisi-row]'));
  var emptyRow = document.getElementById('disposisi-empty-row');
  var countLabel = document.getElementById('disposisi-count');

  function applyFilter() {
    var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    var st = statusFilter ? statusFilter.value : 'semua';
    var visible = 0;

    rows.forEach(function (row) {
      var haystack = (row.getAttribute('data-search') || '').toLowerCase();
      var rowStatus = row.getAttribute('data-status') || '';
      var matchText = !q || haystack.indexOf(q) !== -1;
      var matchStatus = st === 'semua' || rowStatus === st;

      if (matchText && matchStatus) {
        row.classList.remove('hidden');
        visible += 1;
      } else {
        row.classList.add('hidden');
      }
    });

    if (emptyRow) {
      if (visible === 0) emptyRow.classList.remove('hidden');
      else emptyRow.classList.add('hidden');
    }
    if (countLabel) {
      countLabel.textContent = visible + ' lembar disposisi';
    }
  }

  if (searchInput) searchInput.addEventListener('input', applyFilter);
  if (statusFilter) statusFilter.addEventListener('change', applyFilter);
})();
