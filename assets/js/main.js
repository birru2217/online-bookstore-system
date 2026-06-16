/* ============================================================
   main.js — vanilla JS for forms + cart badge updates.
   No external libraries — keeps deps to zero.
   ============================================================ */
(function () {
  'use strict';

  // ---------- Generic form validation ------------------------
  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var ok = true;
      form.querySelectorAll('.error').forEach(function (n) { n.remove(); });

      form.querySelectorAll('[required]').forEach(function (input) {
        if (!input.value.trim()) { showError(input, 'Required'); ok = false; }
      });

      form.querySelectorAll('input[type=email]').forEach(function (input) {
        if (input.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
          showError(input, 'Invalid email'); ok = false;
        }
      });

      form.querySelectorAll('input[type=password][data-min]').forEach(function (input) {
        var min = parseInt(input.dataset.min, 10);
        if (input.value.length < min) {
          showError(input, 'Min ' + min + ' characters'); ok = false;
        }
      });

      var pw = form.querySelector('input[name=password]');
      var pc = form.querySelector('input[name=password_confirm]');
      if (pw && pc && pw.value !== pc.value) {
        showError(pc, 'Passwords do not match'); ok = false;
      }

      // Card number / expiry / CVV
      var card = form.querySelector('input[name=card_number]');
      if (card && !/^\d{13,19}$/.test(card.value.replace(/\s+/g, ''))) {
        showError(card, 'Enter 13–19 digits'); ok = false;
      }
      var exp = form.querySelector('input[name=card_expiry]');
      if (exp && !/^(0[1-9]|1[0-2])\/\d{2}$/.test(exp.value)) {
        showError(exp, 'MM/YY'); ok = false;
      }
      var cvv = form.querySelector('input[name=card_cvv]');
      if (cvv && !/^\d{3,4}$/.test(cvv.value)) {
        showError(cvv, '3–4 digits'); ok = false;
      }

      if (!ok) e.preventDefault();
    });
  });

  function showError(input, msg) {
    var s = document.createElement('div');
    s.className = 'error';
    s.textContent = msg;
    input.parentNode.appendChild(s);
    input.focus();
  }

  // ---------- AJAX add-to-cart -------------------------------
  document.querySelectorAll('form.add-to-cart-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(form);
      fetch(form.action, { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data.ok) {
            var badge = document.getElementById('cart-badge');
            if (badge) badge.textContent = data.count;
            toast('Added to cart');
          } else {
            toast(data.error || 'Could not add', true);
          }
        })
        .catch(function () { toast('Network error', true); });
    });
  });

  function toast(msg, isError) {
    var n = document.createElement('div');
    n.textContent = msg;
    n.style.cssText = 'position:fixed;bottom:20px;left:50%;transform:translateX(-50%);' +
      'padding:.7rem 1.2rem;border-radius:8px;color:#fff;z-index:999;' +
      'background:' + (isError ? '#b3261e' : '#1f7a4d');
    document.body.appendChild(n);
    setTimeout(function () { n.remove(); }, 2200);
  }

  // ---------- Theme toggle (persisted) ----------------------
  function applyTheme(t) {
    if (t) document.documentElement.setAttribute('data-theme', t);
    else document.documentElement.removeAttribute('data-theme');
    var btn = document.getElementById('theme-toggle');
    if (!btn) return;
    btn.textContent = (t === 'dark') ? '☀️' : '🌙';
  }

  document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('theme-toggle');
    var cur = null;
    try { cur = localStorage.getItem('theme'); } catch (e) { cur = null; }
    applyTheme(cur);
    if (btn) btn.addEventListener('click', function () {
      var next = (document.documentElement.getAttribute('data-theme') === 'dark') ? null : 'dark';
      try { if (next) localStorage.setItem('theme', next); else localStorage.removeItem('theme'); } catch (e) { }
      applyTheme(next);
    });

    // ---------- Upload progress for forms that include a PDF input -----
    document.querySelectorAll('form[enctype="multipart/form-data"]').forEach(function (form) {
      var pdf = form.querySelector('input[type=file][name=pdf]');
      if (!pdf) return;
      form.addEventListener('submit', function (e) {
        var f = pdf.files && pdf.files[0];
        if (!f) return; // no file -> normal submit
        e.preventDefault();
        // create or reuse progress bar
        var bar = document.getElementById('upload-progress-bar');
        if (!bar) {
          var wrap = document.createElement('div');
          wrap.style = 'width:100%;background:#eee;border-radius:6px;height:18px;margin-top:.5rem;overflow:hidden';
          bar = document.createElement('div');
          bar.id = 'upload-progress-bar';
          bar.style = 'width:0;height:100%;background:linear-gradient(90deg,#4ea1ff,#6fc0ff);color:#fff;text-align:center;font-size:12px;line-height:18px';
          wrap.appendChild(bar);
          form.appendChild(wrap);
        }
        var xhr = new XMLHttpRequest();
        xhr.open(form.method || 'POST', form.action);
        xhr.withCredentials = true;
        xhr.upload.onprogress = function (ev) {
          if (!ev.lengthComputable) return;
          var pct = Math.round((ev.loaded / ev.total) * 100);
          bar.style.width = pct + '%';
          bar.textContent = pct + '%';
        };
        xhr.onload = function () {
          if (xhr.status >= 200 && xhr.status < 400) {
            // navigate to final URL (follow redirects if any)
            var dest = xhr.responseURL || window.location.href;
            window.location = dest;
          } else {
            toast('Upload failed', true);
          }
        };
        xhr.onerror = function () { toast('Network error', true); };
        var fd = new FormData(form);
        xhr.send(fd);
      });
    });

    // ---------- Admin settings tabs + AJAX save -----------------
    var settingsForm = document.getElementById('admin-settings-form');
    if (settingsForm) {
      var tabs = document.querySelectorAll('.tab-button');
      var sections = document.querySelectorAll('.settings-section');
      var searchInput = document.getElementById('settings-search');

      function activateTab(key) {
        tabs.forEach(function (tab) { tab.classList.toggle('active', tab.dataset.tab === key); });
        sections.forEach(function (sec) { sec.style.display = sec.dataset.tab === key ? 'block' : 'none'; });
      }

      tabs.forEach(function (button) {
        button.addEventListener('click', function () {
          activateTab(this.dataset.tab);
          window.history.replaceState(null, '', '#' + this.dataset.tab);
        });
      });

      if (searchInput) {
        searchInput.addEventListener('input', function () {
          var query = this.value.trim().toLowerCase();
          document.querySelectorAll('.settings-section').forEach(function (section) {
            var matches = !query || section.textContent.toLowerCase().indexOf(query) !== -1;
            section.style.display = matches ? 'block' : 'none';
          });
        });
      }

      var initialTab = window.location.hash.replace('#', '') || tabs[0]?.dataset.tab;
      if (initialTab) activateTab(initialTab);

      settingsForm.addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(settingsForm);
        var saveButton = settingsForm.querySelector('button[type=submit]');
        if (saveButton) { saveButton.disabled = true; saveButton.textContent = 'Saving...'; }
        fetch(settingsForm.action, {
          method: 'POST', body: formData, credentials: 'same-origin', headers: { 'Accept': 'application/json' }
        }).then(function (res) { return res.json(); })
          .then(function (data) {
            if (data && data.success) {
              toast(data.message || 'Settings saved', false);
            } else {
              toast(data.error || 'Unable to save settings', true);
            }
          }).catch(function () {
            toast('Network error while saving settings', true);
          }).finally(function () {
            if (saveButton) { saveButton.disabled = false; saveButton.textContent = 'Save changes'; }
          });
      });
    }
  });
})();
