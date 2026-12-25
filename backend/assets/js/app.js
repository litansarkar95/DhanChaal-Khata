/* ============ Admin Panel – small helper script ============
   Sidebar, topbar and all page content are plain HTML.
   This file only adds behaviour: menu toggle, clock, Select2, date picker. */
(function () {
  const body = document.body;
  const desktop = window.matchMedia('(min-width: 992px)');
  const save = v => { try { localStorage.setItem('sidebar-mini', v); } catch (e) {} };
  try { if (localStorage.getItem('sidebar-mini') === '1') body.classList.add('sidebar-mini'); } catch (e) {}

  /* Sidebar: desktop = mini (icons only), mobile = slide-in with close button */
  document.addEventListener('click', function (e) {
    if (e.target.closest('#toggleSidebar')) {
      if (desktop.matches) { body.classList.toggle('sidebar-mini'); save(body.classList.contains('sidebar-mini') ? '1' : '0'); }
      else body.classList.toggle('sidebar-open');
    } else if (e.target.closest('#closeSidebar, #sidebarOverlay')) {
      body.classList.remove('sidebar-open');
    } else if (!desktop.matches && e.target.closest('.sidebar .menu a[href]:not([data-bs-toggle])')) {
      body.classList.remove('sidebar-open');
    }
    // language sub-menu (tap on touch screens)
    const sm = e.target.closest('[data-submenu]');
    if (sm) { e.preventDefault(); e.stopPropagation(); sm.parentElement.classList.toggle('open'); }
    const lang = e.target.closest('.dropdown-submenu .sub a');
    if (lang) {
      e.preventDefault();
      lang.closest('.sub').querySelectorAll('a').forEach(a => a.classList.remove('checked'));
      lang.classList.add('checked');
    }
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') body.classList.remove('sidebar-open'); });
  desktop.addEventListener('change', () => body.classList.remove('sidebar-open'));

  /* Live clock */
  const t = document.getElementById('clockTime'), d = document.getElementById('clockDate');
  if (t) {
    const tick = () => {
      const n = new Date();
      t.textContent = n.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
      d.textContent = n.toLocaleDateString('en-GB', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
    };
    tick(); setInterval(tick, 1000);
  }

  /* Select2 – automatic. Any <select> becomes a styled, searchable select; you can use as many as you like in one form.
     Skip one with class "no-select2". For selects you add later with JS, call: initSelect2(container)
     Optional attributes: data-placeholder, data-clear="1", data-search="1", data-tags="1" */
  function initSelect2(root) {
    if (!(window.jQuery && jQuery.fn.select2)) return;
    jQuery(root || document).find('select').not('.no-select2').each(function () {
      const $s = jQuery(this);
      if ($s.hasClass('select2-hidden-accessible')) return;   // already done
      if ($s.hasClass('form-select-sm')) $s.addClass('select2-sm');
      const $modal = $s.closest('.modal');
      $s.removeClass('form-select form-select-sm').select2({
        width: '100%',
        placeholder: $s.data('placeholder') || undefined,
        allowClear: !!$s.data('clear'),
        tags: !!$s.data('tags'),
        minimumResultsForSearch: $s.find('option').length > 7 || $s.data('search') ? 0 : Infinity,
        dropdownParent: $modal.length ? $modal : jQuery(document.body)
      });
    });
  }
  window.initSelect2 = initSelect2;
  initSelect2();

  /* Date picker: <input class="datepicker"> + calendar button */
if (window.flatpickr) {
  document.querySelectorAll('input.datepicker').forEach(inp => {
    const fp = flatpickr(inp, {
      dateFormat: 'd-m-Y',
      allowInput: true,
      disableMobile: true,
      onChange: function (_selectedDates, _dateStr, instance) {
        instance.input.dispatchEvent(new Event('change', { bubbles: true }));
      }
    });

    const container = inp.closest('.input-group, .ff, .field') || inp.parentElement;
    const btn = container ? container.querySelector('.btn-icon') : null;
    if (btn) {
      btn.addEventListener('click', () => fp.open());
    }
  });
}
})();
