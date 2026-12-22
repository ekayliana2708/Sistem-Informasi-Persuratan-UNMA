(function () {
  var searchInput = document.getElementById('cari-klasifikasi');
  var rows = Array.prototype.slice.call(document.querySelectorAll('[data-klasifikasi-row]'));
  var emptyRow = document.getElementById('klasifikasi-empty-row');
  var countLabel = document.getElementById('klasifikasi-count');

  if (searchInput) {
    searchInput.addEventListener('input', function () {
      var q = (searchInput.value || '').trim().toLowerCase();
      var visible = 0;

      rows.forEach(function (row) {
        var haystack = (row.getAttribute('data-search') || '').toLowerCase();
        if (!q || haystack.indexOf(q) !== -1) {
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
        countLabel.textContent = visible + ' data';
      }
    });
  }
})();
