(function () {
  'use strict';

  // ---- Notifikasi "Login Berhasil": tombol tutup ----
  var toast = document.getElementById('login-success-toast');
  var closeBtn = document.getElementById('close-toast');

  if (toast && closeBtn) {
    closeBtn.addEventListener('click', function () {
      toast.classList.add('hidden');
    });
  }

  // ---- Pencarian agenda: no. agenda (kolom 1) dan perihal (kolom 3) ----
  var searchInput = document.getElementById('agenda-search');
  var rows = document.querySelectorAll('[data-agenda-row]');
  var emptyRow = document.getElementById('agenda-empty-row');

  if (!searchInput || !rows.length) {
    return;
  }

  searchInput.addEventListener('input', function () {
    var query = searchInput.value.trim().toLowerCase();
    var visibleCount = 0;

    rows.forEach(function (row) {
      var cells = row.querySelectorAll('td');
      var agendaNo = cells[0] ? cells[0].textContent.toLowerCase() : '';
      var perihal = cells[2] ? cells[2].textContent.toLowerCase() : '';
      var match = !query || agendaNo.indexOf(query) !== -1 || perihal.indexOf(query) !== -1;

      row.classList.toggle('hidden', !match);
      if (match) {
        visibleCount += 1;
      }
    });

    if (emptyRow) {
      emptyRow.classList.toggle('hidden', visibleCount !== 0);
    }
  });
})();