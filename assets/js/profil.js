(function () {
  'use strict';

  var forms = [
    document.getElementById('profile-form'),
    document.getElementById('password-form')
  ];

  // ---- Cegah klik ganda saat formulir dikirim ----
  forms.forEach(function (form) {
    if (!form) {
      return;
    }

    form.addEventListener('submit', function () {
      var submitBtn = form.querySelector('button[type="submit"]');

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-70');
      }
    });
  });

  // Tombol kembali aktif lagi bila halaman dimuat dari cache peramban (tombol Back)
  window.addEventListener('pageshow', function (event) {
    if (!event.persisted) {
      return;
    }

    forms.forEach(function (form) {
      var submitBtn = form && form.querySelector('button[type="submit"]');

      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-70');
      }
    });
  });

  // ---- Arahkan pandangan ke notifikasi hasil simpan ----
  var alertBox = document.querySelector('.main [role="alert"]');

  if (alertBox) {
    alertBox.scrollIntoView({ block: 'center' });
  }
})();