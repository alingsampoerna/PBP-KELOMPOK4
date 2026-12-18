/* ==========================================================
   CampusCare — Interaksi UI Global
   Dimuat di semua halaman (layout main.php dan student.php).
   ========================================================== */

(function () {
  'use strict';

  /* ----------------------------------------------------------
     1. Navbar scroll shadow
        Tambahkan class .cc-navbar--scrolled saat halaman
        di-scroll lebih dari 10px, hapus saat kembali ke atas.
  ---------------------------------------------------------- */
  function initNavbarScroll() {
    var navbar = document.getElementById('cc-navbar-main') ||
                 document.getElementById('cc-navbar-student');
    if (!navbar) { return; }

    var threshold = 10;

    function onScroll() {
      if (window.scrollY > threshold) {
        navbar.classList.add('cc-navbar--scrolled');
      } else {
        navbar.classList.remove('cc-navbar--scrolled');
      }
    }

    // Passive listener agar tidak menghambat scroll
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // set state awal (misalnya reload di tengah halaman)
  }

  /* ----------------------------------------------------------
     2. Aktifkan link anchor di navbar (#cara-kerja, #fitur)
        Tandai nav-link aktif berdasarkan hash URL saat ini.
  ---------------------------------------------------------- */
  function initAnchorNavActive() {
    var hash = window.location.hash;
    if (!hash) { return; }

    var link = document.querySelector('.cc-navbar a[href$="' + hash + '"]');
    if (link && !link.hasAttribute('aria-current')) {
      link.classList.add('active-anchor');
    }
  }

  /* ----------------------------------------------------------
     3. Smooth close mobile navbar saat link di-klik
        (terutama untuk anchor link di halaman landing)
  ---------------------------------------------------------- */
  function initMobileNavClose() {
    var collapse = document.getElementById('menu-utama') ||
                   document.getElementById('menu-mahasiswa');
    if (!collapse || !window.bootstrap) { return; }

    var bsCollapse = window.bootstrap.Collapse.getInstance(collapse);
    if (!bsCollapse) { return; }

    collapse.querySelectorAll('.nav-link').forEach(function (link) {
      link.addEventListener('click', function () {
        if (collapse.classList.contains('show')) {
          bsCollapse.hide();
        }
      });
    });
  }

  /* ----------------------------------------------------------
     4. Focus error summary (halaman yang punya form + error)
  ---------------------------------------------------------- */
  function initFocusErrorSummary() {
    var summary = document.getElementById('ringkasan-error');
    if (summary) {
      summary.focus();
    }
  }

  /* ----------------------------------------------------------
     Boot
  ---------------------------------------------------------- */
  document.addEventListener('DOMContentLoaded', function () {
    initNavbarScroll();
    initAnchorNavActive();
    initMobileNavClose();
    initFocusErrorSummary();
  });

}());
