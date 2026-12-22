(function () {
  var form = document.getElementById('agenda-filter-form');
  var dariInput = document.getElementById('dari-tanggal');
  var sampaiInput = document.getElementById('sampai-tanggal');
  var rangeBanner = document.getElementById('agenda-range-banner');
  var rangeText = document.getElementById('agenda-range-text');
  var closeBanner = document.getElementById('close-agenda-banner');
  var resultSection = document.getElementById('agenda-result-section');
  var emptyRow = document.getElementById('agenda-empty-row');
  var rows = Array.prototype.slice.call(document.querySelectorAll('[data-agenda-row]'));

  var bulanIndo = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];

  function formatTanggalIndo(isoStr) {
    if (!isoStr) return '';
    var parts = isoStr.split('-');
    if (parts.length !== 3) return isoStr;
    var year = parts[0];
    var monthIdx = parseInt(parts[1], 10) - 1;
    var day = parseInt(parts[2], 10);
    return day + ' ' + (bulanIndo[monthIdx] || '') + ' ' + year;
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var dari = dariInput ? dariInput.value : '';
      var sampai = sampaiInput ? sampaiInput.value : '';
      if (!dari || !sampai) return;

      if (rangeText) {
        rangeText.textContent = 'Agenda Surat Masuk dari tanggal ' + formatTanggalIndo(dari) + ' sampai dengan tanggal ' + formatTanggalIndo(sampai) + '.';
      }
      if (rangeBanner) rangeBanner.classList.remove('hidden');
      if (resultSection) resultSection.classList.remove('hidden');

      var visibleCount = 0;
      rows.forEach(function (row) {
        var rowDate = row.getAttribute('data-date') || '';
        var match = (!dari || rowDate >= dari) && (!sampai || rowDate <= sampai);
        if (match) {
          row.classList.remove('hidden');
          visibleCount += 1;
        } else {
          row.classList.add('hidden');
        }
      });

      if (emptyRow) {
        if (visibleCount === 0) emptyRow.classList.remove('hidden');
        else emptyRow.classList.add('hidden');
      }
    });
  }

  if (closeBanner && rangeBanner) {
    closeBanner.addEventListener('click', function () {
      rangeBanner.classList.add('hidden');
    });
  }
})();
