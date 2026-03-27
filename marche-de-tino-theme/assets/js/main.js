/**
 * Le Marché de Tino — Main JavaScript
 * Gère : menu mobile, scroll reveal, filtres produits,
 *        recherche, galerie lightbox, modales, formulaire contact, navbar sticky
 */

document.addEventListener('DOMContentLoaded', function () {

  /* =============================================
     1. Navbar sticky + scroll effect
     ============================================= */
  const navbar = document.getElementById('main-navbar');
  if (navbar) {
    window.addEventListener('scroll', function () {
      navbar.classList.toggle('scrolled', window.scrollY > 20);
    });
  }

  /* =============================================
     2. Mobile Menu
     ============================================= */
  const menuToggle = document.getElementById('mobile-menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  const menuOverlay = document.getElementById('mobile-menu-overlay');
  const menuClose = document.getElementById('mobile-menu-close');

  function openMenu() {
    if (mobileMenu) mobileMenu.classList.add('active');
    if (menuOverlay) menuOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeMenu() {
    if (mobileMenu) mobileMenu.classList.remove('active');
    if (menuOverlay) menuOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (menuToggle) menuToggle.addEventListener('click', openMenu);
  if (menuClose) menuClose.addEventListener('click', closeMenu);
  if (menuOverlay) menuOverlay.addEventListener('click', closeMenu);

  // Close on link click
  document.querySelectorAll('#mobile-menu a').forEach(function (link) {
    link.addEventListener('click', closeMenu);
  });

  /* =============================================
     3. Scroll Reveal (IntersectionObserver)
     ============================================= */
  const reveals = document.querySelectorAll('.reveal');
  if (reveals.length > 0 && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '-40px' });

    reveals.forEach(function (el) {
      observer.observe(el);
    });
  }

  /* =============================================
     4. Product Filters (page Produits)
     ============================================= */
  const filterBtns = document.querySelectorAll('.filter-btn');
  const searchInput = document.getElementById('product-search');
  const searchClear = document.getElementById('product-search-clear');
  const productCards = document.querySelectorAll('.product-card');
  const productCount = document.getElementById('product-count');

  let currentCategory = 'all';
  let currentSearch = '';

  function filterProducts() {
    let count = 0;
    productCards.forEach(function (card) {
      const cat = card.dataset.category;
      const name = (card.dataset.name || '').toLowerCase();
      const desc = (card.dataset.description || '').toLowerCase();
      const q = currentSearch.toLowerCase();

      const matchCat = currentCategory === 'all' || cat === currentCategory;
      const matchSearch = !q || name.includes(q) || desc.includes(q);

      if (matchCat && matchSearch) {
        card.style.display = '';
        count++;
      } else {
        card.style.display = 'none';
      }
    });

    if (productCount) {
      productCount.textContent = count + ' produit' + (count !== 1 ? 's' : '') + ' trouvé' + (count !== 1 ? 's' : '');
    }
  }

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      currentCategory = btn.dataset.category;
      filterProducts();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', function () {
      currentSearch = this.value;
      if (searchClear) searchClear.style.display = currentSearch ? 'block' : 'none';
      filterProducts();
    });
  }
  if (searchClear) {
    searchClear.addEventListener('click', function () {
      if (searchInput) searchInput.value = '';
      currentSearch = '';
      searchClear.style.display = 'none';
      filterProducts();
    });
  }

  /* =============================================
     5. Gallery Lightbox
     ============================================= */
  const galleryItems = document.querySelectorAll('.gallery-item');
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxCaption = document.getElementById('lightbox-caption');
  const lightboxClose = document.getElementById('lightbox-close');
  const lightboxPrev = document.getElementById('lightbox-prev');
  const lightboxNext = document.getElementById('lightbox-next');
  let lightboxImages = [];
  let lightboxIndex = 0;

  function buildLightboxImages() {
    lightboxImages = [];
    document.querySelectorAll('.gallery-item:not([style*="display: none"])').forEach(function (item) {
      lightboxImages.push({
        src: item.dataset.full || item.querySelector('img').src,
        alt: item.querySelector('img').alt
      });
    });
  }

  function showLightbox(index) {
    if (!lightbox || !lightboxImages[index]) return;
    lightboxIndex = index;
    lightboxImg.src = lightboxImages[index].src;
    lightboxImg.alt = lightboxImages[index].alt;
    if (lightboxCaption) lightboxCaption.textContent = lightboxImages[index].alt;
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
    // Nav visibility
    if (lightboxPrev) lightboxPrev.style.display = index > 0 ? 'flex' : 'none';
    if (lightboxNext) lightboxNext.style.display = index < lightboxImages.length - 1 ? 'flex' : 'none';
  }

  function closeLightbox() {
    if (lightbox) lightbox.classList.remove('active');
    document.body.style.overflow = '';
  }

  galleryItems.forEach(function (item, i) {
    item.addEventListener('click', function () {
      buildLightboxImages();
      // Find visible index
      const visibleItems = Array.from(document.querySelectorAll('.gallery-item:not([style*="display: none"])'));
      const idx = visibleItems.indexOf(item);
      showLightbox(idx >= 0 ? idx : 0);
    });
  });

  if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
  if (lightbox) lightbox.addEventListener('click', function (e) {
    if (e.target === lightbox) closeLightbox();
  });
  if (lightboxPrev) lightboxPrev.addEventListener('click', function (e) {
    e.stopPropagation();
    if (lightboxIndex > 0) showLightbox(lightboxIndex - 1);
  });
  if (lightboxNext) lightboxNext.addEventListener('click', function (e) {
    e.stopPropagation();
    if (lightboxIndex < lightboxImages.length - 1) showLightbox(lightboxIndex + 1);
  });
  // Keyboard nav
  document.addEventListener('keydown', function (e) {
    if (!lightbox || !lightbox.classList.contains('active')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft' && lightboxIndex > 0) showLightbox(lightboxIndex - 1);
    if (e.key === 'ArrowRight' && lightboxIndex < lightboxImages.length - 1) showLightbox(lightboxIndex + 1);
  });

  /* =============================================
     6. Gallery Category Filters
     ============================================= */
  const galFilterBtns = document.querySelectorAll('.gallery-filter-btn');
  const galItems = document.querySelectorAll('.gallery-item');

  galFilterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      galFilterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      const cat = btn.dataset.category;
      galItems.forEach(function (item) {
        if (cat === 'all' || item.dataset.category === cat) {
          item.style.display = '';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });

  /* =============================================
     7. Modals (Actualités, Recettes)
     ============================================= */
  document.querySelectorAll('[data-modal-target]').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      const modalId = this.dataset.modalTarget;
      const modal = document.getElementById(modalId);
      if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
    // Close on overlay click
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) {
        overlay.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
    // Close button
    overlay.querySelectorAll('.modal-close').forEach(function (btn) {
      btn.addEventListener('click', function () {
        overlay.classList.remove('active');
        document.body.style.overflow = '';
      });
    });
  });

  /* =============================================
     8. Contact Form (mock submit)
     ============================================= */
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();

      const name = contactForm.querySelector('[name="name"]').value.trim();
      const email = contactForm.querySelector('[name="email"]').value.trim();
      const message = contactForm.querySelector('[name="message"]').value.trim();

      if (!name || !email || !message) {
        showToast('Veuillez remplir tous les champs obligatoires.', 'error');
        return;
      }

      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const btnText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<svg class="spinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" opacity=".25"/><path d="M4 12a8 8 0 018-8" opacity=".75"/></svg> Envoi en cours...';

      // Simulate async submit
      setTimeout(function () {
        showToast('Message envoyé avec succès ! Nous vous répondrons rapidement.', 'success');
        contactForm.reset();
        submitBtn.disabled = false;
        submitBtn.innerHTML = btnText;
      }, 1200);
    });
  }

  /* =============================================
     9. Toast Notification
     ============================================= */
  function showToast(message, type) {
    // Remove existing
    document.querySelectorAll('.toast').forEach(function (t) { t.remove(); });

    var toast = document.createElement('div');
    toast.className = 'toast toast-' + (type || 'success');
    toast.textContent = message;
    document.body.appendChild(toast);

    requestAnimationFrame(function () {
      toast.classList.add('active');
    });

    setTimeout(function () {
      toast.classList.remove('active');
      setTimeout(function () { toast.remove(); }, 300);
    }, 4000);
  }

  // Expose globally for WP use
  window.MarcheDeTino = {
    showToast: showToast,
    openMenu: openMenu,
    closeMenu: closeMenu
  };

});
