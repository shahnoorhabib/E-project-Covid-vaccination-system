/* CovidVax Admin Panel — Main JS */
(function () {
  'use strict';

  /* ── Sidebar toggle ── */
  const body    = document.body;
  const sidebar = document.getElementById('adminSidebar');

  document.querySelectorAll('[data-sidebar-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
      if (window.innerWidth >= 992) {
        body.classList.toggle('sidebar-mini');
        btn.setAttribute('aria-expanded', !body.classList.contains('sidebar-mini'));
      } else {
        body.classList.toggle('sidebar-open');
        btn.setAttribute('aria-expanded', body.classList.contains('sidebar-open'));
      }
    });
  });

  document.querySelectorAll('[data-sidebar-close]').forEach(el => {
    el.addEventListener('click', () => {
      body.classList.remove('sidebar-open');
    });
  });

  /* Close sidebar on ESC */
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') body.classList.remove('sidebar-open');
  });

  /* ── Active nav link highlight ── */
  const cur = location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
    const href = link.getAttribute('href');
    if (href && href === cur) {
      link.classList.add('active');
      link.setAttribute('aria-current', 'page');
    }
  });

  /* ── Auto-dismiss alerts ── */
  setTimeout(() => {
    document.querySelectorAll('.alert.alert-dismissible').forEach(el => {
      if (typeof bootstrap !== 'undefined') {
        const a = bootstrap.Alert.getOrCreateInstance(el);
        if (a) a.close();
      }
    });
  }, 4500);

  /* ── Table search ── */
  document.querySelectorAll('[data-table-search]').forEach(input => {
    input.addEventListener('input', function () {
      const q    = this.value.toLowerCase();
      const tbl  = document.getElementById(this.dataset.tableSearch);
      if (!tbl) return;
      tbl.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  });

  /* Generic inline search for .table-search inputs */
  document.querySelectorAll('.table-search').forEach(input => {
    input.addEventListener('input', function () {
      const q    = this.value.toLowerCase();
      const panel = this.closest('.panel');
      if (!panel) return;
      panel.querySelectorAll('table tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  });

  /* ── Confirm delete ── */
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function (e) {
      if (!confirm(this.dataset.confirm || 'Are you sure? This action cannot be undone.')) {
        e.preventDefault();
      }
    });
  });

  /* ── Bootstrap form validation ── */
  document.querySelectorAll('.needs-validation').forEach(form => {
    form.addEventListener('submit', function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });

  /* ── Tooltip init ── */
  if (typeof bootstrap !== 'undefined') {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
      bootstrap.Tooltip.getOrCreateInstance(el);
    });
  }

})();
