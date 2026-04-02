/**
* Template Name: UpConstruction
* Template URL: https://bootstrapmade.com/upconstruction-bootstrap-construction-website-template/
* Updated: Aug 07 2024 with Bootstrap v5.3.3
* Author: BootstrapMade.com
* License: https://bootstrapmade.com/license/
*/

(function () {
  "use strict";

  /* ===============================
     Scroll body class
  =============================== */
  function toggleScrolled() {
    const body = document.body;
    const header = document.querySelector('#header');
    if (!header) return;

    if (
      !header.classList.contains('scroll-up-sticky') &&
      !header.classList.contains('sticky-top') &&
      !header.classList.contains('fixed-top')
    ) return;

    window.scrollY > 100
      ? body.classList.add('scrolled')
      : body.classList.remove('scrolled');
  }

  window.addEventListener('scroll', toggleScrolled);
  window.addEventListener('load', toggleScrolled);

  /* ===============================
     Mobile nav toggle (SAFE)
  =============================== */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

  function mobileNavToogle() {
    if (!mobileNavToggleBtn) return;

    document.body.classList.toggle('mobile-nav-active');
    mobileNavToggleBtn.classList.toggle('bi-list');
    mobileNavToggleBtn.classList.toggle('bi-x');
  }

  if (mobileNavToggleBtn) {
    mobileNavToggleBtn.addEventListener('click', mobileNavToogle);
  }

  /* ===============================
     Hide mobile nav on link click
  =============================== */
  document.querySelectorAll('#navmenu a').forEach(link => {
    link.addEventListener('click', () => {
      if (
        document.body.classList.contains('mobile-nav-active') &&
        mobileNavToggleBtn
      ) {
        mobileNavToogle();
      }
    });
  });

  /* ===============================
     Mobile dropdowns
  =============================== */
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach(drop => {
    drop.addEventListener('click', function (e) {
      e.preventDefault();
      this.parentNode?.classList.toggle('active');
      this.parentNode?.nextElementSibling?.classList.toggle('dropdown-active');
      e.stopImmediatePropagation();
    });
  });

  /* ===============================
     Preloader
  =============================== */
  const preloader = document.querySelector('#preloader');
  if (preloader) {
    window.addEventListener('load', () => preloader.remove());
  }

  /* ===============================
     Scroll top button (SAFE)
  =============================== */
  const scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (!scrollTop) return;
    window.scrollY > 100
      ? scrollTop.classList.add('active')
      : scrollTop.classList.remove('active');
  }

  if (scrollTop) {
    scrollTop.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  window.addEventListener('load', toggleScrollTop);
  document.addEventListener('scroll', toggleScrollTop);

  /* ===============================
     AOS
  =============================== */
  if (typeof AOS !== 'undefined') {
    window.addEventListener('load', () => {
      AOS.init({
        duration: 600,
        easing: 'ease-in-out',
        once: true,
        mirror: false
      });
    });
  }

  /* ===============================
     GLightbox
  =============================== */
  if (typeof GLightbox !== 'undefined') {
    GLightbox({ selector: '.glightbox' });
  }

  /* ===============================
     Isotope
  =============================== */
  if (typeof Isotope !== 'undefined' && typeof imagesLoaded !== 'undefined') {
    document.querySelectorAll('.isotope-layout').forEach(layoutEl => {
      const container = layoutEl.querySelector('.isotope-container');
      if (!container) return;

      const layout = layoutEl.getAttribute('data-layout') || 'masonry';
      const filter = layoutEl.getAttribute('data-default-filter') || '*';
      const sort = layoutEl.getAttribute('data-sort') || 'original-order';

      imagesLoaded(container, () => {
        const iso = new Isotope(container, {
          itemSelector: '.isotope-item',
          layoutMode: layout,
          filter: filter,
          sortBy: sort
        });

        layoutEl.querySelectorAll('.isotope-filters li').forEach(btn => {
          btn.addEventListener('click', function () {
            layoutEl.querySelector('.filter-active')
              ?.classList.remove('filter-active');

            this.classList.add('filter-active');
            iso.arrange({ filter: this.dataset.filter });
          });
        });
      });
    });
  }

  /* ===============================
     Swiper
  =============================== */
  if (typeof Swiper !== 'undefined') {
    window.addEventListener('load', () => {
      document.querySelectorAll('.init-swiper').forEach(el => {
        const cfg = el.querySelector('.swiper-config');
        if (!cfg) return;
        new Swiper(el, JSON.parse(cfg.innerHTML.trim()));
      });
    });
  }

  /* ===============================
     PureCounter
  =============================== */
  if (typeof PureCounter !== 'undefined') {
    new PureCounter();
  }

})();
