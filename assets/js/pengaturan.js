(function () {
  var tabs = Array.prototype.slice.call(document.querySelectorAll('[role="tab"]'));
  var panels = Array.prototype.slice.call(document.querySelectorAll('[role="tabpanel"]'));

  function activateTab(selectedTab) {
    var targetId = selectedTab.getAttribute('data-tab-target');

    tabs.forEach(function (tab) {
      var isSelected = tab === selectedTab;
      tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
      if (isSelected) {
        tab.classList.add('bg-light-primary', 'text-light-on-primary', 'shadow-sm');
        tab.classList.remove('bg-light-surface-container-low', 'text-light-on-surface-variant', 'hover:bg-light-surface-container');
      } else {
        tab.classList.remove('bg-light-primary', 'text-light-on-primary', 'shadow-sm');
        tab.classList.add('bg-light-surface-container-low', 'text-light-on-surface-variant', 'hover:bg-light-surface-container');
      }
    });

    panels.forEach(function (panel) {
      if (panel.id === targetId) {
        panel.classList.remove('hidden');
      } else {
        panel.classList.add('hidden');
      }
    });
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      activateTab(tab);
    });
  });

  var userSearch = document.getElementById('cari-pengguna');
  var userRows = Array.prototype.slice.call(document.querySelectorAll('[data-user-row]'));
  var userEmptyRow = document.getElementById('user-empty-row');

  if (userSearch) {
    userSearch.addEventListener('input', function () {
      var q = (userSearch.value || '').trim().toLowerCase();
      var visible = 0;

      userRows.forEach(function (row) {
        var haystack = (row.getAttribute('data-search') || '').toLowerCase();
        if (!q || haystack.indexOf(q) !== -1) {
          row.classList.remove('hidden');
          visible += 1;
        } else {
          row.classList.add('hidden');
        }
      });

      if (userEmptyRow) {
        if (visible === 0) userEmptyRow.classList.remove('hidden');
        else userEmptyRow.classList.add('hidden');
      }
    });
  }
})();
