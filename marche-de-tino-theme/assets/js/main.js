/**
 * Le Marché de Tino — Main JavaScript
 * @package Marche_de_Tino
 */

(function() {
  'use strict';

  /* ========================================
     MOBILE MENU
     ======================================== */
  const mobileToggle = document.getElementById('mobile-menu-toggle');
  const mobileClose  = document.getElementById('mobile-close');
  const mobileDrawer = document.getElementById('mobile-drawer');
  const mobileOverlay = document.getElementById('mobile-overlay');

  function openMobileMenu() {
    if (mobileDrawer && mobileOverlay) {
      mobileDrawer.classList.add('open');
      mobileOverlay.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeMobileMenu() {
    if (mobileDrawer && mobileOverlay) {
      mobileDrawer.classList.remove('open');
      mobileOverlay.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  if (mobileToggle) {
    mobileToggle.addEventListener('click', openMobileMenu);
  }
  if (mobileClose) {
    mobileClose.addEventListener('click', closeMobileMenu);
  }
  if (mobileOverlay) {
    mobileOverlay.addEventListener('click', closeMobileMenu);
  }

  // Fermer le menu mobile au clic sur un lien
  if (mobileDrawer) {
    const drawerLinks = mobileDrawer.querySelectorAll('a');
    drawerLinks.forEach(function(link) {
      link.addEventListener('click', closeMobileMenu);
    });
  }

  /* ========================================
     GALLERY FILTERS & LIGHTBOX
     ======================================== */
  const galleryFilters = document.querySelectorAll('.gallery-filter-btn');
  const galleryItems   = document.querySelectorAll('.gallery-item');
  const lightbox       = document.getElementById('lightbox');
  const lightboxImg    = document.getElementById('lightbox-img');
  const lightboxCaption = document.getElementById('lightbox-caption');
  const lightboxClose  = document.getElementById('lightbox-close');
  const lightboxPrev   = document.getElementById('lightbox-prev');
  const lightboxNext   = document.getElementById('lightbox-next');

  let currentGalleryIndex = 0;
  let visibleGalleryItems = [];

  // Filtres galerie
  if (galleryFilters.length > 0) {
    galleryFilters.forEach(function(btn) {
      btn.addEventListener('click', function() {
        const cat = this.getAttribute('data-category');
        
        // Active state
        galleryFilters.forEach(function(b) { b.classList.remove('active'); });
        this.classList.add('active');

        // Filtrer les items
        galleryItems.forEach(function(item) {
          const itemCat = item.getAttribute('data-category');
          if (cat === 'all' || itemCat === cat) {
            item.style.display = '';
            setTimeout(function() { item.style.opacity = '1'; }, 10);
          } else {
            item.style.opacity = '0';
            setTimeout(function() { item.style.display = 'none'; }, 300);
          }
        });

        // Mettre à jour les items visibles pour la lightbox
        updateVisibleGalleryItems();
      });
    });
  }

  // Initialiser les items visibles
  function updateVisibleGalleryItems() {
    visibleGalleryItems = Array.from(galleryItems).filter(function(item) {
      return item.style.display !== 'none';
    });
  }
  updateVisibleGalleryItems();

  // Ouvrir lightbox au clic sur une image
  if (galleryItems.length > 0) {
    galleryItems.forEach(function(item, index) {
      item.addEventListener('click', function() {
        updateVisibleGalleryItems();
        currentGalleryIndex = visibleGalleryItems.indexOf(this);
        showLightboxImage(currentGalleryIndex);
        if (lightbox) {
          lightbox.classList.add('active');
          document.body.style.overflow = 'hidden';
        }
      });
    });
  }

  // Afficher une image dans la lightbox
  function showLightboxImage(index) {
    if (index < 0 || index >= visibleGalleryItems.length) return;
    
    const item = visibleGalleryItems[index];
    const img = item.querySelector('img');
    const alt = img ? img.getAttribute('alt') : '';
    const src = img ? img.getAttribute('src') : '';

    if (lightboxImg) {
      lightboxImg.src = src;
      lightboxImg.alt = alt;
    }
    if (lightboxCaption) {
      lightboxCaption.textContent = alt;
    }
    currentGalleryIndex = index;
  }

  // Navigation lightbox
  if (lightboxPrev) {
    lightboxPrev.addEventListener('click', function() {
      let newIndex = currentGalleryIndex - 1;
      if (newIndex < 0) newIndex = visibleGalleryItems.length - 1;
      showLightboxImage(newIndex);
    });
  }

  if (lightboxNext) {
    lightboxNext.addEventListener('click', function() {
      let newIndex = currentGalleryIndex + 1;
      if (newIndex >= visibleGalleryItems.length) newIndex = 0;
      showLightboxImage(newIndex);
    });
  }

  // Fermer lightbox
  function closeLightbox() {
    if (lightbox) {
      lightbox.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  if (lightboxClose) {
    lightboxClose.addEventListener('click', closeLightbox);
  }

  if (lightbox) {
    lightbox.addEventListener('click', function(e) {
      if (e.target === this) {
        closeLightbox();
      }
    });
  }

  // Navigation clavier lightbox
  document.addEventListener('keydown', function(e) {
    if (lightbox && lightbox.classList.contains('active')) {
      if (e.key === 'Escape') {
        closeLightbox();
      } else if (e.key === 'ArrowLeft') {
        lightboxPrev && lightboxPrev.click();
      } else if (e.key === 'ArrowRight') {
        lightboxNext && lightboxNext.click();
      }
    }
  });

  /* ========================================
     FORM VALIDATION (Contact)
     ======================================== */
  const contactForm = document.getElementById('contact-form');
  
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const name    = this.querySelector('input[name="name"]');
      const email   = this.querySelector('input[name="email"]');
      const phone   = this.querySelector('input[name="phone"]');
      const subject = this.querySelector('input[name="subject"]');
      const message = this.querySelector('textarea[name="message"]');

      let valid = true;
      let errors = [];

      // Validation simple
      if (name && name.value.trim() === '') {
        valid = false;
        errors.push('Le nom est requis');
        name.classList.add('error');
      } else if (name) {
        name.classList.remove('error');
      }

      if (email && email.value.trim() === '') {
        valid = false;
        errors.push('L\'email est requis');
        email.classList.add('error');
      } else if (email && !isValidEmail(email.value)) {
        valid = false;
        errors.push('L\'email n\'est pas valide');
        email.classList.add('error');
      } else if (email) {
        email.classList.remove('error');
      }

      if (message && message.value.trim() === '') {
        valid = false;
        errors.push('Le message est requis');
        message.classList.add('error');
      } else if (message) {
        message.classList.remove('error');
      }

      if (!valid) {
        showToast('Veuillez corriger les erreurs du formulaire', 'error');
        return false;
      }

      // Simuler l'envoi (à remplacer par AJAX dans WordPress)
      showToast('Message envoyé avec succès !', 'success');
      this.reset();
      return false;
    });
  }

  function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
  }

  /* ========================================
     TOAST NOTIFICATIONS
     ======================================== */
  function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    if (type === 'success') toast.classList.add('toast-success');
    if (type === 'error') toast.classList.add('toast-error');
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(function() {
      toast.classList.add('active');
    }, 10);

    setTimeout(function() {
      toast.classList.remove('active');
      setTimeout(function() {
        document.body.removeChild(toast);
      }, 300);
    }, 3000);
  }

  /* ========================================
     SCROLL REVEAL ANIMATIONS
     ======================================== */
  const revealElements = document.querySelectorAll('.reveal');
  
  function checkReveal() {
    revealElements.forEach(function(el) {
      const rect = el.getBoundingClientRect();
      const windowHeight = window.innerHeight || document.documentElement.clientHeight;
      
      if (rect.top <= windowHeight * 0.85) {
        const delay = el.getAttribute('data-delay') || 0;
        setTimeout(function() {
          el.classList.add('revealed');
        }, delay * 100);
      }
    });
  }

  if (revealElements.length > 0) {
    window.addEventListener('scroll', checkReveal);
    window.addEventListener('load', checkReveal);
    checkReveal(); // Check initial
  }

  /* ========================================
     STICKY NAVBAR
     ======================================== */
  const navbar = document.getElementById('main-navbar');
  let lastScroll = 0;

  function handleNavbar() {
    const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
    
    if (navbar) {
      if (currentScroll > 100) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }

    lastScroll = currentScroll <= 0 ? 0 : currentScroll;
  }

  if (navbar) {
    window.addEventListener('scroll', handleNavbar);
    handleNavbar();
  }

  /* ========================================
     SMOOTH SCROLL (ancres)
     ======================================== */
  const anchorLinks = document.querySelectorAll('a[href^="#"]');
  
  anchorLinks.forEach(function(link) {
    link.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href === '#') return;
      
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        const offsetTop = target.offsetTop - 80; // navbar height
        window.scrollTo({
          top: offsetTop,
          behavior: 'smooth'
        });
      }
    });
  });

  /* ========================================
     LUCIDE ICONS INIT
     ======================================== */
  if (typeof lucide !== 'undefined' && lucide.createIcons) {
    // Réinitialiser les icônes après chargement dynamique
    setTimeout(function() {
      lucide.createIcons();
    }, 100);
  }

})();
