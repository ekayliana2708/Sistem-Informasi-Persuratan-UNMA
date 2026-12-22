(function () {
  var form = document.getElementById('rekap-filter-form');
  var dariInput = document.getElementById('rekap-dari-tanggal');
  var sampaiInput = document.getElementById('rekap-sampai-tanggal');
  var jenisSelect = document.getElementById('rekap-jenis-surat');
  var periodeLabel = document.getElementById('rekap-periode-label');
  var rows = Array.prototype.slice.call(document.querySelectorAll('[data-rekap-row]'));
  var colCells = Array.prototype.slice.call(document.querySelectorAll('[data-col-jenis]'));
  var footGrandTotal = document.getElementById('foot-grand-total');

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
      var jenis = jenisSelect ? jenisSelect.value : 'semua';

      if (periodeLabel && dari && sampai) {
        periodeLabel.textContent = 'Periode ' + formatTanggalIndo(dari) + ' sampai dengan ' + formatTanggalIndo(sampai);
      }

      colCells.forEach(function (cell) {
        var colJenis = cell.getAttribute('data-col-jenis');
        if (jenis === 'semua' || colJenis === jenis) {
          cell.classList.remove('hidden');
        } else {
          cell.classList.add('hidden');
        }
      });

      var grand = 0;
      rows.forEach(function (row) {
        var m = parseInt(row.getAttribute('data-masuk') || '0', 10);
        var k = parseInt(row.getAttribute('data-keluar') || '0', 10);
        var s = parseInt(row.getAttribute('data-sk') || '0', 10);
        var rowSum = jenis === 'masuk' ? m : jenis === 'keluar' ? k : jenis === 'sk' ? s : (m + k + s);
        grand += rowSum;
        var totalCell = row.querySelector('[data-row-total] span');
        if (totalCell) totalCell.textContent = String(rowSum);
      });

      if (footGrandTotal) {
        var grandSpan = footGrandTotal.querySelector('span');
        if (grandSpan) grandSpan.textContent = String(grand);
      }
    });
  }
})();
